# 📋 PLANNING PENGERJAAN PROYEK
## Aplikasi Pembayaran Listrik Pascabayar

---

## 📊 RINGKASAN PROYEK

**Nama Proyek:** Aplikasi Pembayaran Listrik Pascabayar  
**Framework:** CodeIgniter 4  
**Database:** MySQL  
**Arsitektur:** Client-Server (Web-based)  
**Total Estimasi Waktu:** 10-12 Hari Kerja

---

## 🎯 UNIT KOMPETENSI YANG HARUS DISELESAIKAN

1. ✅ Menganalisis Skalabilitas Perangkat Lunak (40 menit)
2. ✅ Mengimplementasikan Algoritma Pemrograman (60 menit)
3. ✅ Menggunakan SQL (60 menit)
4. ✅ Menerapkan Akses Basis Data (120 menit)
5. ✅ Membuat Dokumen Kode Program (30 menit)
6. ✅ Melakukan Debugging (30 menit)
7. ✅ Melakukan Profiling Program (45 menit)
8. ✅ Melakukan Code Review (30 menit)
9. ✅ Melaksanakan Pengujian Unit Program (60 menit)
10. ✅ Melaksanakan Pengujian Integrasi Program (60 menit)

---

## 📅 TIMELINE PENGERJAAN

### **FASE 1: PERSIAPAN & ANALISIS (Hari 1-2)**

#### Hari 1: Setup & Analisis Skalabilitas
- ⏰ **Waktu:** 6-8 jam
- 📝 **Unit:** J.620100.002.01

**Tasks:**
1. [ ] Install XAMPP/LAMP Stack
2. [ ] Install CodeIgniter 4
3. [ ] Setup Git repository
4. [ ] Analisis skalabilitas sistem
   - Identifikasi scope sistem
   - Analisis kompleksitas operasi
   - Analisis jumlah data dan pengguna
   - Analisis kebutuhan hardware
5. [ ] Buat presentasi skalabilitas (PPT/PDF)

**Output:**
- ✅ Environment development siap
- ✅ Dokumen analisis skalabilitas
- ✅ Presentasi teknis skalabilitas

---

#### Hari 2: Algoritma & Flowchart
- ⏰ **Waktu:** 4-6 jam
- 📝 **Unit:** J.620100.022.02

**Tasks:**
1. [ ] Buat flowchart untuk:
   - Menu utama
   - Input data
   - Sorting (Bubble/Quick Sort)
   - Searching (Binary/Linear Search)
2. [ ] Buat pseudocode lengkap
3. [ ] Implementasi algoritma dalam PHP/JavaScript
4. [ ] Hitung kompleksitas waktu (Big O)
5. [ ] Hitung kompleksitas memori

**Output:**
- ✅ Flowchart (draw.io/Lucidchart)
- ✅ Pseudocode
- ✅ Analisis kompleksitas algoritma

---

### **FASE 2: DATABASE DESIGN & IMPLEMENTATION (Hari 3-4)**

#### Hari 3: Database Design
- ⏰ **Waktu:** 6-8 jam
- 📝 **Unit:** J.620100.020.02

**Tasks:**
1. [ ] Buat Conceptual Data Model (CDM)
2. [ ] Buat Physical Data Model (PDM)
3. [ ] Implementasi DDL:
   ```sql
   - CREATE DATABASE
   - CREATE TABLES (level, user, pelanggan, penggunaan, tarif, tagihan)
   - PRIMARY KEY & FOREIGN KEY
   - INDEXES
   ```
4. [ ] Implementasi DML:
   ```sql
   - INSERT sample data
   ```
5. [ ] Buat VIEW untuk informasi penggunaan listrik
6. [ ] Buat STORED PROCEDURE (pelanggan 900 watt)
7. [ ] Buat FUNCTION (hitung total penggunaan)
8. [ ] Buat TRIGGER (auto insert tagihan)
9. [ ] Test COMMIT & ROLLBACK

**Output:**
- ✅ ERD Diagram
- ✅ Script SQL lengkap
- ✅ Database terisi sample data

---

#### Hari 4: Testing SQL & Connection
- ⏰ **Waktu:** 4-5 jam
- 📝 **Unit:** J.620100.020.02 (lanjutan)

