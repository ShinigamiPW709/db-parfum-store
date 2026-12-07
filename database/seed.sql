-- ============================================
-- Parfum Store - Seed Data
-- ============================================
-- Jalankan file ini SETELAH schema.sql untuk
-- mengisi data awal (dummy/sample)
-- ============================================

USE parfum_store;

-- ============================================
-- PENGGUNA (Admin)
-- ============================================
-- Plaintext password: admin123
-- Bcrypt hash: $2y$10$HzeGHwI6TNUvBOQReYUF9eG5IHotFMVMACX5Hk1Wv7MLCABKGJeSG

INSERT INTO pengguna (nama, username, password, role) VALUES
('Super Administrator', 'admin', '$2y$10$HzeGHwI6TNUvBOQReYUF9eG5IHotFMVMACX5Hk1Wv7MLCABKGJeSG', 'super_admin');

-- ============================================
-- KATEGORI
-- ============================================
-- Brand (kategori_id 1-3)
INSERT INTO kategori (nama_kategori, jenis) VALUES
('Mykonos', 'brand'),
('Velixir', 'brand'),
('HMNS', 'brand');

-- Gender (kategori_id 4-6)
INSERT INTO kategori (nama_kategori, jenis) VALUES
('Pria', 'gender'),
('Wanita', 'gender'),
('Unisex', 'gender');

-- Kemasan (kategori_id 7-8)
INSERT INTO kategori (nama_kategori, jenis) VALUES
('Original', 'kemasan'),
('Decant', 'kemasan');

-- ============================================
-- PRODUK (10 produk, tersebar di 3 brand)
-- ============================================
-- Semua produk dibuat oleh pengguna_id = 1 (super_admin)

-- === MYKONOS (kategori_id = 1) ===
INSERT INTO produk (kategori_id, pengguna_id, nama_parfum, brand, deskripsi_aroma, gambar, status) VALUES
(1, 1, 'Mykonos Santorini Blue',  'Mykonos', 'Top: Bergamot, Lemon  |  Middle: Lavender, Marine Accord  |  Base: White Musk, Ambergris, Cedarwood', 'santorini-blue.jpg', 'aktif'),
(1, 1, 'Mykonos Aegean Night',    'Mykonos', 'Top: Black Pepper, Pink Pepper  |  Middle: Oud, Saffron  |  Base: Amber, Leather, Vetiver', 'aegean-night.jpg', 'aktif'),
(1, 1, 'Mykonos Olive Garden',    'Mykonos', 'Top: Green Apple, Grapefruit  |  Middle: Olive Blossom, Jasmine  |  Base: Sandalwood, Tonka Bean, Moss', 'olive-garden.jpg', 'aktif');

-- === VELIXIR (kategori_id = 2) ===
INSERT INTO produk (kategori_id, pengguna_id, nama_parfum, brand, deskripsi_aroma, gambar, status) VALUES
(2, 1, 'Velixir Midnight Orchid',  'Velixir', 'Top: Bergamot, Blood Orange  |  Middle: Black Orchid, Tuberose  |  Base: Dark Chocolate, Patchouli, Vanilla', 'midnight-orchid.jpg', 'aktif'),
(2, 1, 'Velixir Amber Elixir',     'Velixir', 'Top: Mandarin, Cinnamon  |  Middle: Rose, Jasmine Sambac  |  Base: Amber, Benzoin, Musk', 'amber-elixir.jpg', 'aktif'),
(2, 1, 'Velixir Blanc de Coton',   'Velixir', 'Top: Aldehydes, Pear  |  Middle: Cotton Flower, Peony, Lily of the Valley  |  Base: White Cedar, Cashmeran, Soft Musk', 'blanc-de-coton.jpg', 'aktif'),
(2, 1, 'Velixir Oud Royale',       'Velixir', 'Top: Saffron, Cardamom  |  Middle: Bulgarian Rose, Oud  |  Base: Sandalwood, Amber, Leather', 'oud-royale.jpg', 'aktif');

