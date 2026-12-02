<?php

namespace Tests\Unit;

use App\Enums\NilaiIndeks;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NilaiIndeksTest extends TestCase
{
    /**
     * Menguji konversi nilai angka menjadi indeks.
     */
    #[DataProvider('nilaiDanIndeks')]
    public function test_nilai_dikonversi_ke_indeks_yang_benar(
        int|float $nilai,
        NilaiIndeks $expected
    ): void {
        $this->assertSame(
            $expected,
            NilaiIndeks::dariNilai($nilai)
        );
    }

    public static function nilaiDanIndeks(): array
    {
        return [
            'Nilai 0 menghasilkan E' => [0, NilaiIndeks::E],
            'Nilai 49 menghasilkan E' => [49, NilaiIndeks::E],
            'Nilai 50 menghasilkan D' => [50, NilaiIndeks::D],
            'Nilai 54 menghasilkan D' => [54, NilaiIndeks::D],
            'Nilai 55 menghasilkan C' => [55, NilaiIndeks::C],
            'Nilai 59 menghasilkan C' => [59, NilaiIndeks::C],
            'Nilai 60 menghasilkan BC' => [60, NilaiIndeks::BC],
            'Nilai 64 menghasilkan BC' => [64, NilaiIndeks::BC],
            'Nilai 65 menghasilkan B' => [65, NilaiIndeks::B],
            'Nilai 74 menghasilkan B' => [74, NilaiIndeks::B],
            'Nilai 75 menghasilkan AB' => [75, NilaiIndeks::AB],
            'Nilai 79 menghasilkan AB' => [79, NilaiIndeks::AB],
            'Nilai 80 menghasilkan A' => [80, NilaiIndeks::A],
            'Nilai 100 menghasilkan A' => [100, NilaiIndeks::A],
        ];
    }

    /**
     * Menguji label setiap indeks.
     */
    #[DataProvider('indeksDanLabel')]
    public function test_label_indeks_sesuai(
        NilaiIndeks $indeks,
        string $expected
    ): void {
        $this->assertSame($expected, $indeks->label());
    }

    public static function indeksDanLabel(): array
    {
        return [
            'A' => [NilaiIndeks::A, 'A (Sangat Baik)'],
            'AB' => [NilaiIndeks::AB, 'AB (Baik Sekali)'],
            'B' => [NilaiIndeks::B, 'B (Baik)'],
            'BC' => [NilaiIndeks::BC, 'BC (Cukup Baik)'],
            'C' => [NilaiIndeks::C, 'C (Cukup)'],
            'D' => [NilaiIndeks::D, 'D (Kurang)'],
            'E' => [NilaiIndeks::E, 'E (Sangat Kurang)'],
        ];
    }

    /**
     * Menguji warna badge setiap indeks.
     */
    #[DataProvider('indeksDanWarna')]
    public function test_warna_badge_indeks_sesuai(
        NilaiIndeks $indeks,
        string $expected
    ): void {
        $this->assertSame($expected, $indeks->warnaBadge());
    }

    public static function indeksDanWarna(): array
    {
        return [
            'Warna A' => [NilaiIndeks::A, '#065F46'],
            'Warna AB' => [NilaiIndeks::AB, '#065F46'],
            'Warna B' => [NilaiIndeks::B, '#1D4ED8'],
            'Warna BC' => [NilaiIndeks::BC, '#1D4ED8'],
            'Warna C' => [NilaiIndeks::C, '#D97706'],
            'Warna D' => [NilaiIndeks::D, '#DC2626'],
            'Warna E' => [NilaiIndeks::E, '#6B7280'],
        ];
    }
}