**Tasks:**
1. [ ] Test semua query SELECT
2. [ ] Test JOIN antar tabel
3. [ ] Test VIEW, PROCEDURE, FUNCTION, TRIGGER
4. [ ] Dokumentasi query
5. [ ] Setup database connection di CodeIgniter

**Output:**
- ✅ Database fully functional
- ✅ Connection file configured

---

### **FASE 3: APLIKASI DEVELOPMENT (Hari 5-8)**

#### Hari 5-6: Core Application
- ⏰ **Waktu:** 12-14 jam
- 📝 **Unit:** J.620100.021.02

**Tasks:**

**Day 5:**
1. [ ] Setup CodeIgniter Structure:
   ```
   app/
   ├── Controllers/
   │   ├── Auth.php
   │   ├── Dashboard.php
   │   ├── Pelanggan.php
   │   └── Penggunaan.php
   ├── Models/
   │   ├── UserModel.php
   │   ├── PelangganModel.php
   │   ├── PenggunaanModel.php
   │   └── TagihanModel.php
   └── Views/
       ├── auth/
       ├── dashboard/
       ├── pelanggan/
       └── penggunaan/
   ```

2. [ ] Implementasi Authentication:
   - Login (Admin & Pelanggan)
   - Logout
   - Session management
   - Role-based access control

3. [ ] Create Base Template (Layout)
   - Header
   - Sidebar
   - Footer
   - AdminLTE/Bootstrap template

**Day 6:**
4. [ ] Module: Master Data Pelanggan
   - List pelanggan (DataTables)
   - Create pelanggan (Form validation)
   - Read/Detail pelanggan
   - Update pelanggan
   - Delete pelanggan (Soft delete)

5. [ ] Module: Penggunaan Listrik
   - Input penggunaan bulanan
   - Update penggunaan
   - Delete penggunaan
   - View history penggunaan

6. [ ] Module: Tagihan
   - Auto-generate via trigger
   - View tagihan per pelanggan
   - Search & filter tagihan

**Output:**
- ✅ Full CRUD functionality
- ✅ User authentication
- ✅ Role management

---

#### Hari 7: UI/UX & Advanced Features
- ⏰ **Waktu:** 6-8 jam

**Tasks:**
1. [ ] Implementasi Bootstrap/AdminLTE
2. [ ] DataTables untuk semua list
3. [ ] Chart.js untuk dashboard statistics
4. [ ] Form validation (client & server side)
5. [ ] Alert messages (SweetAlert2)
6. [ ] Responsive design
7. [ ] Export to PDF (TCPDF/DomPDF)
8. [ ] Export to Excel (PhpSpreadsheet)

**Output:**
- ✅ Professional UI/UX
- ✅ Interactive dashboard
- ✅ Export functionality

---

#### Hari 8: Performance & Security
- ⏰ **Waktu:** 5-6 jam

**Tasks:**
1. [ ] Implementasi caching (CodeIgniter cache)
2. [ ] Query optimization
3. [ ] Index database untuk performa
4. [ ] CSRF protection
5. [ ] XSS filtering
6. [ ] SQL injection prevention
7. [ ] Password hashing (bcrypt)
8. [ ] Input sanitization

**Output:**
- ✅ Aplikasi secure & optimized

---

### **FASE 4: DOCUMENTATION (Hari 9)**

#### Hari 9: Code Documentation
- ⏰ **Waktu:** 6-7 jam
- 📝 **Unit:** J.620100.023.02

**Tasks:**
1. [ ] Dokumentasi inline code:
   - PHPDoc comments untuk setiap function
   - Comment untuk logic kompleks
   - Explain parameter & return type

2. [ ] Dokumentasi modul:
   - Purpose setiap controller
   - Purpose setiap model
   - Flow diagram

3. [ ] Generate dokumentasi otomatis:
   - Install phpDocumentor
   - Generate HTML documentation
   - Review & validate

4. [ ] Buat README.md:
   - Installation guide
   - Configuration
   - Usage
   - API documentation (jika ada)

**Output:**
- ✅ Fully documented code
- ✅ Auto-generated documentation
- ✅ README & User Guide

---

### **FASE 5: TESTING & QUALITY ASSURANCE (Hari 10)**

#### Hari 10 (Pagi): Debugging
- ⏰ **Waktu:** 3-4 jam
- 📝 **Unit:** J.620100.025.02

