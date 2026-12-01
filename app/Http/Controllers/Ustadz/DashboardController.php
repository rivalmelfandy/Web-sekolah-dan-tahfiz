<?php

namespace App\Http\Controllers\Ustadz;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Halaqah;
use App\Models\Murajaah;
use App\Models\SetoranHafalan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Halaman Rekapitulasi Tahfiz Halaqah Binaan Ustadz (Dashboard).
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // ── Halaqah yang diampu ustadz ini ──────────────────────────────
        $halaqahIds = Halaqah::where('ustadz_id', $user->id)->pluck('id');
        $halaqah = Halaqah::where('ustadz_id', $user->id)->first();

        // ── Daftar santri binaan (hanya siswa dengan halaqah_id sah) ────
        $santriList = User::where('role', UserRole::Siswa)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $halaqahIds)
            ->orderBy('nama_lengkap')
            ->get();

        $santriIds = $santriList->pluck('id');

        // ── 4 Indikator KPI ─────────────────────────────────────────────
        $totalSantri = $santriList->count();
        $totalSetoran = SetoranHafalan::whereIn('siswa_id', $santriIds)->count();

        // Murajaah via setoran_hafalan (tidak ada siswa_id langsung di murajaah).
        $totalMurajaah = Murajaah::whereHas(
            'setoran',
            fn ($q) => $q->whereIn('siswa_id', $santriIds)
        )->count();

        // "Setoran baik" = nilai_hafalan >= 80 (predikat AB ke atas).
        $setoranBaik = SetoranHafalan::whereIn('siswa_id', $santriIds)
            ->where('nilai_hafalan', '>=', 80)
            ->count();

        $persentaseKelancaran = $totalSetoran > 0
            ? round(($setoranBaik / $totalSetoran) * 100, 1)
            : 0;

        // ── Data rekapitulasi per santri ────────────────────────────────
        $setoranMap = SetoranHafalan::whereIn('siswa_id', $santriIds)
            ->orderByDesc('tanggal_setor')
            ->orderByDesc('id')
            ->get()
            ->groupBy('siswa_id');

        // Murajaah per siswa via JOIN ke setoran_hafalan
        $murajaahRaw = Murajaah::with('setoran:id,siswa_id')
            ->whereHas('setoran', fn ($q) => $q->whereIn('siswa_id', $santriIds))
            ->orderByDesc('tanggal_murajaah')
            ->orderByDesc('id')
            ->get();

        // Kelompokkan murajaah berdasarkan siswa_id dari setoran terkait
        $murajaahMap = $murajaahRaw->groupBy(
            fn ($m) => $m->setoran?->siswa_id
        );

        $rekapSantri = $santriList->map(function ($santri) use ($setoranMap, $murajaahMap) {
            $setoranSiswa = $setoranMap->get($santri->id, collect());
            $murajaahSiswa = $murajaahMap->get($santri->id, collect());

            $totalSetor = $setoranSiswa->count();
            $baikCount = $setoranSiswa->where('nilai_hafalan', '>=', 80)->count();

            $capaian = $totalSetor > 0
                ? round(($baikCount / $totalSetor) * 100)
                : 0;

            $terakhirSetor = $setoranSiswa->first();

            return (object) [
                'id' => $santri->id,
                'nip_nis' => $santri->nip_nis,
                'nama_lengkap' => $santri->nama_lengkap,
                'capaian' => $capaian,
                'total_setoran' => $totalSetor,
                'total_murajaah' => $murajaahSiswa->count(),
                'tanggal_terakhir' => $terakhirSetor?->tanggal_setor?->translatedFormat('d M Y') ?? '–',
                'surah_terakhir' => $terakhirSetor
                    ? "{$terakhirSetor->surah} (Ayat {$terakhirSetor->ayat_awal}–{$terakhirSetor->ayat_akhir})"
                    : 'Belum ada setoran',
                'riwayat_setoran' => $setoranSiswa->take(5),
                'riwayat_murajaah' => $murajaahSiswa->take(5),
            ];
        });

        // ── Grafik konsistensi mingguan per siswa ───────────────────────
        $mulaiMinggu = Carbon::now()->startOfWeek();
        $akhirMinggu = Carbon::now()->endOfWeek();

        $grafikLabels = [];
        $grafikData = [];

        if ($santriIds->isNotEmpty()) {
            // Ambil semua setoran minggu ini untuk santri binaan
            $setoranMingguIni = SetoranHafalan::whereIn('siswa_id', $santriIds)
                ->whereBetween('tanggal_setor', [$mulaiMinggu, $akhirMinggu])
                ->get(['siswa_id', 'tanggal_setor'])
                ->groupBy('siswa_id');

            foreach ($santriList as $santri) {
                $grafikLabels[] = $santri->nama_lengkap;
                $setoranSantriMinggu = $setoranMingguIni->get($santri->id, collect());
                // Hitung hari unik (Y-m-d) agar setor 2× sehari = 1 poin
                $hariUnik = $setoranSantriMinggu
                    ->pluck('tanggal_setor')
                    ->map(fn ($d) => $d instanceof Carbon ? $d->format('Y-m-d') : substr((string) $d, 0, 10))
                    ->unique()
                    ->count();
                $grafikData[] = min($hariUnik, 7);
            }
        }

        $labelMinggu = $mulaiMinggu->translatedFormat('d M').' – '.$akhirMinggu->translatedFormat('d M Y');

        return view('ustadz.dashboard', [
            'user' => $user,
            'halaqah' => $halaqah,
            'totalSantri' => $totalSantri,
            'totalSetoran' => $totalSetoran,
            'totalMurajaah' => $totalMurajaah,
            'persentaseKelancaran' => $persentaseKelancaran,
            'rekapSantri' => $rekapSantri,
            'grafikLabels' => $grafikLabels,
            'grafikData' => $grafikData,
            'labelMinggu' => $labelMinggu,
        ]);
    }
}
