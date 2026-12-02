<?php

namespace Tests\Unit;

use App\Support\QuranHelper;
use Tests\TestCase;

class QuranHelperTest extends TestCase
{
    /**
     * Menguji apakah seluruh 114 surah berhasil dimuat
     * dengan urutan nomor yang benar.
     */
    public function test_daftar_surah_memiliki_114_data_dan_urutan_benar(): void
    {
        $surahs = QuranHelper::getSurahList();

        $this->assertCount(114, $surahs);
        $this->assertSame(
            range(1, 114),
            array_column($surahs, 'nomor')
        );
    }

    /**
     * Menguji identitas surah pertama dan terakhir.
     */
    public function test_surah_pertama_dan_terakhir_benar(): void
    {
        $surahs = QuranHelper::getSurahList();

        $this->assertSame('Al-Fatihah', $surahs[0]['nama']);
        $this->assertSame(7, $surahs[0]['ayat']);

        $this->assertSame('An-Nas', $surahs[113]['nama']);
        $this->assertSame(6, $surahs[113]['ayat']);
    }

    /**
     * Menguji kelengkapan data setiap surah.
     */
    public function test_semua_surah_memiliki_data_yang_valid(): void
    {
        $surahs = QuranHelper::getSurahList();

        $invalidSurahs = array_filter(
            $surahs,
            fn ($surah) =>
                !isset(
                    $surah['nomor'],
                    $surah['nama'],
                    $surah['arab'],
                    $surah['ayat']
                )
                || $surah['ayat'] < 1
        );

        $this->assertSame([], array_values($invalidSurahs));
    }

    /**
     * Menguji pengambilan 37 surah Juz 30.
     */
    public function test_juz_30_memiliki_37_surah(): void
    {
        $surahs = QuranHelper::getJuz30Surahs();

        $this->assertCount(37, $surahs);

        $this->assertSame(
            range(78, 114),
            array_column($surahs, 'nomor')
        );
    }

    /**
     * Menguji nama surah pertama dan terakhir Juz 30.
     */
    public function test_batas_surah_juz_30_benar(): void
    {
        $surahs = QuranHelper::getJuz30Surahs();

        $this->assertSame("An-Naba'", $surahs[0]['nama']);
        $this->assertSame(40, $surahs[0]['ayat']);

        $lastSurah = end($surahs);

        $this->assertSame('An-Nas', $lastSurah['nama']);
        $this->assertSame(6, $lastSurah['ayat']);
    }

    /**
     * Menguji kelompok Juz yang tersedia dalam kurikulum.
     */
    public function test_kurikulum_memiliki_kelompok_juz_yang_benar(): void
    {
        $kurikulum = QuranHelper::getKurikulumTarget();

        $this->assertSame(
            ['Juz 30', 'Juz 1', 'Juz 2', 'Juz 3', 'Juz 4', 'Juz 5'],
            array_keys($kurikulum)
        );
    }

    /**
     * Menguji target hafalan Juz 1.
     */
    public function test_target_juz_1_sesuai(): void
    {
        $kurikulum = QuranHelper::getKurikulumTarget();

        $this->assertSame([
            'Juz 1 – Al-Fatihah (Ayat 1–7)',
            'Juz 1 – Al-Baqarah (Ayat 1–141)',
        ], $kurikulum['Juz 1']);
    }

    /**
     * Menguji target hafalan Juz 2 sampai Juz 5.
     */
    public function test_target_juz_2_sampai_5_sesuai(): void
    {
        $kurikulum = QuranHelper::getKurikulumTarget();

        $this->assertSame([
            'Juz 2 – Al-Baqarah (Ayat 142–252)',
        ], $kurikulum['Juz 2']);

        $this->assertSame([
            'Juz 3 – Al-Baqarah (Ayat 253–286)',
            "Juz 3 – Ali 'Imran (Ayat 1–92)",
        ], $kurikulum['Juz 3']);

        $this->assertSame([
            "Juz 4 – Ali 'Imran (Ayat 93–200)",
            "Juz 4 – An-Nisa' (Ayat 1–23)",
        ], $kurikulum['Juz 4']);

        $this->assertSame([
            "Juz 5 – An-Nisa' (Ayat 24–147)",
        ], $kurikulum['Juz 5']);
    }
}
