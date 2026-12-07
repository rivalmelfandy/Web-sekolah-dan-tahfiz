<?php

namespace App\Http\Controllers\Ustadz;

use App\Enums\TargetStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ustadz\StoreTargetRequest;
use App\Models\Halaqah;
use App\Models\Periode;
use App\Models\SetoranHafalan;
use App\Models\TargetHafalan;
use App\Models\User;
use App\Support\QuranHelper;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TargetController extends Controller
{
    /**
     * Halaman Penetapan Target Hafalan Santri (Layout 2 Kolom RPLBO).
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // ── Ambil halaqah dan santri binaan ─────────────────────────────
        $halaqahList = Halaqah::where('ustadz_id', $user->id)
            ->orderBy('nama_halaqah')
            ->get();
        $halaqahIds = $halaqahList->pluck('id');
        $halaqah = $halaqahList->first();

        $selectedHalaqahId = (int) $request->query('halaqah_id', 0) ?: null;
        if ($selectedHalaqahId && ! $halaqahIds->contains($selectedHalaqahId)) {
            $selectedHalaqahId = null;
        }
        $activeHalaqahIds = $selectedHalaqahId
            ? collect([$selectedHalaqahId])
            : $halaqahIds;

        // Halaqah aktif untuk subjudul kartu monitoring
        $halaqahAktif = $selectedHalaqahId
            ? $halaqahList->firstWhere('id', $selectedHalaqahId)
            : null;

        $santriList = User::with('halaqah')
            ->where('role', UserRole::Siswa)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $activeHalaqahIds)
            ->orderBy('nama_lengkap')
            ->get();

        $santriIds = $santriList->pluck('id');

        // ── Peta target aktif per siswa untuk indikator badge di panel kiri ──
        $targetAktifMap = TargetHafalan::whereIn('siswa_id', $santriIds)
            ->where('status', TargetStatus::Aktif->value)
            ->orderByDesc('tanggal_mulai')
            ->get()
            ->keyBy('siswa_id');

        // ── Riwayat seluruh target per siswa ────────────────────────────
        $semuaTarget = TargetHafalan::whereIn('siswa_id', $santriIds)
            ->orderByDesc('created_at')
            ->get();
        $riwayatTargetMap = $semuaTarget->groupBy('siswa_id');

        // ── Riwayat setoran per siswa untuk indikator capaian surah ────
        $semuaSetoran = SetoranHafalan::whereIn('siswa_id', $santriIds)
            ->orderBy('id')
            ->get();
        $setoranPerSiswa = $semuaSetoran->groupBy('siswa_id');

        // ── Santri yang sedang dipilih (null jika baru buka) ─────────────
        $selectedSiswaId = $request->integer('siswa_id') ?: null;
        $selectedSiswa = $selectedSiswaId ? $santriList->firstWhere('id', $selectedSiswaId) : null;

        // ── Detail target santri terpilih ───────────────────────────────
        $targetAktif = null;
        $riwayatTarget = collect();
        $hariSisa = null;

        if ($selectedSiswa) {
            $targetAktif = $targetAktifMap->get($selectedSiswa->id);

            if ($targetAktif) {
                $hariSisa = (int) now()->diffInDays(Carbon::parse($targetAktif->tanggal_akhir), false);
            }

            $riwayatTarget = $riwayatTargetMap->get($selectedSiswa->id, collect());
        }

        $kurikulumTarget = QuranHelper::getKurikulumTarget();
        $surahList = QuranHelper::getSurahList();

        return view('ustadz.target', [
            'user' => $user,
            'halaqah' => $halaqah,
            'halaqahList' => $halaqahList,
            'selectedHalaqahId' => $selectedHalaqahId,
            'halaqahAktif' => $halaqahAktif,
            'santriList' => $santriList,
            'targetAktifMap' => $targetAktifMap,
            'riwayatTargetMap' => $riwayatTargetMap,
            'setoranPerSiswa' => $setoranPerSiswa,
            'selectedSiswa' => $selectedSiswa,
            'targetAktif' => $targetAktif,
            'riwayatTarget' => $riwayatTarget,
            'hariSisa' => $hariSisa,
            'kurikulumTarget' => $kurikulumTarget,
            'surahList' => $surahList,
        ]);
    }

    /**
     * Simpan penetapan target hafalan baru ke database.
     */
    public function store(StoreTargetRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['ustadz_id'] = $request->user()->id;
        $data['status'] = TargetStatus::Aktif->value;
        $data['periode_id'] = Periode::aktif()?->id;

        // ── Guard: siswa harus benar-benar binaan ustadz ini ─────────────
        $halaqahIds = Halaqah::where('ustadz_id', $request->user()->id)->pluck('id');
        $siswaValid = User::where('id', $data['siswa_id'])
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $halaqahIds)
            ->exists();

        abort_unless($siswaValid, 403, 'Siswa tidak terdaftar dalam halaqah binaan Anda.');

        // Nonaktifkan target aktif sebelumnya jika ada
        TargetHafalan::where('siswa_id', $data['siswa_id'])
            ->where('status', TargetStatus::Aktif->value)
            ->update(['status' => TargetStatus::Nonaktif->value]);

        $target = TargetHafalan::create($data);

        $siswa = User::find($data['siswa_id']);
        $namaSiswa = $siswa?->nama_lengkap ?? 'Siswa';

        return redirect()
            ->route('ustadz.target.index', ['siswa_id' => $data['siswa_id']])
            ->with('success', "Target hafalan untuk {$namaSiswa} ({$target->surah_awal} s.d. {$target->surah_akhir}) berhasil ditetapkan dan diaktifkan.");
    }

    /**
     * Perbarui data target hafalan.
     * Guard 403: target harus milik siswa dalam halaqah binaan ustadz ini.
     * Jika status diubah ke Aktif, target aktif lama otomatis diubah menjadi Selesai.
     */
    public function update(Request $request, TargetHafalan $target): RedirectResponse
    {
        // ── Guard kepemilikan ────────────────────────────────────────────
        $halaqahIds = Halaqah::where('ustadz_id', $request->user()->id)->pluck('id');
        $siswaValid = User::where('id', $target->siswa_id)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $halaqahIds)
            ->exists();

        abort_unless($siswaValid, 403, 'Target ini bukan milik siswa dalam halaqah binaan Anda.');

        // ── Validasi input ───────────────────────────────────────────────
        $data = $request->validate([
            'surah_awal' => ['required', 'string', 'max:180'],
            'surah_akhir' => ['required', 'string', 'max:180'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', 'string', 'in:Aktif,Selesai,Nonaktif'],
        ], [
            'surah_awal.required' => 'Batas awal hafalan wajib diisi.',
            'surah_akhir.required' => 'Batas akhir hafalan wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_akhir.required' => 'Tanggal akhir wajib diisi.',
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.',
            'status.in' => 'Status tidak valid.',
        ]);

        // Validasi urutan kurikulum (sama dengan StoreTargetRequest)
        $kurikulum = QuranHelper::getKurikulumTarget();
        $indexMap = [];
        $i = 0;
        foreach ($kurikulum as $list) {
            foreach ($list as $opsiTeks) {
                preg_match('/^(.*?)\s*\(Ayat\s*(\d+)/u', $opsiTeks, $m);
                if (! empty($m[1]) && ! empty($m[2])) {
                    $indexMap[trim($m[1]).' (Ayat '.(int) $m[2].')'] = $i;
                }
                $i++;
            }
        }
        $idxAwal = $indexMap[$data['surah_awal']] ?? null;
        $idxAkhir = $indexMap[$data['surah_akhir']] ?? null;
        if ($idxAwal !== null && $idxAkhir !== null && $idxAkhir < $idxAwal) {
            return back()->withInput()->withErrors([
                'surah_akhir' => 'Batas akhir tidak boleh mendahului urutan batas awal hafalan.',
            ]);
        }

        // ── Jika status diubah ke Aktif, nonaktifkan target aktif lain milik siswa ─
        if ($data['status'] === TargetStatus::Aktif->value && $target->status !== TargetStatus::Aktif) {
            TargetHafalan::where('siswa_id', $target->siswa_id)
                ->where('status', TargetStatus::Aktif->value)
                ->where('id', '!=', $target->id)
                ->update(['status' => TargetStatus::Selesai->value]);
        }

        $target->update($data);

        $siswa = User::find($target->siswa_id);
        $namaSiswa = $siswa?->nama_lengkap ?? 'Siswa';

        return redirect()
            ->route('ustadz.target.index', ['siswa_id' => $target->siswa_id])
            ->with('success', "Target hafalan {$namaSiswa} ({$target->surah_awal} s.d. {$target->surah_akhir}) berhasil diperbarui.");
    }

    /**
     * Hapus target hafalan.
     * Guard 403: target harus milik siswa dalam halaqah binaan ustadz ini.
     */
    public function destroy(Request $request, TargetHafalan $target): RedirectResponse
    {
        // ── Guard kepemilikan ────────────────────────────────────────────
        $halaqahIds = Halaqah::where('ustadz_id', $request->user()->id)->pluck('id');
        $siswaValid = User::where('id', $target->siswa_id)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $halaqahIds)
            ->exists();

        abort_unless($siswaValid, 403, 'Target ini bukan milik siswa dalam halaqah binaan Anda.');

        $siswaId = $target->siswa_id;
        $surahAwal = $target->surah_awal;
        $surahAkhr = $target->surah_akhir;
        $siswa = User::find($siswaId);
        $namaSiswa = $siswa?->nama_lengkap ?? 'Siswa';

        $target->delete();

        return redirect()
            ->route('ustadz.target.index', ['siswa_id' => $siswaId])
            ->with('success', "Target hafalan {$namaSiswa} ({$surahAwal} s.d. {$surahAkhr}) berhasil dihapus.");
    }

    /**
     * Tandai target hafalan sebagai Selesai.
     */
    public function markSelesai(Request $request, TargetHafalan $target): RedirectResponse
    {
        // ── Guard: target harus milik siswa binaan ustadz ini ────────────
        $halaqahIds = Halaqah::where('ustadz_id', $request->user()->id)->pluck('id');
        $siswaValid = User::where('id', $target->siswa_id)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $halaqahIds)
            ->exists();

        abort_unless($siswaValid, 403, 'Siswa tidak terdaftar dalam halaqah binaan Anda.');

        $target->update(['status' => TargetStatus::Nonaktif->value]);

        $siswa = User::find($target->siswa_id);
        $namaSiswa = $siswa?->nama_lengkap ?? 'Siswa';

        return redirect()
            ->route('ustadz.target.index', ['siswa_id' => $target->siswa_id])
            ->with('success', "Target hafalan {$namaSiswa} telah ditandai Selesai. Barakallahu fiik!");
    }
}