**Tasks:**
1. [ ] Setup debugging tools:
   - Xdebug configuration
   - Error logging
   - Debug toolbar CI4

2. [ ] Systematic debugging:
   - Test setiap endpoint
   - Check error logs
   - Fix syntax errors
   - Fix logical errors
   - Fix runtime errors

3. [ ] Browser DevTools testing
4. [ ] Cross-browser testing

**Output:**
- ✅ Bug-free application
- ✅ Error log documentation

---

#### Hari 10 (Siang): Profiling
- ⏰ **Waktu:** 3-4 jam
- 📝 **Unit:** J.620100.031.001

**Tasks:**
1. [ ] Install profiling tools:
   - CodeIgniter Debug Toolbar
   - Blackfire.io / XHProf

2. [ ] Profile kriteria:
   - Execution time per function
   - Memory usage
   - Database query performance
   - Identify bottlenecks

3. [ ] Optimize:
   - Slow queries
   - Heavy functions
   - Memory leaks

4. [ ] Document hasil profiling

**Output:**
- ✅ Performance report
- ✅ Optimization recommendations

---

### **FASE 6: CODE REVIEW & TESTING (Hari 11)**

#### Hari 11 (Pagi): Code Review
- ⏰ **Waktu:** 2-3 jam
- 📝 **Unit:** J.620100.032.001

