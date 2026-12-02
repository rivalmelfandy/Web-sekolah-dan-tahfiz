<?php

namespace Tests\Unit;

use App\Enums\NilaiIndeks;
use App\Models\Murajaah;
use App\Models\SetoranHafalan;
use PHPUnit\Framework\TestCase;

class SetoranHafalanTest extends TestCase
{
    /**
     * Menguji nilai default setoran hafalan.
     */
    public function test_nilai_default_setoran_adalah_80(): void
    {
        $setoran = new SetoranHafalan();

        $this->assertSame(80, $setoran->nilai_hafalan);
    }

    /**
     * Menguji nilai terkini jika belum pernah dimurajaah.
     */
    public function test_nilai_terkini_menggunakan_nilai_hafalan_awal(): void
    {
        $setoran = new SetoranHafalan([
            'nilai_hafalan' => 75,
        ]);

        // Simulasikan belum ada murajaah tanpa query database.
        $setoran->setRelation('murajaahTerakhir', null);

        $this->assertSame(75, $setoran->nilai_terkini);
    }

    /**
     * Menguji nilai terkini jika sudah memiliki murajaah.
     */
    public function test_nilai_terkini_menggunakan_nilai_murajaah_terakhir(): void
    {
        $setoran = new SetoranHafalan([
            'nilai_hafalan' => 75,
        ]);

        $murajaah = new Murajaah([
            'nilai_murajaah' => 90,
        ]);

        // Gunakan relasi dalam memori, tanpa database.
        $setoran->setRelation('murajaahTerakhir', $murajaah);

        $this->assertSame(90, $setoran->nilai_terkini);
    }

    /**
     * Menguji indeks dari nilai terkini.
     */
    public function test_indeks_terkini_mengikuti_nilai_murajaah(): void
    {
        $setoran = new SetoranHafalan([
            'nilai_hafalan' => 70,
        ]);

        $murajaah = new Murajaah([
            'nilai_murajaah' => 90,
        ]);

        $setoran->setRelation('murajaahTerakhir', $murajaah);

        $this->assertSame(
            NilaiIndeks::A,
            $setoran->indeks_terkini
        );
    }

    /**
     * Menguji indeks hafalan awal tidak berubah
     * meskipun nilai murajaah sudah berbeda.
     */
    public function test_indeks_hafalan_tetap_mengikuti_nilai_setoran_awal(): void
    {
        $setoran = new SetoranHafalan([
            'nilai_hafalan' => 70,
        ]);

        $murajaah = new Murajaah([
            'nilai_murajaah' => 90,
        ]);

        $setoran->setRelation('murajaahTerakhir', $murajaah);

        $this->assertSame(
            NilaiIndeks::B,
            $setoran->indeks_hafalan
        );
    }
}
