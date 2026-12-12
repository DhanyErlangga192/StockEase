# StockEase
## Web-Based Inventory Management System

StockEase merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan inventaris barang secara terstruktur. Sistem ini dirancang untuk mengelola data barang, kategori, transaksi stok masuk dan keluar, riwayat transaksi, serta pengguna dengan pembagian hak akses berdasarkan peran.

Proyek ini dikembangkan sebagai pemenuhan tugas akhir mata kuliah **Pemrograman Berbasis Platform (PBP)**, Program Studi Teknik Informatika, Universitas Negeri Surabaya.

## 1. Identitas Tim Pengembang

| No. | Nama | NIM | Tanggung Jawab |
|---|---|---|---|
| 1 | Dhany Erlangga | 25051204192 | Pengembangan Transaksi Stok |
| 2 | Adiyandra Vlatienska Pungkaswan | 25051204066 | Autentikasi dan Manajemen Pengguna |
| 3 | Moaadh Ghamdan Ali Abdulqadeer | 25051204253 | Dashboard dan Integrasi Frontend |
| 4 | Muhammad Akmal Nabil | 25051204224 | Manajemen Barang dan Kategori |

Seluruh anggota berkontribusi dalam proses pengembangan, integrasi, dan pengujian sistem sesuai pembagian tanggung jawab masing-masing.

## 2. Tujuan Pengembangan

StockEase dikembangkan dengan tujuan:
- Mempermudah pengelolaan data inventaris barang.
- Mengelola data kategori dan informasi barang.
- Mencatat transaksi stok masuk dan stok keluar.
- Menyediakan riwayat transaksi inventaris.
- Menampilkan ringkasan informasi inventaris melalui dashboard.
- Menerapkan pembagian hak akses pengguna berdasarkan peran.

## 3. Fitur Sistem

### 3.1 Autentikasi Pengguna
- Login dan logout.
- Registrasi akun pengguna.
- Validasi data autentikasi.
- Pengelolaan sesi pengguna.

### 3.2 Dashboard
- Menampilkan jumlah barang dan kategori.
- Menampilkan total stok inventaris.
- Menampilkan informasi barang dengan stok rendah.
- Menampilkan ringkasan pergerakan stok.
- Menampilkan transaksi terbaru.

### 3.3 Manajemen Kategori
- Menambahkan kategori.
- Menampilkan daftar kategori.
- Mengubah informasi kategori.
- Menghapus kategori.

### 3.4 Manajemen Barang
- Menambahkan data barang.
- Menampilkan daftar barang.
- Mengubah informasi barang.
- Menghapus data barang.
- Pencarian dan penyaringan data barang.

### 3.5 Transaksi Stok
- Mencatat transaksi stok masuk (*Stock In*).
- Mencatat transaksi stok keluar (*Stock Out*).
- Menentukan barang dan jumlah transaksi.
- Menambahkan catatan transaksi.
- Memperbarui jumlah stok berdasarkan transaksi.

### 3.6 Riwayat Transaksi
- Menampilkan riwayat transaksi inventaris.
- Pencarian transaksi.
- Penyaringan berdasarkan jenis dan tanggal transaksi.
- Menampilkan informasi barang, jumlah, pengguna, dan waktu transaksi.

### 3.7 Manajemen Pengguna
- Menampilkan daftar pengguna.
- Mengelola akun pengguna.
- Mengatur peran pengguna.
- Mengelola persetujuan registrasi Staff.

## 4. Hak Akses Pengguna

StockEase menerapkan dua jenis peran pengguna, yaitu Admin dan Staff.

| Hak Akses | Admin | Staff |
|---|:---:|:---:|
| Mengakses Dashboard | Ya | Ya |
| Melihat Data Barang | Ya | Ya |
| Mengelola Data Barang | Ya | Tidak |
| Mengelola Kategori | Ya | Tidak |
| Melakukan Stock In | Ya | Ya |
| Melakukan Stock Out | Ya | Ya |
| Melihat Riwayat Transaksi | Ya | Ya |
| Mengelola Pengguna | Ya | Tidak |
| Menyetujui Registrasi Staff | Ya | Tidak |

## 5. Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP 8.2 | Bahasa pemrograman backend |
| Laravel 12 | Framework pengembangan aplikasi |
| MySQL | Sistem manajemen basis data |
| Bootstrap 5.3.3 | Framework antarmuka pengguna |
| HTML | Struktur halaman web |
| CSS | Pengaturan tampilan halaman |
| JavaScript | Interaktivitas halaman |
| Chart.js | Visualisasi data dashboard |
| Vite | Build tool frontend |
| Composer | Dependency manager PHP |
| npm | Dependency manager JavaScript |

## 6. Persyaratan Sistem

Untuk menjalankan aplikasi secara lokal, diperlukan:
- PHP versi 8.2 atau lebih baru.
- Composer.
- MySQL atau MariaDB.
- Node.js dan npm.
- Git.
- Web browser.

XAMPP dapat digunakan sebagai lingkungan pengembangan lokal untuk menjalankan Apache dan MySQL.

## 7. Instalasi dan Konfigurasi

### 7.1 Clone Repository

```bash
git clone https://github.com/DhanyErlangga192/StockEase.git
```

Masuk ke direktori proyek:

```bash
cd StockEase
```

### 7.2 Instalasi Dependencies

Instal dependensi PHP:

```bash
composer install
```

Instal dependensi JavaScript:

```bash
npm install
```

### 7.3 Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

Windows CMD:

```bash
copy .env.example .env
```

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockease_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL pada lingkungan masing-masing.

### 7.4 Generate Application Key

```bash
php artisan key:generate
```

### 7.5 Membuat Database

Buat database dengan nama `stockease_db` melalui phpMyAdmin atau MySQL.

### 7.6 Menjalankan Migration

```bash
php artisan migrate
```

### 7.7 Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Jalankan Vite pada terminal terpisah:

```bash
npm run dev
```

Aplikasi dapat diakses melalui alamat:

```text
http://127.0.0.1:8000
```

## 8. Struktur Direktori

```text
StockEase/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

## 9. Identitas Akademik

| Keterangan | Informasi |
|---|---|
| Nama Proyek | StockEase |
| Mata Kuliah | Pemrograman Berbasis Platform (PBP) |
| Program Studi | Teknik Informatika |
| Fakultas | Fakultas Teknik |
| Universitas | Universitas Negeri Surabaya |
| Dosen Pengampu | Rifqi Abdillah, M.Kom. |
| Tahun Akademik | 2026 |

## 10. Repository

Source code StockEase disimpan dan dikelola menggunakan GitHub.

Repository: https://github.com/DhanyErlangga192/StockEase

## 11. Status Pengembangan

Pengembangan fitur utama dan pengujian fungsional aplikasi telah diselesaikan pada lingkungan lokal. Repository GitHub telah dibuat dan source code telah diunggah.

Tahap selanjutnya meliputi deployment aplikasi ke lingkungan hosting, pengujian pada lingkungan produksi, serta finalisasi dokumentasi proyek.
