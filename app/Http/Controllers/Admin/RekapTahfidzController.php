<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NilaiIndeks;
use App\Enums\TargetStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Halaqah;
use App\Models\Periode;
use App\Models\SetoranHafalan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RekapTahfidzController extends Controller
{
    /**
     * Halaman Rekap Tahfidz – ringkasan siswa per periode.
     *
     * Query params:
     *   ?halaqah_id=  – filter ke satu halaqah (opsional)
     *   ?periode_id=  – id periode dari tabel periodes (opsional, default = aktif)
     */
    public function index(Request $request): View
    {
        $halaqahIdFilter = $request->integer('halaqah_id') ?: null;

        // ── Daftar halaqah untuk dropdown filter ────────────────────────
        $halaqahOptions = Halaqah::orderBy('kode_halaqah')
            ->get(['id', 'kode_halaqah', 'nama_halaqah']);

        // ── Semua periode dari DB (terbaru dulu) beserta jumlah transaksi ─
        $semuaPeriode = Periode::withCount(['setoranHafalan', 'murajaah', 'targetHafalan'])
            ->orderByDesc('id')
            ->get();

        // ── Tentukan periode yang difilter ───────────────────────────────
        $periodeIdFilter = $request->integer('periode_id') ?: null;
        $periodeAktif    = Periode::aktif();

        /** @var Periode|null $periodeFilter */
        $periodeFilter = $periodeIdFilter
            ? $semuaPeriode->firstWhere('id', $periodeIdFilter)
            : ($request->has('periode_id') ? null : $periodeAktif);

        // ── Bangun query siswa ───────────────────────────────────────────
        $siswaQuery = User::where('role', UserRole::Siswa)
            ->whereNotNull('halaqah_id')
            ->whereHas('halaqah')
            ->when($periodeFilter && ! $periodeFilter->is_active, function ($query) use ($periodeFilter): void {
                $pid = $periodeFilter->id;
                $query->where(function ($q) use ($pid): void {
                    $q->whereHas('setoranHafalan', fn ($s) => $s->where('periode_id', $pid))
                        ->orWhereHas('setoranHafalan.murajaah', fn ($m) => $m->where('murajaah.periode_id', $pid))
                        ->orWhereHas('targetHafalan', fn ($t) => $t->where('periode_id', $pid));
                });
            })
            ->with([
                'halaqah:id,nama_halaqah,kode_halaqah',
                'targetHafalan' => fn ($q) => $q
                    ->where('status', TargetStatus::Aktif)
                    ->when($periodeFilter, fn ($query) => $query->where('periode_id', $periodeFilter->id))
                    ->orderByDesc('tanggal_mulai')
                    ->limit(1)
                    ->select(['id', 'siswa_id', 'surah_awal', 'surah_akhir', 'tanggal_mulai', 'tanggal_akhir', 'status']),
            ])
            ->when($halaqahIdFilter, fn ($q) => $q->where('halaqah_id', $halaqahIdFilter))
            ->orderBy('nama_lengkap');

        $siswaList = $siswaQuery->get();

        // ── Ambil setoran sesuai filter periode ──────────────────────────
        // Jika ada periode filter: pakai periode_id. Jika tidak: semua data.
        $setoranQuery = SetoranHafalan::query()
            ->when($periodeFilter, fn ($q) => $q->where('periode_id', $periodeFilter->id))
            ->when($halaqahIdFilter, fn ($q) => $q->whereHas(
                'siswa', fn ($s) => $s->where('halaqah_id', $halaqahIdFilter)
            ));

        $semuaSetoran = $setoranQuery
            ->get(['id', 'siswa_id', 'surah', 'ayat_awal', 'ayat_akhir', 'nilai_hafalan', 'tanggal_setor'])
            ->groupBy('siswa_id');

        // ── Peta rata-rata nilai per siswa ───────────────────────────────
        $rataMap = $semuaSetoran->map(
            fn ($col) => round($col->avg('nilai_hafalan'), 1)
        );

        // ── Map data rekap per siswa ─────────────────────────────────────
        $siswaRekap = $siswaList->map(function (User $siswa) use ($semuaSetoran, $rataMap) {
            $setoranSiswa    = $semuaSetoran->get($siswa->id, collect());
            $setoranTerakhir = $setoranSiswa->sortByDesc('tanggal_setor')->first();
            $targetAktif     = $siswa->targetHafalan->first();
            $rataRata        = (float) ($rataMap->get($siswa->id) ?? 0.0);
            $indeks          = NilaiIndeks::dariNilai($rataRata);

            $totalAyatDisetor = $setoranSiswa->sum(
                fn (SetoranHafalan $s): int => max(0, (int) $s->ayat_akhir - (int) $s->ayat_awal + 1)
            );

            $totalAyatTarget = $targetAktif
                ? $this->hitungTotalAyatTarget($targetAktif->surah_awal, $targetAktif->surah_akhir)
                : 0;

            // BUG FIX: jika tidak ada target atau belum ada setoran → 0%, bukan 100%
            $persenProgress = ($totalAyatTarget > 0 && $totalAyatDisetor > 0)
                ? (int) min(100, round(($totalAyatDisetor / $totalAyatTarget) * 100))
                : 0;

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
        $totalSetoranPeriode = $semuaSetoran->flatten(1)->count();

        $avgNilai = $siswaRekap->isNotEmpty()
            ? round($siswaRekap->avg('rata_nilai'), 1)
            : 0.0;

        $jumlahHalaqahStat = ($periodeFilter && ! $periodeFilter->is_active)
            ? $siswaList->pluck('halaqah_id')->filter()->unique()->count()
            : ($siswaList->isEmpty() ? 0 : $halaqahOptions->count());

        $statTotal = [
            'siswa'      => $siswaRekap->count(),
            'halaqah'    => $jumlahHalaqahStat,
            'setoran'    => $totalSetoranPeriode,
            'rata_nilai' => $avgNilai,
        ];

        return view('admin.rekap-tahfidz', [
            'halaqahOptions'  => $halaqahOptions,
            'halaqahIdFilter' => $halaqahIdFilter,
            'siswaList'       => $siswaRekap,
            'statTotal'       => $statTotal,
            // Variabel periode baru berbasis DB
            'semuaPeriode'    => $semuaPeriode,
            'periodeFilter'   => $periodeFilter,
            'periodeAktif'    => $periodeAktif,
            'labelPeriode'    => $periodeFilter?->label ?? 'Semua Periode',
            // Variabel lama dikirim agar view lama tidak error (deprecated)
            'daftarPeriode'   => [],
            'periodeKey'      => null,
        ]);
    }

    // ── Helper: hitung total ayat ─────────────────────────────────────────

    private function hitungTotalAyatTarget(?string $surahAwal, ?string $surahAkhir): int
    {
        if (empty($surahAwal) && empty($surahAkhir)) {
            return 0;
        }

        $surahAyat = $this->daftarAyatSurah();
        $idxAwal   = $this->resolveSurahIndex($surahAwal ?? $surahAkhir ?? '', $surahAyat);
        $idxAkhir  = $this->resolveSurahIndex($surahAkhir ?? $surahAwal ?? '', $surahAyat);

        if ($idxAwal === null || $idxAkhir === null) {
            return 0;
        }

        $start = min($idxAwal, $idxAkhir);
        $end   = max($idxAwal, $idxAkhir);
        $total = 0;

        for ($i = $start; $i <= $end; $i++) {
            $total += $surahAyat[$i]['ayat'];
        }

        return $total;
    }

    /**
     * @param  array<int, array{nama:string, alias:array<int,string>, ayat:int}>  $surahAyat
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
        $needle    = $normalize($trimmed);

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
     * @return array<int, array{nama:string, alias:array<int,string>, ayat:int}>
     */
    private function daftarAyatSurah(): array
    {
        return [
            ['nama' => 'Al-Fatihah',   'alias' => ['Al-Fatikhah', 'Fatihah'],          'ayat' => 7],
            ['nama' => 'Al-Baqarah',   'alias' => ['Baqarah'],                          'ayat' => 286],
            ['nama' => 'Ali Imran',    'alias' => ["Ali 'Imran", 'Al-Imran'],           'ayat' => 200],
            ['nama' => 'An-Nisa',      'alias' => ["An-Nisa'"],                         'ayat' => 176],
            ['nama' => 'Al-Maidah',    'alias' => ["Al-Ma'idah"],                       'ayat' => 120],
            ['nama' => 'Al-Anam',      'alias' => ["Al-An'am"],                         'ayat' => 165],
            ['nama' => 'Al-Araf',      'alias' => ["Al-A'raf"],                         'ayat' => 206],
            ['nama' => 'Al-Anfal',     'alias' => [],                                   'ayat' => 75],
            ['nama' => 'At-Taubah',    'alias' => ['At-Tawbah'],                        'ayat' => 129],
            ['nama' => 'Yunus',        'alias' => [],                                   'ayat' => 109],
            ['nama' => 'Hud',          'alias' => [],                                   'ayat' => 123],
            ['nama' => 'Yusuf',        'alias' => [],                                   'ayat' => 111],
            ['nama' => 'Ar-Rad',       'alias' => ["Ar-Ra'd"],                          'ayat' => 43],
            ['nama' => 'Ibrahim',      'alias' => [],                                   'ayat' => 52],
            ['nama' => 'Al-Hijr',      'alias' => [],                                   'ayat' => 99],
            ['nama' => 'An-Nahl',      'alias' => [],                                   'ayat' => 128],
            ['nama' => 'Al-Isra',      'alias' => ["Al-Isra'"],                         'ayat' => 111],
            ['nama' => 'Al-Kahfi',     'alias' => ['Al-Kahf'],                          'ayat' => 110],
            ['nama' => 'Maryam',       'alias' => [],                                   'ayat' => 98],
            ['nama' => 'Taha',         'alias' => ['Thaha'],                            'ayat' => 135],
            ['nama' => 'Al-Anbiya',    'alias' => ["Al-Anbiya'"],                       'ayat' => 112],
            ['nama' => 'Al-Hajj',      'alias' => ['Al-Haj'],                           'ayat' => 78],
            ['nama' => 'Al-Muminun',   'alias' => ["Al-Mu'minun"],                      'ayat' => 118],
            ['nama' => 'An-Nur',       'alias' => [],                                   'ayat' => 64],
            ['nama' => 'Al-Furqan',    'alias' => [],                                   'ayat' => 77],
            ['nama' => 'Asy-Syuara',   'alias' => ["Asy-Syu'ara'"],                     'ayat' => 227],
            ['nama' => 'An-Naml',      'alias' => [],                                   'ayat' => 93],
            ['nama' => 'Al-Qasas',     'alias' => ['Al-Qashash'],                       'ayat' => 88],
            ['nama' => 'Al-Ankabut',   'alias' => ["Al-'Ankabut"],                      'ayat' => 69],
            ['nama' => 'Ar-Rum',       'alias' => [],                                   'ayat' => 60],
            ['nama' => 'Luqman',       'alias' => [],                                   'ayat' => 34],
            ['nama' => 'As-Sajdah',    'alias' => [],                                   'ayat' => 30],
            ['nama' => 'Al-Ahzab',     'alias' => [],                                   'ayat' => 73],
            ['nama' => 'Saba',         'alias' => ["Saba'"],                            'ayat' => 54],
            ['nama' => 'Fatir',        'alias' => ['Fathir'],                           'ayat' => 45],
            ['nama' => 'Yasin',        'alias' => ['Ya Sin'],                           'ayat' => 83],
            ['nama' => 'As-Saffat',    'alias' => ['Ash-Shaffat'],                      'ayat' => 182],
            ['nama' => 'Sad',          'alias' => ['Shad'],                             'ayat' => 88],
            ['nama' => 'Az-Zumar',     'alias' => [],                                   'ayat' => 75],
            ['nama' => 'Gafir',        'alias' => ['Ghafir', "Al-Mu'min"],              'ayat' => 85],
            ['nama' => 'Fussilat',     'alias' => ['Fushshilat'],                       'ayat' => 54],
            ['nama' => 'Asy-Syura',    'alias' => [],                                   'ayat' => 53],
            ['nama' => 'Az-Zukhruf',   'alias' => [],                                   'ayat' => 89],
            ['nama' => 'Ad-Dukhan',    'alias' => [],                                   'ayat' => 59],
            ['nama' => 'Al-Jasiyah',   'alias' => ['Al-Jatsiyah'],                      'ayat' => 37],
            ['nama' => 'Al-Ahqaf',     'alias' => [],                                   'ayat' => 35],
            ['nama' => 'Muhammad',     'alias' => [],                                   'ayat' => 38],
            ['nama' => 'Al-Fath',      'alias' => [],                                   'ayat' => 29],
            ['nama' => 'Al-Hujurat',   'alias' => [],                                   'ayat' => 18],
            ['nama' => 'Qaf',          'alias' => [],                                   'ayat' => 45],
            ['nama' => 'Az-Zariyat',   'alias' => ['Adz-Dzariyat'],                     'ayat' => 60],
            ['nama' => 'At-Tur',       'alias' => ['Ath-Thur'],                         'ayat' => 49],
            ['nama' => 'An-Najm',      'alias' => [],                                   'ayat' => 62],
            ['nama' => 'Al-Qamar',     'alias' => [],                                   'ayat' => 55],
            ['nama' => 'Ar-Rahman',    'alias' => [],                                   'ayat' => 78],
            ['nama' => 'Al-Waqiah',    'alias' => ["Al-Waqi'ah"],                       'ayat' => 96],
            ['nama' => 'Al-Hadid',     'alias' => [],                                   'ayat' => 29],
            ['nama' => 'Al-Mujadilah', 'alias' => ['Al-Mujadalah'],                     'ayat' => 22],
            ['nama' => 'Al-Hasyr',     'alias' => [],                                   'ayat' => 24],
            ['nama' => 'Al-Mumtahanah','alias' => [],                                   'ayat' => 13],
            ['nama' => 'As-Saff',      'alias' => ['Ash-Shaff'],                        'ayat' => 14],
            ['nama' => 'Al-Jumuah',    'alias' => ["Al-Jumu'ah"],                       'ayat' => 11],
            ['nama' => 'Al-Munafiqun', 'alias' => [],                                   'ayat' => 11],
            ['nama' => 'At-Tagabun',   'alias' => ['At-Taghabun'],                      'ayat' => 18],
            ['nama' => 'At-Talaq',     'alias' => ['Ath-Thalaq'],                       'ayat' => 12],
            ['nama' => 'At-Tahrim',    'alias' => [],                                   'ayat' => 12],
            ['nama' => 'Al-Mulk',      'alias' => [],                                   'ayat' => 30],
            ['nama' => 'Al-Qalam',     'alias' => [],                                   'ayat' => 52],
            ['nama' => 'Al-Haqqah',    'alias' => [],                                   'ayat' => 52],
            ['nama' => 'Al-Maarij',    'alias' => ["Al-Ma'arij"],                       'ayat' => 44],
            ['nama' => 'Nuh',          'alias' => [],                                   'ayat' => 28],
            ['nama' => 'Al-Jinn',      'alias' => ['Al-Jin'],                           'ayat' => 28],
            ['nama' => 'Al-Muzzammil', 'alias' => ['Al-Muzammil'],                      'ayat' => 20],
            ['nama' => 'Al-Muddassir', 'alias' => ['Al-Muddatstsir'],                   'ayat' => 56],
            ['nama' => 'Al-Qiyamah',   'alias' => [],                                   'ayat' => 40],
            ['nama' => 'Al-Insan',     'alias' => ['Ad-Dahr'],                          'ayat' => 31],
            ['nama' => 'Al-Mursalat',  'alias' => [],                                   'ayat' => 50],
            ['nama' => 'An-Naba',      'alias' => ["An-Naba'"],                         'ayat' => 40],
            ['nama' => 'An-Naziat',    'alias' => ["An-Nazi'at"],                       'ayat' => 46],
            ['nama' => 'Abasa',        'alias' => ["'Abasa"],                           'ayat' => 42],
            ['nama' => 'At-Takwir',    'alias' => [],                                   'ayat' => 29],
            ['nama' => 'Al-Infitar',   'alias' => ['Al-Infithar'],                      'ayat' => 19],
            ['nama' => 'Al-Mutaffifin','alias' => ['Al-Muthaffifin'],                   'ayat' => 36],
            ['nama' => 'Al-Insyiqaq',  'alias' => [],                                   'ayat' => 25],
            ['nama' => 'Al-Buruj',     'alias' => [],                                   'ayat' => 22],
            ['nama' => 'At-Tariq',     'alias' => ['Ath-Thariq'],                       'ayat' => 17],
            ['nama' => 'Al-Ala',       'alias' => ["Al-A'la"],                          'ayat' => 19],
            ['nama' => 'Al-Gasyiyah',  'alias' => ['Al-Ghasyiyah'],                     'ayat' => 26],
            ['nama' => 'Al-Fajr',      'alias' => [],                                   'ayat' => 30],
            ['nama' => 'Al-Balad',     'alias' => [],                                   'ayat' => 20],
            ['nama' => 'Asy-Syams',    'alias' => [],                                   'ayat' => 15],
            ['nama' => 'Al-Lail',      'alias' => [],                                   'ayat' => 21],
            ['nama' => 'Ad-Duha',      'alias' => ['Adh-Dhuha', 'Ad-Dhuha'],            'ayat' => 11],
            ['nama' => 'Al-Insyirah',  'alias' => ['Asy-Syarh'],                        'ayat' => 8],
            ['nama' => 'At-Tin',       'alias' => [],                                   'ayat' => 8],
            ['nama' => 'Al-Alaq',      'alias' => ["Al-'Alaq"],                         'ayat' => 19],
            ['nama' => 'Al-Qadr',      'alias' => [],                                   'ayat' => 5],
            ['nama' => 'Al-Bayyinah',  'alias' => [],                                   'ayat' => 8],
            ['nama' => 'Az-Zalzalah',  'alias' => [],                                   'ayat' => 8],
            ['nama' => 'Al-Adiyat',    'alias' => ["Al-'Adiyat"],                       'ayat' => 11],
            ['nama' => 'Al-Qariah',    'alias' => ["Al-Qari'ah"],                       'ayat' => 11],
            ['nama' => 'At-Takasur',   'alias' => ['At-Takatsur'],                      'ayat' => 8],
            ['nama' => 'Al-Asr',       'alias' => ["Al-'Asr"],                          'ayat' => 3],
            ['nama' => 'Al-Humazah',   'alias' => [],                                   'ayat' => 9],
            ['nama' => 'Al-Fil',       'alias' => [],                                   'ayat' => 5],
            ['nama' => 'Quraisy',      'alias' => [],                                   'ayat' => 4],
            ['nama' => 'Al-Maun',      'alias' => ["Al-Ma'un"],                         'ayat' => 7],
            ['nama' => 'Al-Kausar',    'alias' => ['Al-Kautsar'],                       'ayat' => 3],
            ['nama' => 'Al-Kafirun',   'alias' => [],                                   'ayat' => 6],
            ['nama' => 'An-Nasr',      'alias' => ['An-Nashr'],                         'ayat' => 3],
            ['nama' => 'Al-Lahab',     'alias' => ['Al-Masad'],                         'ayat' => 5],
            ['nama' => 'Al-Ikhlas',    'alias' => [],                                   'ayat' => 4],
            ['nama' => 'Al-Falaq',     'alias' => [],                                   'ayat' => 5],
            ['nama' => 'An-Nas',       'alias' => [],                                   'ayat' => 6],
        ];
    }
}
