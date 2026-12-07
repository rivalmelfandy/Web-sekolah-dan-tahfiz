<?php

namespace App\Http\Controllers\Ustadz;

use App\Enums\NilaiIndeks;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ustadz\StoreMurajaahRequest;
use App\Models\Halaqah;
use App\Models\Murajaah;
use App\Models\Periode;
use App\Models\SetoranHafalan;
use App\Models\User;
use App\Support\QuranHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MurajaahController extends Controller
{
    /**
     * Halaman Penilaian Murajaah Santri (Layout 2 Kolom).
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // ── Halaqah dan santri binaan ───────────────────────────────────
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

        $santriList = User::with('halaqah')
            ->where('role', UserRole::Siswa)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $activeHalaqahIds)
            ->orderBy('nama_lengkap')
            ->get();

        $santriIds = $santriList->pluck('id');

        // ── Setoran per santri (sumber daftar setoran yang bisa dimurajaah) ──
        $semuaSetoran = SetoranHafalan::whereIn('siswa_id', $santriIds)
            ->orderByDesc('tanggal_setor')
            ->orderByDesc('id')
            ->get();
        $setoranPerSiswa = $semuaSetoran->groupBy('siswa_id');

        // ── Daftar surah unik per siswa beserta min/max ayat yang pernah disetor ──
        // Dipakai modal Murajaah Mandiri (dropdown surah + batas rentang ayat)
        $surahSetoranPerSiswa = $semuaSetoran
            ->groupBy('siswa_id')
            ->map(function ($setoranSiswa) {
                return $setoranSiswa
                    ->groupBy('surah')
                    ->map(function ($barisSurah, $namaSurah) {
                        return [
                            'surah' => $namaSurah,
                            'min_ayat' => $barisSurah->min('ayat_awal'),
                            'max_ayat' => $barisSurah->max('ayat_akhir'),
                        ];
                    })
                    ->values();
            });

        // ── Murajaah per santri via relasi setoran ──────────────────────
        $setoranIds = $semuaSetoran->pluck('id');

        $semuaMurajaah = Murajaah::with('setoran:id,siswa_id,surah,ayat_awal,ayat_akhir')
            ->whereIn('setoran_id', $setoranIds)
            ->orderByDesc('tanggal_murajaah')
            ->orderByDesc('id')
            ->get();

        // Kelompokkan murajaah berdasarkan siswa_id dari setoran
        $murajaahPerSiswa = $semuaMurajaah->groupBy(
            fn ($m) => $m->setoran?->siswa_id
        );

        // ── Santri yang sedang dipilih ──────────────────────────────────
        $selectedSiswaId = $request->integer('siswa_id') ?: null;
        $selectedSiswa = $selectedSiswaId
            ? $santriList->firstWhere('id', $selectedSiswaId)
            : null;

        $surahList = QuranHelper::getSurahList();

        return view('ustadz.murajaah', [
            'user' => $user,
            'halaqah' => $halaqah,
            'halaqahList' => $halaqahList,
            'selectedHalaqahId' => $selectedHalaqahId,
            'santriList' => $santriList,
            'selectedSiswa' => $selectedSiswa,
            'setoranPerSiswa' => $setoranPerSiswa,
            'murajaahPerSiswa' => $murajaahPerSiswa,
            'surahList' => $surahList,
            'surahSetoranPerSiswa' => $surahSetoranPerSiswa,
        ]);
    }

    /**
     * Simpan evaluasi murajaah ke database.
     *
     * — Jalur A (dari baris setoran): setoran_id tersedia → satu entri murajaah.
     * — Jalur B (Murajaah Mandiri): setoran_id null → ambil semua baris setoran
     *   surah pada rentang ayat_awal–ayat_akhir, buat satu entri murajaah per baris.
     *
     * setoran_hafalan.nilai_hafalan TIDAK ditimpa (aturan bisnis DBML).
     */
    public function store(StoreMurajaahRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $ustadzId = $request->user()->id;
        $periodeId = Periode::aktif()?->id;

        $halaqahIds = Halaqah::where('ustadz_id', $ustadzId)->pluck('id');

        // ── Jalur A: setoran_id tersedia (dari tombol + per baris setoran) ──
        if (! empty($data['setoran_id'])) {
            $setoran = SetoranHafalan::findOrFail($data['setoran_id']);

            $siswaValid = User::where('id', $setoran->siswa_id)
                ->whereNotNull('halaqah_id')
                ->whereIn('halaqah_id', $halaqahIds)
                ->exists();

            abort_unless($siswaValid, 403, 'Siswa tidak terdaftar dalam halaqah binaan Anda.');

            $murajaah = Murajaah::create([
                'setoran_id' => $setoran->id,
                'ustadz_id' => $ustadzId,
                'periode_id' => $periodeId,
                'ayat_range' => $data['ayat_range'] ?? null,
                'nilai_murajaah' => $data['nilai_murajaah'],
                'catatan' => $data['catatan'] ?? null,
                'tanggal_murajaah' => $data['tanggal_murajaah'],
            ]);

            $namaSiswa = $setoran->siswa?->nama_lengkap ?? 'Siswa';
            $siswaId = $setoran->siswa_id;
            $indeks = NilaiIndeks::dariNilai($murajaah->nilai_murajaah);

            return redirect()
                ->route('ustadz.murajaah.index', array_filter(['siswa_id' => $siswaId]))
                ->with(
                    'success',
                    "Alhamdulillah! Evaluasi murajaah {$namaSiswa} untuk Surah {$setoran->surah}"
                    ." berhasil disimpan. Nilai: {$murajaah->nilai_murajaah} (Predikat {$indeks->value})."
                );
        }

        // ── Jalur B: Murajaah Mandiri (setoran_id null) ──────────────────
        $siswaId = (int) ($data['siswa_id'] ?? 0);
        $surah = $data['surah'] ?? '';
        $ayatAwal = (int) ($data['ayat_awal'] ?? 1);
        $ayatAkhir = (int) ($data['ayat_akhir'] ?? $ayatAwal);

        abort_if(! $siswaId || ! $surah, 422, 'Siswa dan surah wajib dipilih untuk Murajaah Mandiri.');

        $siswaValid = User::where('id', $siswaId)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $halaqahIds)
            ->exists();

        abort_unless($siswaValid, 403, 'Siswa tidak terdaftar dalam halaqah binaan Anda.');

        // Ambil semua baris setoran surah tersebut yang beririsan dengan rentang ayat
        // yang dievaluasi (ayat_awal <= $ayatAkhir && ayat_akhir >= $ayatAwal)
        $barisTerkait = SetoranHafalan::where('siswa_id', $siswaId)
            ->where('surah', $surah)
            ->where('ayat_awal', '<=', $ayatAkhir)
            ->where('ayat_akhir', '>=', $ayatAwal)
            ->orderBy('ayat_awal')
            ->get();

        abort_if($barisTerkait->isEmpty(), 422, 'Tidak ada setoran hafalan yang sesuai dengan rentang ayat tersebut.');

        $jumlahDibuat = 0;
        foreach ($barisTerkait as $baris) {
            // Hitung irisan nyata antara baris setoran dengan rentang evaluasi
            $irisanAwal = max($baris->ayat_awal, $ayatAwal);
            $irisanAkhir = min($baris->ayat_akhir, $ayatAkhir);
            $ayatRangeStr = "Ayat {$irisanAwal}–{$irisanAkhir}";

            Murajaah::create([
                'setoran_id' => $baris->id,
                'ustadz_id' => $ustadzId,
                'periode_id' => $periodeId,
                'ayat_range' => $ayatRangeStr,
                'nilai_murajaah' => $data['nilai_murajaah'],
                'catatan' => $data['catatan'] ?? null,
                'tanggal_murajaah' => $data['tanggal_murajaah'],
            ]);

            $jumlahDibuat++;
        }

        $namaSiswa = User::find($siswaId)?->nama_lengkap ?? 'Siswa';
        $indeks = NilaiIndeks::dariNilai($data['nilai_murajaah']);

        return redirect()
            ->route('ustadz.murajaah.index', ['siswa_id' => $siswaId])
            ->with(
                'success',
                "Alhamdulillah! Murajaah Mandiri {$namaSiswa} untuk Surah {$surah}"
                ." (Ayat {$ayatAwal}–{$ayatAkhir}) berhasil disimpan"
                ." dalam {$jumlahDibuat} entri. Nilai: {$data['nilai_murajaah']} (Predikat {$indeks->value})."
            );
    }

    /**
     * Perbarui data evaluasi murajaah.
     * Guard 403: murajaah harus milik siswa dalam halaqah binaan ustadz ini.
     */
    public function update(Request $request, Murajaah $murajaah): RedirectResponse
    {
        // ── Guard kepemilikan ────────────────────────────────────────────
        $halaqahIds = Halaqah::where('ustadz_id', $request->user()->id)->pluck('id');

        $setoran = $murajaah->setoran;
        abort_if(! $setoran, 403, 'Data setoran terkait tidak ditemukan.');

        $siswaValid = User::where('id', $setoran->siswa_id)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $halaqahIds)
            ->exists();

        abort_unless($siswaValid, 403, 'Murajaah ini bukan milik siswa dalam halaqah binaan Anda.');

        // ── Validasi input ───────────────────────────────────────────────
        $data = $request->validate([
            'ayat_range' => ['nullable', 'string', 'max:50'],
            'nilai_murajaah' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'tanggal_murajaah' => ['required', 'date'],
        ], [
            'nilai_murajaah.required' => 'Nilai murajaah wajib diisi.',
            'nilai_murajaah.min' => 'Nilai minimal 0.',
            'nilai_murajaah.max' => 'Nilai maksimal 100.',
            'tanggal_murajaah.required' => 'Tanggal evaluasi wajib diisi.',
        ]);

        $murajaah->update($data);

        $namaSiswa = $setoran->siswa?->nama_lengkap ?? 'Siswa';
        $indeks = NilaiIndeks::dariNilai($murajaah->nilai_murajaah);

        return redirect()
            ->route('ustadz.murajaah.index', ['siswa_id' => $setoran->siswa_id])
            ->with(
                'success',
                "Evaluasi murajaah {$namaSiswa} untuk Surah {$setoran->surah} berhasil diperbarui."
                ." Nilai: {$murajaah->nilai_murajaah} (Predikat {$indeks->value})."
            );
    }

    /**
     * Hapus catatan evaluasi murajaah.
     * Guard 403: murajaah harus milik siswa dalam halaqah binaan ustadz ini.
     */
    public function destroy(Request $request, Murajaah $murajaah): RedirectResponse
    {
        // ── Guard kepemilikan ────────────────────────────────────────────
        $halaqahIds = Halaqah::where('ustadz_id', $request->user()->id)->pluck('id');

        $setoran = $murajaah->setoran;
        abort_if(! $setoran, 403, 'Data setoran terkait tidak ditemukan.');

        $siswaValid = User::where('id', $setoran->siswa_id)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $halaqahIds)
            ->exists();

        abort_unless($siswaValid, 403, 'Murajaah ini bukan milik siswa dalam halaqah binaan Anda.');

        $siswaId = $setoran->siswa_id;
        $namaSiswa = $setoran->siswa?->nama_lengkap ?? 'Siswa';
        $surah = $setoran->surah;

        $murajaah->delete();

        return redirect()
            ->route('ustadz.murajaah.index', ['siswa_id' => $siswaId])
            ->with('success', "Catatan evaluasi murajaah {$namaSiswa} untuk Surah {$surah} berhasil dihapus.");
    }
}
