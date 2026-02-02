# 📦 Panduan Instalasi Aplikasi PLN Pascabayar

## Cara Instalasi

### 1. Copy Folder Proyek
Copy folder `listrik-ci4` ke dalam folder htdocs XAMPP.

### 2. Sesuaikan Config (PENTING!)
Edit 2 file berikut sesuai lokasi folder:

**File 1: `.env`** (baris `app.baseURL`)
```ini
# Jika di htdocs/listrik-ci4/
app.baseURL = 'http://localhost/listrik-ci4/public/'

# Jika di htdocs/pln/listrik-ci4/
app.baseURL = 'http://localhost/pln/listrik-ci4/public/'
```

**File 2: `public/.htaccess`** (baris `RewriteBase`)
```apache
# Jika di htdocs/listrik-ci4/
RewriteBase /listrik-ci4/public/

# Jika di htdocs/pln/listrik-ci4/
RewriteBase /pln/listrik-ci4/public/
```

---

### 2. Import Database
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Klik tab **Import**
3. Pilih file: `docs/database/database.sql`
4. Klik **Go**

---

### 3. Akses Aplikasi

**Via Apache (tanpa spark serve):**
```
http://localhost/[path-ke-folder]/listrik-ci4/public/
```

Contoh:
- `http://localhost/listrik-ci4/public/`
- `http://localhost/pln/listrik-ci4/public/`
- `http://localhost/projects/listrik-ci4/public/`

**Via PHP Spark Serve:**
```bash
cd path/to/listrik-ci4
php spark serve --port=8080
```
Akses: `http://localhost:8080`

---

### 4. Login

| Username | Password | Role |
|----------|----------|------|
| `admin` | `admin123` | Administrator |
| `PLN001` | `admin123` | Pelanggan |

---

## Troubleshooting

### Error "Not Found" setelah login?
- Pastikan mod_rewrite Apache aktif
- Restart Apache via XAMPP Control Panel

### Error Database?
- Pastikan MySQL sudah running
- Import ulang file `database.sql`

### Mau pindah folder?
- Tinggal copy paste, **tidak perlu ubah config apa-apa!**

---

## Struktur Folder

```
listrik-ci4/
├── app/
│   ├── Config/         # Konfigurasi
│   ├── Controllers/    # Logic aplikasi
│   ├── Filters/        # Middleware (auth)
│   ├── Models/         # Database model
│   └── Views/          # Tampilan HTML
├── docs/
│   └── database/       # File SQL
├── public/             # Entry point (akses dari sini!)
│   ├── .htaccess       # URL rewriting
│   └── index.php       # Front controller
└── .env                # Environment config
```
