-- ============================================
-- Migrasi: Multi-Kategori Produk (produk_kategori)
-- ============================================
-- Mendukung 1 produk memiliki beberapa kategori
-- (1 Brand, 1 Gender, dan 1 atau lebih Kemasan)
-- ============================================

USE parfum_store;

-- 1. Buat tabel relasi many-to-many produk_kategori
CREATE TABLE IF NOT EXISTS `produk_kategori` (
  `produk_id` INT(11) NOT NULL,
  `kategori_id` INT(11) NOT NULL,
  PRIMARY KEY (`produk_id`, `kategori_id`),
  KEY `idx_pk_kategori_id` (`kategori_id`),
  CONSTRAINT `fk_produk_kategori_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`produk_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_produk_kategori_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`kategori_id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Jadikan produk.kategori_id nullable agar fleksibel (tetap disinkronkan ke kategori utama/brand)
ALTER TABLE `produk`
  MODIFY `kategori_id` INT(11) NULL DEFAULT NULL;

-- 3. Migrasi data kategori_id yang sudah ada di tabel produk ke produk_kategori
INSERT IGNORE INTO `produk_kategori` (`produk_id`, `kategori_id`)
SELECT `produk_id`, `kategori_id`
FROM `produk`
WHERE `kategori_id` IS NOT NULL;

-- 4. Pastikan kategori kemasan dasar (Original & Decant) tersedia
INSERT INTO `kategori` (`nama_kategori`, `jenis`)
SELECT 'Original', 'kemasan'
WHERE NOT EXISTS (
    SELECT 1 FROM `kategori` WHERE `jenis` = 'kemasan' AND LOWER(`nama_kategori`) = 'original'
);

INSERT INTO `kategori` (`nama_kategori`, `jenis`)
SELECT 'Decant', 'kemasan'
WHERE NOT EXISTS (
    SELECT 1 FROM `kategori` WHERE `jenis` = 'kemasan' AND LOWER(`nama_kategori`) = 'decant'
);

-- 5. Isi awal kategori kemasan untuk produk lama berdasarkan ukuran varian (<=30ml Decant, >=35ml Original)
INSERT IGNORE INTO `produk_kategori` (`produk_id`, `kategori_id`)
SELECT DISTINCT v.`produk_id`, k.`kategori_id`
FROM `varian` v
JOIN `kategori` k ON k.`jenis` = 'kemasan' AND LOWER(k.`nama_kategori`) = 'decant'
WHERE v.`ukuran_ml` <= 30;

INSERT IGNORE INTO `produk_kategori` (`produk_id`, `kategori_id`)
SELECT DISTINCT v.`produk_id`, k.`kategori_id`
FROM `varian` v
JOIN `kategori` k ON k.`jenis` = 'kemasan' AND LOWER(k.`nama_kategori`) = 'original'
WHERE v.`ukuran_ml` >= 35;
