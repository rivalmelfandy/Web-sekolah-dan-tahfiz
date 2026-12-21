# Web Profil Sekolah & Sistem Monitoring Tahfiz Digital (TahfizKu)

Proyek kolaborasi tim (September – Desember 2026) untuk **SMA IT Al-Fadhilah Pekanbaru** yang menggabungkan portal profil sekolah dan informasi SPMB dengan sistem pemantauan hafalan Al-Qur'an siswa secara terpadu. Seluruh anggota tim terlibat secara kolaboratif di setiap fase perancangan, pengembangan, hingga pengujian.

---

## Fitur Utama

### 1. Portal Profil Sekolah & Informasi SPMB
- **Beranda, Akademik, & SPMB** (`/`, `/akademik`, `/spmb`): Menampilkan profil sekolah, visi-misi, program unggulan, ekstrakurikuler, prestasi siswa, serta alur dan syarat Sistem Penerimaan Murid Baru (SPMB).

### 2. Autentikasi & Hak Akses Berbasis Peran (RBAC)
- Login menggunakan **NIP/NIS** dan kata sandi (bcrypt) dengan pembatasan percobaan login (`throttle:login`), tanpa registrasi publik.
- Pemisahan akses melalui middleware `role` untuk tiga peran: **Admin**, **Ustadz**, dan **Siswa**.

### 3. Manajemen Halaqah, Pengguna, & Target Hafalan
- **Admin**: Mengelola data pengguna (Admin, Ustadz, Siswa), kelompok halaqah beserta ustadz pembimbing dan anggota siswa, serta memantau rekap dan laporan tahfiz.
- **Ustadz**: Menetapkan, memperbarui, dan menandai selesai target hafalan siswa binaan.

### 4. Setoran Hafalan, Murajaah, & Baca Mushaf
- **Setoran & Murajaah**: Pencatatan hafalan baru dan evaluasi pengulangan hafalan (*murajaah*) dengan skala penilaian `Lancar`, `Kurang Lancar`, dan `Tidak Lancar`.
- **Baca Mushaf Terintegrasi**: Ustadz dapat membuka teks ayat Al-Qur'an secara langsung saat menyimak setoran melalui integrasi API **EQuran.id**.
- **Portal Siswa**: Siswa dapat memantau progres hafalan, target aktif, dan riwayat setoran maupun murajaah.

### 5. Cetak Kartu Laporan PDF
- Admin dapat mencetak kartu laporan hafalan siswa langsung dari halaman detail laporan berbasis CSS `@media print` dan `window.print()`.

---

## Tech Stack

| Kategori | Teknologi & Versi |
| :--- | :--- |
| **Bahasa & Framework** | PHP `^8.4`, Laravel `^13.17` |
| **Database** | MySQL (5 tabel utama: `users`, `halaqah`, `setoran_hafalan`, `murajaah`, `target_hafalan`) |
| **Frontend & UI** | Blade Templates, Bootstrap `5.3.3` (CDN), Bootstrap Icons `1.11.3` (CDN), Vanilla JS, CSS Kustom |
| **Asset Bundler & Tooling** | Vite `^8.0.0`, Tailwind CSS `^4.0.0` (`@tailwindcss/vite`), Laravel Vite Plugin `^3.1` |
| **API Eksternal** | EQuran.id API (Baca Mushaf Al-Qur'an) |

---

## Prasyarat & Cara Menjalankan di Lokal

### Prasyarat
- **PHP** >= 8.4 (beserta ekstensi standar Laravel seperti `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`)
- **Composer**
- **Node.js & NPM**
- **MySQL**

### Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/rivalmelfandy/Web-sekolah-dan-tahfiz.git
   cd Web-sekolah-dan-tahfiz
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Salin file environment & generate application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database MySQL & akun Admin awal pada `.env`**
   Buat database baru di MySQL (misalnya `tahfiz_ku`), lalu sesuaikan konfigurasi berikut di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tahfiz_ku
   DB_USERNAME=root
   DB_PASSWORD=

   ADMIN_DEFAULT_NIP=admin001
   ADMIN_DEFAULT_PASSWORD=password_lokal_anda
   ```

5. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan server pengembangan**
   Buka dua terminal terpisah untuk menjalankan backend Laravel dan asset bundler Vite:
   ```bash
   php artisan serve
   ```
   ```bash
   npm run dev
   ```
   Aplikasi dapat diakses melalui `http://127.0.0.1:8000` (atau sesuai `APP_URL`).

---

## Akun Awal / Seeder

Seeder (`DatabaseSeeder.php`) hanya membuat **1 akun Admin awal** berdasarkan nilai `ADMIN_DEFAULT_NIP` dan `ADMIN_DEFAULT_PASSWORD` yang Anda isi di file `.env` (hanya untuk kebutuhan pengujian lokal).

| Role | NIP/NIS | Password |
| :--- | :--- | :--- |
| **Admin** | Sesuai `ADMIN_DEFAULT_NIP` di `.env` | Sesuai `ADMIN_DEFAULT_PASSWORD` di `.env` |

> **Catatan:** Akun **Ustadz** dan **Siswa** belum dibuat otomatis oleh seeder. Setelah berhasil login sebagai Admin, Anda dapat menambahkan akun Ustadz, Siswa, dan Halaqah langsung melalui menu **Pengguna** dan **Halaqah** di Dashboard Admin.

---

## Cuplikan Tampilan (Screenshot)

Tambahkan file gambar tangkapan layar ke folder `docs/` lalu sesuaikan tautan berikut agar tampil di halaman repository:

```markdown
![Halaman Beranda Sekolah](docs/beranda.png)
![Dashboard Monitoring Tahfiz](docs/dashboard-tahfiz.png)
![Kartu Laporan Hafalan](docs/laporan-tahfiz.png)
```

- *Placeholder: Halaman Beranda & SPMB* (`docs/beranda.png`)
- *Placeholder: Dashboard Admin / Ustadz / Siswa* (`docs/dashboard-tahfiz.png`)
- *Placeholder: Cetak Kartu Laporan Tahfiz* (`docs/laporan-tahfiz.png`)

*(Diagram relasi basis data tersedia pada [docs/erd.png](docs/erd.png)).*

---

## Tautan & Kredit

- **Instansi Studi Kasus:** SMA IT Al-Fadhilah Pekanbaru
- **Tujuan Pengembangan:** Proyek kolaborasi akademik dan studi kasus pengembangan Sistem Informasi Sekolah & Monitoring Tahfiz Digital.
- **Lisensi:** Dikembangkan untuk keperluan akademik/studi kasus.
