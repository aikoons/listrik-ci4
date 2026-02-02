# Dokumentasi Database - Aplikasi PLN Pascabayar

## Jawaban Lengkap Berdasarkan Project Listrik-CI4

---

## 2. Menggunakan Fitur Aplikasi SQL untuk Membuat Basis Data

### 2.1. Identifikasi Fitur Pengolahan DDL

**DDL (Data Definition Language)** yang digunakan di `docs/database/database.sql`:

| No | Perintah DDL | Jumlah | Baris | Fungsi |
|----|--------------|--------|-------|--------|
| 1 | `DROP DATABASE` | 1 | 5 | Hapus database jika ada |
| 2 | `CREATE DATABASE` | 1 | 6 | Buat database baru |
| 3 | `USE` | 1 | 7 | Pilih database |
| 4 | `CREATE TABLE` | 6 | 12-123 | Buat tabel (level, tarif, pelanggan, user, penggunaan, tagihan) |
| 5 | `CREATE TRIGGER` | 1 | 135-158 | Buat trigger auto-billing |
| 6 | `CREATE INDEX` | 6 | 166-181 | Buat index untuk optimasi |
| 7 | `CREATE VIEW` | 3 | 187-238 | Buat view untuk reporting |
| 8 | `CREATE PROCEDURE` | 3 | 244-310 | Buat stored procedure |
| 9 | `CREATE FUNCTION` | 3 | 316-385 | Buat function kalkulasi |

**Constraint DDL:**
- `PRIMARY KEY` (6 tabel)
- `FOREIGN KEY` (5 relasi)
- `UNIQUE` (3 constraint)
- `NOT NULL`, `DEFAULT`, `AUTO_INCREMENT`, `ENUM`, `ON DELETE CASCADE`

### 2.2. Eksekusi Fitur Pengolahan DDL

**Cara Eksekusi:**
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Klik tab **Import**
3. Pilih file: `d:\xampp\htdocs\pln\listrik-ci4\docs\database\database.sql`
4. Klik **Go**

**Hasil:**
- Database `db_listrik_pascabayar` dibuat
- 6 tabel dibuat dengan relasi
- 1 trigger, 6 index, 3 view, 3 procedure, 3 function dibuat

---

## 3. Mengisi Tabel

### 3.1. Isi Data Tabel Menggunakan Perintah DML

**DML (Data Manipulation Language)** di `database.sql`:

#### a) **INSERT** (Baris 19, 32-37, 53-58, 78-83, 101-104, 125-128)
```sql
-- Insert data level
INSERT INTO level (nama_level) VALUES ('Admin'), ('Pelanggan');

-- Insert data tarif
INSERT INTO tarif (daya_listrik, tarif_per_kwh) VALUES
(900, 1352.00),
(1300, 1444.70),
(2200, 1444.70);

-- Insert data pelanggan
INSERT INTO pelanggan (no_pelanggan, nama, alamat, no_telepon, daya_listrik) VALUES
('PLN001', 'Ahmad Fauzi', 'Jl. Merdeka No. 10', '081234567890', 900);

-- Insert data user
INSERT INTO user (username, password, nama_lengkap, email, id_level) VALUES
('admin', '$2y$10$...', 'Administrator', 'admin@pln.co.id', 1);
```

#### b) **UPDATE** (Di CodeIgniter - `app/Models/TagihanModel.php` line 47-50)
```php
// Update status tagihan jadi LUNAS
$this->update($id, [
    'status' => 'LUNAS',
    'tanggal_bayar' => date('Y-m-d H:i:s')
]);
```

**SQL Setara:**
```sql
UPDATE tagihan 
SET status = 'LUNAS', tanggal_bayar = NOW() 
WHERE id_tagihan = 1;
```

#### c) **DELETE** (Di CodeIgniter via CASCADE)
```sql
-- Delete pelanggan (otomatis delete penggunaan & tagihan)
DELETE FROM pelanggan WHERE id_pelanggan = 1;
```

### 3.2. Buat Indeks

**INDEX yang dibuat di `database.sql` (Baris 166-181):**

