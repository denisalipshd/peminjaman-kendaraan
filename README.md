# 🚗 Kendaraan Dispora | Sistem Pinjam Kendaraan

[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![Filament Version](https://img.shields.io/badge/Filament-5.x-amber.svg)](https://filamentphp.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.4-blue.svg)](https://www.php.net)

**Kendaraan Dispora** adalah aplikasi manajemen pinjam kendaraan berbasis web yang dirancang untuk mempermudah proses operasional bisnis rental mobil maupun motor. Aplikasi ini memungkinkan pelanggan melakukan pemesanan kendaraan secara online, sementara admin dapat mengelola data kendaraan, pelanggan, pengguna, dan transaksi pinjam melalui **Filament Admin Panel**.

Dibangun menggunakan teknologi modern **Laravel 12**, **Filament v5**, **Tailwind CSS**, dan **PHP 8.4**, aplikasi ini menawarkan performa yang cepat, antarmuka yang responsif, serta sistem manajemen data yang terstruktur dan mudah digunakan.

---

## ✨ Fitur Utama

### 🚗 Manajemen Kendaraan

* **CRUD Kendaraan:** Tambah, ubah, hapus, dan kelola data kendaraan dengan mudah.
* **Upload Gambar Kendaraan:** Menampilkan foto kendaraan pada halaman website dan panel admin.
* **Status Kendaraan:** Pengelolaan status kendaraan (Tersedia / Dipinjam) secara otomatis.
* **Informasi Kendaraan:** Menampilkan nama kendaraan, merk, tahun.

### 👤 Manajemen Customer

* **CRUD Customer:** Mengelola data pelanggan secara lengkap.
* **Pencarian Berdasarkan NIK:** Mempermudah pencarian pelanggan yang sudah pernah melakukan pinjaman.
* **Penyimpanan Otomatis:** Data customer baru akan tersimpan otomatis saat melakukan transaksi pinjaman.

### 📄 Manajemen Pinjam

* **Form Pinjaman Online:** Pelanggan dapat melakukan pemesanan kendaraan melalui website.
* **Riwayat Transaksi Pinjam:** Menyimpan seluruh data pinjaman kendaraan.
* **Update Status Otomatis:** Status kendaraan berubah menjadi **Dipinjam** saat transaksi dibuat dan dapat dikembalikan menjadi **Tersedia** setelah pinjaman selesai.
* **Cetak Invoice PDF:** Admin dapat mencetak bukti transaksi pinjaman dalam format PDF yang berisi data customer, kendaraan, periode pinjam, total pembayaran, dan informasi transaksi.

### 🖨️ Cetak Invoice

* **Generate PDF Otomatis:** Membuat invoice pinjaman dalam format PDF.
* **Informasi Lengkap:** Menampilkan data customer, data kendaraan, tanggal pinjam, tanggal kembali, serta status pinjam.
* **Nomor Invoice:** Setiap transaksi memiliki nomor invoice yang unik.
* **Siap Cetak:** Layout PDF dirancang rapi dan siap dicetak sebagai bukti transaksi.

### 🖥️ Dashboard Admin

* **Dashboard Filament v5:** Panel administrasi modern dan mudah digunakan.
* **Manajemen User:** CRUD pengguna sistem.
* **Monitoring Data:** Mengelola data kendaraan, customer, dan transaksi pinjaman dari satu dashboard.
* **Cetak Invoice Langsung:** Tersedia tombol aksi **Cetak PDF** pada setiap data pinjaman untuk menghasilkan invoice secara langsung dari panel admin.

---

## 🏗️ Tech Stack & Persyaratan Sistem

- **Framework:** Laravel 12
- **Admin Panel:** Filament v5
- **Frontend:** Blade + Tailwind CSS CDN
- **Database:** MySQL 8.0+
- **Versi PHP Minimal:** **PHP 8.4**

---

## 🚀 Panduan Instalasi (Cara Clone Proyek)

Ikuti langkah-langkah berikut untuk menjalankan aplikasi **Sistem Pinjam Kendaraan** di komputer atau localhost Anda.

### 1. Clone Repository

Buka Terminal atau Command Prompt, kemudian jalankan:

```bash
git clone https://github.com/denisalipshd/peminjaman-kendaraan.git

cd peminjaman-kendaraan
```

---

### 2. Install Dependency PHP

```bash
composer install
```

---

### 3. Salin File Environment

Linux / macOS

```bash
cp .env.example .env
```

Windows (CMD)

```cmd
copy .env.example .env
```

---

### 4. Konfigurasi Database

Buka file `.env`, kemudian sesuaikan konfigurasi database.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peminjaman_kendaraan
DB_USERNAME=root
DB_PASSWORD=
```

Buat database baru dengan nama:

```text
peminjaman_kendaraan
```

---

### 5. Generate Application Key

```bash
php artisan key:generate
```

---

### 6. Buat Storage Link

Agar gambar kendaraan dapat ditampilkan.

```bash
php artisan storage:link
```

---

### 7. Jalankan Migrasi Database

```bash
php artisan migrate --seed
```

---

### 8. Konfigurasi Aplikasi

Sesuaikan beberapa konfigurasi pada file `.env`.

```env
APP_NAME="Kendaraan Dispora"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

---

### 9. Bersihkan Cache Aplikasi

```bash
php artisan optimize:clear
```

---

### 10. Jalankan Server Laravel

```bash
php artisan serve
```

---

### 11. Akses Aplikasi

**Website Rental**

```text
http://localhost:8000
```

**Halaman Admin Filament**

```text
http://localhost:8000/admin
```
