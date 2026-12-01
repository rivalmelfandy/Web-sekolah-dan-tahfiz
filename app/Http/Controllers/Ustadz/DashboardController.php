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

        // ── Semua halaqah yang diampu ustadz ────────────────────────────
        $halaqahList = Halaqah::where('ustadz_id', $user->id)
            ->orderBy('nama_halaqah')
            ->get();
        $halaqahIds = $halaqahList->pluck('id');

        // ── Filter halaqah (opsional) ────────────────────────────────────
        $selectedHalaqahId = (int) $request->query('halaqah_id', 0) ?: null;
        if ($selectedHalaqahId && ! $halaqahIds->contains($selectedHalaqahId)) {
            $selectedHalaqahId = null;
        }
        $activeHalaqahIds = $selectedHalaqahId
            ? collect([$selectedHalaqahId])
            : $halaqahIds;

        // Halaqah aktif untuk tampilan badge / referensi tunggal
        $halaqah = $selectedHalaqahId
            ? $halaqahList->firstWhere('id', $selectedHalaqahId)
            : $halaqahList->first();

        // ── Daftar santri binaan (eager-load halaqah untuk badge nama kelas) ──
        $santriList = User::with('halaqah')
            ->where('role', UserRole::Siswa)
            ->whereNotNull('halaqah_id')
            ->whereIn('halaqah_id', $activeHalaqahIds)
            ->orderBy('nama_lengkap')
            ->get();

        $santriIds = $santriList->pluck('id');

        // ── 4 Indikator KPI ─────────────────────────────────────────────
        $totalSantri = $santriList->count();
        $totalSetoran = SetoranHafalan::whereIn('siswa_id', $santriIds)->count();

        $totalMurajaah = Murajaah::whereHas(
            'setoran',
            fn ($q) => $q->whereIn('siswa_id', $santriIds)
        )->count();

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

        $murajaahRaw = Murajaah::with('setoran:id,siswa_id')
            ->whereHas('setoran', fn ($q) => $q->whereIn('siswa_id', $santriIds))
            ->orderByDesc('tanggal_murajaah')
            ->orderByDesc('id')
            ->get();

        $murajaahMap = $murajaahRaw->groupBy(
            fn ($m) => $m->setoran?->siswa_id
        );

        $rekapSantri = $santriList->map(function ($santri) use ($setoranMap, $murajaahMap) {
            $setoranSiswa = $setoranMap->get($santri->id, collect());
            $murajaahSiswa = $murajaahMap->get($santri->id, collect());

            $totalSetor = $setoranSiswa->count();
            $baikCount = $setoranSiswa->where('nilai_hafalan', '>=', 80)->count();
            $capaian = $totalSetor > 0 ? round(($baikCount / $totalSetor) * 100) : 0;

            $terakhirSetor = $setoranSiswa->first();

            return (object) [
                'id' => $santri->id,
                'nip_nis' => $santri->nip_nis,
                'nama_lengkap' => $santri->nama_lengkap,
                'nama_halaqah' => $santri->halaqah?->nama_halaqah ?? '–',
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
            $setoranMingguIni = SetoranHafalan::whereIn('siswa_id', $santriIds)
                ->whereBetween('tanggal_setor', [$mulaiMinggu, $akhirMinggu])
                ->get(['siswa_id', 'tanggal_setor'])
                ->groupBy('siswa_id');

            foreach ($santriList as $santri) {
                $grafikLabels[] = $santri->nama_lengkap;
                $setoranSantriMinggu = $setoranMingguIni->get($santri->id, collect());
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
            'halaqahList' => $halaqahList,
            'selectedHalaqahId' => $selectedHalaqahId,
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
