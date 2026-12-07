# Implementasi Filter Periode & Mekanisme Pergantian Periode Baru

## 📋 Ringkasan

Implementasi ini menambahkan fitur **Filter Periode (Tahun Ajaran & Semester)** dan **Mekanisme Pergantian Periode Baru** pada aplikasi monitoring tahfiz SMA IT Al-Fadhilah Pekanbaru. Dengan fitur ini, Admin dapat:

1. Mengelola periode/semester aktif (contoh: TA 2026/2027 - Semester Ganjil)
2. Memfilter data dashboard dan rekap berdasarkan periode tertentu
3. Memulai periode baru tanpa menghapus riwayat data periode sebelumnya
4. Melihat data secara bersih (mulai dari 0) saat periode baru diaktifkan

---

## 🗂️ File yang Dibuat/Diubah

### 1. **Migration (Database Schema)**

#### File Baru:
- `database/migrations/2026_12_07_002828_create_periodes_table.php`
  - Membuat tabel `periodes` dengan kolom:
    - `id` (bigint unsigned, PK)
    - `tahun_ajaran` (varchar(9), contoh: "2026/2027")
    - `semester` (enum: "Ganjil", "Genap")
    - `is_active` (boolean, default: false)
    - `created_at`, `updated_at`
  - Index pada `is_active`
  - Unique constraint pada kombinasi `tahun_ajaran` + `semester`

- `database/migrations/2026_12_07_004951_add_periode_id_to_transaction_tables.php`
  - Menambahkan kolom `periode_id` (bigint unsigned, nullable, FK) ke tabel:
    - `setoran_hafalan`
    - `murajaah`
    - `target_hafalan`
  - Foreign key constraint ke tabel `periodes` dengan `ON DELETE CASCADE`

#### File SQL Manual (untuk phpMyAdmin):
- `database/migrations/manual_sql_queries.sql`
  - Berisi query SQL mentah untuk:
    - `CREATE TABLE periodes`
    - `ALTER TABLE` untuk menambahkan kolom `periode_id` ke 3 tabel transaksi
    - `INSERT` data periode awal (opsional)
  - **Gunakan file ini jika tidak ada akses terminal/SSH di shared hosting**

### 2. **Model**

#### File yang Diubah:
- `app/Models/Periode.php` (sudah ada)
  - Tambahan relasi `hasMany` ke `SetoranHafalan`, `Murajaah`, `TargetHafalan`
  - Accessor `getLabelAttribute()` untuk format "TA 2026/2027 – Semester Ganjil"
  - Scope `aktif()` untuk query periode aktif
  - Helper static `aktif()` untuk mendapatkan periode aktif

- `app/Models/SetoranHafalan.php`
  - Tambah relasi `belongsTo(Periode::class, 'periode_id')`

- `app/Models/Murajaah.php`
  - Tambah relasi `belongsTo(Periode::class, 'periode_id')`

- `app/Models/TargetHafalan.php`
  - Tambah relasi `belongsTo(Periode::class, 'periode_id')`

### 3. **Controller**

#### File yang Diubah:

**Admin:**
- `app/Http/Controllers/Admin/DashboardController.php`
  - Tambah filter `periode_id` dari request
  - Default ke periode aktif jika tidak ada filter
  - Semua query data di-filter berdasarkan `periode_id`
  - Pass variabel `$periodeList` dan `$periodeSelected` ke view

- `app/Http/Controllers/Admin/RekapTahfidzController.php`
  - Sudah diimplementasi filter periode berdasarkan tabel `periodes`
  - Query setoran, murajaah, dan target di-filter berdasarkan `periode_id`

- `app/Http/Controllers/Admin/LaporanTahfizController.php`
  - Sudah diimplementasi filter periode berdasarkan tabel `periodes`
  - Method `index()` dan `show()` mendukung parameter `periode_id`

