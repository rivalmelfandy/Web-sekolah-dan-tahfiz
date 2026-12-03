<?php

namespace Tests\Feature;

use App\Enums\TargetStatus;
use App\Enums\UserRole;
use App\Models\Halaqah;
use App\Models\Murajaah;
use App\Models\SetoranHafalan;
use App\Models\TargetHafalan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian integrasi modul Ustadz: Dashboard, Target Hafalan (CRUD & Tandai Selesai),
 * Setoran Hafalan (overlap, update, delete), serta Murajaah Mandiri & Hapus Murajaah.
 */
class UstadzIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{ustadz: User, halaqah: Halaqah, siswa: User}
     */
    private function buatHalaqahDenganSiswa(): array
    {
        $ustadz = User::factory()->create(['role' => UserRole::Ustadz]);
        $kode = fake()->unique()->numerify('###');
        $halaqah = Halaqah::create([
            'kode_halaqah' => 'HQ-' . $kode,
            'nama_halaqah' => 'Halaqah Al-Fajr ' . $kode,
            'ustadz_id' => $ustadz->id,
            'target_juz' => 'Juz 29 - 30',
        ]);
        $siswa = User::factory()->create([
            'role' => UserRole::Siswa,
            'halaqah_id' => $halaqah->id,
        ]);

        return compact('ustadz', 'halaqah', 'siswa');
    }

    public function test_ustadz_dapat_mengakses_dashboard_dan_halaman_target_hafalan(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $this->actingAs($ustadz)
            ->get(route('ustadz.dashboard'))
            ->assertStatus(200)
            ->assertSee($siswa->nama_lengkap);

        $this->actingAs($ustadz)
            ->get(route('ustadz.target.index', ['siswa_id' => $siswa->id]))
            ->assertStatus(200)
            ->assertSee($siswa->nama_lengkap);
    }

    public function test_ustadz_dapat_menetapkan_target_baru_dan_otomatis_menonaktifkan_target_lama(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $targetLama = TargetHafalan::create([
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah_awal' => 'Juz 30 – Adh-Dhuha (Ayat 1)',
            'surah_akhir' => 'Juz 30 – Adh-Dhuha (Ayat 1)',
            'tanggal_mulai' => now()->subDays(14)->toDateString(),
            'tanggal_akhir' => now()->addDays(14)->toDateString(),
            'status' => TargetStatus::Aktif->value,
        ]);

        $response = $this->actingAs($ustadz)->post(route('ustadz.target.store'), [
            'siswa_id' => $siswa->id,
            'surah_awal' => 'Juz 30 – At-Tin (Ayat 1)',
            'surah_akhir' => 'Juz 30 – At-Tin (Ayat 1)',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_akhir' => now()->addDays(30)->toDateString(),
        ]);

        $response->assertRedirect(route('ustadz.target.index', ['siswa_id' => $siswa->id]));
        $response->assertSessionHasNoErrors();

        $this->assertSame(TargetStatus::Nonaktif, $targetLama->fresh()->status);
        $this->assertDatabaseHas('target_hafalan', [
            'siswa_id' => $siswa->id,
            'surah_awal' => 'Juz 30 – At-Tin (Ayat 1)',
            'status' => TargetStatus::Aktif->value,
        ]);
    }

    public function test_validasi_menolak_target_dengan_urutan_surah_mundur_atau_tanggal_tidak_valid(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        // Surah akhir mendahului surah awal (Al-Insyirah sebelum At-Tin? Tidak, Adh-Dhuha sebelum At-Tin -> balikannya ditolak)
        $responseUrutan = $this->actingAs($ustadz)->post(route('ustadz.target.store'), [
            'siswa_id' => $siswa->id,
            'surah_awal' => 'Juz 30 – At-Tin (Ayat 1)',
            'surah_akhir' => 'Juz 30 – Adh-Dhuha (Ayat 1)',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_akhir' => now()->addDays(7)->toDateString(),
        ]);

        $responseUrutan->assertSessionHasErrors('surah_akhir');

        // Tanggal akhir sebelum tanggal mulai
        $responseTanggal = $this->actingAs($ustadz)->post(route('ustadz.target.store'), [
            'siswa_id' => $siswa->id,
            'surah_awal' => 'Juz 30 – At-Tin (Ayat 1)',
            'surah_akhir' => 'Juz 30 – At-Tin (Ayat 1)',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_akhir' => now()->subDay()->toDateString(),
        ]);

        $responseTanggal->assertSessionHasErrors('tanggal_akhir');
    }

    public function test_ustadz_dapat_memperbarui_menandai_selesai_dan_menghapus_target_siswa_binaannya(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $target = TargetHafalan::create([
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah_awal' => 'Juz 30 – At-Tin (Ayat 1)',
            'surah_akhir' => 'Juz 30 – At-Tin (Ayat 1)',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_akhir' => now()->addDays(14)->toDateString(),
            'status' => TargetStatus::Aktif->value,
        ]);

        // Update target
        $this->actingAs($ustadz)->put(route('ustadz.target.update', $target), [
            'surah_awal' => 'Juz 30 – At-Tin (Ayat 1)',
            'surah_akhir' => 'Juz 30 – Al-Qadr (Ayat 1)',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_akhir' => now()->addDays(21)->toDateString(),
            'status' => TargetStatus::Aktif->value,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame('Juz 30 – Al-Qadr (Ayat 1)', $target->fresh()->surah_akhir);

        // Tandai selesai (mengubah status menjadi Nonaktif sesuai skema DBML)
        $this->actingAs($ustadz)
            ->patch(route('ustadz.target.selesai', $target))
            ->assertRedirect(route('ustadz.target.index', ['siswa_id' => $siswa->id]));

        $this->assertSame(TargetStatus::Nonaktif, $target->fresh()->status);

        // Hapus target
        $this->actingAs($ustadz)
            ->delete(route('ustadz.target.destroy', $target))
            ->assertRedirect(route('ustadz.target.index', ['siswa_id' => $siswa->id]));

        $this->assertDatabaseMissing('target_hafalan', ['id' => $target->id]);
    }

    public function test_ustadz_tidak_dapat_mengelola_target_siswa_di_luar_binaannya(): void
    {
        ['ustadz' => $ustadz] = $this->buatHalaqahDenganSiswa();
        ['ustadz' => $ustadzLain, 'siswa' => $siswaLain] = $this->buatHalaqahDenganSiswa();

        $targetLain = TargetHafalan::create([
            'siswa_id' => $siswaLain->id,
            'ustadz_id' => $ustadzLain->id,
            'surah_awal' => 'Juz 30 – At-Tin (Ayat 1)',
            'surah_akhir' => 'Juz 30 – At-Tin (Ayat 1)',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_akhir' => now()->addDays(14)->toDateString(),
            'status' => TargetStatus::Aktif->value,
        ]);

        $this->actingAs($ustadz)->post(route('ustadz.target.store'), [
            'siswa_id' => $siswaLain->id,
            'surah_awal' => 'Juz 30 – At-Tin (Ayat 1)',
            'surah_akhir' => 'Juz 30 – At-Tin (Ayat 1)',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_akhir' => now()->addDays(14)->toDateString(),
        ])->assertForbidden();

        $this->actingAs($ustadz)->patch(route('ustadz.target.selesai', $targetLain))->assertForbidden();
        $this->actingAs($ustadz)->delete(route('ustadz.target.destroy', $targetLain))->assertForbidden();
    }

    public function test_setoran_menolak_ayat_tumpang_tindih_dan_mendukung_update_serta_hapus(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $setoran = SetoranHafalan::create([
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'Adh-Dhuha',
            'ayat_awal' => 1,
            'ayat_akhir' => 6,
            'nilai_hafalan' => 85,
            'tanggal_setor' => now()->toDateString(),
        ]);

        // Setoran baru yang ayat_awal-nya <= 6 harus ditolak
        $this->actingAs($ustadz)->post(route('ustadz.hafalan.store'), [
            'siswa_id' => $siswa->id,
            'surah' => 'Adh-Dhuha',
            'ayat_awal' => 5,
            'ayat_akhir' => 11,
            'nilai_hafalan' => 88,
            'tanggal_setor' => now()->toDateString(),
        ])->assertSessionHasErrors('ayat_awal');

        // Update setoran
        $this->actingAs($ustadz)->put(route('ustadz.hafalan.update', $setoran), [
            'ayat_awal' => 1,
            'ayat_akhir' => 7,
            'nilai_hafalan' => 92,
            'catatan' => 'Tajwid membaik',
            'tanggal_setor' => now()->toDateString(),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('setoran_hafalan', [
            'id' => $setoran->id,
            'ayat_akhir' => 7,
            'nilai_hafalan' => 92,
        ]);

        // Hapus setoran
        $this->actingAs($ustadz)->delete(route('ustadz.hafalan.destroy', $setoran))->assertRedirect();
        $this->assertDatabaseMissing('setoran_hafalan', ['id' => $setoran->id]);
    }

    public function test_ustadz_dapat_menyimpan_murajaah_mandiri_dan_menghapus_murajaah(): void
    {
        ['ustadz' => $ustadz, 'siswa' => $siswa] = $this->buatHalaqahDenganSiswa();

        $setoran1 = SetoranHafalan::create([
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'An-Naba',
            'ayat_awal' => 1,
            'ayat_akhir' => 15,
            'nilai_hafalan' => 80,
            'tanggal_setor' => now()->subDays(2)->toDateString(),
        ]);
        $setoran2 = SetoranHafalan::create([
            'siswa_id' => $siswa->id,
            'ustadz_id' => $ustadz->id,
            'surah' => 'An-Naba',
            'ayat_awal' => 16,
            'ayat_akhir' => 30,
            'nilai_hafalan' => 82,
            'tanggal_setor' => now()->subDay()->toDateString(),
        ]);

        // Jalur B: Murajaah Mandiri rentang Ayat 10-20 memotong 2 baris setoran
        $response = $this->actingAs($ustadz)->post(route('ustadz.murajaah.store'), [
            'siswa_id' => $siswa->id,
            'surah' => 'An-Naba',
            'ayat_awal' => 10,
            'ayat_akhir' => 20,
            'nilai_murajaah' => 90,
            'catatan' => 'Murajaah gabungan lancar',
            'tanggal_murajaah' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('ustadz.murajaah.index', ['siswa_id' => $siswa->id]));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('murajaah', [
            'setoran_id' => $setoran1->id,
            'ayat_range' => 'Ayat 10–15',
            'nilai_murajaah' => 90,
        ]);
        $this->assertDatabaseHas('murajaah', [
            'setoran_id' => $setoran2->id,
            'ayat_range' => 'Ayat 16–20',
            'nilai_murajaah' => 90,
        ]);

        // Hapus salah satu entri murajaah
        $murajaah = Murajaah::where('setoran_id', $setoran1->id)->firstOrFail();
        $this->actingAs($ustadz)->delete(route('ustadz.murajaah.destroy', $murajaah))->assertRedirect();
        $this->assertDatabaseMissing('murajaah', ['id' => $murajaah->id]);
    }
}
