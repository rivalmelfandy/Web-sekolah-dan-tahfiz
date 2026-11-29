<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NilaiIndeks;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Halaqah;
use App\Models\Murajaah;
use App\Models\SetoranHafalan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class LaporanTahfizController extends Controller
{
    /**
     * Daftar siswa dengan filter opsional per halaqah & periode semester.
     */
    public function index(Request $request): View
    {
        $halaqahIdFilter  = $request->integer('halaqah_id') ?: null;
        $daftarPeriode    = $this->buildDaftarPeriode();
        $periodeTerpilih  = $this->resolvePeriode($request->get('periode'), $daftarPeriode);
        $labelPeriode     = $this->periodeInfo($periodeTerpilih)['label'];

        $halaqahOptions = Halaqah::orderBy('kode_halaqah')
            ->get(['id', 'kode_halaqah', 'nama_halaqah']);

        $siswaList = User::where('role', UserRole::Siswa)
            ->with(['halaqah:id,nama_halaqah,kode_halaqah,ustadz_id', 'halaqah.ustadz:id,nama_lengkap'])
            ->when($halaqahIdFilter, fn ($q) => $q->where('halaqah_id', $halaqahIdFilter))
            ->orderBy('nama_lengkap')
            ->get(['id', 'nip_nis', 'nama_lengkap', 'halaqah_id']);

        return view('admin.laporan-tahfiz.index', compact(
            'halaqahOptions',
            'halaqahIdFilter',
            'siswaList',
            'daftarPeriode',
            'periodeTerpilih',
            'labelPeriode',
        ));
    }

    /**
     * Detail riwayat hafalan & murajaah satu siswa, difilter per periode semester.
     */
    public function show(Request $request, User $siswa): View
    {
        abort_if($siswa->role !== UserRole::Siswa, 404);

        $siswa->load(['halaqah:id,nama_halaqah,kode_halaqah,ustadz_id', 'halaqah.ustadz:id,nama_lengkap']);

        $daftarPeriode   = $this->buildDaftarPeriode();
        $periodeTerpilih = $this->resolvePeriode($request->get('periode'), $daftarPeriode);
        $periodeData     = $this->periodeInfo($periodeTerpilih);
        $labelPeriode    = $periodeData['label'];
        $tanggalMulai    = $periodeData['mulai'];
        $tanggalSelesai  = $periodeData['selesai'];

        // ── Setoran hafalan siswa dalam periode ──────────────────────────
        $setoran = $siswa->setoranHafalan()
            ->whereBetween('tanggal_setor', [$tanggalMulai, $tanggalSelesai])
            ->orderByDesc('tanggal_setor')
            ->orderByDesc('id')
            ->get(['id', 'siswa_id', 'ustadz_id', 'surah', 'ayat_awal', 'ayat_akhir', 'nilai_hafalan', 'catatan', 'tanggal_setor']);

        // ── Murajaah siswa dalam periode (via relasi setoran) ────────────
        $murajaah = Murajaah::with('setoran:id,surah,ayat_awal,ayat_akhir')
            ->whereHas('setoran', fn ($q) => $q->where('siswa_id', $siswa->id))
            ->whereBetween('tanggal_murajaah', [$tanggalMulai, $tanggalSelesai])
            ->orderByDesc('tanggal_murajaah')
            ->orderByDesc('id')
            ->get(['id', 'setoran_id', 'ustadz_id', 'ayat_range', 'nilai_murajaah', 'catatan', 'tanggal_murajaah']);

        $aktivitas = $this->gabungkanAktivitas($setoran, $murajaah);
        $stat      = $this->hitungStat($setoran, $murajaah);

        return view('admin.laporan-tahfiz.show', compact(
            'siswa',
            'aktivitas',
            'stat',
            'daftarPeriode',
            'periodeTerpilih',
            'labelPeriode',
        ));
    }

    // ── Helper: periode semester ──────────────────────────────────────────

    /**
     * Pastikan kunci periode valid; jika tidak, gunakan semester aktif saat ini.
     *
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
     * Kunci periode aktif hari ini (format "YYYY-1" atau "YYYY-2").
     */
    private function currentPeriodeKey(): string
    {
        $now = Carbon::now();

        return $now->month >= 7
            ? $now->year . '-1'
            : ($now->year - 1) . '-2';
    }

    /**
     * Bangun daftar periode dari setoran paling awal hingga semester aktif.
     * Diurutkan dari terbaru ke terlama.
     *
     * @return array<int, array{key: string, label: string}>
     */
    private function buildDaftarPeriode(): array
    {
        $earliest = SetoranHafalan::min('tanggal_setor');

        if ($earliest === null) {
            $earliest = Carbon::now();
        } else {
            $earliest = Carbon::parse($earliest);
        }

        $current = Carbon::now();

        // Tentukan periode paling awal
        $periodeAwal = $earliest->month >= 7
            ? [$earliest->year, 1]
            : [$earliest->year - 1, 2];

        // Periode aktif saat ini
        $periodeAkhir = $current->month >= 7
            ? [$current->year, 1]
            : [$current->year - 1, 2];

        $daftar = [];
        $p      = $periodeAkhir;

        while (true) {
            $key   = $p[0] . '-' . $p[1];
            $label = $p[1] === 1
                ? 'TA ' . $p[0] . '/' . ($p[0] + 1) . ' – Semester Ganjil'
                : 'TA ' . ($p[0]) . '/' . ($p[0] + 1) . ' – Semester Genap';

            $daftar[] = compact('key', 'label');

            // Sudah sampai periode paling awal?
            if ($p[0] < $periodeAwal[0] || ($p[0] === $periodeAwal[0] && $p[1] <= $periodeAwal[1])) {
                break;
            }

            // Mundur satu semester
            $p = $p[1] === 1 ? [$p[0] - 1, 2] : [$p[0], 1];
        }

        return $daftar;
    }

    /**
     * Kembalikan info rentang tanggal & label untuk periode key tertentu.
     *
     * @return array{key: string, label: string, mulai: string, selesai: string}
     */
    private function periodeInfo(string $periodeKey): array
    {
        [$tahun, $semester] = array_map('intval', explode('-', $periodeKey, 2));

        if ($semester === 1) {
            // Semester Ganjil: Juli–Desember tahun $tahun
            return [
                'key'     => $periodeKey,
                'label'   => 'TA ' . $tahun . '/' . ($tahun + 1) . ' – Semester Ganjil',
                'mulai'   => $tahun . '-07-01',
                'selesai' => $tahun . '-12-31',
            ];
        }

        // Semester Genap: Januari–Juni tahun ($tahun + 1)
        return [
            'key'     => $periodeKey,
            'label'   => 'TA ' . $tahun . '/' . ($tahun + 1) . ' – Semester Genap',
            'mulai'   => ($tahun + 1) . '-01-01',
            'selesai' => ($tahun + 1) . '-06-30',
        ];
    }

    // ── Helper: tampilan ──────────────────────────────────────────────────

    private function gabungkanAktivitas(Collection $setoran, Collection $murajaah): Collection
    {
        $barisSetoran = $setoran->map(fn ($s) => [
            'id'         => $s->id,
            'kategori'   => 'Hafalan',
            'nama_surah' => $s->surah . ' (' . $s->ayat_awal . '–' . $s->ayat_akhir . ')',
            'tanggal'    => $s->tanggal_setor,
            'nilai'      => $s->nilai_hafalan,
            'indeks'     => NilaiIndeks::dariNilai($s->nilai_hafalan),
            'catatan'    => $s->catatan,
            'ayat_range' => null,
        ]);

        $barisMurajaah = $murajaah->map(fn ($m) => [
            'id'         => $m->id,
            'kategori'   => 'Murajaah',
            'nama_surah' => $m->setoran
                ? $m->setoran->surah . ' (' . $m->setoran->ayat_awal . '–' . $m->setoran->ayat_akhir . ')'
                : ($m->ayat_range ?? '–'),
            'tanggal'    => $m->tanggal_murajaah,
            'nilai'      => $m->nilai_murajaah,
            'indeks'     => NilaiIndeks::dariNilai($m->nilai_murajaah),
            'catatan'    => $m->catatan,
            'ayat_range' => $m->ayat_range,
        ]);

        return $barisSetoran->concat($barisMurajaah)->sortByDesc('tanggal')->values();
    }

    private function hitungStat(Collection $setoran, Collection $murajaah): array
    {
        $totalSetoran  = $setoran->count();
        $totalMurajaah = $murajaah->count();

        $semuaNilai = $setoran->pluck('nilai_hafalan')
            ->concat($murajaah->pluck('nilai_murajaah'))
            ->filter()
            ->map(fn ($v) => (int) $v);

        $rataRata = $semuaNilai->isNotEmpty() ? round($semuaNilai->average(), 1) : 0.0;
        $indeks   = NilaiIndeks::dariNilai($rataRata);

        return [
            'total_setoran'  => $totalSetoran,
            'total_murajaah' => $totalMurajaah,
            'rata_nilai'     => $rataRata,
            'indeks'         => $indeks,
        ];
    }
}
