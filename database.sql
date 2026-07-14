-- =====================================================
-- PrintKita — Schema PostgreSQL + Data Dummy
-- Database: printkita
-- =====================================================

-- Hapus tabel jika sudah ada (urutan: child → parent)
DROP TABLE IF EXISTS detail_pesanan CASCADE;
DROP TABLE IF EXISTS pesanan CASCADE;
DROP TABLE IF EXISTS produk CASCADE;
DROP TABLE IF EXISTS admin CASCADE;

-- =====================================================
-- 1. TABEL ADMIN
-- =====================================================
CREATE TABLE admin (
    id         SERIAL PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,  -- bcrypt hash
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Insert admin default
-- Username: admin | Password: admin123
INSERT INTO admin (username, password) VALUES (
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
    -- Ini hash bcrypt dari "admin123" (password_hash('admin123', PASSWORD_DEFAULT))
);

-- =====================================================
-- 2. TABEL PRODUK
-- =====================================================
CREATE TABLE produk (
    id           SERIAL PRIMARY KEY,
    nama_produk  VARCHAR(150)   NOT NULL,
    kategori     VARCHAR(50)    NOT NULL,
    deskripsi    TEXT           DEFAULT '',
    harga        DECIMAL(12,2)  NOT NULL DEFAULT 0,
    satuan       VARCHAR(20)    NOT NULL DEFAULT 'pcs',
    stok_aktif   BOOLEAN        NOT NULL DEFAULT TRUE,
    gambar       VARCHAR(255)   DEFAULT NULL,
    created_at   TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 3. TABEL PESANAN
-- =====================================================
CREATE TABLE pesanan (
    id              SERIAL PRIMARY KEY,
    kode_pesanan    VARCHAR(30)    NOT NULL UNIQUE,
    nama_pelanggan  VARCHAR(100)   NOT NULL,
    no_wa           VARCHAR(25)    NOT NULL,
    alamat_catatan  TEXT           DEFAULT '',
    total_harga     DECIMAL(12,2)  NOT NULL DEFAULT 0,
    status          VARCHAR(30)    NOT NULL DEFAULT 'Menunggu Konfirmasi',
    created_at      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 4. TABEL DETAIL PESANAN
-- =====================================================
CREATE TABLE detail_pesanan (
    id                    SERIAL PRIMARY KEY,
    pesanan_id            INTEGER        NOT NULL REFERENCES pesanan(id) ON DELETE CASCADE,
    produk_id             INTEGER        DEFAULT NULL,
    nama_produk_snapshot  VARCHAR(150)   NOT NULL,
    harga_satuan          DECIMAL(12,2)  NOT NULL DEFAULT 0,
    qty                   INTEGER        NOT NULL DEFAULT 1,
    subtotal              DECIMAL(12,2)  NOT NULL DEFAULT 0
);

-- Index untuk performa query
CREATE INDEX idx_pesanan_kode ON pesanan(kode_pesanan);
CREATE INDEX idx_pesanan_status ON pesanan(status);
CREATE INDEX idx_detail_pesanan_id ON detail_pesanan(pesanan_id);
CREATE INDEX idx_produk_kategori ON produk(kategori);
CREATE INDEX idx_produk_aktif ON produk(stok_aktif);

-- =====================================================
-- DATA DUMMY PRODUK (14 produk)
-- =====================================================
INSERT INTO produk (nama_produk, kategori, deskripsi, harga, satuan, stok_aktif) VALUES

-- Kartu Nama
('Kartu Nama Standard Glossy', 'Kartu Nama',
 'Kartu nama premium dengan finishing glossy. Bahan art paper 260gsm, full color dua sisi. Cocok untuk profesional dan bisnis.',
 45000, 'per 100 pcs', TRUE),

('Kartu Nama Doff Premium', 'Kartu Nama',
 'Kartu nama eksklusif dengan finishing doff laminasi. Memberikan kesan elegan dan profesional. Bahan art carton 310gsm.',
 65000, 'per 100 pcs', TRUE),

('Kartu Nama Spot UV', 'Kartu Nama',
 'Kartu nama mewah dengan efek spot UV pada logo dan teks tertentu. Kombinasi doff dan glossy yang memukau.',
 95000, 'per 100 pcs', TRUE),

-- Banner & Spanduk
('Banner Flexi Indoor', 'Banner & Spanduk',
 'Banner flexi untuk penggunaan indoor. Resolusi tinggi 720 dpi, warna tajam dan tahan lama. Termasuk mata ayam.',
 35000, 'per m²', TRUE),

('Spanduk Outdoor', 'Banner & Spanduk',
 'Spanduk bahan flexi Cina 280gsm untuk outdoor. Tahan hujan dan sinar matahari. Finishing jahit pinggir + mata ayam.',
 28000, 'per m²', TRUE),

('X-Banner Stand', 'Banner & Spanduk',
 'Paket X-Banner lengkap: cetak + stand. Ukuran 60x160cm, bahan flexi premium. Mudah dipasang dan portable.',
 85000, 'per set', TRUE),

-- Stiker
('Stiker Vinyl Diecut', 'Stiker',
 'Stiker vinyl tahan air dengan cutting presisi sesuai bentuk desain. Cocok untuk branding produk, laptop, dan helm.',
 5000, 'per lembar', TRUE),

('Stiker Label Produk', 'Stiker',
 'Stiker label untuk kemasan produk UMKM. Bahan chromo/vinyl, finishing doff/glossy. Minimum order 100 pcs.',
 350, 'per pcs', TRUE),

-- Undangan
('Undangan Pernikahan Hardcover', 'Undangan',
 'Undangan pernikahan premium hardcover. Desain eksklusif, emboss, hot print emas. Termasuk amplop dan pita.',
 12000, 'per pcs', TRUE),

('Undangan Softcover Elegan', 'Undangan',
 'Undangan softcover dengan desain modern dan elegan. Art paper 260gsm, full color. Termasuk amplop.',
 4500, 'per pcs', TRUE),

-- Dokumen & Fotocopy
('Print Dokumen A4 Warna', 'Dokumen & Fotocopy',
 'Cetak dokumen A4 full color. Bahan HVS 80gsm. Cocok untuk laporan, proposal, dan presentasi.',
 1500, 'per lembar', TRUE),

('Fotocopy Hitam Putih A4', 'Dokumen & Fotocopy',
 'Fotocopy hitam putih kertas A4 HVS 70gsm. Cepat dan hemat untuk kebutuhan sehari-hari.',
 300, 'per lembar', TRUE),

-- Merchandise
('Mug Custom Full Print', 'Merchandise',
 'Mug keramik putih 11oz dengan cetak full color menggunakan teknik sublimasi. Tahan cuci, warna tidak pudar.',
 35000, 'per pcs', TRUE),

('Tote Bag Canvas Custom', 'Merchandise',
 'Tote bag canvas premium dengan sablon DTF full color. Bahan tebal, jahitan rapi. Ukuran 35x40cm.',
 45000, 'per pcs', TRUE);

-- =====================================================
-- DATA DUMMY PESANAN (3 pesanan contoh)
-- =====================================================
INSERT INTO pesanan (kode_pesanan, nama_pelanggan, no_wa, alamat_catatan, total_harga, status) VALUES
('PKT-20260710-00001', 'Budi Santoso', '081234567890',
 'Jl. Merdeka No. 123, Surabaya. Catatan: desain sudah dikirim via WA.',
 155000, 'Menunggu Konfirmasi'),

('PKT-20260711-00002', 'Siti Nurhaliza', '085678901234',
 'Jl. Pahlawan No. 45, Malang',
 240000, 'Diproses'),

('PKT-20260712-00003', 'Ahmad Dhani', '087890123456',
 'Jl. Sudirman No. 78, Jakarta Selatan',
 85000, 'Selesai');

-- Detail pesanan #1 (Budi)
INSERT INTO detail_pesanan (pesanan_id, produk_id, nama_produk_snapshot, harga_satuan, qty, subtotal) VALUES
(1, 1, 'Kartu Nama Standard Glossy', 45000, 2, 90000),
(1, 2, 'Kartu Nama Doff Premium', 65000, 1, 65000);

-- Detail pesanan #2 (Siti)
INSERT INTO detail_pesanan (pesanan_id, produk_id, nama_produk_snapshot, harga_satuan, qty, subtotal) VALUES
(2, 9, 'Undangan Pernikahan Hardcover', 12000, 20, 240000);

-- Detail pesanan #3 (Ahmad)
INSERT INTO detail_pesanan (pesanan_id, produk_id, nama_produk_snapshot, harga_satuan, qty, subtotal) VALUES
(3, 6, 'X-Banner Stand', 85000, 1, 85000);
