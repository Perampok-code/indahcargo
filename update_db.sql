USE indahcargo_db;

-- Tabel admin
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert admin default (password: admin123)
INSERT INTO admins (username, password) VALUES
('admin', '$2y$12$5dP0y3CKG6kaZArMiS6TTe/oxXpe20PcaER7xlcMjO.gihnEYO8fa')
ON DUPLICATE KEY UPDATE username=VALUES(username);

-- Tambah kolom baru ke shipments
ALTER TABLE shipments ADD COLUMN IF NOT EXISTS asal_area VARCHAR(50) DEFAULT '' AFTER telepon_penerima;
ALTER TABLE shipments ADD COLUMN IF NOT EXISTS jenis_barang VARCHAR(100) DEFAULT '' AFTER asal_area;
ALTER TABLE shipments ADD COLUMN IF NOT EXISTS keterangan_barang VARCHAR(255) DEFAULT '' AFTER jenis_barang;
ALTER TABLE shipments ADD COLUMN IF NOT EXISTS jenis_pembayaran VARCHAR(50) DEFAULT 'CASH' AFTER keterangan_barang;
ALTER TABLE shipments ADD COLUMN IF NOT EXISTS biaya_ongkir DECIMAL(15,2) DEFAULT 0 AFTER jenis_pembayaran;
ALTER TABLE shipments ADD COLUMN IF NOT EXISTS status_pembayaran VARCHAR(20) DEFAULT 'LUNAS' AFTER biaya_ongkir;

-- Update data sample yang sudah ada
UPDATE shipments SET asal_area='10', jenis_barang='Elektronik', keterangan_barang='Laptop dan charger', jenis_pembayaran='CASH', biaya_ongkir=250000, status_pembayaran='LUNAS' WHERE nomor_resi='SGN1CS2030301';
UPDATE shipments SET asal_area='15', jenis_barang='Pakaian 3 koli', keterangan_barang='Baju dan celana', jenis_pembayaran='VIA TRANSFER', biaya_ongkir=150000, status_pembayaran='LUNAS' WHERE nomor_resi='SGN1CS2030302';
