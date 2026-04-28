# Panduan Wireframe Website Kebun Anggur

## 1. Halaman Utama (`index.php`)
### Elemen Utama:
- **Header**:
  - Navigasi utama dengan tautan ke halaman produk, pelatihan, dan lainnya.
- **Banner Utama**:
  - Judul besar dengan tagline.
  - Tombol aksi:
    - "Belanja Sekarang"
    - "Ikut Pelatihan"
- **Keunggulan**:
  - Grid 4 kolom dengan:
    - Ikon
    - Judul
    - Deskripsi singkat
- **Produk Terbaru**:
  - Daftar produk (6 item) dengan:
    - Gambar
    - Nama
    - Harga
- **Artikel Terbaru**:
  - Daftar artikel (3 item) dengan:
    - Gambar
    - Judul
    - Kategori
- **Testimoni**:
  - Slider atau daftar testimoni (3 item).

---

## 2. Dashboard Admin (`admin/dashboard.php`)
### Elemen Utama:
- **Sidebar Navigasi**:
  - Tautan ke berbagai tab:
    - Dashboard
    - Produk
    - Artikel
    - Pelatihan
    - Lainnya
- **Statistik**:
  - Total pelanggan
  - Total produk
  - Total pesanan
  - Total pendapatan
  - Status pending (pelatihan, layanan, pesanan)
- **Tabel Data**:
  - Daftar produk, artikel, atau pesanan tergantung tab yang dipilih.
- **Aksi Admin**:
  - Tombol untuk:
    - Menghapus
    - Menyetujui
    - Menyelesaikan item

---

## 3. Halaman Produk (`produk.php`)
### Elemen Utama:
- **Sidebar Kategori**:
  - Daftar kategori produk dengan tautan.
- **Daftar Produk**:
  - Grid produk dengan:
    - Gambar
    - Nama
    - Harga
    - Tombol "Detail"
- **Detail Produk (Opsional)**:
  - Jika produk dipilih, tampilkan:
    - Gambar
    - Deskripsi
    - Informasi tambahan

---

## Catatan Tambahan
- Gunakan Tailwind CSS untuk styling elemen UI.
- Pastikan semua elemen responsif untuk perangkat mobile dan desktop.
- Struktur direktori:
  - **`assets/`**: Untuk file CSS dan JavaScript.
  - **`uploads/`**: Untuk gambar produk dan artikel.
  - **`db/`**: Untuk file database SQLite.

---

Dokumen ini dapat digunakan sebagai panduan untuk membuat desain di Figma atau alat desain lainnya.