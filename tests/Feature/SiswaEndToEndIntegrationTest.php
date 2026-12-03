<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Halaqah;
use App\Models\SetoranHafalan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian integrasi End-to-End lintas aktor (Admin -> Ustadz -> Siswa)
 * serta isolasi data pada dashboard dan riwayat siswa.
 */
class SiswaEndToEndIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_integrasi_penuh_admin_ustadz_hingga_dashboard_dan_riwayat_siswa(): void
    {
        // 1. Admin menyiapkan akun ustadz, akun siswa, dan kelompok halaqah
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'nip_nis' => 'UST001',
            'password' => 'password123',
            'nama_lengkap' => 'Ustadz Hafizh',
            'role' => UserRole::Ustadz->value,
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'nip_nis' => 'SIS001',
            'password' => 'password123',
            'nama_lengkap' => 'Siswa Bilal',
            'role' => UserRole::Siswa->value,
        ])->assertRedirect();

        $ustadz = User::where('nip_nis', 'UST001')->firstOrFail();
        $siswa = User::where('nip_nis', 'SIS001')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.halaqah.store'), [
            'kode_halaqah' => 'HQ-E2E',
            'nama_halaqah' => 'Halaqah Integrasi',
            'ustadz_id' => $ustadz->id,
            'siswa_ids' => [$siswa->id],
        ])->assertRedirect();

        // 2. Ustadz menetapkan target, mencatat setoran, dan mencatat murajaah
        $this->actingAs($ustadz)->post(route('ustadz.target.store'), [
            'siswa_id' => $siswa->id,
            'surah_awal' => 'Juz 30 – At-Tin (Ayat 1)',
            'surah_akhir' => 'Juz 30 – At-Tin (Ayat 1)',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_akhir' => now()->addDays(30)->toDateString(),
        ])->assertSessionHasNoErrors();

        $this->actingAs($ustadz)->post(route('ustadz.hafalan.store'), [
            'siswa_id' => $siswa->id,
            'surah' => 'At-Tin',
            'ayat_awal' => 1,
            'ayat_akhir' => 8,
            'nilai_hafalan' => 88,
            'catatan' => 'Lancar sekali',
            'tanggal_setor' => now()->toDateString(),
        ])->assertSessionHasNoErrors();

        $setoran = SetoranHafalan::where('siswa_id', $siswa->id)->firstOrFail();

        $this->actingAs($ustadz)->post(route('ustadz.murajaah.store'), [
            'setoran_id' => $setoran->id,
            'nilai_murajaah' => 94,
            'catatan' => 'Mutqin',
            'tanggal_murajaah' => now()->toDateString(),
        ])->assertSessionHasNoErrors();

        // 3. Siswa login dan memeriksa Dashboard + Riwayat
        $siswaFresh = $siswa->fresh();

        $this->actingAs($siswaFresh)
            ->get(route('siswa.dashboard'))
            ->assertStatus(200)
            ->assertSee('Halaqah Integrasi')
            ->assertSee('At-Tin');

        $this->actingAs($siswaFresh)
            ->get(route('siswa.riwayat'))
            ->assertStatus(200)
            ->assertSee('At-Tin')
            ->assertSee('Lancar sekali')
            ->assertSee('Mutqin');

        // 4. Filter kategori & surah pada halaman riwayat siswa
        $this->actingAs($siswaFresh)
            ->get(route('siswa.riwayat', ['kategori' => 'murajaah', 'surah' => 'At-Tin']))
            ->assertStatus(200)
            ->assertSee('Mutqin');
    }

    public function test_siswa_hanya_melihat_data_setoran_miliknya_sendiri(): void
    {
        $ustadz = User::factory()->create(['role' => UserRole::Ustadz]);
        $halaqah = Halaqah::create([
            'kode_halaqah' => 'HQ-ISO',
            'nama_halaqah' => 'Halaqah Isolasi',
            'ustadz_id' => $ustadz->id,
        ]);

        $siswaA = User::factory()->create(['role' => UserRole::Siswa, 'halaqah_id' => $halaqah->id]);
        $siswaB = User::factory()->create(['role' => UserRole::Siswa, 'halaqah_id' => $halaqah->id]);

        SetoranHafalan::create([
            'siswa_id' => $siswaA->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'Al-Ikhlas',
            'ayat_awal' => 1,
            'ayat_akhir' => 4,
            'nilai_hafalan' => 90,
            'tanggal_setor' => now()->toDateString(),
        ]);

        SetoranHafalan::create([
            'siswa_id' => $siswaB->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'Al-Falaq',
            'ayat_awal' => 1,
            'ayat_akhir' => 5,
            'nilai_hafalan' => 85,
            'tanggal_setor' => now()->toDateString(),
        ]);

        $this->actingAs($siswaA)
            ->get(route('siswa.riwayat'))
            ->assertStatus(200)
            ->assertSee('Al-Ikhlas')
            ->assertDontSee('Al-Falaq');
    }
}
