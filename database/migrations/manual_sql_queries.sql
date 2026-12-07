-- ======================================================================
-- SQL QUERY MANUAL UNTUK PHPMY ADMIN (SHARED HOSTING INFINITYFREE)
-- ======================================================================
-- File ini berisi query SQL mentah untuk membuat tabel periodes dan
-- menambahkan kolom periode_id ke tabel transaksi.
-- Jalankan query ini secara manual di phpMyAdmin jika Anda tidak
-- memiliki akses SSH/terminal untuk menjalankan migrasi Laravel.
-- ======================================================================

-- 1. BUAT TABEL PERIODES
-- ======================================================================

CREATE TABLE IF NOT EXISTS `periodes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `tahun_ajaran` VARCHAR(9) NOT NULL COMMENT 'Format: 2026/2027',
  `semester` ENUM('Ganjil', 'Genap') NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = aktif, 0 = nonaktif. Hanya 1 periode boleh aktif dalam satu waktu',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  INDEX `periodes_is_active_index` (`is_active`),
  UNIQUE KEY `periodes_tahun_ajaran_semester_unique` (`tahun_ajaran`, `semester`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel untuk manajemen periode/semester aktif';

-- ======================================================================
-- 2. TAMBAHKAN KOLOM PERIODE_ID KE TABEL SETORAN_HAFALAN
-- ======================================================================
-- CATATAN: Jika kolom periode_id sudah ada, lewati query ini.
-- Cek dengan: DESCRIBE setoran_hafalan;

ALTER TABLE `setoran_hafalan`
ADD COLUMN `periode_id` BIGINT UNSIGNED NULL DEFAULT NULL AFTER `ustadz_id`,
ADD INDEX `setoran_hafalan_periode_id_index` (`periode_id`),
ADD CONSTRAINT `setoran_hafalan_periode_id_foreign` 
  FOREIGN KEY (`periode_id`) 
  REFERENCES `periodes` (`id`) 
  ON DELETE SET NULL;

-- ======================================================================
-- 3. TAMBAHKAN KOLOM PERIODE_ID KE TABEL MURAJAAH
-- ======================================================================
-- CATATAN: Jika kolom periode_id sudah ada, lewati query ini.
-- Cek dengan: DESCRIBE murajaah;

ALTER TABLE `murajaah`
ADD COLUMN `periode_id` BIGINT UNSIGNED NULL DEFAULT NULL AFTER `ustadz_id`,
ADD INDEX `murajaah_periode_id_index` (`periode_id`),
ADD CONSTRAINT `murajaah_periode_id_foreign` 
  FOREIGN KEY (`periode_id`) 
  REFERENCES `periodes` (`id`) 
  ON DELETE SET NULL;

-- ======================================================================
-- 4. TAMBAHKAN KOLOM PERIODE_ID KE TABEL TARGET_HAFALAN
-- ======================================================================
-- CATATAN: Jika kolom periode_id sudah ada, lewati query ini.
-- Cek dengan: DESCRIBE target_hafalan;

ALTER TABLE `target_hafalan`
ADD COLUMN `periode_id` BIGINT UNSIGNED NULL DEFAULT NULL AFTER `ustadz_id`,
ADD INDEX `target_hafalan_periode_id_index` (`periode_id`),
ADD CONSTRAINT `target_hafalan_periode_id_foreign` 
  FOREIGN KEY (`periode_id`) 
  REFERENCES `periodes` (`id`) 
  ON DELETE SET NULL;

-- ======================================================================
-- 5. INSERT DATA PERIODE AWAL (OPSIONAL - SESUAIKAN DENGAN KEBUTUHAN)
-- ======================================================================
-- Contoh: Tambahkan periode awal sebagai periode aktif
-- Sesuaikan tahun_ajaran dan semester sesuai kebutuhan Anda

INSERT INTO `periodes` (`tahun_ajaran`, `semester`, `is_active`, `created_at`, `updated_at`)
VALUES ('2026/2027', 'Ganjil', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `is_active` = 1;

-- ======================================================================
-- CATATAN PENTING:
-- ======================================================================
-- 1. Jalankan query ini satu per satu di phpMyAdmin untuk memastikan
--    setiap query berhasil dieksekusi tanpa error.
-- 2. Pastikan backup database Anda sebelum menjalankan query ALTER TABLE.
-- 3. Kolom periode_id bersifat NULLABLE, sehingga data lama yang sudah
--    ada tidak akan error. Data baru akan otomatis terisi periode_id
--    sesuai periode aktif.
-- 4. Jika Anda ingin mengatur data lama agar masuk ke periode tertentu,
--    jalankan UPDATE query setelah periode dibuat:
--
--    UPDATE setoran_hafalan SET periode_id = 1 WHERE periode_id IS NULL;
--    UPDATE murajaah SET periode_id = 1 WHERE periode_id IS NULL;
--    UPDATE target_hafalan SET periode_id = 1 WHERE periode_id IS NULL;
--
--    (Ganti angka 1 dengan ID periode yang sesuai)
-- ======================================================================