```sql
-- 1. Index untuk pencarian nama
CREATE INDEX idx_pelanggan_nama ON pelanggan(nama);

-- 2. Index untuk filter daya listrik
CREATE INDEX idx_pelanggan_daya ON pelanggan(daya_listrik);

-- 3. Index untuk filter status tagihan
CREATE INDEX idx_tagihan_status ON tagihan(status);

-- 4. Index untuk filter jatuh tempo
CREATE INDEX idx_tagihan_jatuh_tempo ON tagihan(tanggal_jatuh_tempo);

-- 5. Composite index untuk sorting periode
CREATE INDEX idx_penggunaan_periode ON penggunaan(tahun DESC, bulan DESC);

-- 6. Index untuk tanggal bayar
CREATE INDEX idx_tagihan_tgl_bayar ON tagihan(tanggal_bayar);
```

**Verifikasi:**
```sql
SHOW INDEX FROM tagihan;
```

### 3.3. Buatlah View Tabel Sesuai Kebutuhan

**VIEW yang dibuat di `database.sql` (Baris 187-238):**

#### **View 1: v_tagihan_lengkap**
```sql
CREATE VIEW v_tagihan_lengkap AS
SELECT 
    t.id_tagihan,
    t.jumlah_bayar,
    t.status,
    p.no_pelanggan,
    p.nama AS nama_pelanggan,
    pg.bulan,
    pg.tahun,
    t.total_kwh
FROM tagihan t
JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
JOIN penggunaan pg ON pg.id_penggunaan = t.id_penggunaan;
```

**Penggunaan:**
```sql
SELECT * FROM v_tagihan_lengkap WHERE status = 'BELUM_BAYAR';
```

#### **View 2: v_statistik_pelanggan**
```sql
CREATE VIEW v_statistik_pelanggan AS
SELECT 
    p.no_pelanggan,
    p.nama,
    COUNT(t.id_tagihan) AS total_tagihan,
    SUM(CASE WHEN t.status = 'LUNAS' THEN 1 ELSE 0 END) AS tagihan_lunas,
    SUM(CASE WHEN t.status = 'BELUM_BAYAR' THEN t.jumlah_bayar ELSE 0 END) AS total_tunggakan
FROM pelanggan p
LEFT JOIN tagihan t ON t.id_pelanggan = p.id_pelanggan
GROUP BY p.id_pelanggan;
```

**Penggunaan:**
```sql
SELECT * FROM v_statistik_pelanggan WHERE total_tunggakan > 0;
```

#### **View 3: v_tagihan_overdue**
```sql
CREATE VIEW v_tagihan_overdue AS
SELECT 
    p.no_pelanggan,
    p.nama,
    t.jumlah_bayar,
    t.tanggal_jatuh_tempo,
    DATEDIFF(CURDATE(), t.tanggal_jatuh_tempo) AS hari_terlambat
FROM tagihan t
JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
WHERE t.status = 'BELUM_BAYAR' 
AND t.tanggal_jatuh_tempo < CURDATE();
```

**Penggunaan:**
```sql
SELECT * FROM v_tagihan_overdue ORDER BY hari_terlambat DESC;
```

---

## 4. Melakukan Operasi Relasional

### 4.1. Identifikasi Fitur Pengolahan DML

**DML di CodeIgniter Models (`app/Models/`):**

| Model | Method | Operasi DML | Lokasi |
|-------|--------|-------------|--------|
| TagihanModel | `getAllWithDetails()` | SELECT + JOIN | Line 19-23 |
| TagihanModel | `bayar()` | UPDATE | Line 47-50 |
| TagihanModel | `getStatistics()` | SELECT + SUM + COUNT | Line 65-70 |
| PelangganModel | `getAllWithTarif()` | SELECT + JOIN | Line 19-22 |
| PelangganModel | `search()` | SELECT + LIKE | Line 39-43 |
| UserModel | `checkLogin()` | SELECT + JOIN | Line 22-25 |

### 4.2. Gunakan Perintah DML untuk Manipulasi Antar Tabel

**Contoh JOIN 3 Tabel** (`TagihanModel.php` line 19-23):
```php
$this->select('tagihan.*, pelanggan.no_pelanggan, pelanggan.nama, penggunaan.bulan')
    ->join('pelanggan', 'pelanggan.id_pelanggan = tagihan.id_pelanggan')
    ->join('penggunaan', 'penggunaan.id_penggunaan = tagihan.id_penggunaan')
    ->orderBy('tagihan.created_at', 'DESC')
    ->findAll();
```

**SQL Setara:**
```sql
SELECT tagihan.*, pelanggan.no_pelanggan, pelanggan.nama, penggunaan.bulan
FROM tagihan
JOIN pelanggan ON pelanggan.id_pelanggan = tagihan.id_pelanggan
JOIN penggunaan ON penggunaan.id_penggunaan = tagihan.id_penggunaan
ORDER BY tagihan.created_at DESC;
```

