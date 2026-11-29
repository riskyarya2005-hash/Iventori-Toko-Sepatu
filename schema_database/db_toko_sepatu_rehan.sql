-- =====================================================================
-- DATABASE: SISTEM INFORMASI PENJUALAN HARIAN TOKO SEPATU REHAN
-- Disusun berdasarkan Dokumen SKPL (Use Case, Skenario, Diagram Kelas)
-- Aktor: Owner, Kasir, Staff Gudang, Sistem
-- =====================================================================

DROP DATABASE IF EXISTS toko_sepatu_rehan;
CREATE DATABASE toko_sepatu_rehan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE toko_sepatu_rehan;

-- =====================================================================
-- 1. TABEL USERS
-- Mendukung otentikasi & hak akses 3 aktor manusia (prekondisi tiap
-- use case: "telah berhasil masuk ke dalam sistem")
-- =====================================================================
CREATE TABLE users (
    id_user         INT AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(50)  NOT NULL UNIQUE,
    password        VARCHAR(255) NOT NULL,               -- simpan hash (bcrypt)
    nama_lengkap    VARCHAR(100) NOT NULL,
    role            ENUM('owner', 'kasir', 'staff_gudang') NOT NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- 2. TABEL PRODUK  (Entity "Produk" - UC-01 Kelola Produk)
-- Atribut mengikuti Rincian Kelas 3.3.3
-- =====================================================================
CREATE TABLE produk (
    id_produk       INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk     VARCHAR(20)  NOT NULL UNIQUE,
    nama_produk     VARCHAR(100) NOT NULL,
    kategori        VARCHAR(50)  NULL,
    deskripsi       TEXT         NULL,
    foto            VARCHAR(255) NULL,
    ukuran          VARCHAR(10)  NULL,                   -- ukuran sepatu (mis. 39, 40, 41)
    harga_beli      INT UNSIGNED NOT NULL DEFAULT 0,
    harga_jual      INT UNSIGNED NOT NULL DEFAULT 0,
    stok_minimum    INT UNSIGNED NOT NULL DEFAULT 5,      -- batas minimum utk UC-09 (stok menipis)
    tanggal_masuk   DATE NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,        -- soft delete produk
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- 3. TABEL STOK  (Entity "Stok" - UC-02 Kelola Stok, UC-06 Kurangi Stok)
-- Relasi 1-1 terhadap produk
-- =====================================================================
CREATE TABLE stok (
    id_stok             INT AUTO_INCREMENT PRIMARY KEY,
    id_produk           INT NOT NULL,
    ukuran              VARCHAR(10) NOT NULL,
    jumlah_stok         INT NOT NULL DEFAULT 0,
    lokasi_gudang       VARCHAR(100) NULL DEFAULT 'Gudang Utama',
    tanggal_update      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_produk_ukuran (id_produk, ukuran),
    CONSTRAINT fk_stok_produk
        FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT chk_stok_non_negatif CHECK (jumlah_stok >= 0)
) ENGINE=InnoDB;

-- =====================================================================
-- 4. TABEL TRANSAKSI  (Entity "Transaksi" - UC-03 Catat Transaksi)
-- =====================================================================
CREATE TABLE transaksi (
    id_transaksi        INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi       VARCHAR(30) NOT NULL UNIQUE,
    id_kasir             INT NOT NULL,
    tanggal_transaksi     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_pembayaran     INT UNSIGNED NOT NULL DEFAULT 0, -- hasil UC-05 Hitung Total
    diskon               INT UNSIGNED NOT NULL DEFAULT 0,
    pajak                INT UNSIGNED NOT NULL DEFAULT 0,
    jumlah_bayar         INT UNSIGNED NOT NULL DEFAULT 0,
    kembalian            INT UNSIGNED NOT NULL DEFAULT 0,
    metode_pembayaran    ENUM('tunai', 'debit', 'qris') NOT NULL DEFAULT 'tunai',
    status_transaksi     ENUM('pending', 'selesai', 'batal') NOT NULL DEFAULT 'pending',
    created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_transaksi_kasir
        FOREIGN KEY (id_kasir) REFERENCES users(id_user)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =====================================================================
-- 5. TABEL DETAIL_TRANSAKSI (Entity "DetailTransaksi" - UC-04)
-- kode_produk & nama_produk & harga_satuan disimpan sebagai snapshot
-- agar riwayat tidak berubah walau data produk induk diedit/dihapus
-- =====================================================================
CREATE TABLE detail_transaksi (
    id_detail       INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi    INT NOT NULL,
    id_produk       INT NOT NULL,
    ukuran          VARCHAR(10)  NOT NULL,
    kode_produk     VARCHAR(20)  NOT NULL,
    nama_produk     VARCHAR(100) NOT NULL,
    harga_satuan    INT UNSIGNED NOT NULL,
    jumlah          INT UNSIGNED NOT NULL,
    subtotal        INT UNSIGNED NOT NULL,                -- UC-04: hitung subtotal
    CONSTRAINT fk_detail_transaksi
        FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detail_produk
        FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_jumlah_positif CHECK (jumlah > 0)
) ENGINE=InnoDB;

-- =====================================================================
-- 6. TABEL RIWAYAT_TRANSAKSI (Entity "RiwayatTransaksi" - UC-07)
-- Dibuat oleh aktor Sistem setelah transaksi berhasil diproses
-- =====================================================================
CREATE TABLE riwayat_transaksi (
    id_riwayat      INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi    INT NOT NULL UNIQUE,
    tgl_simpan      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_riwayat_transaksi
        FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================================
-- INDEX TAMBAHAN untuk mempercepat query laporan (UC-08, UC-09)
-- =====================================================================
CREATE INDEX idx_transaksi_tanggal ON transaksi (tanggal_transaksi);
CREATE INDEX idx_produk_kategori   ON produk (kategori);
CREATE INDEX idx_detail_produk     ON detail_transaksi (id_produk);

-- =====================================================================
-- TRIGGER 1: Otomatis membuat baris stok saat produk baru ditambahkan
-- (mendukung alur UC-01 -> UC-02 agar setiap produk pasti punya stok)
-- =====================================================================
DELIMITER $$
CREATE TRIGGER trg_produk_after_insert
AFTER INSERT ON produk
FOR EACH ROW
BEGIN
    INSERT INTO stok (id_produk, ukuran, jumlah_stok) VALUES (NEW.id_produk, '38', 0);
    INSERT INTO stok (id_produk, ukuran, jumlah_stok) VALUES (NEW.id_produk, '39', 0);
    INSERT INTO stok (id_produk, ukuran, jumlah_stok) VALUES (NEW.id_produk, '40', 0);
    INSERT INTO stok (id_produk, ukuran, jumlah_stok) VALUES (NEW.id_produk, '41', 0);
END$$
DELIMITER ;

-- =====================================================================
-- TRIGGER 2: UC-06 Kurangi Stok Otomatis
-- Setiap detail transaksi baru ditambahkan -> stok produk berkurang
-- =====================================================================
DELIMITER $$
CREATE TRIGGER trg_detail_after_insert
AFTER INSERT ON detail_transaksi
FOR EACH ROW
BEGIN
    UPDATE stok
    SET jumlah_stok = jumlah_stok - NEW.jumlah,
        tanggal_update = NOW()
    WHERE id_produk = NEW.id_produk AND ukuran = NEW.ukuran;
END$$
DELIMITER ;

-- =====================================================================
-- TRIGGER 3: UC-07 Simpan Riwayat Transaksi
-- Saat status transaksi berubah menjadi 'selesai' -> otomatis tersimpan
-- ke tabel riwayat_transaksi
-- =====================================================================
DELIMITER $$
CREATE TRIGGER trg_transaksi_selesai
AFTER UPDATE ON transaksi
FOR EACH ROW
BEGIN
    IF NEW.status_transaksi = 'selesai' AND OLD.status_transaksi <> 'selesai' THEN
        INSERT INTO riwayat_transaksi (id_transaksi, tgl_simpan)
        VALUES (NEW.id_transaksi, NOW());
    END IF;
END$$
DELIMITER ;

-- =====================================================================
-- VIEW: Laporan Stok Menipis (mendukung UC-09 Laporan Stok)
-- =====================================================================
CREATE VIEW v_stok_menipis AS
SELECT
    p.id_produk,
    p.kode_produk,
    p.nama_produk,
    p.kategori,
    s.jumlah_stok,
    p.stok_minimum
FROM produk p
JOIN stok s ON s.id_produk = p.id_produk
WHERE s.jumlah_stok <= p.stok_minimum
  AND p.is_active = 1;

-- =====================================================================
-- VIEW: Rekap Penjualan Harian (mendukung UC-08 Rekap Penjualan)
-- =====================================================================
CREATE VIEW v_rekap_penjualan_harian AS
SELECT
    DATE(t.tanggal_transaksi) AS tanggal,
    COUNT(t.id_transaksi)     AS jumlah_transaksi,
    SUM(t.total_pembayaran)   AS total_pendapatan
FROM transaksi t
WHERE t.status_transaksi = 'selesai'
GROUP BY DATE(t.tanggal_transaksi);

-- =====================================================================
-- DATA AWAL (SEED) - contoh akun & produk untuk keperluan pengujian
-- Password contoh "password123" (silakan ganti dgn hash bcrypt asli
-- saat implementasi aplikasi)
-- =====================================================================
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('owner1',       '$2y$10$examplehashowner00000000000000000000000000000000000', 'Muafa Rafif',     'owner'),
('kasir1',       '$2y$10$examplehashkasir000000000000000000000000000000000000', 'Riski Aryadinata', 'kasir'),
('gudang1',      '$2y$10$examplehashgudang00000000000000000000000000000000000', 'Tengku Fawzi',    'staff_gudang');

INSERT INTO produk (kode_produk, nama_produk, kategori, deskripsi, ukuran, harga_beli, harga_jual, stok_minimum, tanggal_masuk) VALUES
('SPT-001', 'Sepatu Sneakers Putih', 'Sneakers', 'Sneakers casual warna putih', '42', 150000, 220000, 5, CURDATE()),
('SPT-002', 'Sepatu Formal Kulit Hitam', 'Formal', 'Sepatu kulit pantofel hitam', '41', 200000, 300000, 3, CURDATE()),
('SPT-003', 'Sepatu Olahraga Running', 'Olahraga', 'Sepatu lari ringan breathable', '40', 180000, 250000, 5, CURDATE());

-- Update stok awal (trigger sudah membuat baris stok=0 saat insert produk di atas)
UPDATE stok SET jumlah_stok = 20 WHERE id_produk = 1;
UPDATE stok SET jumlah_stok = 15 WHERE id_produk = 2;
UPDATE stok SET jumlah_stok = 25 WHERE id_produk = 3;