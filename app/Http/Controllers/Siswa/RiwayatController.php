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
     * Skema DBML terkini:
     *   setoran_hafalan : nilai_hafalan (tinyint default 80)
     *   murajaah        : setoran_id FK, nilai_murajaah (tinyint default 80)
     *                     (tidak ada siswa_id langsung di murajaah)
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $daftarPeriode   = $this->buildDaftarPeriode($user->id);
        $periodeTerpilih = $this->resolvePeriode($request->input('periode'), $daftarPeriode);
        $periodeData     = $this->periodeInfo($periodeTerpilih);
        $labelPeriode    = $periodeData['label'];
        $tanggalMulai    = $periodeData['mulai'];
        $tanggalSelesai  = $periodeData['selesai'];

        $semuaSetoran = SetoranHafalan::where('siswa_id', $user->id)
            ->whereBetween('tanggal_setor', [$tanggalMulai, $tanggalSelesai])
            ->orderByDesc('tanggal_setor')
            ->orderByDesc('id')
            ->get(['id', 'surah', 'ayat_awal', 'ayat_akhir', 'nilai_hafalan', 'catatan', 'tanggal_setor', 'ustadz_id']);

        $semuaMurajaah = Murajaah::with('setoran:id,surah,ayat_awal,ayat_akhir')
            ->whereHas('setoran', fn ($q) => $q->where('siswa_id', $user->id))
            ->whereBetween('tanggal_murajaah', [$tanggalMulai, $tanggalSelesai])
            ->orderByDesc('tanggal_murajaah')
            ->orderByDesc('id')
            ->get(['id', 'setoran_id', 'ustadz_id', 'ayat_range', 'nilai_murajaah', 'catatan', 'tanggal_murajaah']);

        $ustadzIds = $semuaSetoran->pluck('ustadz_id')
            ->concat($semuaMurajaah->pluck('ustadz_id'))
            ->filter()->unique()->values();

        $ustadzMap = DB::table('users')
            ->whereIn('id', $ustadzIds)
            ->pluck('nama_lengkap', 'id');

        $totalSetoran  = $semuaSetoran->count();
        $totalMurajaah = $semuaMurajaah->count();

        // Distribusi indeks berdasarkan nilai_hafalan pada periode terpilih
        $distribusiKualitas = $semuaSetoran
            ->groupBy(fn ($s) => NilaiIndeks::dariNilai($s->nilai_hafalan)->value)
            ->map->count();

        $semuaNilai = $semuaSetoran->pluck('nilai_hafalan')
            ->concat($semuaMurajaah->pluck('nilai_murajaah'))
            ->filter()->map(fn ($v) => (int) $v);
        $rataNilai    = $semuaNilai->isNotEmpty() ? round($semuaNilai->average(), 1) : null;
        $predikatRata = $rataNilai !== null ? NilaiIndeks::dariNilai($rataNilai) : null;

        $aktivitas = $this->gabungkanAktivitas($semuaSetoran, $semuaMurajaah, $ustadzMap);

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

        return view('siswa.riwayat', compact(
            'aktivitas',
            'totalSetoran',
            'totalMurajaah',
            'distribusiKualitas',
            'rataNilai',
            'predikatRata',
            'filterKategori',
            'filterSurah',
            'daftarPeriode',
            'periodeTerpilih',
            'labelPeriode',
        ));
    }

    // ── Helper: periode semester ──────────────────────────────────────────

    private function currentPeriodeKey(): string
    {
        $now = Carbon::now();

        return $now->month >= 7
            ? $now->year . '-1'
            : ($now->year - 1) . '-2';
    }

    /**
     * Bangun daftar periode dari catatan paling awal siswa hingga semester aktif.
     *
     * @return array<int, array{key: string, label: string}>
     */
    private function buildDaftarPeriode(int $siswaId): array
    {
        $minSetoran = SetoranHafalan::where('siswa_id', $siswaId)->min('tanggal_setor');
        $minMurajaah = Murajaah::whereHas('setoran', fn ($q) => $q->where('siswa_id', $siswaId))
            ->min('tanggal_murajaah');

        $kandidat = collect([$minSetoran, $minMurajaah])
            ->filter()
            ->map(fn ($tgl) => Carbon::parse($tgl))
            ->sort();

        $earliest = $kandidat->isNotEmpty() ? $kandidat->first() : Carbon::now();
        $current  = Carbon::now();

        $periodeAwal = $earliest->month >= 7
            ? [$earliest->year, 1]
            : [$earliest->year - 1, 2];

        $periodeAkhir = $current->month >= 7
            ? [$current->year, 1]
            : [$current->year - 1, 2];

        $daftar = [];
        $p      = $periodeAkhir;

        while (true) {
            $key   = $p[0] . '-' . $p[1];
            $label = $p[1] === 1
                ? 'TA ' . $p[0] . '/' . ($p[0] + 1) . ' – Semester Ganjil'
                : 'TA ' . $p[0] . '/' . ($p[0] + 1) . ' – Semester Genap';

            $daftar[] = compact('key', 'label');

            if ($p[0] < $periodeAwal[0] || ($p[0] === $periodeAwal[0] && $p[1] <= $periodeAwal[1])) {
                break;
            }

            $p = $p[1] === 1 ? [$p[0] - 1, 2] : [$p[0], 1];
        }

        return $daftar;
    }

    /**
     * @param  array<int, array{key: string, label: string}>  $daftarPeriode
     */
    private function resolvePeriode(?string $periode, array $daftarPeriode): string
    {
        if ($periode && collect($daftarPeriode)->contains('key', $periode)) {
            return $periode;
        }

        return $this->currentPeriodeKey();
    }

    /**
     * @return array{key: string, label: string, mulai: string, selesai: string}
     */
    private function periodeInfo(string $periodeKey): array
    {
        [$tahun, $semester] = array_map('intval', explode('-', $periodeKey, 2));

        if ($semester === 1) {
            return [
                'key'     => $periodeKey,
                'label'   => 'TA ' . $tahun . '/' . ($tahun + 1) . ' – Semester Ganjil',
                'mulai'   => $tahun . '-07-01',
                'selesai' => $tahun . '-12-31',
            ];
        }

        return [
            'key'     => $periodeKey,
            'label'   => 'TA ' . $tahun . '/' . ($tahun + 1) . ' – Semester Genap',
            'mulai'   => ($tahun + 1) . '-01-01',
            'selesai' => ($tahun + 1) . '-06-30',
        ];
    }

    private function gabungkanAktivitas(
        Collection $setoran,
        Collection $murajaah,
        Collection $ustadzMap
    ): Collection {
        $barisSetoran = $setoran->map(fn ($s) => [
            'id'               => $s->id,
            'kategori'         => 'Hafalan',
            'nama_surah'       => $s->surah . ' (' . $s->ayat_awal . '–' . $s->ayat_akhir . ')',
            'ayat_awal'        => $s->ayat_awal,
            'ayat_akhir'       => $s->ayat_akhir,
            'ayat_range'       => null,
            'nilai'            => $s->nilai_hafalan,
            'kualitas_terkini' => NilaiIndeks::dariNilai($s->nilai_hafalan),
            'tanggal'          => $s->tanggal_setor,
            'ustadz'           => $ustadzMap[$s->ustadz_id] ?? '–',
            'catatan'          => $s->catatan,
        ]);

        $barisMurajaah = $murajaah->map(fn ($m) => [
            'id'               => $m->id,
            'kategori'         => 'Murajaah',
            'nama_surah'       => $m->setoran
                ? $m->setoran->surah . ' (' . $m->setoran->ayat_awal . '–' . $m->setoran->ayat_akhir . ')'
                : ($m->ayat_range ?? '–'),
            'ayat_awal'        => $m->setoran?->ayat_awal,
            'ayat_akhir'       => $m->setoran?->ayat_akhir,
            'ayat_range'       => $m->ayat_range,
            'nilai'            => $m->nilai_murajaah,
            'kualitas_terkini' => NilaiIndeks::dariNilai($m->nilai_murajaah),
            'tanggal'          => $m->tanggal_murajaah,
            'ustadz'           => $ustadzMap[$m->ustadz_id] ?? '–',
            'catatan'          => $m->catatan,
        ]);

        return $barisSetoran->concat($barisMurajaah)->sortByDesc('tanggal')->values();
    }
}