**Tasks:**
1. [ ] Review checklist:
   - PSR-12 coding standard compliance
   - DRY principle (Don't Repeat Yourself)
   - SOLID principles
   - Security best practices
   - CodeIgniter best practices

2. [ ] Tools:
   - PHP_CodeSniffer
   - PHPStan/Psalm (static analysis)

3. [ ] Manual review:
   - Code readability
   - Naming conventions
   - Comment quality

4. [ ] Refactoring jika perlu

**Output:**
- ✅ Clean, maintainable code
- ✅ Code review report

---

#### Hari 11 (Siang): Unit Testing
- ⏰ **Waktu:** 4-5 jam
- 📝 **Unit:** J.620100.033.02

**Tasks:**
1. [ ] Setup PHPUnit
2. [ ] Buat test cases untuk:
   - Model methods
   - Helper functions
   - Validation logic
   - Business logic

3. [ ] Test coverage:
   - Positive test cases
   - Negative test cases
   - Edge cases

4. [ ] Run tests & fix failures

**Sample Test Structure:**
```php
tests/
├── app/
│   ├── Controllers/
│   ├── Models/
│   │   ├── PelangganModelTest.php
│   │   └── PenggunaanModelTest.php
│   └── Libraries/
└── phpunit.xml
```

**Output:**
- ✅ Unit test suite
- ✅ Test coverage report

---

### **FASE 7: INTEGRATION TESTING & FINALISASI (Hari 12)**

#### Hari 12: Integration Testing
- ⏰ **Waktu:** 6-8 jam
- 📝 **Unit:** J.620100.034.02

**Tasks:**
1. [ ] Prepare test scenarios:
   - Login flow
   - CRUD operations flow
   - Tagihan generation flow
   - User role scenarios

2. [ ] Integration testing:
   - Test modul-modul terintegrasi
   - Test database transactions
   - Test API endpoints (jika ada)

3. [ ] User Acceptance Testing (UAT):
   - Test sebagai Admin
   - Test sebagai Pelanggan
   - Test semua fitur end-to-end

4. [ ] Load testing (optional):
   - Apache JMeter
   - Test concurrent users

5. [ ] Dokumentasi hasil testing:
   - Test cases
   - Test results
   - Bug reports
   - Fix documentation

**Output:**
- ✅ Integration test report
- ✅ UAT documentation
- ✅ Production-ready application

---

## 📁 STRUKTUR DIREKTORI FINAL

```
listrik-pascabayar/
├── app/
│   ├── Config/
│   │   ├── App.php
│   │   ├── Database.php
│   │   └── Routes.php
│   ├── Controllers/
│   │   ├── Auth.php
│   │   ├── Dashboard.php
│   │   ├── Pelanggan.php
│   │   ├── Penggunaan.php
│   │   └── Tagihan.php
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── LevelModel.php
│   │   ├── PelangganModel.php
│   │   ├── TarifModel.php
│   │   ├── PenggunaanModel.php
│   │   └── TagihanModel.php
│   ├── Views/
│   │   ├── layout/
│   │   │   ├── header.php
│   │   │   ├── sidebar.php
│   │   │   └── footer.php
│   │   ├── auth/
│   │   │   └── login.php
│   │   ├── dashboard/
│   │   │   └── index.php
│   │   ├── pelanggan/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   ├── edit.php
│   │   │   └── view.php
│   │   ├── penggunaan/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   └── edit.php
│   │   └── tagihan/
│   │       └── index.php
│   ├── Helpers/
│   └── Libraries/
├── public/
│   ├── css/
│   ├── js/
│   ├── img/
│   └── uploads/
├── writable/
│   ├── cache/
│   ├── logs/
│   └── uploads/
├── tests/
│   ├── app/
│   │   ├── Models/
│   │   └── Controllers/
│   └── phpunit.xml
├── docs/
│   ├── api/
│   ├── database/
│   │   ├── ERD.png
│   │   └── script.sql
│   ├── flowchart/
│   ├── analisis-skalabilitas.pdf
│   └── user-manual.pdf
├── .env
├── .gitignore
├── composer.json
└── README.md
```

---

## 🗄️ STRUKTUR DATABASE

```sql
-- Database: db_listrik_pascabayar

TABLES:
1. level
   - id_level (PK)
   - nama_level
   - deskripsi

2. user
   - id_user (PK)
   - username
   - password
   - nama_lengkap
   - email
   - id_level (FK)
   - id_pelanggan (FK, nullable)
   - created_at
   - updated_at

3. pelanggan
   - id_pelanggan (PK)
   - no_pelanggan (unique)
   - nama
   - alamat
   - no_telepon
   - daya_listrik (900/1300/2200)
   - created_at
   - updated_at

4. tarif
   - id_tarif (PK)
   - daya_listrik
   - tarif_per_kwh
   - created_at
   - updated_at

5. penggunaan
   - id_penggunaan (PK)
   - id_pelanggan (FK)
   - bulan
   - tahun
   - meter_awal
   - meter_akhir
   - total_kwh
   - created_at
   - updated_at

6. tagihan
   - id_tagihan (PK)
   - id_penggunaan (FK)
   - id_pelanggan (FK)
   - total_kwh
   - tarif_per_kwh
   - jumlah_bayar
   - status (BELUM_BAYAR/LUNAS)
   - tanggal_jatuh_tempo
   - tanggal_bayar
   - created_at
   - updated_at

VIEWS:
- view_penggunaan_listrik (join pelanggan, penggunaan, tarif)

STORED PROCEDURES:
- sp_pelanggan_900watt()

FUNCTIONS:
- fn_total_penggunaan_bulanan(p_id_pelanggan, p_bulan, p_tahun)

TRIGGERS:
- trg_after_insert_penggunaan (auto insert ke tabel tagihan)
```

---

## 🛠️ TOOLS & TEKNOLOGI

### Development
- **Backend:** PHP 8.1+, CodeIgniter 4
- **Database:** MySQL 8.0+
- **Frontend:** Bootstrap 5, jQuery, AdminLTE 3
- **Version Control:** Git & GitHub

### Libraries/Packages
```json
{
  "require": {
    "codeigniter4/framework": "^4.4",
    "phpoffice/phpspreadsheet": "^1.29",
    "dompdf/dompdf": "^2.0",
    "myth/auth": "^1.0"
  },
  "require-dev": {
    "phpunit/phpunit": "^9.5",
    "squizlabs/php_codesniffer": "^3.7",
    "phpstan/phpstan": "^1.10"
  }
}
```

### Frontend Libraries (CDN)
- Bootstrap 5.3
- jQuery 3.6
- DataTables 1.13
- SweetAlert2
- Chart.js
- Select2
- Font Awesome 6

### Testing Tools
- PHPUnit (Unit Testing)
- PHP_CodeSniffer (Code Standard)
- PHPStan (Static Analysis)
- Xdebug (Debugging)
- Apache JMeter (Load Testing)

### Documentation Tools
- phpDocumentor
- Draw.io (Flowchart)
- MySQL Workbench (ERD)
- Postman (API Testing)

---

## ✅ CHECKLIST DELIVERABLES

### Dokumen Teknis
- [ ] Analisis Skalabilitas (PDF/PPT)
- [ ] Flowchart Algoritma (PNG/PDF)
- [ ] Pseudocode Algoritma (DOC)
- [ ] ERD Database (PNG)
- [ ] Script SQL Lengkap (.sql)
- [ ] Code Documentation (HTML)
- [ ] README.md
- [ ] User Manual (PDF)

### Dokumentasi Testing
- [ ] Test Case Document
- [ ] Unit Test Report
- [ ] Integration Test Report
- [ ] Bug Report & Fix Log
- [ ] Performance Profiling Report
- [ ] Code Review Report

### Source Code
- [ ] Full source code aplikasi
- [ ] Database script
- [ ] Sample data
- [ ] .env.example file

### Demo
- [ ] Aplikasi running di localhost
- [ ] Admin account
- [ ] Pelanggan account
- [ ] Sample data lengkap

---

## 🎯 KRITERIA SUKSES

✅ **Fungsional:**
1. Login/Logout berfungsi (Admin & Pelanggan)
2. CRUD Pelanggan berfungsi
3. Input penggunaan listrik berfungsi
4. Auto-generate tagihan via trigger
5. View tagihan per pelanggan
6. Search & filter data
7. Export PDF & Excel
8. Role-based access control

✅ **Non-Fungsional:**
1. Response time < 2 detik
2. Zero syntax/runtime errors
3. Secure (CSRF, XSS, SQL Injection)
4. Responsive design
5. Clean code (PSR-12)
6. Well documented
7. 80%+ test coverage
8. Performance optimized

---

## 💡 TIPS PENGERJAAN

### Best Practices:
1. **Git Workflow:**
   - Commit setiap fitur selesai
   - Use meaningful commit messages
   - Branch untuk setiap feature

2. **Coding:**
   - Follow PSR-12 standard
   - Use meaningful variable names
   - Comment complex logic
   - DRY principle

3. **Database:**
   - Always use prepared statements
   - Index frequently queried columns
   - Use transactions untuk operasi multiple
   - Backup database regularly

4. **Testing:**
   - Test saat development, bukan di akhir
   - Test positive & negative cases
   - Test dengan data realistis

5. **Documentation:**
   - Document sambil coding
   - Keep documentation up-to-date
   - Use clear language

---

## 🚨 COMMON PITFALLS & SOLUTIONS

### Problem 1: Trigger tidak execute
**Solution:**
- Check syntax trigger
- Pastikan DELIMITER digunakan dengan benar
- Test trigger dengan INSERT manual

### Problem 2: Session tidak persist
**Solution:**
- Check session configuration di Config/App.php
- Pastikan cookie domain & path benar
- Clear browser cache

### Problem 3: Query lambat
**Solution:**
- Add indexes pada foreign keys
- Gunakan EXPLAIN untuk analisis query
- Implement caching
- Optimize JOIN queries

### Problem 4: Upload file gagal
**Solution:**
- Check upload_max_filesize di php.ini
- Check folder permissions (chmod 755)
- Validate file type & size

### Problem 5: CSRF token mismatch
**Solution:**
- Pastikan form include csrf_field()
- Check CSRF configuration
- Don't cache pages with forms

---

## 📚 RESOURCES

### Documentation:
- CodeIgniter 4: https://codeigniter.com/user_guide/
- PHP: https://www.php.net/manual/
- MySQL: https://dev.mysql.com/doc/
- Bootstrap: https://getbootstrap.com/docs/

### Tutorials:
- CodeIgniter CRUD: https://www.tutorialspoint.com/codeigniter/
- PHPUnit: https://phpunit.de/documentation.html
- Git: https://git-scm.com/doc

### Communities:
- Stack Overflow
- CodeIgniter Forum
- GitHub Issues

---

## 📞 SUPPORT

Jika ada pertanyaan atau kendala:
1. Check documentation terlebih dahulu
2. Search di Stack Overflow
3. Check CodeIgniter forum
4. Konsultasi dengan asesor

---

**Good Luck! 🚀**

**Remember:**
- Take breaks regularly
- Test incrementally
- Document as you go
- Ask when stuck
- Enjoy the process!

---

*Last Updated: January 2026*
