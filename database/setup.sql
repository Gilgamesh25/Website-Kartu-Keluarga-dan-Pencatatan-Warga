-- Aplikasi Manajemen Data Keluarga & Warga
-- Setup Database

-- Tabel families
CREATE TABLE IF NOT EXISTS `families` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_kk` varchar(16) NOT NULL,
  `alamat` text NOT NULL,
  `rt` varchar(3) DEFAULT NULL,
  `rw` varchar(3) DEFAULT NULL,
  `kelurahan_desa` varchar(50) NOT NULL,
  `kecamatan` varchar(50) NOT NULL,
  `kabupaten_kota` varchar(50) NOT NULL,
  `provinsi` varchar(50) NOT NULL,
  `kode_pos` varchar(5) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `families_nomor_kk_unique` (`nomor_kk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel citizens
CREATE TABLE IF NOT EXISTS `citizens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `family_id` bigint unsigned NOT NULL,
  `nomor_induk` varchar(16) DEFAULT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `hubungan_keluarga` varchar(20) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(20) NOT NULL,
  `pendidikan` varchar(50) DEFAULT NULL,
  `pekerjaan` varchar(50) DEFAULT NULL,
  `status_perkawinan` varchar(20) DEFAULT NULL,
  `kewarganegaraan` varchar(3) DEFAULT 'WNI',
  `nomor_paspor` varchar(20) DEFAULT NULL,
  `nomor_kitas` varchar(20) DEFAULT NULL,
  `nama_ayah` varchar(100) DEFAULT NULL,
  `nama_ibu` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `citizens_nomor_induk_unique` (`nomor_induk`),
  KEY `citizens_family_id_foreign` (`family_id`),
  CONSTRAINT `citizens_family_id_foreign` FOREIGN KEY (`family_id`) REFERENCES `families` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh (optional)
INSERT INTO `families` (`id`, `nomor_kk`, `alamat`, `rt`, `rw`, `kelurahan_desa`, `kecamatan`, `kabupaten_kota`, `provinsi`, `kode_pos`, `created_at`, `updated_at`) VALUES
(1, '3201021234567890', 'Jl. Raya No. 123', '001', '002', 'Desa Sukamaju', 'Kecamatan Sukamaju', 'Kabupaten Bandung', 'Jawa Barat', '40152', NOW(), NOW());

INSERT INTO `citizens` (`family_id`, `nomor_induk`, `nama_lengkap`, `hubungan_keluarga`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pendidikan`, `pekerjaan`, `status_perkawinan`, `kewarganegaraan`, `created_at`, `updated_at`) VALUES
(1, '3201021234567890', 'Budi Santoso', 'Kepala Keluarga', 'L', 'Bandung', '1980-05-15', 'Islam', 'S1', 'Pegawai Swasta', 'Kawin', 'WNI', NOW(), NOW()),
(1, '3201021234567891', 'Siti Aminah', 'Istri', 'P', 'Bandung', '1985-08-20', 'Islam', 'SMA', 'Ibu Rumah Tangga', 'Kawin', 'WNI', NOW(), NOW()),
(1, '3201021234567892', 'Ahmad Santoso', 'Anak', 'L', 'Bandung', '2010-03-10', 'Islam', 'SD', 'Pelajar', 'Belum Kawin', 'WNI', NOW(), NOW());