- `app/Http/Controllers/Admin/PeriodeController.php` (sudah ada)
  - Method `store()`: Tambah periode baru
  - Method `aktifkan()`: Aktifkan periode tertentu (nonaktifkan periode lain)
  - Method `nonaktifkan()`: Nonaktifkan periode

**Ustadz:**
- `app/Http/Controllers/Ustadz/HafalanController.php`
  - Method `store()`: Auto-fill `periode_id` dengan `Periode::aktif()?->id`

- `app/Http/Controllers/Ustadz/MurajaahController.php`
  - Method `store()`: Auto-fill `periode_id` dengan `Periode::aktif()?->id`

- `app/Http/Controllers/Ustadz/TargetController.php`
  - Method `store()`: Auto-fill `periode_id` dengan `Periode::aktif()?->id`

### 4. **View (Blade Templates)**

#### File Baru:
- `resources/views/admin/_modal_periode.blade.php`
  - Modal untuk mengelola periode (tambah, aktifkan, nonaktifkan)
  - Form tambah periode baru dengan validasi
  - Tabel daftar periode dengan status aktif/nonaktif
  - Tombol aksi untuk aktifkan/nonaktifkan periode

#### File yang Diubah:
- `resources/views/admin/dashboard.blade.php`
  - Tambah dropdown filter periode di header hero
  - Filter otomatis submit saat periode dipilih

- `resources/views/admin/rekap-tahfidz.blade.php`
  - Sudah ada dropdown filter periode
  - Tambah tombol "Kelola Periode" untuk membuka modal

- `resources/views/admin/laporan-tahfiz/index.blade.php`
  - Update filter periode menggunakan data dari tabel `periodes` (bukan hardcoded)
  - Link "Lihat Detail" mengirimkan parameter `periode_id`

- `resources/views/admin/laporan-tahfiz/show.blade.php`
  - Update dropdown filter periode menggunakan data dari tabel `periodes`
  - Link "Kembali" mengirimkan parameter `periode_id`

### 5. **Routing**

Routing untuk PeriodeController sudah ada di `routes/web.php`:
```php
Route::post('periodes', [AdminPeriodeController::class, 'store'])
    ->name('periodes.store');
Route::post('periodes/{periode}/aktifkan', [AdminPeriodeController::class, 'aktifkan'])
    ->name('periodes.aktifkan');
Route::post('periodes/{periode}/nonaktifkan', [AdminPeriodeController::class, 'nonaktifkan'])
    ->name('periodes.nonaktifkan');
```

### 6. **Seeder**

#### File Baru:
- `database/seeders/PeriodeSeeder.php`
  - Seed data periode awal "TA 2026/2027 - Semester Ganjil" sebagai periode aktif
  - Jalankan dengan: `php artisan db:seed --class=PeriodeSeeder`

---

## 🚀 Cara Instalasi

### A. **Jika Memiliki Akses Terminal/SSH (Local/Server dengan SSH)**

1. **Jalankan Migration:**
   ```bash
   php artisan migrate
   ```

2. **Jalankan Seeder (Opsional - Membuat Periode Awal):**
   ```bash
   php artisan db:seed --class=PeriodeSeeder
   ```

