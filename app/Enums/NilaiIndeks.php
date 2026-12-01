<?php

namespace App\Enums;

/**
 * Indeks huruf penilaian hafalan (0–100 → A/AB/B/BC/C/D/E).
 *
 * Konversi:
 *   80–100 → A
 *   75–79  → AB
 *   65–74  → B
 *   60–64  → BC
 *   55–59  → C
 *   50–54  → D
 *    0–49  → E
 */
enum NilaiIndeks: string
{
    case A = 'A';
    case AB = 'AB';
    case B = 'B';
    case BC = 'BC';
    case C = 'C';
    case D = 'D';
    case E = 'E';

    /**
     * Konversi nilai angka (0–100) ke indeks huruf.
     */
    public static function dariNilai(int|float $nilai): self
    {
        $n = (int) round($nilai);

        return match (true) {
            $n >= 80 => self::A,
            $n >= 75 => self::AB,
            $n >= 65 => self::B,
            $n >= 60 => self::BC,
            $n >= 55 => self::C,
            $n >= 50 => self::D,
            default => self::E,
        };
    }

    /**
     * Label lengkap untuk tampilan antarmuka.
     */
    public function label(): string
    {
        return match ($this) {
            self::A => 'A (Sangat Baik)',
            self::AB => 'AB (Baik Sekali)',
            self::B => 'B (Baik)',
            self::BC => 'BC (Cukup Baik)',
            self::C => 'C (Cukup)',
            self::D => 'D (Kurang)',
            self::E => 'E (Sangat Kurang)',
        };
    }

    /**
     * Warna Bootstrap/Tailwind untuk badge (kembalikan kode hex).
     */
    public function warnaBadge(): string
    {
        return match ($this) {
            self::A, self::AB => '#065F46',
            self::B, self::BC => '#1D4ED8',
            self::C => '#D97706',
            self::D => '#DC2626',
            self::E => '#6B7280',
        };
    }
}
