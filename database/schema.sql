-- ============================================
-- Parfum Store - Database Schema
-- ============================================
-- Jalankan file ini di phpMyAdmin untuk membuat
-- struktur tabel database parfum_store
-- ============================================

CREATE DATABASE IF NOT EXISTS parfum_store
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE parfum_store;

-- ============================================
-- TABEL PENGGUNA (Admin)
-- ============================================
CREATE TABLE pengguna (
  pengguna_id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('super_admin','admin_produk','admin_pesanan') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABEL KATEGORI
-- ============================================
CREATE TABLE kategori (
  kategori_id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  jenis ENUM('brand','gender','kemasan') NOT NULL
);

-- ============================================
-- TABEL PRODUK
-- ============================================
CREATE TABLE produk (
  produk_id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NULL DEFAULT NULL,
  pengguna_id INT NOT NULL,
  nama_parfum VARCHAR(150) NOT NULL,
  brand VARCHAR(100) NOT NULL,
  deskripsi_aroma TEXT NULL,
  gambar VARCHAR(255) NULL,
  status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kategori_id) REFERENCES kategori(kategori_id),
  FOREIGN KEY (pengguna_id) REFERENCES pengguna(pengguna_id)
);

-- ============================================
-- TABEL RELASI PRODUK - KATEGORI (Many-to-Many)
-- ============================================
CREATE TABLE produk_kategori (
  produk_id INT NOT NULL,
  kategori_id INT NOT NULL,
  PRIMARY KEY (produk_id, kategori_id),
  KEY idx_pk_kategori_id (kategori_id),
  FOREIGN KEY (produk_id) REFERENCES produk(produk_id) ON DELETE CASCADE,
  FOREIGN KEY (kategori_id) REFERENCES kategori(kategori_id) ON DELETE RESTRICT
);

-- ============================================
-- TABEL VARIAN
-- ============================================
CREATE TABLE varian (
  varian_id INT AUTO_INCREMENT PRIMARY KEY,
  produk_id INT NOT NULL,
  ukuran_ml INT NOT NULL,
  harga DECIMAL(10,2) NOT NULL,
  berat_gram INT NOT NULL DEFAULT 150,
  FOREIGN KEY (produk_id) REFERENCES produk(produk_id) ON DELETE CASCADE
);

-- ============================================
-- TABEL STOK
-- ============================================
CREATE TABLE stok (
  stok_id INT AUTO_INCREMENT PRIMARY KEY,
  varian_id INT NOT NULL UNIQUE,
  jumlah INT NOT NULL DEFAULT 0,
  batas_minimum INT NOT NULL DEFAULT 5,
  FOREIGN KEY (varian_id) REFERENCES varian(varian_id) ON DELETE CASCADE
);

