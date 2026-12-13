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
 * Pengujian integrasi sistem TahfizKu.
 *
 * Mencakup:
 * — Halaman publik beranda
 * — Autentikasi & pengalihan peran (admin, ustadz, siswa)
 * — Ustadz menyimpan setoran hafalan siswa binaannya
 * — Validasi input setoran (nilai dan urutan ayat)
 * — Ustadz menyimpan evaluasi murajaah untuk setoran siswa binaannya
 */
class TahfizSystemTest extends TestCase
{
    use RefreshDatabase;

    // ── Helpers ─────────────────────────────────────────────────────────

    /**
     * Buat pasangan ustadz–halaqah–siswa yang sudah saling terhubung.
     *
     * @return array{ustadz: User, halaqah: Halaqah, siswa: User}
     */
    private function buatHalaqahDenganSiswa(): array
    {
        $ustadz = User::factory()->create(['role' => UserRole::Ustadz]);

        $halaqah = Halaqah::create([
            'kode_halaqah' => 'HQ-'.fake()->unique()->numerify('###'),
            'nama_halaqah' => 'Halaqah Fajr',
            'ustadz_id' => $ustadz->id,
            'target_juz' => 'Juz 29 - 30',
        ]);

        $siswa = User::factory()->create([
            'role' => UserRole::Siswa,
            'halaqah_id' => $halaqah->id,
        ]);

        return compact('ustadz', 'halaqah', 'siswa');
    }

    /**
     * Payload setoran hafalan yang valid.
     *
     * @return array<string, mixed>
     */
    private function payloadSetoranValid(int $siswaId): array
    {
        return [
            'siswa_id' => $siswaId,
            'surah' => 'Al-Mulk',
            'ayat_awal' => 1,
            'ayat_akhir' => 10,
            'nilai_hafalan' => 85,
            'catatan' => null,
            'tanggal_setor' => now()->toDateString(),
        ];
    }

    // ────────────────────────────────────────────────────────────────────
    // 1. Halaman Publik
    // ────────────────────────────────────────────────────────────────────

    public function test_halaman_beranda_publik_dapat_diakses_tanpa_login(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('228')
            ->assertSee('Siswa Aktif')
            ->assertSee('12')
            ->assertSee('Tenaga Pengajar')
            ->assertSee('100+')
            ->assertSee('Prestasi')
            ->assertDontSee('500+')
            ->assertDontSee('40+');
    }

    // ────────────────────────────────────────────────────────────────────
    // 2. Autentikasi & pengalihan peran
    // ────────────────────────────────────────────────────────────────────