### 4.3. Gunakan Perintah DML untuk Manipulasi Antar-View

**Contoh Query ke VIEW:**
```sql
-- SELECT dari view
SELECT * FROM v_tagihan_lengkap 
WHERE status = 'BELUM_BAYAR' 
AND bulan = 12 AND tahun = 2025;

-- JOIN antara view dan tabel
SELECT v.*, fn_hitung_denda(v.id_tagihan) AS denda
FROM v_tagihan_overdue v;
```

**Di CodeIgniter:**
```php
$db = \Config\Database::connect();
$query = $db->table('v_tagihan_lengkap')
    ->where('status', 'BELUM_BAYAR')
    ->get();
```

### 4.4. Tulis Perintah DML Secara Efisien

**Prinsip Efisiensi:**

✅ **BAIK:**
```sql
-- Gunakan JOIN (1 query)
SELECT t.*, p.nama 
FROM tagihan t 
JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan;
```

❌ **BURUK:**
```sql
-- Multiple query
SELECT * FROM tagihan;  -- Query 1
SELECT * FROM pelanggan WHERE id_pelanggan = 1;  -- Query 2
SELECT * FROM pelanggan WHERE id_pelanggan = 2;  -- Query 3
```

✅ **Gunakan INDEX:**
```sql
-- Kolom yang di-WHERE harus punya index
SELECT * FROM tagihan WHERE status = 'BELUM_BAYAR';  -- idx_tagihan_status
```

✅ **Gunakan Aggregate Function:**
```sql
-- 1 query untuk statistik
SELECT 
    COUNT(*) AS total,
    SUM(jumlah_bayar) AS total_bayar
FROM tagihan WHERE status = 'LUNAS';
```

---

## 5. Membuat Stored Procedure

### 5.1. Buat Stored Procedure dengan Perintah SQL

**Procedure yang dibuat di `database.sql` (Baris 244-310):**

#### **Procedure 1: sp_get_tagihan_pelanggan**
```sql
CREATE PROCEDURE sp_get_tagihan_pelanggan(IN p_id_pelanggan INT)
BEGIN
    SELECT 
        t.id_tagihan,
        t.jumlah_bayar,
        t.status,
        pg.bulan,
        pg.tahun
    FROM tagihan t
    JOIN penggunaan pg ON pg.id_penggunaan = t.id_penggunaan
    WHERE t.id_pelanggan = p_id_pelanggan
    ORDER BY pg.tahun DESC, pg.bulan DESC;
END;
```

#### **Procedure 2: sp_bayar_tagihan**
```sql
CREATE PROCEDURE sp_bayar_tagihan(
    IN p_id_tagihan INT,
    OUT p_status VARCHAR(50),
    OUT p_message VARCHAR(255)
)
BEGIN
    DECLARE v_current_status VARCHAR(20);
    
    SELECT status INTO v_current_status 
    FROM tagihan WHERE id_tagihan = p_id_tagihan;
    
    IF v_current_status = 'LUNAS' THEN
        SET p_status = 'WARNING';
        SET p_message = 'Tagihan sudah lunas';
    ELSE
        UPDATE tagihan 
        SET status = 'LUNAS', tanggal_bayar = NOW()
        WHERE id_tagihan = p_id_tagihan;
        
        SET p_status = 'SUCCESS';
        SET p_message = 'Pembayaran berhasil';
    END IF;
END;
```

#### **Procedure 3: sp_laporan_pendapatan**
```sql
CREATE PROCEDURE sp_laporan_pendapatan(
    IN p_bulan INT,
    IN p_tahun INT
)
BEGIN
    SELECT 
        COUNT(*) AS total_tagihan,
        SUM(CASE WHEN status = 'LUNAS' THEN jumlah_bayar ELSE 0 END) AS total_pendapatan,
        SUM(CASE WHEN status = 'BELUM_BAYAR' THEN jumlah_bayar ELSE 0 END) AS total_piutang
    FROM tagihan t
    JOIN penggunaan pg ON pg.id_penggunaan = t.id_penggunaan
    WHERE pg.bulan = p_bulan AND pg.tahun = p_tahun;
END;
```

### 5.2. Uji dan Periksa Prosedur Input dan Outputnya

