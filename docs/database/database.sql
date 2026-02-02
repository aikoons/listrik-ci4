-- =====================================================
-- DATABASE SCHEMA: Aplikasi Pembayaran Listrik Pascabayar
-- =====================================================

DROP DATABASE IF EXISTS db_listrik_pascabayar;
CREATE DATABASE db_listrik_pascabayar;
USE db_listrik_pascabayar;

-- =====================================================
-- TABEL LEVEL
-- =====================================================
CREATE TABLE level (
    id_level INT PRIMARY KEY AUTO_INCREMENT,
    nama_level VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO level (nama_level) VALUES ('Admin'), ('Pelanggan');

-- =====================================================
-- TABEL TARIF
-- =====================================================
CREATE TABLE tarif (
    id_tarif INT PRIMARY KEY AUTO_INCREMENT,
    daya_listrik INT NOT NULL,
    tarif_per_kwh DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO tarif (daya_listrik, tarif_per_kwh) VALUES
(900, 1352.00),
(1300, 1444.70),
(2200, 1444.70),
(3500, 1699.53),
(5500, 1699.53);

-- =====================================================
-- TABEL PELANGGAN
-- =====================================================
CREATE TABLE pelanggan (
    id_pelanggan INT PRIMARY KEY AUTO_INCREMENT,
    no_pelanggan VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    no_telepon VARCHAR(20),
    daya_listrik INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO pelanggan (no_pelanggan, nama, alamat, no_telepon, daya_listrik) VALUES
('PLN001', 'Ahmad Fauzi', 'Jl. Merdeka No. 10, Jakarta Pusat', '081234567890', 900),
('PLN002', 'Siti Nurhaliza', 'Jl. Sudirman No. 25, Jakarta Selatan', '082345678901', 1300),
('PLN003', 'Budi Santoso', 'Jl. Gatot Subroto No. 50, Jakarta Barat', '083456789012', 2200),
('PLN004', 'Dewi Kartika', 'Jl. Thamrin No. 100, Jakarta Utara', '084567890123', 3500),
('PLN005', 'Rudi Hermawan', 'Jl. Kuningan No. 75, Jakarta Timur', '085678901234', 5500);

-- =====================================================
-- TABEL USER
-- =====================================================
CREATE TABLE user (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    id_level INT NOT NULL,
    id_pelanggan INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_level) REFERENCES level(id_level),
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
);

-- Password: admin123 (hashed dengan bcrypt)
INSERT INTO user (username, password, nama_lengkap, email, id_level, id_pelanggan) VALUES
('admin', '$2y$10$uwhjY5UhBmorvGZ/d1Dl9.PQTRiB9D7ughKu676SZbuhyIhe7.iWe', 'Administrator', 'admin@pln.co.id', 1, NULL),
('PLN001', '$2y$10$uwhjY5UhBmorvGZ/d1Dl9.PQTRiB9D7ughKu676SZbuhyIhe7.iWe', 'Ahmad Fauzi', 'ahmad@email.com', 2, 1),
('PLN002', '$2y$10$uwhjY5UhBmorvGZ/d1Dl9.PQTRiB9D7ughKu676SZbuhyIhe7.iWe', 'Siti Nurhaliza', 'siti@email.com', 2, 2),
('PLN003', '$2y$10$uwhjY5UhBmorvGZ/d1Dl9.PQTRiB9D7ughKu676SZbuhyIhe7.iWe', 'Budi Santoso', 'budi@email.com', 2, 3),
('PLN004', '$2y$10$uwhjY5UhBmorvGZ/d1Dl9.PQTRiB9D7ughKu676SZbuhyIhe7.iWe', 'Dewi Kartika', 'dewi@email.com', 2, 4);

-- =====================================================
-- TABEL PENGGUNAAN
-- =====================================================
CREATE TABLE penggunaan (
    id_penggunaan INT PRIMARY KEY AUTO_INCREMENT,
    id_pelanggan INT NOT NULL,
    bulan INT NOT NULL,
    tahun INT NOT NULL,
    meter_awal INT NOT NULL,
    meter_akhir INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE CASCADE,
    UNIQUE KEY unique_penggunaan (id_pelanggan, bulan, tahun)
);

INSERT INTO penggunaan (id_pelanggan, bulan, tahun, meter_awal, meter_akhir) VALUES
(1, 12, 2025, 1000, 1150),
(2, 12, 2025, 2000, 2200),
(3, 12, 2025, 3000, 3350);

-- =====================================================
-- TABEL TAGIHAN
-- =====================================================
CREATE TABLE tagihan (
    id_tagihan INT PRIMARY KEY AUTO_INCREMENT,
    id_penggunaan INT NOT NULL,
    id_pelanggan INT NOT NULL,
    total_kwh INT NOT NULL,
    tarif_per_kwh DECIMAL(10,2) NOT NULL,
    jumlah_bayar DECIMAL(12,2) NOT NULL,
    status ENUM('LUNAS', 'BELUM_BAYAR') DEFAULT 'BELUM_BAYAR',
    tanggal_jatuh_tempo DATE NOT NULL,
    tanggal_bayar DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_penggunaan) REFERENCES penggunaan(id_penggunaan) ON DELETE CASCADE,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE CASCADE
);

INSERT INTO tagihan (id_penggunaan, id_pelanggan, total_kwh, tarif_per_kwh, jumlah_bayar, status, tanggal_jatuh_tempo, tanggal_bayar) VALUES
(1, 1, 150, 1352.00, 202800.00, 'LUNAS', '2026-01-20', '2026-01-15 10:30:00'),
(2, 2, 200, 1444.70, 288940.00, 'BELUM_BAYAR', '2026-01-20', NULL),
(3, 3, 350, 1444.70, 505645.00, 'BELUM_BAYAR', '2026-01-20', NULL);

-- =====================================================
-- TRIGGER: Auto create tagihan when penggunaan is inserted
-- =====================================================
DELIMITER //

CREATE TRIGGER after_penggunaan_insert
AFTER INSERT ON penggunaan
FOR EACH ROW
BEGIN
    DECLARE v_tarif DECIMAL(10,2);
    DECLARE v_total_kwh INT;
    DECLARE v_jumlah_bayar DECIMAL(12,2);
    DECLARE v_daya INT;
    
    -- Get daya listrik pelanggan
    SELECT daya_listrik INTO v_daya FROM pelanggan WHERE id_pelanggan = NEW.id_pelanggan;
    
    -- Get tarif berdasarkan daya
    SELECT tarif_per_kwh INTO v_tarif FROM tarif WHERE daya_listrik = v_daya;
    
    -- Calculate total kwh dan jumlah bayar
    SET v_total_kwh = NEW.meter_akhir - NEW.meter_awal;
    SET v_jumlah_bayar = v_total_kwh * v_tarif;
    
    -- Insert tagihan
    INSERT INTO tagihan (id_penggunaan, id_pelanggan, total_kwh, tarif_per_kwh, jumlah_bayar, tanggal_jatuh_tempo)
    VALUES (NEW.id_penggunaan, NEW.id_pelanggan, v_total_kwh, v_tarif, v_jumlah_bayar, 
            DATE_ADD(LAST_DAY(CONCAT(NEW.tahun, '-', NEW.bulan, '-01')), INTERVAL 20 DAY));
END//

DELIMITER ;

-- =====================================================
-- CREATE INDEX: Optimasi Query Performance
-- =====================================================

-- Index untuk pencarian pelanggan berdasarkan nama
CREATE INDEX idx_pelanggan_nama ON pelanggan(nama);

-- Index untuk filter pelanggan berdasarkan daya listrik
CREATE INDEX idx_pelanggan_daya ON pelanggan(daya_listrik);

-- Index untuk filter tagihan berdasarkan status
CREATE INDEX idx_tagihan_status ON tagihan(status);

-- Index untuk filter tagihan berdasarkan tanggal jatuh tempo
CREATE INDEX idx_tagihan_jatuh_tempo ON tagihan(tanggal_jatuh_tempo);

-- Composite index untuk sorting penggunaan berdasarkan periode
CREATE INDEX idx_penggunaan_periode ON penggunaan(tahun DESC, bulan DESC);

-- Index untuk filter tagihan berdasarkan tanggal bayar
CREATE INDEX idx_tagihan_tgl_bayar ON tagihan(tanggal_bayar);

-- =====================================================
-- CREATE VIEW: View untuk Reporting
-- =====================================================

-- View 1: Tagihan dengan Detail Lengkap
CREATE VIEW v_tagihan_lengkap AS
SELECT 
    t.id_tagihan,
    t.jumlah_bayar,
    t.status,
    t.tanggal_jatuh_tempo,
    t.tanggal_bayar,
    p.no_pelanggan,
    p.nama AS nama_pelanggan,
    p.alamat,
    p.no_telepon,
    p.daya_listrik,
    pg.bulan,
    pg.tahun,
    pg.meter_awal,
    pg.meter_akhir,
    t.total_kwh,
    t.tarif_per_kwh
FROM tagihan t
JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
JOIN penggunaan pg ON pg.id_penggunaan = t.id_penggunaan;

-- View 2: Statistik Pelanggan
CREATE VIEW v_statistik_pelanggan AS
SELECT 
    p.id_pelanggan,
    p.no_pelanggan,
    p.nama,
    p.daya_listrik,
    COUNT(t.id_tagihan) AS total_tagihan,
    SUM(CASE WHEN t.status = 'LUNAS' THEN 1 ELSE 0 END) AS tagihan_lunas,
    SUM(CASE WHEN t.status = 'BELUM_BAYAR' THEN 1 ELSE 0 END) AS tagihan_belum_bayar,
    SUM(CASE WHEN t.status = 'BELUM_BAYAR' THEN t.jumlah_bayar ELSE 0 END) AS total_tunggakan
FROM pelanggan p
LEFT JOIN tagihan t ON t.id_pelanggan = p.id_pelanggan
GROUP BY p.id_pelanggan;

-- View 3: Tagihan Overdue
CREATE VIEW v_tagihan_overdue AS
SELECT 
    t.id_tagihan,
    p.no_pelanggan,
    p.nama,
    t.jumlah_bayar,
    t.tanggal_jatuh_tempo,
    DATEDIFF(CURDATE(), t.tanggal_jatuh_tempo) AS hari_terlambat
FROM tagihan t
JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
WHERE t.status = 'BELUM_BAYAR' 
AND t.tanggal_jatuh_tempo < CURDATE();

-- =====================================================
-- STORED PROCEDURE: Prosedur untuk Operasi Kompleks
-- =====================================================

DELIMITER //

-- Procedure 1: Get Tagihan by Pelanggan
CREATE PROCEDURE sp_get_tagihan_pelanggan(IN p_id_pelanggan INT)
BEGIN
    SELECT 
        t.id_tagihan,
        t.jumlah_bayar,
        t.status,
        t.tanggal_jatuh_tempo,
        pg.bulan,
        pg.tahun,
        t.total_kwh
    FROM tagihan t
    JOIN penggunaan pg ON pg.id_penggunaan = t.id_penggunaan
    WHERE t.id_pelanggan = p_id_pelanggan
    ORDER BY pg.tahun DESC, pg.bulan DESC;
END//

-- Procedure 2: Proses Pembayaran Tagihan
CREATE PROCEDURE sp_bayar_tagihan(
    IN p_id_tagihan INT,
    OUT p_status VARCHAR(50),
    OUT p_message VARCHAR(255)
)
BEGIN
    DECLARE v_current_status VARCHAR(20);
    
    -- Cek status tagihan
    SELECT status INTO v_current_status 
    FROM tagihan 
    WHERE id_tagihan = p_id_tagihan;
    
    IF v_current_status IS NULL THEN
        SET p_status = 'ERROR';
        SET p_message = 'Tagihan tidak ditemukan';
    ELSEIF v_current_status = 'LUNAS' THEN
        SET p_status = 'WARNING';
        SET p_message = 'Tagihan sudah lunas';
    ELSE
        -- Update status tagihan
        UPDATE tagihan 
        SET status = 'LUNAS', 
            tanggal_bayar = NOW()
        WHERE id_tagihan = p_id_tagihan;
        
        SET p_status = 'SUCCESS';
        SET p_message = 'Pembayaran berhasil dicatat';
    END IF;
END//

-- Procedure 3: Laporan Pendapatan Bulanan
CREATE PROCEDURE sp_laporan_pendapatan(
    IN p_bulan INT,
    IN p_tahun INT
)
BEGIN
    SELECT 
        COUNT(*) AS total_tagihan,
        SUM(CASE WHEN status = 'LUNAS' THEN 1 ELSE 0 END) AS total_lunas,
        SUM(CASE WHEN status = 'LUNAS' THEN jumlah_bayar ELSE 0 END) AS total_pendapatan,
        SUM(CASE WHEN status = 'BELUM_BAYAR' THEN jumlah_bayar ELSE 0 END) AS total_piutang
    FROM tagihan t
    JOIN penggunaan pg ON pg.id_penggunaan = t.id_penggunaan
    WHERE pg.bulan = p_bulan AND pg.tahun = p_tahun;
END//

DELIMITER ;

-- =====================================================
-- FUNCTION: Fungsi untuk Kalkulasi
-- =====================================================

DELIMITER //

-- Function 1: Hitung Total Tunggakan Pelanggan
CREATE FUNCTION fn_total_tunggakan(p_id_pelanggan INT)
RETURNS DECIMAL(12,2)
DETERMINISTIC
BEGIN
    DECLARE v_total DECIMAL(12,2);
    
    SELECT IFNULL(SUM(jumlah_bayar), 0) INTO v_total
    FROM tagihan
    WHERE id_pelanggan = p_id_pelanggan
    AND status = 'BELUM_BAYAR';
    
    RETURN v_total;
END//

-- Function 2: Hitung Denda Keterlambatan
CREATE FUNCTION fn_hitung_denda(p_id_tagihan INT)
RETURNS DECIMAL(12,2)
DETERMINISTIC
BEGIN
    DECLARE v_jumlah_bayar DECIMAL(12,2);
    DECLARE v_hari_terlambat INT;
    DECLARE v_denda DECIMAL(12,2);
    
    SELECT 
        jumlah_bayar,
        DATEDIFF(CURDATE(), tanggal_jatuh_tempo)
    INTO v_jumlah_bayar, v_hari_terlambat
    FROM tagihan
    WHERE id_tagihan = p_id_tagihan
    AND status = 'BELUM_BAYAR';
    
    IF v_hari_terlambat > 0 THEN
        -- Denda 2% per bulan (0.067% per hari)
        SET v_denda = v_jumlah_bayar * 0.0067 * v_hari_terlambat;
    ELSE
        SET v_denda = 0;
    END IF;
    
    RETURN v_denda;
END//

-- Function 3: Get Nama Bulan Indonesia
CREATE FUNCTION fn_nama_bulan(p_bulan INT)
RETURNS VARCHAR(20)
DETERMINISTIC
BEGIN
    DECLARE v_nama VARCHAR(20);
    
    CASE p_bulan
        WHEN 1 THEN SET v_nama = 'Januari';
        WHEN 2 THEN SET v_nama = 'Februari';
        WHEN 3 THEN SET v_nama = 'Maret';
        WHEN 4 THEN SET v_nama = 'April';
        WHEN 5 THEN SET v_nama = 'Mei';
        WHEN 6 THEN SET v_nama = 'Juni';
        WHEN 7 THEN SET v_nama = 'Juli';
        WHEN 8 THEN SET v_nama = 'Agustus';
        WHEN 9 THEN SET v_nama = 'September';
        WHEN 10 THEN SET v_nama = 'Oktober';
        WHEN 11 THEN SET v_nama = 'November';
        WHEN 12 THEN SET v_nama = 'Desember';
        ELSE SET v_nama = 'Invalid';
    END CASE;
    
    RETURN v_nama;
END//

DELIMITER ;

SELECT 'Database berhasil dibuat!' AS Status;