3. **Clear Cache (Jika Perlu):**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   php artisan view:clear
   ```

### B. **Jika TIDAK Ada Akses Terminal (Shared Hosting InfinityFree)**

1. **Login ke phpMyAdmin** melalui cPanel/Control Panel hosting Anda

2. **Pilih Database** aplikasi tahfiz-yuk

3. **Jalankan Query SQL Manual** satu per satu dari file:
   `database/migrations/manual_sql_queries.sql`

   **Urutan eksekusi:**
   - Query #1: Buat tabel `periodes`
   - Query #2: ALTER TABLE `setoran_hafalan` (tambah kolom `periode_id`)
   - Query #3: ALTER TABLE `murajaah` (tambah kolom `periode_id`)
   - Query #4: ALTER TABLE `target_hafalan` (tambah kolom `periode_id`)
   - Query #5: INSERT periode awal (opsional, sesuaikan tahun ajaran)

4. **Verifikasi**:
   - Cek tabel `periodes` sudah terbuat dengan 1 data periode aktif
   - Cek kolom `periode_id` sudah ada di tabel `setoran_hafalan`, `murajaah`, `target_hafalan`

---

## 📖 Cara Penggunaan

### **Untuk Admin:**

#### 1. **Mengelola Periode**

1. Masuk ke halaman **Rekap Tahfidz** atau **Dashboard Rekap**
2. Klik tombol **"Kelola Periode"** (hijau, di kanan atas filter)
3. Modal akan terbuka dengan 2 bagian:
   - **Tambah Periode Baru**: Isi tahun ajaran (format: 2026/2027) dan pilih semester
   - **Daftar Periode**: Lihat semua periode yang sudah dibuat dengan status aktif/nonaktif

#### 2. **Mengaktifkan Periode Baru**

1. Di modal "Kelola Periode", klik tombol **"Aktifkan"** pada periode yang diinginkan
2. Periode lama akan otomatis dinonaktifkan
3. Data baru (setoran, murajaah, target) akan dicatat pada periode aktif ini
4. Dashboard dan rekap akan menampilkan data periode aktif secara default

#### 3. **Memfilter Data per Periode**

1. Di halaman **Dashboard Rekap**, **Rekap Tahfidz**, atau **Laporan Tahfiz**
2. Gunakan dropdown **"Periode"** untuk memilih periode tertentu
3. Data akan otomatis ter-filter sesuai periode yang dipilih
4. Badge/label menunjukkan periode yang sedang difilter

#### 4. **Melihat Detail Siswa per Periode**

1. Di halaman **Laporan Tahfiz**, pilih periode dari dropdown
2. Klik tombol **"Lihat Detail"** pada siswa yang diinginkan
3. Detail riwayat hafalan & murajaah siswa akan ditampilkan sesuai periode yang dipilih

### **Untuk Ustadz:**

Tidak ada perubahan workflow untuk Ustadz. Sistem akan **otomatis**:
- Mengisi `periode_id` saat Ustadz menginput setoran hafalan (Ziyadah)
- Mengisi `periode_id` saat Ustadz menginput murajaah
- Mengisi `periode_id` saat Ustadz mengatur target hafalan

Ustadz tidak perlu memilih periode secara manual. Dashboard Ustadz dan Siswa secara default menampilkan data periode aktif.

---

## 🐛 Perbaikan Bug

### **Bug: Progress 100% untuk Siswa Tanpa Setoran/Target**

**Masalah:**
Siswa yang belum memiliki setoran atau target hafalan menampilkan progress **100%** (seharusnya **0%**).

**Perbaikan:**
Logika perhitungan progress di semua controller (DashboardController, RekapTahfidzController) telah diperbaiki:

```php
// BUG FIX: tanpa target atau tanpa setoran → 0%, bukan 100%
if ($totalAyatTarget <= 0) {
    return 0;
}

$totalAyatDisetor = $siswa->setoranHafalan->sum(
    fn (SetoranHafalan $s): int => max(0, (int) $s->ayat_akhir - (int) $s->ayat_awal + 1)
);

if ($totalAyatDisetor <= 0) {
    return 0;
}