-- ============================================
-- TABEL PELANGGAN
-- ============================================
CREATE TABLE pelanggan (
  pelanggan_id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  no_telepon VARCHAR(20) NULL,
  alamat TEXT NULL,
  status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABEL PENGATURAN WEBSITE
-- ============================================
CREATE TABLE pengaturan_website (
  `key` VARCHAR(100) NOT NULL PRIMARY KEY,
  `value` TEXT NULL
);

-- ============================================
-- TABEL PROMO
-- ============================================
CREATE TABLE promo (
  promo_id INT AUTO_INCREMENT PRIMARY KEY,
  kode_promo VARCHAR(30) NOT NULL UNIQUE,
  jenis_diskon ENUM('persen','nominal') NOT NULL,
  nilai_diskon DECIMAL(10,2) NOT NULL,
  tanggal_berakhir DATE NOT NULL
);

-- ============================================
-- TABEL PESANAN
-- ============================================
CREATE TABLE pesanan (
  pesanan_id INT AUTO_INCREMENT PRIMARY KEY,
  pelanggan_id INT NOT NULL,
  promo_id INT NULL,
  tanggal_pesan DATETIME NOT NULL,
  status_pesanan ENUM('menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  total_harga DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(pelanggan_id),
  FOREIGN KEY (promo_id) REFERENCES promo(promo_id)
);

-- ============================================
-- TABEL DETAIL PESANAN
-- ============================================
CREATE TABLE detail_pesanan (
  detail_id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL,
  varian_id INT NOT NULL,
  jumlah INT NOT NULL,
  harga_satuan DECIMAL(10,2) NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(pesanan_id) ON DELETE CASCADE,
  FOREIGN KEY (varian_id) REFERENCES varian(varian_id)
);

-- ============================================
-- TABEL PEMBAYARAN
-- ============================================
CREATE TABLE pembayaran (
  pembayaran_id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL UNIQUE,
  metode ENUM('qris','transfer','e_wallet','cod') NOT NULL,
  midtrans_order_id VARCHAR(100) NULL,
  qr_string TEXT NULL,
  status_bayar ENUM('pending','berhasil','gagal','kedaluwarsa') NOT NULL DEFAULT 'pending',
  tanggal_bayar DATETIME NULL,
  expired_at DATETIME NULL,
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(pesanan_id) ON DELETE CASCADE
);

-- ============================================
-- TABEL PENGIRIMAN
-- ============================================
CREATE TABLE pengiriman (
  pengiriman_id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL UNIQUE,
  alamat_tujuan TEXT NOT NULL,
  kurir VARCHAR(50) NOT NULL,
  ongkir DECIMAL(10,2) NOT NULL,
  status_kirim ENUM('menunggu','dikemas','dikirim','diterima') NOT NULL DEFAULT 'menunggu',
  no_resi VARCHAR(100) NULL,
  biteship_order_id VARCHAR(100) NULL,
  courier_code VARCHAR(50) NULL,
  courier_service VARCHAR(50) NULL,
  tracking_link VARCHAR(255) NULL,
  destination_area_id VARCHAR(100) NULL,
  destination_postal_code VARCHAR(20) NULL,
  berat_total_gram INT NULL DEFAULT 0,
  tracking_history TEXT NULL,
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(pesanan_id) ON DELETE CASCADE
);

-- ============================================
-- TABEL TESTIMONI
-- ============================================
CREATE TABLE testimoni (
  testimoni_id INT AUTO_INCREMENT PRIMARY KEY,
  pelanggan_id INT NOT NULL,
  produk_id INT NOT NULL,
  isi_testimoni TEXT NOT NULL,
  rating TINYINT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(pelanggan_id),
  FOREIGN KEY (produk_id) REFERENCES produk(produk_id)
);

-- ============================================
-- TABEL WISHLIST
-- ============================================
CREATE TABLE wishlist (
  wishlist_id INT AUTO_INCREMENT PRIMARY KEY,
  pelanggan_id INT NOT NULL,
  produk_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unik_wishlist (pelanggan_id, produk_id),
  FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(pelanggan_id),
  FOREIGN KEY (produk_id) REFERENCES produk(produk_id)
);

-- ============================================
-- TABEL PENGEMBALIAN / PENUKARAN
-- ============================================
CREATE TABLE pengembalian_penukaran (
  pengembalian_id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL,
  alasan TEXT NOT NULL,
  status ENUM('diajukan','diproses','disetujui','ditolak','selesai') NOT NULL DEFAULT 'diajukan',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(pesanan_id)
);

-- ============================================
-- TABEL PESAN KONTAK
-- ============================================
CREATE TABLE pesan_kontak (
  pesan_id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subjek VARCHAR(200),
  pesan TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABEL BLOG ARTIKEL
-- ============================================
CREATE TABLE blog_artikel (
  artikel_id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  isi TEXT NOT NULL,
  gambar VARCHAR(500),
  pengguna_id INT,
  status ENUM('draft','publikasi') DEFAULT 'draft',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (pengguna_id) REFERENCES pengguna(pengguna_id) ON DELETE SET NULL
);
