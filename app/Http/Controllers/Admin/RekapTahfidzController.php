<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NilaiIndeks;
use App\Enums\TargetStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Halaqah;
use App\Models\SetoranHafalan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RekapTahfidzController extends Controller
{
    /**
     * Halaman Rekap Tahfidz – ringkasan siswa per periode semester.
     *
     * Query params:
     *   ?halaqah_id= – filter ke satu halaqah (opsional)
     *   ?periode=    – key periode, format "YYYY-S" (S=1 ganjil, S=2 genap)
     *
     * Kalender pendidikan Indonesia:
     *   Semester Ganjil  : Juli–Desember  (bulan 7–12)
     *   Semester Genap   : Januari–Juni   (bulan 1–6)
     */
    public function index(Request $request): View
    {
        $halaqahIdFilter = $request->integer('halaqah_id') ?: null;

        // ── Daftar halaqah untuk dropdown filter ────────────────────────
        $halaqahOptions = Halaqah::orderBy('kode_halaqah')
            ->get(['id', 'kode_halaqah', 'nama_halaqah']);

        // ── Bangun daftar periode semester ──────────────────────────────
        // Cari tanggal setoran paling awal
        $tanggalPertama = SetoranHafalan::min('tanggal_setor');
        $mulaiPeriode   = $tanggalPertama
            ? Carbon::parse($tanggalPertama)
            : Carbon::now();

        $daftarPeriode = $this->buildDaftarPeriode($mulaiPeriode, Carbon::now());

        // ── Tentukan periode aktif ───────────────────────────────────────
        $periodeKey = $request->input('periode');

        if (!$periodeKey || !isset($daftarPeriode[$periodeKey])) {
            // Default: periode semester sekarang
            $periodeKey = $this->currentPeriodeKey(Carbon::now());
            if (!isset($daftarPeriode[$periodeKey])) {
                // Jika tabel masih kosong, tetap pakai periode sekarang
                $daftarPeriode[$periodeKey] = $this->periodeInfo(Carbon::now());
            }
        }

        $periodeAktif   = $daftarPeriode[$periodeKey];
        $tanggalMulai   = $periodeAktif['mulai'];
        $tanggalSelesai = $periodeAktif['selesai'];
        $labelPeriode   = $periodeAktif['label'];

        // ── Data siswa (hanya siswa yang sudah masuk halaqah) ─────────────
        $siswaQuery = User::where('role', UserRole::Siswa)
            ->whereNotNull('halaqah_id')
            ->whereHas('halaqah')
            ->with([
                'halaqah:id,nama_halaqah,kode_halaqah',
                'targetHafalan' => fn ($q) => $q
                    ->where('status', TargetStatus::Aktif)
                    ->where('tanggal_mulai', '<=', $tanggalSelesai)
                    ->orderByDesc('tanggal_mulai')
                    ->limit(1)
                    ->select(['id', 'siswa_id', 'surah_awal', 'surah_akhir', 'tanggal_mulai', 'tanggal_akhir', 'status']),
                'setoranHafalan' => fn ($q) => $q
                    ->whereBetween('tanggal_setor', [$tanggalMulai, $tanggalSelesai])
                    ->orderByDesc('tanggal_setor')
                    ->orderByDesc('id')
                    ->select(['id', 'siswa_id', 'surah', 'ayat_awal', 'ayat_akhir', 'nilai_hafalan', 'tanggal_setor']),
            ])
            ->withAvg(['setoranHafalan' => fn ($q) => $q
                ->whereBetween('tanggal_setor', [$tanggalMulai, $tanggalSelesai])
            ], 'nilai_hafalan')
            ->when($halaqahIdFilter, fn ($q) => $q->where('halaqah_id', $halaqahIdFilter))
            ->orderBy('nama_lengkap');

        $siswaList = $siswaQuery->get()->map(function (User $siswa) {
            $setoranTerakhir = $siswa->setoranHafalan->first();
            $targetAktif     = $siswa->targetHafalan->first();
            $rataRata        = round((float) ($siswa->setoran_hafalan_avg_nilai_hafalan ?? 0), 1);
            $indeks          = NilaiIndeks::dariNilai($rataRata);

            $totalAyatDisetor = $siswa->setoranHafalan->sum(function (SetoranHafalan $setoran): int {
                return max(0, (int) $setoran->ayat_akhir - (int) $setoran->ayat_awal + 1);
            });

            $totalAyatTarget = $targetAktif
                ? $this->hitungTotalAyatTarget($targetAktif->surah_awal, $targetAktif->surah_akhir)
                : 0;

            $persenProgress = $totalAyatTarget > 0
                ? (int) min(100, round(($totalAyatDisetor / $totalAyatTarget) * 100))
                : 100;

            return [
                'id'           => $siswa->id,
                'nama_lengkap' => $siswa->nama_lengkap,
                'nip_nis'      => $siswa->nip_nis,
                'nama_halaqah' => $siswa->halaqah?->nama_halaqah ?? '–',
                'kode_halaqah' => $siswa->halaqah?->kode_halaqah ?? '–',
                'target_aktif' => $targetAktif ? [
                    'surah_awal'    => $targetAktif->surah_awal,
                    'surah_akhir'   => $targetAktif->surah_akhir,
                    'tanggal_mulai' => $targetAktif->tanggal_mulai?->format('d/m/Y'),
                    'tanggal_akhir' => $targetAktif->tanggal_akhir?->format('d/m/Y'),
                ] : null,
                'hafalan_terakhir' => $setoranTerakhir ? [
                    'surah'      => $setoranTerakhir->surah,
                    'ayat_awal'  => $setoranTerakhir->ayat_awal,
                    'ayat_akhir' => $setoranTerakhir->ayat_akhir,
                    'nilai'      => $setoranTerakhir->nilai_hafalan,
                    'indeks'     => NilaiIndeks::dariNilai($setoranTerakhir->nilai_hafalan)->value,
                    'tanggal'    => $setoranTerakhir->tanggal_setor?->format('d/m/Y'),
                ] : null,
                'rata_nilai'         => $rataRata,
                'indeks'             => $indeks->value,
                'persen_capaian'     => $rataRata,
                'total_ayat_disetor' => $totalAyatDisetor,
                'total_ayat_target'  => $totalAyatTarget,
                'persen_progress'    => $persenProgress,
            ];
        });

        // ── Statistik kartu atas ────────────────────────────────────────
        $totalSetoranPeriode = SetoranHafalan::whereBetween('tanggal_setor', [$tanggalMulai, $tanggalSelesai])
            ->whereHas('siswa', fn ($q) => $q->whereNotNull('halaqah_id')->whereHas('halaqah'))
            ->when($halaqahIdFilter, fn ($q) => $q->whereHas('siswa', fn ($s) => $s->where('halaqah_id', $halaqahIdFilter)))
            ->count();

        $avgNilai = $siswaList->isNotEmpty()
            ? round($siswaList->avg('rata_nilai'), 1)
            : 0.0;

        $statTotal = [
            'siswa'       => $siswaList->count(),
            'halaqah'     => $halaqahOptions->count(),
            'setoran'     => $totalSetoranPeriode,
            'rata_nilai'  => $avgNilai,
        ];

        return view('admin.rekap-tahfidz', [
            'halaqahOptions'  => $halaqahOptions,
            'halaqahIdFilter' => $halaqahIdFilter,
            'siswaList'       => $siswaList,
            'statTotal'       => $statTotal,
            'daftarPeriode'   => $daftarPeriode,
            'periodeKey'      => $periodeKey,
            'labelPeriode'    => $labelPeriode,
        ]);
    }

    // ── Helper: bangun daftar periode ────────────────────────────────────

    /**
     * Bangun map periode dari $mulai hingga $sekarang, terbaru dulu.
     *
     * @return array<string, array{label:string, mulai:string, selesai:string}>
     */
    private function buildDaftarPeriode(Carbon $mulai, Carbon $sekarang): array
    {
        $result = [];

        $cursor = clone $sekarang;

        // Mundur dari periode sekarang sampai periode $mulai
        while (true) {
            $key  = $this->currentPeriodeKey($cursor);
            $info = $this->periodeInfo($cursor);
            $result[$key] = $info;

            // Sudah melewati (atau sama dengan) periode paling awal?
            if ($cursor->year < $mulai->year
                || ($cursor->year === $mulai->year && $this->semesterBulan($cursor) <= $this->semesterBulan($mulai))
            ) {
                break;
            }

            // Mundur satu semester
            $cursor = $this->previousSemester($cursor);
        }

        return $result;
    }

    /**
     * Key unik periode: "YYYY-1" (ganjil) atau "YYYY-2" (genap).
     * YYYY = tahun awal TA (misal: ganjil 2026/2027 → "2026-1").
     */
    private function currentPeriodeKey(Carbon $date): string
    {
        if ($date->month >= 7) {
            return $date->year . '-1';   // ganjil: Juli–Des, TA YYYY/(YYYY+1)
        }

        return ($date->year - 1) . '-2'; // genap: Jan–Jun, TA (YYYY-1)/YYYY
    }

    /**
     * Nomor semester (1=ganjil, 2=genap) berdasarkan bulan.
     */
    private function semesterBulan(Carbon $date): int
    {
        return $date->month >= 7 ? 1 : 2;
    }

    /**
     * Pindah mundur satu semester (Ganjil → Genap tahun sebelumnya, atau Genap → Ganjil tahun sama).
     */
    private function previousSemester(Carbon $date): Carbon
    {
        if ($date->month >= 7) {
            // Ganjil → kembali ke Genap (Jan–Jun) tahun yang sama
            return Carbon::create($date->year, 1, 1);
        }

        // Genap → kembali ke Ganjil (Jul–Des) tahun sebelumnya
        return Carbon::create($date->year - 1, 7, 1);
    }

    /**
     * Buat array info periode dari satu tanggal.
     *
     * @return array{label:string, mulai:string, selesai:string}
     */
    private function periodeInfo(Carbon $date): array
    {
        if ($date->month >= 7) {
            $tahunAwal = $date->year;
            $ta        = $tahunAwal . '/' . ($tahunAwal + 1);
            return [
                'label'   => 'TA ' . $ta . ' – Semester Ganjil',
                'mulai'   => $tahunAwal . '-07-01',
                'selesai' => $tahunAwal . '-12-31',
            ];
        }

        $tahunAwal = $date->year - 1;
        $ta        = $tahunAwal . '/' . $date->year;
        return [
            'label'   => 'TA ' . $ta . ' – Semester Genap',
            'mulai'   => $date->year . '-01-01',
            'selesai' => $date->year . '-06-30',
        ];
    }

    /**
     * @return array<int, array{bulan:string, label:string, jumlah_setoran:int, rata_nilai:float}>
     */
    private function fillMissingMonths(Collection $rows): array
    {
        $indexed = $rows->keyBy('bulan');
        $result  = [];

        for ($i = 11; $i >= 0; $i--) {
            $key   = now()->subMonths($i)->format('Y-m');
            $label = now()->subMonths($i)->translatedFormat('M Y');
            $row   = $indexed->get($key);

            $result[] = [
                'bulan'          => $key,
                'label'          => $label,
                'jumlah_setoran' => $row ? (int) $row->jumlah_setoran : 0,
                'rata_nilai'     => $row ? (float) $row->rata_nilai   : 0.0,
            ];
        }

        return $result;
    }

    /**
     * Hitung total ayat dari rentang surah_awal sampai surah_akhir pada target aktif.
     */
    private function hitungTotalAyatTarget(?string $surahAwal, ?string $surahAkhir): int
    {
        if (empty($surahAwal) && empty($surahAkhir)) {
            return 0;
        }

        $surahAyat = $this->daftarAyatSurah();
        $idxAwal = $this->resolveSurahIndex($surahAwal ?? $surahAkhir ?? '', $surahAyat);
        $idxAkhir = $this->resolveSurahIndex($surahAkhir ?? $surahAwal ?? '', $surahAyat);

        if ($idxAwal === null || $idxAkhir === null) {
            return 0;
        }

        $start = min($idxAwal, $idxAkhir);
        $end = max($idxAwal, $idxAkhir);
        $total = 0;

        for ($i = $start; $i <= $end; $i++) {
            $total += $surahAyat[$i]['ayat'];
        }

        return $total;
    }

    /**
     * Cari indeks surah (0-113) berdasarkan nama atau nomor surah.
     *
     * @param  array<int, array{nama:string, alias:array<int, string>, ayat:int}>  $surahAyat
     */
    private function resolveSurahIndex(string $input, array $surahAyat): ?int
    {
        $trimmed = trim($input);
        if ($trimmed === '') {
            return null;
        }

        if (is_numeric($trimmed)) {
            $num = (int) $trimmed;
            if ($num >= 1 && $num <= 114) {
                return $num - 1;
            }
        }

        $normalize = static fn (string $s): string => (string) preg_replace('/[^a-z0-9]/', '', strtolower($s));
        $needle = $normalize($trimmed);

        foreach ($surahAyat as $index => $item) {
            if ($normalize($item['nama']) === $needle) {
                return $index;
            }
            foreach ($item['alias'] as $alias) {
                if ($normalize($alias) === $needle) {
                    return $index;
                }
            }
        }

        return null;
    }

    /**
     * Daftar 114 surah Al-Qur'an beserta jumlah ayatnya.
     *
     * @return array<int, array{nama:string, alias:array<int, string>, ayat:int}>
     */
    private function daftarAyatSurah(): array
    {
        return [
            ['nama' => 'Al-Fatihah', 'alias' => ['Al-Fatikhah', 'Fatihah'], 'ayat' => 7],
            ['nama' => 'Al-Baqarah', 'alias' => ['Baqarah'], 'ayat' => 286],
            ['nama' => 'Ali Imran', 'alias' => ["Ali 'Imran", 'Al-Imran'], 'ayat' => 200],
            ['nama' => 'An-Nisa', 'alias' => ["An-Nisa'"], 'ayat' => 176],
            ['nama' => 'Al-Maidah', 'alias' => ["Al-Ma'idah"], 'ayat' => 120],
            ['nama' => 'Al-Anam', 'alias' => ["Al-An'am"], 'ayat' => 165],
            ['nama' => 'Al-Araf', 'alias' => ["Al-A'raf"], 'ayat' => 206],
            ['nama' => 'Al-Anfal', 'alias' => [], 'ayat' => 75],
            ['nama' => 'At-Taubah', 'alias' => ['At-Tawbah'], 'ayat' => 129],
            ['nama' => 'Yunus', 'alias' => [], 'ayat' => 109],
            ['nama' => 'Hud', 'alias' => [], 'ayat' => 123],
            ['nama' => 'Yusuf', 'alias' => [], 'ayat' => 111],
            ['nama' => 'Ar-Rad', 'alias' => ["Ar-Ra'd"], 'ayat' => 43],
            ['nama' => 'Ibrahim', 'alias' => [], 'ayat' => 52],
            ['nama' => 'Al-Hijr', 'alias' => [], 'ayat' => 99],
            ['nama' => 'An-Nahl', 'alias' => [], 'ayat' => 128],
            ['nama' => 'Al-Isra', 'alias' => ["Al-Isra'"], 'ayat' => 111],
            ['nama' => 'Al-Kahfi', 'alias' => ['Al-Kahf'], 'ayat' => 110],
            ['nama' => 'Maryam', 'alias' => [], 'ayat' => 98],
            ['nama' => 'Taha', 'alias' => ['Thaha'], 'ayat' => 135],
            ['nama' => 'Al-Anbiya', 'alias' => ["Al-Anbiya'"], 'ayat' => 112],
            ['nama' => 'Al-Hajj', 'alias' => ['Al-Haj'], 'ayat' => 78],
            ['nama' => 'Al-Muminun', 'alias' => ["Al-Mu'minun"], 'ayat' => 118],
            ['nama' => 'An-Nur', 'alias' => [], 'ayat' => 64],
            ['nama' => 'Al-Furqan', 'alias' => [], 'ayat' => 77],
            ['nama' => 'Asy-Syuara', 'alias' => ["Asy-Syu'ara'"], 'ayat' => 227],
            ['nama' => 'An-Naml', 'alias' => [], 'ayat' => 93],
            ['nama' => 'Al-Qasas', 'alias' => ['Al-Qashash'], 'ayat' => 88],
            ['nama' => 'Al-Ankabut', 'alias' => ["Al-'Ankabut"], 'ayat' => 69],
            ['nama' => 'Ar-Rum', 'alias' => [], 'ayat' => 60],
            ['nama' => 'Luqman', 'alias' => [], 'ayat' => 34],
            ['nama' => 'As-Sajdah', 'alias' => [], 'ayat' => 30],
            ['nama' => 'Al-Ahzab', 'alias' => [], 'ayat' => 73],
            ['nama' => 'Saba', 'alias' => ["Saba'"], 'ayat' => 54],
            ['nama' => 'Fatir', 'alias' => ['Fathir'], 'ayat' => 45],
            ['nama' => 'Yasin', 'alias' => ['Ya Sin'], 'ayat' => 83],
            ['nama' => 'As-Saffat', 'alias' => ['Ash-Shaffat'], 'ayat' => 182],
            ['nama' => 'Sad', 'alias' => ['Shad'], 'ayat' => 88],
            ['nama' => 'Az-Zumar', 'alias' => [], 'ayat' => 75],
            ['nama' => 'Gafir', 'alias' => ['Ghafir', "Al-Mu'min"], 'ayat' => 85],
            ['nama' => 'Fussilat', 'alias' => ['Fushshilat'], 'ayat' => 54],
            ['nama' => 'Asy-Syura', 'alias' => [], 'ayat' => 53],
            ['nama' => 'Az-Zukhruf', 'alias' => [], 'ayat' => 89],
            ['nama' => 'Ad-Dukhan', 'alias' => [], 'ayat' => 59],
            ['nama' => 'Al-Jasiyah', 'alias' => ['Al-Jatsiyah'], 'ayat' => 37],
            ['nama' => 'Al-Ahqaf', 'alias' => [], 'ayat' => 35],
            ['nama' => 'Muhammad', 'alias' => [], 'ayat' => 38],
            ['nama' => 'Al-Fath', 'alias' => [], 'ayat' => 29],
            ['nama' => 'Al-Hujurat', 'alias' => [], 'ayat' => 18],
            ['nama' => 'Qaf', 'alias' => [], 'ayat' => 45],
            ['nama' => 'Az-Zariyat', 'alias' => ['Adz-Dzariyat'], 'ayat' => 60],
            ['nama' => 'At-Tur', 'alias' => ['Ath-Thur'], 'ayat' => 49],
            ['nama' => 'An-Najm', 'alias' => [], 'ayat' => 62],
            ['nama' => 'Al-Qamar', 'alias' => [], 'ayat' => 55],
            ['nama' => 'Ar-Rahman', 'alias' => [], 'ayat' => 78],
            ['nama' => 'Al-Waqiah', 'alias' => ["Al-Waqi'ah"], 'ayat' => 96],
            ['nama' => 'Al-Hadid', 'alias' => [], 'ayat' => 29],
            ['nama' => 'Al-Mujadilah', 'alias' => ['Al-Mujadalah'], 'ayat' => 22],
            ['nama' => 'Al-Hasyr', 'alias' => [], 'ayat' => 24],
            ['nama' => 'Al-Mumtahanah', 'alias' => [], 'ayat' => 13],
            ['nama' => 'As-Saff', 'alias' => ['Ash-Shaff'], 'ayat' => 14],
            ['nama' => 'Al-Jumuah', 'alias' => ["Al-Jumu'ah"], 'ayat' => 11],
            ['nama' => 'Al-Munafiqun', 'alias' => [], 'ayat' => 11],
            ['nama' => 'At-Tagabun', 'alias' => ['At-Taghabun'], 'ayat' => 18],
            ['nama' => 'At-Talaq', 'alias' => ['Ath-Thalaq'], 'ayat' => 12],
            ['nama' => 'At-Tahrim', 'alias' => [], 'ayat' => 12],
            ['nama' => 'Al-Mulk', 'alias' => [], 'ayat' => 30],
            ['nama' => 'Al-Qalam', 'alias' => [], 'ayat' => 52],
            ['nama' => 'Al-Haqqah', 'alias' => [], 'ayat' => 52],
            ['nama' => 'Al-Maarij', 'alias' => ["Al-Ma'arij"], 'ayat' => 44],
            ['nama' => 'Nuh', 'alias' => [], 'ayat' => 28],
            ['nama' => 'Al-Jinn', 'alias' => ['Al-Jin'], 'ayat' => 28],
            ['nama' => 'Al-Muzzammil', 'alias' => ['Al-Muzammil'], 'ayat' => 20],
            ['nama' => 'Al-Muddassir', 'alias' => ['Al-Muddatstsir'], 'ayat' => 56],
            ['nama' => 'Al-Qiyamah', 'alias' => [], 'ayat' => 40],
            ['nama' => 'Al-Insan', 'alias' => ['Ad-Dahr'], 'ayat' => 31],
            ['nama' => 'Al-Mursalat', 'alias' => [], 'ayat' => 50],
            ['nama' => 'An-Naba', 'alias' => ["An-Naba'"], 'ayat' => 40],
            ['nama' => 'An-Naziat', 'alias' => ["An-Nazi'at"], 'ayat' => 46],
            ['nama' => 'Abasa', 'alias' => ["'Abasa"], 'ayat' => 42],
            ['nama' => 'At-Takwir', 'alias' => [], 'ayat' => 29],
            ['nama' => 'Al-Infitar', 'alias' => ['Al-Infithar'], 'ayat' => 19],
            ['nama' => 'Al-Mutaffifin', 'alias' => ['Al-Muthaffifin'], 'ayat' => 36],
            ['nama' => 'Al-Insyiqaq', 'alias' => [], 'ayat' => 25],
            ['nama' => 'Al-Buruj', 'alias' => [], 'ayat' => 22],
            ['nama' => 'At-Tariq', 'alias' => ['Ath-Thariq'], 'ayat' => 17],
            ['nama' => 'Al-Ala', 'alias' => ["Al-A'la"], 'ayat' => 19],
            ['nama' => 'Al-Gasyiyah', 'alias' => ['Al-Ghasyiyah'], 'ayat' => 26],
            ['nama' => 'Al-Fajr', 'alias' => [], 'ayat' => 30],
            ['nama' => 'Al-Balad', 'alias' => [], 'ayat' => 20],
            ['nama' => 'Asy-Syams', 'alias' => [], 'ayat' => 15],
            ['nama' => 'Al-Lail', 'alias' => [], 'ayat' => 21],
            ['nama' => 'Ad-Duha', 'alias' => ['Adh-Dhuha', 'Ad-Dhuha'], 'ayat' => 11],
            ['nama' => 'Al-Insyirah', 'alias' => ['Asy-Syarh'], 'ayat' => 8],
            ['nama' => 'At-Tin', 'alias' => [], 'ayat' => 8],
            ['nama' => 'Al-Alaq', 'alias' => ["Al-'Alaq"], 'ayat' => 19],
            ['nama' => 'Al-Qadr', 'alias' => [], 'ayat' => 5],
            ['nama' => 'Al-Bayyinah', 'alias' => [], 'ayat' => 8],
            ['nama' => 'Az-Zalzalah', 'alias' => [], 'ayat' => 8],
            ['nama' => 'Al-Adiyat', 'alias' => ["Al-'Adiyat"], 'ayat' => 11],
            ['nama' => 'Al-Qariah', 'alias' => ["Al-Qari'ah"], 'ayat' => 11],
            ['nama' => 'At-Takasur', 'alias' => ['At-Takatsur'], 'ayat' => 8],
            ['nama' => 'Al-Asr', 'alias' => ["Al-'Asr"], 'ayat' => 3],
            ['nama' => 'Al-Humazah', 'alias' => [], 'ayat' => 9],
            ['nama' => 'Al-Fil', 'alias' => [], 'ayat' => 5],
            ['nama' => 'Quraisy', 'alias' => [], 'ayat' => 4],
            ['nama' => 'Al-Maun', 'alias' => ["Al-Ma'un"], 'ayat' => 7],
            ['nama' => 'Al-Kausar', 'alias' => ['Al-Kautsar'], 'ayat' => 3],
            ['nama' => 'Al-Kafirun', 'alias' => [], 'ayat' => 6],
            ['nama' => 'An-Nasr', 'alias' => ['An-Nashr'], 'ayat' => 3],
            ['nama' => 'Al-Lahab', 'alias' => ['Al-Masad'], 'ayat' => 5],
            ['nama' => 'Al-Ikhlas', 'alias' => [], 'ayat' => 4],
            ['nama' => 'Al-Falaq', 'alias' => [], 'ayat' => 5],
            ['nama' => 'An-Nas', 'alias' => [], 'ayat' => 6],
        ];
    }
}
