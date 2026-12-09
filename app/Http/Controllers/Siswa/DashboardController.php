<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\NilaiIndeks;
use App\Http\Controllers\Controller;
use App\Models\Murajaah;
use App\Models\SetoranHafalan;
use App\Support\QuranHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Halaman utama dashboard siswa — Progres Hafalan.
     *
     * Skema DBML terkini:
     *   setoran_hafalan : nilai_hafalan (tinyint default 80)
     *   murajaah        : setoran_id FK (tidak ada siswa_id langsung)
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // ── Total setoran ───────────────────────────────────────────────
        $totalSetoran = SetoranHafalan::where('siswa_id', $user->id)->count();

        // "Setoran baik" = nilai_hafalan >= 80 (predikat AB ke atas)
        $setoranLancar = SetoranHafalan::where('siswa_id', $user->id)
            ->where('nilai_hafalan', '>=', 80)
            ->count();

        // ── Total murajaah via setoran ──────────────────────────────────
        $totalMurajaah = Murajaah::whereHas(
            'setoran',
            fn ($q) => $q->where('siswa_id', $user->id)
        )->count();

        // ── Target hafalan aktif ────────────────────────────────────────
        $targetAktifRaw = DB::table('target_hafalan')
            ->where('siswa_id', $user->id)
            ->where('status', 'Aktif')
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->first();

        $namaUstadzTarget = null;
        if ($targetAktifRaw && $targetAktifRaw->ustadz_id) {
            $namaUstadzTarget = DB::table('users')
                ->where('id', $targetAktifRaw->ustadz_id)
                ->value('nama_lengkap');
        }

        // ── Sisa hari target ────────────────────────────────────────────
        $hariSisaTarget = null;
        if ($targetAktifRaw) {
            $hariSisaTarget = (int) now()->diffInDays(
                Carbon::parse($targetAktifRaw->tanggal_akhir),
                false
            );
        }

        // ── Seluruh setoran siswa (untuk Hafalan Terakhir & Tracking Surah per Juz) ──
        $semuaSetoran = SetoranHafalan::with('ustadz:id,nama_lengkap')
            ->where('siswa_id', $user->id)
            ->orderByDesc('tanggal_setor')
            ->orderByDesc('id')
            ->get(['id', 'surah', 'ayat_awal', 'ayat_akhir', 'nilai_hafalan', 'tanggal_setor', 'ustadz_id']);

        $namaHalaqah = $user->halaqah?->nama_halaqah ?? null;

        $firstSetoran = $semuaSetoran->first();
        $setoranTerakhir = $firstSetoran ? (object) [
            'id'            => $firstSetoran->id,
            'surah'         => $firstSetoran->surah,
            'ayat_awal'     => $firstSetoran->ayat_awal,
            'ayat_akhir'    => $firstSetoran->ayat_akhir,
            'nilai'         => $firstSetoran->nilai_hafalan,
            'indeks'        => NilaiIndeks::dariNilai($firstSetoran->nilai_hafalan),
            'tanggal_setor' => $firstSetoran->tanggal_setor,
            'nama_ustadz'   => $firstSetoran->ustadz?->nama_lengkap ?? '–',
        ] : null;

        // ── Tracking Surah per Juz (1, 2, 3, 4, 5, 30) ──────────────────
        $setoranBySurah = $semuaSetoran->groupBy(
            fn (SetoranHafalan $s): string => QuranHelper::normalizeSurahName($s->surah)
        );

        $surahTrackingPerJuz = [];
        foreach (QuranHelper::getJuzSurahMap() as $juzKey => $surahList) {
            $items = [];
            foreach ($surahList as $item) {
                $normName = QuranHelper::normalizeSurahName($item['nama']);
                $kandidat = $setoranBySurah->get($normName, collect());

                $matching = $kandidat->filter(
                    fn (SetoranHafalan $s): bool => $s->ayat_akhir >= $item['ayat_mulai']
                        && $s->ayat_awal <= $item['ayat_selesai']
                );

                if ($matching->isEmpty()) {
                    $status = 'belum';
                    $keteranganAyat = '';
                    $ustadzPengesah = '-';
                } else {
                    $minAyat = max($item['ayat_mulai'], (int) $matching->min('ayat_awal'));
                    $maxAyat = min($item['ayat_selesai'], (int) $matching->max('ayat_akhir'));
                    $isSelesai = $maxAyat >= $item['ayat_selesai'];

                    $status = $isSelesai ? 'selesai' : 'berjalan';
                    $keteranganAyat = $isSelesai
                        ? "Disetor: Ayat {$minAyat}–{$maxAyat}"
                        : "Disetor: Ayat {$minAyat}–{$maxAyat} (Target {$item['target_ayat_label']})";

                    $latestSetoran = $matching->first();
                    $ustadzPengesah = $latestSetoran?->ustadz?->nama_lengkap ?? '-';
                }

                $items[] = [
                    'juz' => $item['juz'],
                    'no' => $item['no'],
                    'nama' => $item['nama'],
                    'arab' => $item['arab'],
                    'target_ayat_label' => $item['target_ayat_label'],
                    'status' => $status,
                    'keterangan_ayat' => $keteranganAyat,
                    'ustadz' => $ustadzPengesah,
                ];
            }

            $surahTrackingPerJuz[$juzKey] = $items;
        }

        return view('siswa.dashboard', compact(
            'user',
            'totalSetoran',
            'setoranLancar',
            'totalMurajaah',
            'targetAktifRaw',
            'namaUstadzTarget',
            'hariSisaTarget',
            'setoranTerakhir',
            'namaHalaqah',
            'surahTrackingPerJuz',
        ));
    }
}
