<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pengujian integrasi halaman publik, autentikasi logout, kontrol akses peran, dan profil pengguna.
 */
class AccessControlIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_publik_akademik_dan_spmb_dapat_diakses_tanpa_login(): void
    {
        $this->get(route('public.akademik'))->assertStatus(200);
        $this->get(route('public.spmb'))->assertStatus(200);
        $this->get(route('login'))->assertStatus(200);
    }

    public function test_guest_yang_mengakses_halaman_terproteksi_diarahkan_ke_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('ustadz.dashboard'))->assertRedirect(route('login'));
        $this->get(route('ustadz.target.index'))->assertRedirect(route('login'));
        $this->get(route('siswa.dashboard'))->assertRedirect(route('login'));
        $this->get(route('siswa.riwayat'))->assertRedirect(route('login'));
    }

    public function test_pengguna_yang_logout_kehilangan_sesi_dan_diarahkan_ke_login(): void
    {
        $ustadz = User::factory()->create(['role' => UserRole::Ustadz]);

        $response = $this->actingAs($ustadz)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_role_admin_tidak_dapat_mengakses_halaman_ustadz_dan_siswa(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)->get(route('ustadz.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('ustadz.hafalan.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('siswa.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('siswa.riwayat'))->assertForbidden();
    }

    public function test_role_ustadz_tidak_dapat_mengakses_halaman_admin_dan_siswa(): void
    {
        $ustadz = User::factory()->create(['role' => UserRole::Ustadz]);

        $this->actingAs($ustadz)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($ustadz)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($ustadz)->get(route('siswa.dashboard'))->assertForbidden();
        $this->actingAs($ustadz)->get(route('siswa.riwayat'))->assertForbidden();
    }

    public function test_role_siswa_tidak_dapat_mengakses_halaman_admin_dan_ustadz(): void
    {
        $siswa = User::factory()->create(['role' => UserRole::Siswa]);

        $this->actingAs($siswa)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($siswa)->get(route('admin.halaqah.index'))->assertForbidden();
        $this->actingAs($siswa)->get(route('ustadz.dashboard'))->assertForbidden();
        $this->actingAs($siswa)->get(route('ustadz.target.index'))->assertForbidden();
    }

    public function test_admin_ustadz_dan_siswa_dapat_membuka_halaman_profil_dan_memperbarui_password(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'password' => Hash::make('lama123'),
        ]);
        $ustadz = User::factory()->create([
            'role' => UserRole::Ustadz,
            'password' => Hash::make('lama123'),
        ]);
        $siswa = User::factory()->create([
            'role' => UserRole::Siswa,
            'password' => Hash::make('lama123'),
        ]);

        // Admin profil & update password
        $this->actingAs($admin)->get(route('admin.profil'))->assertStatus(200);
        $this->actingAs($admin)->put(route('admin.profil.password'), [
            'current_password' => 'lama123',
            'password' => 'baru1234',
            'password_confirmation' => 'baru1234',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('baru1234', $admin->fresh()->password));

        // Ustadz profil & update no_hp + validasi password lama salah
        $this->actingAs($ustadz)->get(route('ustadz.profil'))->assertStatus(200);
        $this->actingAs($ustadz)->put(route('ustadz.profil.update'), [
            'no_hp' => '081234567890',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('081234567890', $ustadz->fresh()->no_hp);

        $this->actingAs($ustadz)->put(route('ustadz.profil.password'), [
            'current_password' => 'salah999',
            'password' => 'baru1234',
            'password_confirmation' => 'baru1234',
        ])->assertSessionHasErrors('current_password');

        // Siswa profil & update no_hp
        $this->actingAs($siswa)->get(route('siswa.profil'))->assertStatus(200);
        $this->actingAs($siswa)->put(route('siswa.profil.update'), [
            'no_hp' => '089876543210',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('089876543210', $siswa->fresh()->no_hp);
    }
}
