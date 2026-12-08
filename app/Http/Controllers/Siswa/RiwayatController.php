<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\NilaiIndeks;
use App\Http\Controllers\Controller;
use App\Models\Murajaah;
use App\Models\SetoranHafalan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    /**
     * Halaman riwayat hafalan & murajaah siswa yang sedang login.
     *
     * Filter: Bulan & Tahun (default: bulan ini di tahun ini)
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // ── Ambil parameter filter bulan & tahun ────────────────────────
        $bulanTerpilih = $request->input('bulan', (string) now()->month);
        $tahunTerpilih = $request->integer('tahun', now()->year);

        // ── Daftar tahun tersedia (dari data paling awal hingga sekarang) ─
        $daftarTahun = $this->buildDaftarTahun($user->id);

        // ── Query setoran dengan filter bulan & tahun ───────────────────
        $querySetoran = SetoranHafalan::where('siswa_id', $user->id);

        if ($bulanTerpilih === 'all') {
            $querySetoran->whereYear('tanggal_setor', $tahunTerpilih);
        } else {
            $querySetoran
                ->whereYear('tanggal_setor', $tahunTerpilih)
                ->whereMonth('tanggal_setor', (int) $bulanTerpilih);
        }

        $semuaSetoran = $querySetoran
            ->orderByDesc('tanggal_setor')
            ->orderByDesc('id')
            ->get(['id', 'surah', 'ayat_awal', 'ayat_akhir', 'nilai_hafalan', 'catatan', 'tanggal_setor', 'ustadz_id']);

        // ── Query murajaah dengan filter bulan & tahun ──────────────────
        $queryMurajaah = Murajaah::with('setoran:id,surah,ayat_awal,ayat_akhir')
            ->whereHas('setoran', fn ($q) => $q->where('siswa_id', $user->id));

        if ($bulanTerpilih === 'all') {
            $queryMurajaah->whereYear('tanggal_murajaah', $tahunTerpilih);
        } else {
            $queryMurajaah
                ->whereYear('tanggal_murajaah', $tahunTerpilih)
                ->whereMonth('tanggal_murajaah', (int) $bulanTerpilih);
        }

        $semuaMurajaah = $queryMurajaah
            ->orderByDesc('tanggal_murajaah')
            ->orderByDesc('id')
            ->get(['id', 'setoran_id', 'ustadz_id', 'ayat_range', 'nilai_murajaah', 'catatan', 'tanggal_murajaah']);

        // ── Map ustadz ───────────────────────────────────────────────────
        $ustadzIds = $semuaSetoran->pluck('ustadz_id')
            ->concat($semuaMurajaah->pluck('ustadz_id'))
            ->filter()->unique()->values();

        $ustadzMap = DB::table('users')
            ->whereIn('id', $ustadzIds)
            ->pluck('nama_lengkap', 'id');

        // ── Statistik ────────────────────────────────────────────────────
        $totalSetoran = $semuaSetoran->count();
        $totalMurajaah = $semuaMurajaah->count();

        // Distribusi indeks berdasarkan nilai_hafalan
        $distribusiKualitas = $semuaSetoran
            ->groupBy(fn ($s) => NilaiIndeks::dariNilai($s->nilai_hafalan)->value)
            ->map->count();

        $semuaNilai = $semuaSetoran->pluck('nilai_hafalan')
            ->concat($semuaMurajaah->pluck('nilai_murajaah'))
            ->filter()->map(fn ($v) => (int) $v);
        $rataNilai = $semuaNilai->isNotEmpty() ? round($semuaNilai->average(), 1) : null;
        $predikatRata = $rataNilai !== null ? NilaiIndeks::dariNilai($rataNilai) : null;

        // ── Gabungkan aktivitas ─────────────────────────────────────────
        $aktivitas = $this->gabungkanAktivitas($semuaSetoran, $semuaMurajaah, $ustadzMap);

        // ── Filter kategori & surah ─────────────────────────────────────
        $filterKategori = $request->input('kategori', 'semua');
        if ($filterKategori !== 'semua') {
            $aktivitas = $aktivitas->filter(
                fn ($item) => strtolower($item['kategori']) === strtolower($filterKategori)
            )->values();
        }

        $filterSurah = trim($request->input('surah', ''));
        if ($filterSurah !== '') {
            $aktivitas = $aktivitas->filter(
                fn ($item) => str_contains(
                    mb_strtolower($item['nama_surah']),
                    mb_strtolower($filterSurah)
                )
            )->values();
        }

        // ── Label filter untuk tampilan ─────────────────────────────────
        $labelFilter = $this->buildLabelFilter($bulanTerpilih, $tahunTerpilih);

        return view('siswa.riwayat', compact(
            'aktivitas',
            'totalSetoran',
            'totalMurajaah',
            'distribusiKualitas',
            'rataNilai',
            'predikatRata',
            'filterKategori',
            'filterSurah',
            'bulanTerpilih',
            'tahunTerpilih',
            'daftarTahun',
            'labelFilter',
        ));
    }

    // ── Helper: daftar tahun ─────────────────────────────────────────────

    /**
     * Bangun daftar tahun dari catatan paling awal siswa hingga tahun sekarang.
     *
     * @return array<int, int>
     */
    private function buildDaftarTahun(int $siswaId): array
    {
        $minSetoran = SetoranHafalan::where('siswa_id', $siswaId)->min('tanggal_setor');
        $minMurajaah = Murajaah::whereHas('setoran', fn ($q) => $q->where('siswa_id', $siswaId))
            ->min('tanggal_murajaah');

        $kandidat = collect([$minSetoran, $minMurajaah])
            ->filter()
            ->map(fn ($tgl) => Carbon::parse($tgl)->year)
            ->sort();

        $tahunAwal = $kandidat->isNotEmpty() ? $kandidat->first() : now()->year;
        $tahunSekarang = now()->year;

        $daftar = [];
        for ($tahun = $tahunSekarang; $tahun >= $tahunAwal; $tahun--) {
            $daftar[] = $tahun;
        }

        return $daftar;
    }

    /**
     * Build label filter untuk tampilan
     */
    private function buildLabelFilter(string $bulan, int $tahun): string
    {
        if ($bulan === 'all') {
            return 'Semua Bulan di Tahun '.$tahun;
        }

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return ($namaBulan[(int) $bulan] ?? 'Bulan '.$bulan).' '.$tahun;
    }

    // ── Helper: gabungkan aktivitas ──────────────────────────────────────

    private function gabungkanAktivitas(
        Collection $setoran,
        Collection $murajaah,
        Collection $ustadzMap
    ): Collection {
        $barisSetoran = $setoran->map(fn ($s) => [
            'id' => $s->id,
            'kategori' => 'Hafalan',
            'nama_surah' => $s->surah.' ('.$s->ayat_awal.'–'.$s->ayat_akhir.')',
            'ayat_awal' => $s->ayat_awal,
            'ayat_akhir' => $s->ayat_akhir,
            'ayat_range' => null,
            'nilai' => $s->nilai_hafalan,
            'kualitas_terkini' => NilaiIndeks::dariNilai($s->nilai_hafalan),
            'tanggal' => $s->tanggal_setor,
            'ustadz' => $ustadzMap[$s->ustadz_id] ?? '–',
            'catatan' => $s->catatan,
        ]);

        $barisMurajaah = $murajaah->map(fn ($m) => [
            'id' => $m->id,
            'kategori' => 'Murajaah',
            'nama_surah' => $m->setoran
                ? $m->setoran->surah.' ('.$m->setoran->ayat_awal.'–'.$m->setoran->ayat_akhir.')'
                : ($m->ayat_range ?? '–'),
            'ayat_awal' => $m->setoran?->ayat_awal,
            'ayat_akhir' => $m->setoran?->ayat_akhir,
            'ayat_range' => $m->ayat_range,
            'nilai' => $m->nilai_murajaah,
            'kualitas_terkini' => NilaiIndeks::dariNilai($m->nilai_murajaah),
            'tanggal' => $m->tanggal_murajaah,
            'ustadz' => $ustadzMap[$m->ustadz_id] ?? '–',
            'catatan' => $m->catatan,
        ]);

        return $barisSetoran->concat($barisMurajaah)->sortByDesc('tanggal')->values();
    }
}