-- === HMNS (kategori_id = 3) ===
INSERT INTO produk (kategori_id, pengguna_id, nama_parfum, brand, deskripsi_aroma, gambar, status) VALUES
(3, 1, 'HMNS Are We There Yet',    'HMNS', 'Top: Grapefruit, Yuzu  |  Middle: Neroli, White Tea  |  Base: Cedarwood, Vetiver, Ambroxan', 'are-we-there-yet.jpg', 'aktif'),
(3, 1, 'HMNS Not Your Baby',       'HMNS', 'Top: Pink Pepper, Raspberry  |  Middle: Peony, Turkish Rose  |  Base: Cashmeran, Musk, Praline', 'not-your-baby.jpg', 'aktif'),
(3, 1, 'HMNS Funtastic',           'HMNS', 'Top: Lemon, Green Apple, Blackcurrant  |  Middle: Freesia, Magnolia  |  Base: White Musk, Blonde Wood, Skin Accord', 'funtastic.jpg', 'aktif');

-- ============================================
-- PRODUK_KATEGORI (Brand + Gender + Kemasan)
-- ============================================
INSERT INTO produk_kategori (produk_id, kategori_id) VALUES
(1, 1), (1, 4), (1, 7), (1, 8),
(2, 1), (2, 4), (2, 7), (2, 8),
(3, 1), (3, 6), (3, 8),
(4, 2), (4, 5), (4, 7), (4, 8),
(5, 2), (5, 5), (5, 7), (5, 8),
(6, 2), (6, 6), (6, 8),
(7, 2), (7, 4), (7, 7), (7, 8),
(8, 3), (8, 6), (8, 7), (8, 8),
(9, 3), (9, 5), (9, 7), (9, 8),
(10, 3), (10, 6), (10, 7), (10, 8);

-- ============================================
-- VARIAN (3-4 ukuran per produk)
-- ============================================

-- Produk 1: Mykonos Santorini Blue
INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES
(1,  5,  35000.00),
(1, 10,  60000.00),
(1, 30, 150000.00),
(1, 50, 230000.00);

-- Produk 2: Mykonos Aegean Night
INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES
(2,  5,  40000.00),
(2, 10,  70000.00),
(2, 30, 175000.00),
(2, 50, 270000.00);

-- Produk 3: Mykonos Olive Garden
INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES
(3,  5,  35000.00),
(3, 10,  60000.00),
(3, 30, 155000.00);

-- Produk 4: Velixir Midnight Orchid
INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES
(4,  5,  45000.00),
(4, 10,  80000.00),
(4, 30, 195000.00),
(4, 50, 300000.00);

-- Produk 5: Velixir Amber Elixir
INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES
(5,  5,  42000.00),
(5, 10,  75000.00),
(5, 30, 185000.00),
(5, 50, 285000.00);

-- Produk 6: Velixir Blanc de Coton
INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES
(6,  5,  38000.00),
(6, 10,  65000.00),
(6, 30, 165000.00);

-- Produk 7: Velixir Oud Royale
INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES
(7,  5,  55000.00),
(7, 10,  95000.00),
(7, 30, 245000.00),
(7, 50, 380000.00);

-- Produk 8: HMNS Are We There Yet
INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES
(8,  5,  38000.00),
(8, 10,  68000.00),
(8, 30, 170000.00),
(8, 50, 260000.00);

-- Produk 9: HMNS Not Your Baby
INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES
(9,  5,  38000.00),
(9, 10,  68000.00),
(9, 30, 170000.00),
(9, 50, 260000.00);

-- Produk 10: HMNS Funtastic
INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES
(10,  5,  35000.00),
(10, 10,  62000.00),
(10, 30, 158000.00);

-- ============================================
-- STOK (1 baris per varian)
-- ============================================
-- varian_id 1-4: Santorini Blue
INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES
(1,  50, 5),
(2,  40, 5),
(3,  25, 3),
(4,  15, 3);

-- varian_id 5-8: Aegean Night
INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES
(5,  45, 5),
(6,  35, 5),
(7,  20, 3),
(8,  12, 3);

-- varian_id 9-11: Olive Garden
INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES
(9,  55, 5),
(10, 42, 5),
(11, 18, 3);

