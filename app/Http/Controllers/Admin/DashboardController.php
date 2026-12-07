<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TargetStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Halaqah;
use App\Models\Periode;
use App\Models\SetoranHafalan;
use App\Models\TargetHafalan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        // Filter periode
        $periodeAktif = Periode::aktif();
        $periodeId = $request->has('periode_id')
            ? ($request->integer('periode_id') ?: null)
            : $periodeAktif?->id;

        // Ambil semua periode untuk dropdown filter
        $periodeList = Periode::orderByDesc('tahun_ajaran')
            ->orderByDesc('semester')
            ->get();

        $periodeSelected = $periodeId
            ? $periodeList->firstWhere('id', $periodeId)
            : null;

        $filterSiswaPeriode = function ($query) use ($periodeSelected): void {
            if ($periodeSelected && ! $periodeSelected->is_active) {
                $pid = $periodeSelected->id;
                $query->where(function ($q) use ($pid): void {
                    $q->whereHas('setoranHafalan', fn ($s) => $s->where('periode_id', $pid))
                        ->orWhereHas('setoranHafalan.murajaah', fn ($m) => $m->where('murajaah.periode_id', $pid))
                        ->orWhereHas('targetHafalan', fn ($t) => $t->where('periode_id', $pid));
                });
            }
        };

        // Kartu ringkasan
        $totalSiswaDalamHalaqah = User::where('role', UserRole::Siswa)
            ->whereNotNull('halaqah_id')
            ->tap($filterSiswaPeriode)
            ->count();

        // Rekap jumlah setoran dan setoran berkualitas Lancar (filtered by periode)
        $halaqahList = Halaqah::with(['ustadz:id,nama_lengkap'])
            ->when($periodeSelected && ! $periodeSelected->is_active, function ($query) use ($filterSiswaPeriode): void {
                $query->whereHas('siswa', $filterSiswaPeriode);
            })
            ->withCount([
                'siswa' => $filterSiswaPeriode,
                'setoranHafalan as total_setoran_count' => function ($query) use ($periodeId): void {
                    if ($periodeId) {
                        $query->where('periode_id', $periodeId);
                    }
                },
                'setoranHafalan as setoran_lancar_count' => function ($query) use ($periodeId): void {
                    $query->where('nilai_hafalan', '>=', 80);
                    if ($periodeId) {
                        $query->where('periode_id', $periodeId);
                    }
                },
            ])
            ->orderBy('kode_halaqah')
            ->get([
                'id',
                'kode_halaqah',
                'nama_halaqah',
                'ustadz_id',
                'target_juz',
            ]);

        if ($periodeSelected && ! $periodeSelected->is_active) {
            $totalUstadz = $halaqahList->pluck('ustadz_id')->filter()->unique()->count();
            $totalHalaqah = $halaqahList->count();
        } else {
            $totalUstadz = User::where('role', UserRole::Ustadz)->count();
            $totalHalaqah = Halaqah::count();
        }

        // Ringkasan per halaqah – progress berbasis total ayat disetor vs target
        $ringkasanHalaqah = $halaqahList->map(function (Halaqah $h) use ($periodeId, $filterSiswaPeriode) {
            // Muat siswa + seluruh setoran + target aktif untuk halaqah ini
            $siswaList = User::where('role', UserRole::Siswa)
                ->where('halaqah_id', $h->id)
                ->tap($filterSiswaPeriode)
                ->with([
                    'setoranHafalan' => fn ($q) => $q
                        ->when($periodeId, fn ($query) => $query->where('periode_id', $periodeId))
                        ->select(['id', 'siswa_id', 'ayat_awal', 'ayat_akhir', 'periode_id']),
                    'targetHafalan' => fn ($q) => $q
                        ->where('status', TargetStatus::Aktif)
                        ->when($periodeId, fn ($query) => $query->where('periode_id', $periodeId))
                        ->orderByDesc('tanggal_mulai')
                        ->limit(1)
                        ->select(['id', 'siswa_id', 'surah_awal', 'surah_akhir', 'status', 'periode_id']),
                ])
                ->get(['id', 'nama_lengkap']);

            $progressList = $siswaList->map(function (User $siswa): int {
                $targetAktif = $siswa->targetHafalan->first();

                $totalAyatTarget = $targetAktif
                    ? $this->hitungTotalAyatTarget($targetAktif->surah_awal, $targetAktif->surah_akhir)
                    : 0;

                // BUG FIX: tanpa target atau tanpa setoran → 0%, bukan 100%
                if ($totalAyatTarget <= 0) {
                    return 0;
                }

                $totalAyatDisetor = $siswa->setoranHafalan->sum(
                    fn (SetoranHafalan $s): int => max(0, (int) $s->ayat_akhir - (int) $s->ayat_awal + 1)
                );

                if ($totalAyatDisetor <= 0) {
                    return 0;
                }

                return (int) min(100, round(($totalAyatDisetor / $totalAyatTarget) * 100));
            });

            $capaian = $progressList->isNotEmpty()
                ? (int) round($progressList->average())
                : 0;

            return [
                'nama_halaqah' => $h->nama_halaqah,
                'kode_halaqah' => $h->kode_halaqah,
                'ustadz'       => $h->ustadz?->nama_lengkap ?? '—',
                'target_juz'   => $h->target_juz,
                'capaian'      => $capaian,
                'jumlah_siswa' => $h->siswa_count,
                'status'       => $h->siswa_count > 0 ? 'Aktif' : 'Kosong',
            ];
        });

        $rataCapaianKeseluruhan = $ringkasanHalaqah->isNotEmpty()
            ? (int) round($ringkasanHalaqah->average('capaian'))
            : 0;

        // ── Grafik konsistensi mingguan per siswa per halaqah ──────────
        // Untuk setiap halaqah: hitung jumlah hari unik setoran tiap siswa
        // pada minggu berjalan (Senin–Minggu). Maks 7.
        $mulaiMinggu = Carbon::now()->startOfWeek();
        $akhirMinggu = Carbon::now()->endOfWeek();

        $grafikMingguan = $halaqahList->map(function (Halaqah $h) use ($mulaiMinggu, $akhirMinggu, $periodeId, $filterSiswaPeriode) {
            // Siswa di halaqah ini, urut nama
            $siswaList = User::where('role', UserRole::Siswa)
                ->where('halaqah_id', $h->id)
                ->tap($filterSiswaPeriode)
                ->orderBy('nama_lengkap')
                ->get(['id', 'nama_lengkap']);

            if ($siswaList->isEmpty()) {
                return [
                    'id' => $h->id,
                    'nama_halaqah' => $h->nama_halaqah,
                    'labels' => [],
                    'data' => [],
                ];
            }

            $siswaIds = $siswaList->pluck('id');

            // Ambil semua setoran minggu ini untuk siswa di halaqah ini,
            // lalu kelompokkan per siswa → hitung tanggal unik
            $setoranMingguIni = SetoranHafalan::whereIn('siswa_id', $siswaIds)
                ->whereBetween('tanggal_setor', [$mulaiMinggu, $akhirMinggu])
                ->when($periodeId, fn ($query) => $query->where('periode_id', $periodeId))
                ->get(['siswa_id', 'tanggal_setor'])
                ->groupBy('siswa_id');

            $labels = [];
            $data = [];

            foreach ($siswaList as $siswa) {
                $labels[] = $siswa->nama_lengkap;
                $setoranSiswa = $setoranMingguIni->get($siswa->id, collect());
                // Hitung hari unik (Y-m-d) agar setor 2× sehari = 1 poin
                $hariUnik = $setoranSiswa
                    ->pluck('tanggal_setor')
                    ->map(fn ($d) => $d instanceof Carbon ? $d->format('Y-m-d') : substr($d, 0, 10))
                    ->unique()
                    ->count();
                $data[] = min($hariUnik, 7);
            }

            return [
                'id' => $h->id,
                'nama_halaqah' => $h->nama_halaqah,
                'labels' => $labels,
                'data' => $data,
            ];
        })->values();

        return view('admin.dashboard', [
            'user' => $request->user(),
            'totalSiswaDalamHalaqah' => $totalSiswaDalamHalaqah,
            'totalUstadz' => $totalUstadz,
            'totalHalaqah' => $totalHalaqah,
            'rataCapaianKeseluruhan' => $rataCapaianKeseluruhan,
            'ringkasanHalaqah' => $ringkasanHalaqah,
            'periodeLabel' => $periodeSelected?->label ?? now()->translatedFormat('F Y'),
            'grafikMingguan' => $grafikMingguan,
            'labelMinggu' => $mulaiMinggu->translatedFormat('d M').' – '.$akhirMinggu->translatedFormat('d M Y'),
            'periodeList' => $periodeList,
            'periodeSelected' => $periodeSelected,
        ]);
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