return (int) min(100, round(($totalAyatDisetor / $totalAyatTarget) * 100));
```

**Hasil:**
- Siswa tanpa target/setoran: **0%**
- Siswa dengan setoran tapi tanpa target: **0%**
- Siswa dengan target dan setoran: **% sesuai perhitungan**

---

## ✅ Checklist Implementasi

- [x] Buat tabel `periodes` dengan migration
- [x] Tambah kolom `periode_id` ke tabel transaksi (`setoran_hafalan`, `murajaah`, `target_hafalan`)
- [x] Buat file SQL manual untuk phpMyAdmin (shared hosting)
- [x] Update Model dengan relasi `periode()`
- [x] Buat PeriodeController dengan method `store()`, `aktifkan()`, `nonaktifkan()`
- [x] Update DashboardController dengan filter periode
- [x] Update RekapTahfidzController dengan filter periode
- [x] Update LaporanTahfizController dengan filter periode
- [x] Auto-fill `periode_id` di HafalanController, MurajaahController, TargetController
- [x] Buat modal `_modal_periode.blade.php` untuk manajemen periode
- [x] Update view dashboard dengan dropdown filter periode
- [x] Update view rekap-tahfidz dengan tombol "Kelola Periode"
- [x] Update view laporan-tahfiz (index & show) dengan filter periode
- [x] Perbaiki bug progress 100% untuk siswa tanpa setoran/target
- [x] Buat seeder PeriodeSeeder untuk data awal
- [x] Buat dokumentasi lengkap (file ini)

---

## 📝 Catatan Penting

1. **Periode Aktif:**
   - Hanya boleh ada **1 periode aktif** dalam satu waktu
   - Constraint ini dijaga di level aplikasi (PeriodeController)
   - Saat periode baru diaktifkan, periode lama otomatis nonaktif

2. **Data Lama:**
   - Kolom `periode_id` bersifat **NULLABLE**
   - Data lama yang belum memiliki `periode_id` tetap aman
   - Jika ingin mengaitkan data lama ke periode tertentu, jalankan UPDATE query:
     ```sql
     UPDATE setoran_hafalan SET periode_id = 1 WHERE periode_id IS NULL;
     UPDATE murajaah SET periode_id = 1 WHERE periode_id IS NULL;
     UPDATE target_hafalan SET periode_id = 1 WHERE periode_id IS NULL;
     ```
     (Ganti angka `1` dengan ID periode yang sesuai)

3. **Foreign Key Constraint:**
   - Jika periode dihapus, `periode_id` pada data transaksi akan di-set menjadi `NULL` (`ON DELETE SET NULL`)
   - Data transaksi **TIDAK AKAN TERHAPUS** saat periode dihapus (lebih aman)
   - **Sebaiknya jangan hapus periode** yang sudah memiliki data transaksi
   - Gunakan fitur "Nonaktifkan" daripada menghapus periode

4. **Performance:**
   - Index sudah ditambahkan pada kolom `periode_id` di semua tabel transaksi
   - Index pada `is_active` di tabel `periodes` untuk query periode aktif yang cepat

5. **Validasi:**
   - Tahun ajaran harus format `YYYY/YYYY` dengan selisih tepat 1 tahun
   - Semester hanya boleh "Ganjil" atau "Genap"
   - Kombinasi tahun_ajaran + semester harus unik (tidak boleh duplikat)

---

## 🎯 Fitur Tambahan (Future Enhancement)

Berikut beberapa ide pengembangan lanjutan:

1. **Arsip Otomatis:**
   - Otomatis arsipkan periode lama ke tabel terpisah setelah X bulan

2. **Export Per Periode:**
   - Export data rekap dalam format Excel/PDF per periode

3. **Statistik Komparatif:**
   - Grafik perbandingan capaian antar periode

4. **Reminder Periode Baru:**
   - Notifikasi Admin untuk membuat periode baru menjelang akhir semester

5. **Migrasi Data:**
   - Tool untuk memindahkan data siswa dari periode lama ke periode baru

---

## 📞 Kontak & Support

Jika mengalami kendala dalam implementasi, silakan hubungi:
- **Developer:** [Your Name]
- **Email:** [Your Email]
- **Issue Tracker:** GitHub Repository Issues

---

**Terakhir Diperbarui:** 7 Desember 2026  
**Versi Aplikasi:** Laravel 13 + PHP 8.3+  
**Database:** MySQL 5.7+

---

**Alhamdulillah, semoga fitur ini bermanfaat untuk kemajuan program tahfiz SMA IT Al-Fadhilah Pekanbaru. Barakallahu fiikum!** 🌟
