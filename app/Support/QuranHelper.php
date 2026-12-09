<?php

namespace App\Support;

class QuranHelper
{
    /**
     * Cache daftar surah.
     *
     * @var array<int, array{nomor: int, nama: string, arab: string, ayat: int}>|null
     */
    private static ?array $surahList = null;

    /**
     * Dapatkan semua daftar 114 surah dari file JSON.
     *
     * @return array<int, array{nomor: int, nama: string, arab: string, ayat: int}>
     */
    public static function getSurahList(): array
    {
        if (self::$surahList !== null) {
            return self::$surahList;
        }

        $path = resource_path('data/surah.json');
        if (file_exists($path)) {
            $json = file_get_contents($path);
            self::$surahList = json_decode($json, true) ?: [];
        } else {
            self::$surahList = [];
        }

        return self::$surahList;
    }

    /**
     * Dapatkan daftar surah khusus Juz 30 (Surah 78 An-Naba s.d. 114 An-Nas).
     *
     * @return array<int, array{nomor: int, nama: string, arab: string, ayat: int}>
     */
    public static function getJuz30Surahs(): array
    {
        return array_values(array_filter(
            self::getSurahList(),
            fn ($s) => $s['nomor'] >= 78 && $s['nomor'] <= 114
        ));
    }

    /**
     * Normalisasi nama surah untuk pencocokan bebas tanda petik, spasi, dan huruf besar/kecil.
     */
    public static function normalizeSurahName(string $name): string
    {
        return preg_replace('/[^a-z0-9]/', '', mb_strtolower($name)) ?? '';
    }

    /**
     * Dapatkan peta daftar surah untuk Juz yang tersedia di sistem (Juz 1, 2, 3, 4, 5, dan 30).
     *
     * @return array<string, list<array{
     *     juz: string,
     *     no: int,
     *     nama: string,
     *     arab: string,
     *     ayat_mulai: int,
     *     ayat_selesai: int,
     *     total_ayat_surah: int,
     *     target_ayat_label: string
     * }>>
     */
    public static function getJuzSurahMap(): array
    {
        $byNomor = [];
        foreach (self::getSurahList() as $surah) {
            $byNomor[$surah['nomor']] = $surah;
        }

        $makeItem = static function (string $juz, int $nomor, ?int $mulai = null, ?int $selesai = null) use ($byNomor): array {
            $surah = $byNomor[$nomor] ?? ['nomor' => $nomor, 'nama' => '', 'arab' => '', 'ayat' => 0];
            $ayatMulai = $mulai ?? 1;
            $ayatSelesai = $selesai ?? (int) $surah['ayat'];

            return [
                'juz' => $juz,
                'no' => (int) $surah['nomor'],
                'nama' => (string) $surah['nama'],
                'arab' => (string) $surah['arab'],
                'ayat_mulai' => $ayatMulai,
                'ayat_selesai' => $ayatSelesai,
                'total_ayat_surah' => (int) $surah['ayat'],
                'target_ayat_label' => "Ayat {$ayatMulai}–{$ayatSelesai}",
            ];
        };

        $juz30 = [];
        foreach (self::getJuz30Surahs() as $surah) {
            $juz30[] = $makeItem('30', (int) $surah['nomor']);
        }

        return [
            '1' => [
                $makeItem('1', 1, 1, 7),
                $makeItem('1', 2, 1, 141),
            ],
            '2' => [
                $makeItem('2', 2, 142, 252),
            ],
            '3' => [
                $makeItem('3', 2, 253, 286),
                $makeItem('3', 3, 1, 92),
            ],
            '4' => [
                $makeItem('4', 3, 93, 200),
                $makeItem('4', 4, 1, 23),
            ],
            '5' => [
                $makeItem('5', 4, 24, 147),
            ],
            '30' => $juz30,
        ];
    }

    /**
     * Dapatkan kurikulum target opsi per Juz.
     *
     * @return array<string, list<string>>
     */
    public static function getKurikulumTarget(): array
    {
        $juz30 = [];
        foreach (self::getJuz30Surahs() as $s) {
            $juz30[] = "Juz 30 – {$s['nama']} (Ayat 1–{$s['ayat']})";
        }

        return [
            'Juz 30' => $juz30,
            'Juz 1' => [
                'Juz 1 – Al-Fatihah (Ayat 1–7)',
                'Juz 1 – Al-Baqarah (Ayat 1–141)',
            ],
            'Juz 2' => [
                'Juz 2 – Al-Baqarah (Ayat 142–252)',
            ],
            'Juz 3' => [
                'Juz 3 – Al-Baqarah (Ayat 253–286)',
                'Juz 3 – Ali \'Imran (Ayat 1–92)',
            ],
            'Juz 4' => [
                'Juz 4 – Ali \'Imran (Ayat 93–200)',
                'Juz 4 – An-Nisa\' (Ayat 1–23)',
            ],
            'Juz 5' => [
                'Juz 5 – An-Nisa\' (Ayat 24–147)',
            ],
        ];
    }
}