**Test Procedure 1:**
```sql
-- Input: id_pelanggan = 1
CALL sp_get_tagihan_pelanggan(1);

-- Output: List tagihan pelanggan 1
```

**Test Procedure 2:**
```sql
-- Input: id_tagihan = 1
CALL sp_bayar_tagihan(1, @status, @message);

-- Output:
SELECT @status, @message;
-- Result: SUCCESS | Pembayaran berhasil
```

**Test Procedure 3:**
```sql
-- Input: bulan=12, tahun=2025
CALL sp_laporan_pendapatan(12, 2025);

-- Output: Statistik pendapatan bulan Desember 2025
```

---

## 6. Membuat Function

### 6.1. Buat Function dengan Perintah SQL

**Function yang dibuat di `database.sql` (Baris 316-385):**

#### **Function 1: fn_total_tunggakan**
```sql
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
END;
```

**Penggunaan:**
```sql
SELECT fn_total_tunggakan(1) AS total_hutang;
-- Result: 288940.00
```

#### **Function 2: fn_hitung_denda**
```sql
CREATE FUNCTION fn_hitung_denda(p_id_tagihan INT)
RETURNS DECIMAL(12,2)
DETERMINISTIC
BEGIN
    DECLARE v_jumlah_bayar DECIMAL(12,2);
    DECLARE v_hari_terlambat INT;
    DECLARE v_denda DECIMAL(12,2);
    
    SELECT jumlah_bayar, DATEDIFF(CURDATE(), tanggal_jatuh_tempo)
    INTO v_jumlah_bayar, v_hari_terlambat
    FROM tagihan WHERE id_tagihan = p_id_tagihan;
    
    IF v_hari_terlambat > 0 THEN
        SET v_denda = v_jumlah_bayar * 0.0067 * v_hari_terlambat;
    ELSE
        SET v_denda = 0;
    END IF;
    
    RETURN v_denda;
END;
```

**Penggunaan:**
```sql
SELECT 
    id_tagihan,
    jumlah_bayar,
    fn_hitung_denda(id_tagihan) AS denda
FROM tagihan WHERE status = 'BELUM_BAYAR';
```

#### **Function 3: fn_nama_bulan**
```sql
CREATE FUNCTION fn_nama_bulan(p_bulan INT)
RETURNS VARCHAR(20)
DETERMINISTIC
BEGIN
    CASE p_bulan
        WHEN 1 THEN RETURN 'Januari';
        WHEN 2 THEN RETURN 'Februari';
        -- ... dst
        ELSE RETURN 'Invalid';
    END CASE;
END;
```

**Penggunaan:**
```sql
SELECT 
    bulan,
    fn_nama_bulan(bulan) AS nama_bulan,
    tahun
FROM penggunaan;
```

### 6.2. Tulis Perintah SQL pada Function Secara Efisien

**Prinsip Efisiensi Function:**

✅ **BAIK:**
```sql
-- Gunakan IFNULL untuk handle NULL
SELECT IFNULL(SUM(jumlah_bayar), 0) INTO v_total;
```

✅ **Gunakan DETERMINISTIC:**
```sql
-- Function yang selalu return hasil sama untuk input sama
CREATE FUNCTION fn_nama_bulan(p_bulan INT)
RETURNS VARCHAR(20)
DETERMINISTIC  -- Optimasi query
```

✅ **Hindari Query Kompleks:**
```sql
-- Function harus cepat, jangan JOIN banyak tabel
```

---

## 7. Membuat Trigger

### 7.1. Buat Trigger dengan Perintah SQL

**Trigger yang ada di `database.sql` (Baris 135-158):**

```sql
CREATE TRIGGER after_penggunaan_insert
AFTER INSERT ON penggunaan
FOR EACH ROW
BEGIN
    DECLARE v_tarif DECIMAL(10,2);
    DECLARE v_total_kwh INT;
    DECLARE v_jumlah_bayar DECIMAL(12,2);
    DECLARE v_daya INT;
    
    -- Get daya listrik pelanggan
    SELECT daya_listrik INTO v_daya 
    FROM pelanggan WHERE id_pelanggan = NEW.id_pelanggan;
    
    -- Get tarif berdasarkan daya
    SELECT tarif_per_kwh INTO v_tarif 
    FROM tarif WHERE daya_listrik = v_daya;
    
    -- Calculate
    SET v_total_kwh = NEW.meter_akhir - NEW.meter_awal;
    SET v_jumlah_bayar = v_total_kwh * v_tarif;
    
    -- Auto insert tagihan
    INSERT INTO tagihan (id_penggunaan, id_pelanggan, total_kwh, tarif_per_kwh, jumlah_bayar, tanggal_jatuh_tempo)
    VALUES (NEW.id_penggunaan, NEW.id_pelanggan, v_total_kwh, v_tarif, v_jumlah_bayar, 
            DATE_ADD(LAST_DAY(CONCAT(NEW.tahun, '-', NEW.bulan, '-01')), INTERVAL 20 DAY));
END;
```