-- varian_id 12-15: Midnight Orchid
INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES
(12, 30, 5),
(13, 28, 5),
(14, 15, 3),
(15, 10, 3);

-- varian_id 16-19: Amber Elixir
INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES
(16, 38, 5),
(17, 32, 5),
(18, 20, 3),
(19, 14, 3);

-- varian_id 20-22: Blanc de Coton
INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES
(20, 48, 5),
(21, 36, 5),
(22, 22, 3);

-- varian_id 23-26: Oud Royale
INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES
(23, 25, 5),
(24, 20, 5),
(25, 12, 3),
(26,  8, 3);

-- varian_id 27-30: Are We There Yet
INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES
(27, 60, 5),
(28, 50, 5),
(29, 30, 3),
(30, 20, 3);

-- varian_id 31-34: Not Your Baby
INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES
(31, 55, 5),
(32, 45, 5),
(33, 28, 3),
(34, 18, 3);

-- varian_id 35-37: Funtastic
INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES
(35, 65, 5),
(36, 52, 5),
(37, 30, 3);

-- ============================================
-- PELANGGAN (3 dummy)
-- ============================================
-- Plaintext password: pelanggan123
-- Bcrypt hash: $2y$10$Eu8m908aw7Sd0esNnmZr9.q3HfayzOhs1Q6pYhx0oDnV2zC6yvQo.

INSERT INTO pelanggan (nama, email, password, no_telepon, alamat) VALUES
('Rina Kartika',   'rina.kartika@email.com',   '$2y$10$Eu8m908aw7Sd0esNnmZr9.q3HfayzOhs1Q6pYhx0oDnV2zC6yvQo.', '081234567890', 'Jl. Melati No. 12, Menteng, Jakarta Pusat 10310'),
('Budi Prasetyo',  'budi.prasetyo@email.com',  '$2y$10$Eu8m908aw7Sd0esNnmZr9.q3HfayzOhs1Q6pYhx0oDnV2zC6yvQo.', '085678901234', 'Jl. Kenanga Raya No. 45, Bandung 40115'),
('Siti Nurhaliza',  'siti.nurhaliza@email.com', '$2y$10$Eu8m908aw7Sd0esNnmZr9.q3HfayzOhs1Q6pYhx0oDnV2zC6yvQo.', '087890123456', 'Jl. Diponegoro No. 78, Surabaya 60241');

-- ============================================
-- PROMO (2 aktif)
-- ============================================
INSERT INTO promo (kode_promo, jenis_diskon, nilai_diskon, tanggal_berakhir) VALUES
('PARFUM20',  'persen',  20.00, '2027-03-31'),
('HEMAT50K',  'nominal', 50000.00, '2027-06-30');

-- ============================================
-- TESTIMONI (6 testimoni dummy)
-- ============================================
INSERT INTO testimoni (pelanggan_id, produk_id, isi_testimoni, rating) VALUES
(1, 1, 'Santorini Blue wanginya fresh banget! Cocok buat daily, longevity-nya juga lumayan tahan 6-7 jam. Suka banget aroma marine-nya, berasa lagi di pantai.', 5),
(1, 4, 'Midnight Orchid ini dark and elegant. Buat dinner date pas banget, sillage-nya kuat tapi nggak bikin pusing. Packaging-nya juga mewah.', 5),
(2, 8, 'Are We There Yet aromanya versatile banget, bisa dipake ke kantor maupun hangout. White tea-nya bikin kalem, citrus-nya bikin seger. Worth it!', 4),
(2, 7, 'Oud Royale ini premium sih. Oud-nya nggak terlalu sharp, balance sama rose-nya. Harga emang agak mahal tapi worth every penny.', 5),
(3, 9, 'Not Your Baby cocok buat cewek yang suka aroma manis tapi nggak lebay. Raspberry sama praline-nya bikin wangi kayak dessert. Suka!', 4),
(3, 10, 'Funtastic ini namanya sesuai, fun dan fresh! Enak buat sehari-hari. Harganya juga ramah kantong. Bakal repurchase yang 30ml.', 4);
