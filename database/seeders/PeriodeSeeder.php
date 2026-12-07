<?php

namespace Database\Seeders;

use App\Models\Periode;
use Illuminate\Database\Seeder;

class PeriodeSeeder extends Seeder
{
    /**
     * Seed data periode awal untuk sistem monitoring tahfiz.
     * 
     * Seeder ini membuat periode awal "TA 2026/2027 - Semester Ganjil" 
     * sebagai periode aktif pertama. Jalankan seeder ini setelah 
     * migration berhasil dieksekusi.
     */
    public function run(): void
    {
        // Cek apakah sudah ada periode aktif
        $periodeAktif = Periode::where('is_active', true)->first();
        
        if ($periodeAktif) {
            $this->command->info('✓ Periode aktif sudah ada: ' . $periodeAktif->label);
            return;
        }

        // Buat periode awal jika belum ada
        $periode = Periode::firstOrCreate(
            [
                'tahun_ajaran' => '2026/2027',
                'semester' => 'Ganjil',
            ],
            [
                'is_active' => true,
            ]
        );

        if ($periode->wasRecentlyCreated) {
            $this->command->info('✓ Periode awal berhasil dibuat: ' . $periode->label);
        } else {
            $this->command->info('✓ Periode sudah ada: ' . $periode->label);
            
            // Aktifkan periode ini jika belum aktif
            if (! $periode->is_active) {
                $periode->update(['is_active' => true]);
                $this->command->info('✓ Periode diaktifkan: ' . $periode->label);
            }
        }

        // Info tambahan untuk admin
        $this->command->newLine();
        $this->command->info('====================================');
        $this->command->info('Periode Aktif: ' . $periode->label);
        $this->command->info('====================================');
        $this->command->info('Data baru (setoran, murajaah, target) akan otomatis');
        $this->command->info('dikaitkan dengan periode aktif ini.');
        $this->command->newLine();
    }
}
