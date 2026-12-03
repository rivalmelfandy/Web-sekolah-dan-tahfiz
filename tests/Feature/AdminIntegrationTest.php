<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Halaqah;
use App\Models\Murajaah;
use App\Models\SetoranHafalan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian integrasi modul Administrator: Dashboard, CRUD Pengguna, CRUD Halaqah, Rekap & Laporan Tahfiz.
 */
class AdminIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        return User::factory()->create(['role' => UserRole::Admin]);
    }

    public function test_admin_dapat_mengakses_dashboard_dan_halaman_manajemen_pengguna(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.users.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.users.create'))->assertStatus(200);
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_pengguna(): void
    {
        $admin = $this->buatAdmin();

        // Tambah ustadz (halaqah_id harus dipaksa null bila bukan siswa)
        $halaqah = Halaqah::create([
            'kode_halaqah' => 'HQ-001',
            'nama_halaqah' => 'Halaqah Umar',
            'target_juz' => 'Juz 29 - 30',
        ]);

        $responseCreate = $this->actingAs($admin)->post(route('admin.users.store'), [
            'nip_nis' => '19880101',
            'password' => 'rahasia123',
            'nama_lengkap' => 'Ustadz Ahmad',
            'no_hp' => '0811112222',
            'role' => UserRole::Ustadz->value,
            'halaqah_id' => $halaqah->id,
        ]);

        $responseCreate->assertRedirect(route('admin.users.index'));
        $responseCreate->assertSessionHasNoErrors();

        $ustadzBaru = User::where('nip_nis', '19880101')->firstOrFail();
        $this->assertSame(UserRole::Ustadz, $ustadzBaru->role);
        $this->assertNull($ustadzBaru->halaqah_id);

        // Edit pengguna tanpa mengubah password
        $responseUpdate = $this->actingAs($admin)->put(route('admin.users.update', $ustadzBaru), [
            'nip_nis' => '19880101',
            'password' => '',
            'nama_lengkap' => 'Ustadz Ahmad Fauzi',
            'no_hp' => '0811113333',
            'role' => UserRole::Ustadz->value,
        ]);

        $responseUpdate->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $ustadzBaru->id,
            'nama_lengkap' => 'Ustadz Ahmad Fauzi',
            'no_hp' => '0811113333',
        ]);

        // Hapus pengguna lain
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $ustadzBaru))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $ustadzBaru->id]);
    }

    public function test_admin_tidak_dapat_menghapus_akun_dirinya_sendiri(): void
    {
        $admin = $this->buatAdmin();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_dapat_membuat_mengubah_dan_menghapus_halaqah_beserta_penugasan_siswa(): void
    {
        $admin = $this->buatAdmin();
        $ustadz = User::factory()->create(['role' => UserRole::Ustadz]);
        $siswa1 = User::factory()->create(['role' => UserRole::Siswa, 'halaqah_id' => null]);
        $siswa2 = User::factory()->create(['role' => UserRole::Siswa, 'halaqah_id' => null]);

        // Simpan halaqah baru dengan siswa1
        $responseStore = $this->actingAs($admin)->post(route('admin.halaqah.store'), [
            'kode_halaqah' => 'HQ-101',
            'nama_halaqah' => 'Halaqah Abu Bakar',
            'ustadz_id' => $ustadz->id,
            'siswa_ids' => [$siswa1->id],
        ]);

        $responseStore->assertRedirect(route('admin.halaqah.index'));
        $responseStore->assertSessionHasNoErrors();

        $halaqah = Halaqah::where('kode_halaqah', 'HQ-101')->firstOrFail();
        $this->assertSame($halaqah->id, $siswa1->fresh()->halaqah_id);
        $this->assertNull($siswa2->fresh()->halaqah_id);

        // Update halaqah: keluarkan siswa1, masukkan siswa2
        $responseUpdate = $this->actingAs($admin)->put(route('admin.halaqah.update', $halaqah), [
            'kode_halaqah' => 'HQ-101',
            'nama_halaqah' => 'Halaqah Abu Bakar Ash-Shiddiq',
            'ustadz_id' => $ustadz->id,
            'target_juz' => 'Juz 30',
            'siswa_ids' => [$siswa2->id],
        ]);

        $responseUpdate->assertRedirect(route('admin.halaqah.index'));
        $this->assertNull($siswa1->fresh()->halaqah_id);
        $this->assertSame($halaqah->id, $siswa2->fresh()->halaqah_id);

        // Hapus halaqah → FK SET NULL mengosongkan halaqah_id siswa2 tanpa menghapus siswa
        $this->actingAs($admin)
            ->delete(route('admin.halaqah.destroy', $halaqah))
            ->assertRedirect(route('admin.halaqah.index'));

        $this->assertDatabaseMissing('halaqah', ['id' => $halaqah->id]);
        $this->assertDatabaseHas('users', ['id' => $siswa2->id, 'halaqah_id' => null]);
    }

    public function test_admin_ditolak_menambahkan_siswa_yang_sudah_tergabung_di_halaqah_lain(): void
    {
        $admin = $this->buatAdmin();
        $ustadz = User::factory()->create(['role' => UserRole::Ustadz]);
        $halaqahLama = Halaqah::create([
            'kode_halaqah' => 'HQ-201',
            'nama_halaqah' => 'Halaqah Ali',
            'ustadz_id' => $ustadz->id,
        ]);
        $siswa = User::factory()->create([
            'role' => UserRole::Siswa,
            'halaqah_id' => $halaqahLama->id,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.halaqah.store'), [
            'kode_halaqah' => 'HQ-202',
            'nama_halaqah' => 'Halaqah Utsman',
            'ustadz_id' => $ustadz->id,
            'siswa_ids' => [$siswa->id],
        ]);

        $response->assertSessionHasErrors('siswa_ids');
        $this->assertDatabaseMissing('halaqah', ['kode_halaqah' => 'HQ-202']);
    }

    public function test_admin_dapat_melihat_rekap_tahfidz_dan_laporan_tahfiz_siswa(): void
    {
        $admin = $this->buatAdmin();
        $ustadz = User::factory()->create(['role' => UserRole::Ustadz]);
        $halaqah = Halaqah::create([
            'kode_halaqah' => 'HQ-301',
            'nama_halaqah' => 'Halaqah Salman',
            'ustadz_id' => $ustadz->id,
        ]);
        $siswa = User::factory()->create([
            'role' => UserRole::Siswa,
            'nama_lengkap' => 'Radit Santri',
            'halaqah_id' => $halaqah->id,
        ]);

        $setoran = SetoranHafalan::create([
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'At-Tin',
            'ayat_awal' => 1,
            'ayat_akhir' => 8,
            'nilai_hafalan' => 92,
            'tanggal_setor' => now()->toDateString(),
        ]);

        Murajaah::create([
            'setoran_id' => $setoran->id,
            'ustadz_id' => $ustadz->id,
            'nilai_murajaah' => 95,
            'tanggal_murajaah' => now()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.rekap-tahfidz', ['halaqah_id' => $halaqah->id]))
            ->assertStatus(200)
            ->assertSee('Radit Santri');

        $this->actingAs($admin)
            ->get(route('admin.laporan-tahfiz.index'))
            ->assertStatus(200)
            ->assertSee('Radit Santri');

        $this->actingAs($admin)
            ->get(route('admin.laporan-tahfiz.show', $siswa))
            ->assertStatus(200)
            ->assertSee('At-Tin');

        // Jika ID yang diakses bukan siswa, harus 404
        $this->actingAs($admin)
            ->get(route('admin.laporan-tahfiz.show', $ustadz))
            ->assertNotFound();
    }
}
