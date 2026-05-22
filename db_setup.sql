CREATE DATABASE IF NOT EXISTS indahcargo_db;
USE indahcargo_db;

-- Tabel utama pengiriman
CREATE TABLE IF NOT EXISTS shipments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor_resi VARCHAR(50) NOT NULL UNIQUE,
    nama_pengirim VARCHAR(100) NOT NULL,
    nama_penerima VARCHAR(100) NOT NULL,
    alamat_pengirim TEXT NOT NULL,
    alamat_penerima TEXT NOT NULL,
    telepon_pengirim VARCHAR(20) DEFAULT NULL,
    telepon_penerima VARCHAR(20) DEFAULT NULL,
    jenis_layanan VARCHAR(50) NOT NULL COMMENT 'CITY KURIR, DARAT, LAUT, UDARA, TRUCKING, TOWING, INTERNATIONAL',
    berat_kg DECIMAL(10,2) DEFAULT 0,
    jumlah_koli INT DEFAULT 1,
    status_terakhir VARCHAR(50) NOT NULL DEFAULT 'Manifest' COMMENT 'Manifest, Proses Transit, Sedang Diantar, Diterima',
    tanggal_kirim DATETIME NOT NULL,
    tanggal_terima DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel history/tracking per resi
CREATE TABLE IF NOT EXISTS tracking_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shipment_id INT NOT NULL,
    tanggal DATETIME NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    keterangan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shipment_id) REFERENCES shipments(id) ON DELETE CASCADE
);

-- Index untuk pencarian cepat
CREATE INDEX idx_nomor_resi ON shipments(nomor_resi);
CREATE INDEX idx_shipment_id ON tracking_history(shipment_id);

-- Data contoh
INSERT INTO shipments (nomor_resi, nama_pengirim, nama_penerima, alamat_pengirim, alamat_penerima, telepon_pengirim, telepon_penerima, jenis_layanan, berat_kg, jumlah_koli, status_terakhir, tanggal_kirim, tanggal_terima)
VALUES
('SGN1CS2030301', 'PT Maju Jaya', 'Budi Santoso', 'Jl. Sudirman No. 10, Jakarta', 'Jl. Ahmad Yani No. 5, Surabaya', '08123456789', '08198765432', 'DARAT', 15.50, 2, 'Diterima', '2026-05-18 10:00:00', '2026-05-21 14:30:00'),
('SGN1CS2030302', 'Toko Berkah', 'Siti Rahayu', 'Jl. Gatot Subroto No. 22, Bandung', 'Jl. Diponegoro No. 8, Semarang', '08111222333', '08144455566', 'UDARA', 3.20, 1, 'Sedang Diantar', '2026-05-20 08:00:00', NULL)
ON DUPLICATE KEY UPDATE nomor_resi=VALUES(nomor_resi);

-- Bersihkan data history lama jika insert di-run ulang
TRUNCATE TABLE tracking_history;

INSERT INTO tracking_history (shipment_id, tanggal, lokasi, keterangan) VALUES
-- History untuk resi SGN1CS2030301 (ID 1)
(1, '2026-05-18 10:00:00', 'Jakarta - Hub Pusat', 'Paket diterima di counter Jakarta'),
(1, '2026-05-18 18:00:00', 'Jakarta - Hub Pusat', 'Paket dalam proses sortir'),
(1, '2026-05-19 06:00:00', 'Jakarta - Hub Pusat', 'Paket diberangkatkan ke Surabaya via darat'),
(1, '2026-05-20 12:00:00', 'Semarang - Transit Hub', 'Paket transit di Semarang'),
(1, '2026-05-21 08:00:00', 'Surabaya - Hub Tujuan', 'Paket tiba di hub Surabaya'),
(1, '2026-05-21 10:00:00', 'Surabaya - Hub Tujuan', 'Paket sedang diantar oleh kurir'),
(1, '2026-05-21 14:30:00', 'Surabaya - Alamat Penerima', 'Paket diterima oleh: Budi Santoso'),
-- History untuk resi SGN1CS2030302 (ID 2)
(2, '2026-05-20 08:00:00', 'Bandung - Counter', 'Paket diterima di counter Bandung'),
(2, '2026-05-20 14:00:00', 'Bandung - Hub', 'Paket dalam proses sortir'),
(2, '2026-05-21 06:00:00', 'Jakarta - Bandara Soekarno Hatta', 'Paket diberangkatkan via udara'),
(2, '2026-05-21 09:00:00', 'Semarang - Bandara A. Yani', 'Paket tiba di Semarang'),
(2, '2026-05-21 11:00:00', 'Semarang - Hub Tujuan', 'Paket sedang diantar oleh kurir');
