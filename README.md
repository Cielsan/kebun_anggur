# Website Kebun Anggur - Portable Version

## Cara Memindahkan ke Device Lain

### 1. Clone/Copy Folder Lengkap
Copy seluruh folder `kebun_anggur` ke device tujuan.

### 2. Pastikan PHP Terinstall
Pastikan device tujuan sudah install PHP (minimal PHP 7.4).

### 3. Jalankan Website
```bash
cd kebun_anggur
php -S localhost:8000
```

### 4. Akses Website
Buka browser dan akses: `http://localhost:8000`

## Fitur Database
- Menggunakan **SQLite** (file-based) sehingga data tersimpan di `db/kebun_anggur.sqlite`
- Tidak memerlukan MySQL/XAMPP
- Data produk, artikel, pesanan, dll tersimpan dalam satu file

## Login Admin
- Username: `admin`
- Password: `admin123`

## Struktur Folder
```
kebun_anggur/
├── admin/              # Halaman admin
├── assets/             # File CSS/JS
├── customer/           # Halaman customer
├── db/                 # Database SQLite
│   ├── kebun_anggur.sqlite  # File database
│   └── sessions/      # Session files
├── gambarproduk/       # Gambar produk lama
├── includes/           # File include (header, footer, db)
├── uploads/
│   ├── product_images/ # Gambar produk baru
│   └── article_images/ # Gambar artikel
└── *.php               # File halaman utama
```

## Catatan
- Semua gambar yang diupload tersimpan di folder `uploads/`
- Database tersimpan di `db/kebun_anggur.sqlite`
- Saat dipindahkan, pastikan folder `uploads/` dan `db/` juga ter-copy