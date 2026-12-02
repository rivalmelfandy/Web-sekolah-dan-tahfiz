<?php

namespace Tests\Unit;

use App\Enums\NilaiIndeks;
use App\Models\Murajaah;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MurajaahTest extends TestCase
{
    /**
     * Menguji konversi nilai murajaah menjadi indeks.
     */
    #[DataProvider('nilaiMurajaahDanIndeks')]
    public function test_nilai_murajaah_dikonversi_ke_indeks(
        int $nilai,
        NilaiIndeks $expected
    ): void {
        $murajaah = new Murajaah([
            'nilai_murajaah' => $nilai,
        ]);

        $this->assertSame(
            $expected,
            $murajaah->indeks_murajaah
        );
    }

    public static function nilaiMurajaahDanIndeks(): array
    {
        return [
            'Nilai 0 menghasilkan E' => [0, NilaiIndeks::E],
            'Nilai 50 menghasilkan D' => [50, NilaiIndeks::D],
            'Nilai 55 menghasilkan C' => [55, NilaiIndeks::C],
            'Nilai 60 menghasilkan BC' => [60, NilaiIndeks::BC],
            'Nilai 65 menghasilkan B' => [65, NilaiIndeks::B],
            'Nilai 75 menghasilkan AB' => [75, NilaiIndeks::AB],
            'Nilai 80 menghasilkan A' => [80, NilaiIndeks::A],
            'Nilai 100 menghasilkan A' => [100, NilaiIndeks::A],
        ];
    }
}