### 7.2. Uji Kesesuaian Hasil Trigger

**Test Trigger:**
```sql
-- 1. Insert penggunaan baru
INSERT INTO penggunaan (id_pelanggan, bulan, tahun, meter_awal, meter_akhir)
VALUES (1, 1, 2026, 1500, 1650);

-- 2. Cek tagihan otomatis dibuat
SELECT * FROM tagihan WHERE id_pelanggan = 1 ORDER BY id_tagihan DESC LIMIT 1;

-- 3. Verifikasi perhitungan
-- Daya 900W → Tarif Rp 1.352
-- Total kWh: 1650 - 1500 = 150
-- Jumlah bayar: 150 * 1352 = Rp 202.800
-- Jatuh tempo: 20 Februari 2026
```

**Hasil yang Diharapkan:**
```
id_tagihan: 4
id_pelanggan: 1
total_kwh: 150
tarif_per_kwh: 1352.00
jumlah_bayar: 202800.00
status: BELUM_BAYAR
tanggal_jatuh_tempo: 2026-02-20
```

---

## 8. Melakukan Perintah COMMIT dan ROLLBACK

### 8.1. Lakukan Perubahan Data dengan Perintah COMMIT

**Manual Transaction:**
```sql
START TRANSACTION;

-- Update status tagihan
UPDATE tagihan SET status = 'LUNAS', tanggal_bayar = NOW() WHERE id_tagihan = 1;

-- Insert log pembayaran (jika ada tabel log)
INSERT INTO log_pembayaran (id_tagihan, tanggal, user) VALUES (1, NOW(), 'admin');

COMMIT;  -- Simpan semua perubahan
```

**Di CodeIgniter (Auto-commit):**
```php
// Setiap query otomatis di-commit
$this->tagihanModel->update($id, ['status' => 'LUNAS']);
```

### 8.2. Lakukan Pembatalan Penulisan Data dengan ROLLBACK

**Manual Transaction dengan ROLLBACK:**
```sql
START TRANSACTION;

-- Hapus tagihan
DELETE FROM tagihan WHERE id_tagihan = 1;

-- Cek data
SELECT * FROM tagihan WHERE id_tagihan = 1;  -- Kosong

ROLLBACK;  -- Batalkan delete

-- Cek lagi
SELECT * FROM tagihan WHERE id_tagihan = 1;  -- Data kembali!
```

**Di CodeIgniter dengan Transaction:**
```php
$db = \Config\Database::connect();

$db->transStart();

try {
    // Operasi 1
    $this->tagihanModel->delete($id);
    
    // Operasi 2
    $this->penggunaanModel->delete($id_penggunaan);
    
    // Jika ada error
    if ($error) {
        $db->transRollback();  // Batalkan semua
    } else {
        $db->transCommit();  // Simpan semua
    }
    
} catch (\Exception $e) {
    $db->transRollback();
}

$db->transComplete();
```

---

## 📊 Ringkasan Lengkap

| Fitur | Jumlah | Lokasi |
|-------|--------|--------|
| **DDL** | 9 jenis | `database.sql` |
| **Tabel** | 6 | level, tarif, pelanggan, user, penggunaan, tagihan |
| **INDEX** | 20 | 14 implicit + 6 explicit |
| **VIEW** | 3 | v_tagihan_lengkap, v_statistik_pelanggan, v_tagihan_overdue |
| **STORED PROCEDURE** | 3 | sp_get_tagihan_pelanggan, sp_bayar_tagihan, sp_laporan_pendapatan |
| **FUNCTION** | 3 | fn_total_tunggakan, fn_hitung_denda, fn_nama_bulan |
| **TRIGGER** | 1 | after_penggunaan_insert |
| **DML** | INSERT, UPDATE, DELETE | Models & database.sql |

---

**File Lengkap:** `d:\xampp\htdocs\pln\listrik-ci4\docs\database\database.sql`
