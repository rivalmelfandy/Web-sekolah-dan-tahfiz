<?php

namespace App\Http\Controllers\Ustadz;

use App\Enums\TargetStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ustadz\StoreSetoranRequest;
use App\Models\Halaqah;
use App\Models\Periode;
use App\Models\SetoranHafalan;
use App\Models\TargetHafalan;
use App\Models\User;
use App\Support\QuranHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HafalanController extends Controller
{
    /**
     * Halaman Penerimaan Setoran Hafalan Santri (Layout 2 Kolom RPLBO).
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // ── Ambil semua halaqah dan filter halaqah ───────────────────────
        $halaqahList = Halaqah::where('ustadz_id', $user->id)
            ->orderBy('nama_halaqah')
            ->get();
        $halaqahIds = $halaqahList->pluck('id');

        $selectedHalaqahId = (int) $request->query('halaqah_id', 0) ?: null;
        if ($selectedHalaqahId && ! $halaqahIds->contains($selectedHalaqahId)) {
            $selectedHalaqahId = null;
        }
        $activeHalaqahIds = $selectedHalaqahId
            ? collect([$selectedHalaqahId])
            : $halaqahIds;

        $halaqah = $selectedHalaqahId
            ? $halaqahList->firstWhere('id', $selectedHalaqahId)
            : $halaqahList->first();

        $santriList = User::with('halaqah')
            ->where('role', UserRole::Siswa)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $activeHalaqahIds)
            ->orderBy('nama_lengkap')
            ->get();

        $santriIds = $santriList->pluck('id');

        // ── Santri yang sedang dipilih (null jika baru buka halaman) ────
        $selectedSiswaId = $request->integer('siswa_id') ?: null;
        $selectedSiswa = $selectedSiswaId ? $santriList->firstWhere('id', $selectedSiswaId) : null;

        // ── Peta target aktif per santri ───────────────────────────────
        $targetAktifMap = TargetHafalan::whereIn('siswa_id', $santriIds)
            ->where('status', TargetStatus::Aktif)
            ->orderByDesc('tanggal_mulai')
            ->get()
            ->keyBy('siswa_id');

        // ── Peta setoran per santri (untuk riwayat di panel kanan) ──────
        $semuaSetoran = SetoranHafalan::whereIn('siswa_id', $santriIds)
            ->orderByDesc('tanggal_setor')
            ->orderByDesc('id')
            ->get();
        $setoranPerSiswa = $semuaSetoran->groupBy('siswa_id');

        $surahList = QuranHelper::getSurahList();

        return view('ustadz.hafalan', [
            'user' => $user,
            'halaqah' => $halaqah,
            'halaqahList' => $halaqahList,
            'selectedHalaqahId' => $selectedHalaqahId,
            'santriList' => $santriList,
            'selectedSiswa' => $selectedSiswa,
            'targetAktifMap' => $targetAktifMap,
            'setoranPerSiswa' => $setoranPerSiswa,
            'surahList' => $surahList,
        ]);
    }

    /**
     * Simpan setoran hafalan santri ke database.
     */
    public function store(StoreSetoranRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['ustadz_id'] = $request->user()->id;
        $data['periode_id'] = Periode::aktif()?->id;

        // ── Guard: siswa harus benar-benar binaan ustadz ini ─────────────
        $halaqahIds = Halaqah::where('ustadz_id', $request->user()->id)->pluck('id');
        $siswaValid = User::where('id', $data['siswa_id'])
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $halaqahIds)
            ->exists();

        abort_unless($siswaValid, 403, 'Siswa tidak terdaftar dalam halaqah binaan Anda.');

        // ── Guard: ayat_awal tidak boleh tumpang tindih dengan setoran sebelumnya ──
        $maxAyatTercatat = SetoranHafalan::where('siswa_id', $data['siswa_id'])
            ->where('surah', $data['surah'])
            ->max('ayat_akhir');

        if ($maxAyatTercatat !== null && (int) $data['ayat_awal'] <= (int) $maxAyatTercatat) {
            return back()
                ->withInput()
                ->withErrors([
                    'ayat_awal' => 'Ayat awal tidak boleh tumpang tindih dengan setoran sebelumnya. '
                        ."Setoran terakhir surah {$data['surah']} sudah sampai Ayat {$maxAyatTercatat}. "
                        .'Ayat awal minimal adalah '.($maxAyatTercatat + 1).'.',
                ]);
        }

        $setoran = SetoranHafalan::create($data);

        $siswa = User::find($data['siswa_id']);
        $namaSiswa = $siswa?->nama_lengkap ?? 'Siswa';

        return redirect()
            ->route('ustadz.hafalan.index', ['siswa_id' => $data['siswa_id']])
            ->with('success', "Alhamdulillah! Setoran {$namaSiswa} untuk Surah {$setoran->surah} (Ayat {$setoran->ayat_awal}–{$setoran->ayat_akhir}) nilai {$setoran->nilai_hafalan} berhasil dicatat.");
    }

    /**
     * Perbarui data setoran hafalan yang sudah ada.
     * Guard 403: setoran harus milik siswa dalam halaqah binaan ustadz ini.
     */
    public function update(Request $request, SetoranHafalan $setoran): RedirectResponse
    {
        // ── Guard kepemilikan ────────────────────────────────────────────
        $halaqahIds = Halaqah::where('ustadz_id', $request->user()->id)->pluck('id');
        $siswaValid = User::where('id', $setoran->siswa_id)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $halaqahIds)
            ->exists();

        abort_unless($siswaValid, 403, 'Setoran ini bukan milik siswa dalam halaqah binaan Anda.');

        // ── Validasi input ───────────────────────────────────────────────
        $data = $request->validate([
            'ayat_awal' => ['required', 'integer', 'min:1'],
            'ayat_akhir' => ['required', 'integer', 'gte:ayat_awal'],
            'nilai_hafalan' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'tanggal_setor' => ['required', 'date'],
        ], [
            'ayat_awal.required' => 'Ayat awal wajib diisi.',
            'ayat_awal.min' => 'Ayat awal minimal 1.',
            'ayat_akhir.required' => 'Ayat akhir wajib diisi.',
            'ayat_akhir.gte' => 'Ayat akhir harus ≥ ayat awal.',
            'nilai_hafalan.required' => 'Nilai hafalan wajib diisi.',
            'nilai_hafalan.min' => 'Nilai minimal 0.',
            'nilai_hafalan.max' => 'Nilai maksimal 100.',
            'tanggal_setor.required' => 'Tanggal setor wajib diisi.',
        ]);

        $setoran->update($data);

        $siswa = User::find($setoran->siswa_id);
        $namaSiswa = $siswa?->nama_lengkap ?? 'Siswa';

        return redirect()
            ->route('ustadz.hafalan.index', ['siswa_id' => $setoran->siswa_id])
            ->with('success', "Setoran {$namaSiswa} untuk Surah {$setoran->surah} (Ayat {$setoran->ayat_awal}–{$setoran->ayat_akhir}) berhasil diperbarui.");
    }

    /**
     * Hapus setoran hafalan.
     * Guard 403: setoran harus milik siswa dalam halaqah binaan ustadz ini.
     */
    public function destroy(Request $request, SetoranHafalan $setoran): RedirectResponse
    {
        // ── Guard kepemilikan ────────────────────────────────────────────
        $halaqahIds = Halaqah::where('ustadz_id', $request->user()->id)->pluck('id');
        $siswaValid = User::where('id', $setoran->siswa_id)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $halaqahIds)
            ->exists();

        abort_unless($siswaValid, 403, 'Setoran ini bukan milik siswa dalam halaqah binaan Anda.');

        $siswaId = $setoran->siswa_id;
        $surah = $setoran->surah;
        $ayatRange = "{$setoran->ayat_awal}–{$setoran->ayat_akhir}";
        $siswa = User::find($siswaId);
        $namaSiswa = $siswa?->nama_lengkap ?? 'Siswa';

        $setoran->delete();

        return redirect()
            ->route('ustadz.hafalan.index', ['siswa_id' => $siswaId])
            ->with('success', "Setoran {$namaSiswa} untuk Surah {$surah} (Ayat {$ayatRange}) berhasil dihapus.");
    }
}