    public function test_admin_yang_login_diarahkan_ke_dashboard_admin(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $response = $this->post(route('login.attempt'), [
            'nip_nis' => $admin->nip_nis,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_ustadz_yang_login_diarahkan_ke_dashboard_ustadz(): void
    {
        $ustadz = User::factory()->create(['role' => UserRole::Ustadz]);

        $response = $this->post(route('login.attempt'), [
            'nip_nis' => $ustadz->nip_nis,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('ustadz.dashboard'));
    }

    public function test_siswa_yang_login_diarahkan_ke_dashboard_siswa(): void
    {
        $siswa = User::factory()->create(['role' => UserRole::Siswa]);

        $response = $this->post(route('login.attempt'), [
            'nip_nis' => $siswa->nip_nis,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('siswa.dashboard'));
    }

    public function test_login_dengan_kredensial_salah_mengembalikan_error(): void
    {
        $response = $this->post(route('login.attempt'), [
            'nip_nis' => '999999',
            'password' => 'salah-password',
        ]);

        $response->assertSessionHasErrors('nip_nis');
    }

    // ────────────────────────────────────────────────────────────────────
    // 3. Ustadz menyimpan setoran hafalan siswa binaannya
    // ────────────────────────────────────────────────────────────────────

    public function test_ustadz_dapat_menyimpan_setoran_hafalan_untuk_siswa_binaannya(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $response = $this->actingAs($ustadz)
            ->post(route('ustadz.hafalan.store'), $this->payloadSetoranValid($siswa->id));

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('setoran_hafalan', [
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'Al-Mulk',
            'ayat_awal' => 1,
            'ayat_akhir' => 10,
            'nilai_hafalan' => 85,
        ]);
    }

    public function test_ustadz_tidak_dapat_menyimpan_setoran_untuk_siswa_di_luar_binaannya(): void
    {
        ['ustadz' => $ustadz] = $this->buatHalaqahDenganSiswa();

        // Siswa tanpa halaqah — bukan binaan ustadz ini
        $siswaLain = User::factory()->create([
            'role' => UserRole::Siswa,
            'halaqah_id' => null,
        ]);

        $response = $this->actingAs($ustadz)
            ->post(route('ustadz.hafalan.store'), $this->payloadSetoranValid($siswaLain->id));

        $response->assertForbidden();
    }

    // ────────────────────────────────────────────────────────────────────
    // 4. Validasi input setoran
    // ────────────────────────────────────────────────────────────────────

    public function test_validasi_menolak_nilai_hafalan_di_atas_100(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $payload = $this->payloadSetoranValid($siswa->id);
        $payload['nilai_hafalan'] = 101;

        $response = $this->actingAs($ustadz)
            ->post(route('ustadz.hafalan.store'), $payload);

        $response->assertSessionHasErrors('nilai_hafalan');
    }

    public function test_validasi_menolak_nilai_hafalan_di_bawah_0(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $payload = $this->payloadSetoranValid($siswa->id);
        $payload['nilai_hafalan'] = -1;

        $response = $this->actingAs($ustadz)
            ->post(route('ustadz.hafalan.store'), $payload);

        $response->assertSessionHasErrors('nilai_hafalan');
    }

    public function test_validasi_menolak_ayat_akhir_lebih_kecil_dari_ayat_awal(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $payload = $this->payloadSetoranValid($siswa->id);
        $payload['ayat_awal'] = 10;
        $payload['ayat_akhir'] = 5;

        $response = $this->actingAs($ustadz)
            ->post(route('ustadz.hafalan.store'), $payload);

        $response->assertSessionHasErrors('ayat_akhir');
    }

    public function test_validasi_menolak_field_wajib_yang_kosong_pada_setoran(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $response = $this->actingAs($ustadz)
            ->post(route('ustadz.hafalan.store'), [
                'siswa_id' => $siswa->id,
                // surah, ayat_awal, ayat_akhir, nilai_hafalan, tanggal_setor tidak dikirim
            ]);

        $response->assertSessionHasErrors(['surah', 'ayat_awal', 'ayat_akhir', 'nilai_hafalan', 'tanggal_setor']);
    }

    // ────────────────────────────────────────────────────────────────────
    // 5. Ustadz menyimpan evaluasi murajaah untuk setoran siswa binaannya
    // ────────────────────────────────────────────────────────────────────

    public function test_ustadz_dapat_menyimpan_murajaah_untuk_setoran_siswa_binaannya(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $setoran = SetoranHafalan::create([
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'Al-Mulk',
            'ayat_awal' => 1,
            'ayat_akhir' => 10,
            'nilai_hafalan' => 80,
            'tanggal_setor' => now()->toDateString(),
        ]);

        $response = $this->actingAs($ustadz)
            ->post(route('ustadz.murajaah.store'), [
                'setoran_id' => $setoran->id,
                'nilai_murajaah' => 90,
                'catatan' => 'Sangat baik',
                'tanggal_murajaah' => now()->toDateString(),
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('murajaah', [
            'setoran_id' => $setoran->id,
            'ustadz_id' => $ustadz->id,
            'nilai_murajaah' => 90,
        ]);
    }

    public function test_nilai_hafalan_awal_tidak_ditimpa_setelah_murajaah(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $setoran = SetoranHafalan::create([
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'An-Naba',
            'ayat_awal' => 1,
            'ayat_akhir' => 20,
            'nilai_hafalan' => 70,
            'tanggal_setor' => now()->toDateString(),
        ]);

        $this->actingAs($ustadz)
            ->post(route('ustadz.murajaah.store'), [
                'setoran_id' => $setoran->id,
                'nilai_murajaah' => 95,
                'tanggal_murajaah' => now()->toDateString(),
            ]);

        // nilai_hafalan (setoran awal) TIDAK boleh ditimpa — aturan bisnis DBML
        $this->assertDatabaseHas('setoran_hafalan', [
            'id' => $setoran->id,
            'nilai_hafalan' => 70,
        ]);

        // nilai terkini diambil dari murajaah terakhir melalui accessor
        $this->assertSame(95, $setoran->fresh()->load('murajaahTerakhir')->nilai_terkini);
    }

    public function test_ustadz_tidak_dapat_murajaah_setoran_siswa_di_luar_binaannya(): void
    {
        $ustadz = User::factory()->create(['role' => UserRole::Ustadz]);

        // Halaqah dan siswa milik ustadz LAIN
        ['ustadz' => $ustadzLain, 'siswa' => $siswaLain] = $this->buatHalaqahDenganSiswa();

        $setoran = SetoranHafalan::create([
            'siswa_id' => $siswaLain->id,
            'ustadz_id' => $ustadzLain->id,
            'surah' => 'Al-Mulk',
            'ayat_awal' => 1,
            'ayat_akhir' => 10,
            'nilai_hafalan' => 80,
            'tanggal_setor' => now()->toDateString(),
        ]);

        $response = $this->actingAs($ustadz)
            ->post(route('ustadz.murajaah.store'), [
                'setoran_id' => $setoran->id,
                'nilai_murajaah' => 90,
                'tanggal_murajaah' => now()->toDateString(),
            ]);

        $response->assertForbidden();

        $this->assertDatabaseMissing('murajaah', [
            'setoran_id' => $setoran->id,
            'ustadz_id' => $ustadz->id,
        ]);
    }

    public function test_validasi_menolak_nilai_murajaah_di_atas_100(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $setoran = SetoranHafalan::create([
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'Al-Mulk',
            'ayat_awal' => 1,
            'ayat_akhir' => 10,
            'nilai_hafalan' => 80,
            'tanggal_setor' => now()->toDateString(),
        ]);

        $response = $this->actingAs($ustadz)
            ->post(route('ustadz.murajaah.store'), [
                'setoran_id' => $setoran->id,
                'nilai_murajaah' => 101,
                'tanggal_murajaah' => now()->toDateString(),
            ]);

        $response->assertSessionHasErrors('nilai_murajaah');
    }

    public function test_validasi_menolak_nilai_murajaah_di_bawah_0(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $setoran = SetoranHafalan::create([
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'Al-Mulk',
            'ayat_awal' => 1,
            'ayat_akhir' => 10,
            'nilai_hafalan' => 80,
            'tanggal_setor' => now()->toDateString(),
        ]);

        $response = $this->actingAs($ustadz)
            ->post(route('ustadz.murajaah.store'), [
                'setoran_id' => $setoran->id,
                'nilai_murajaah' => -1,
                'tanggal_murajaah' => now()->toDateString(),
            ]);

        $response->assertSessionHasErrors('nilai_murajaah');
    }

    public function test_ustadz_dapat_memperbarui_evaluasi_murajaah_siswa_binaannya(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $setoran = SetoranHafalan::create([
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'Al-Mulk',
            'ayat_awal' => 1,
            'ayat_akhir' => 10,
            'nilai_hafalan' => 80,
            'tanggal_setor' => now()->toDateString(),
        ]);

        $murajaah = Murajaah::create([
            'setoran_id' => $setoran->id,
            'ustadz_id' => $ustadz->id,
            'nilai_murajaah' => 75,
            'tanggal_murajaah' => now()->toDateString(),
        ]);

        $response = $this->actingAs($ustadz)
            ->put(route('ustadz.murajaah.update', $murajaah), [
                'nilai_murajaah' => 88,
                'catatan' => 'Meningkat',
                'tanggal_murajaah' => now()->toDateString(),
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('murajaah', [
            'id' => $murajaah->id,
            'nilai_murajaah' => 88,
        ]);
    }
}
