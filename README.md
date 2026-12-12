# StockEase
## Web-Based Inventory Management System

StockEase merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan inventaris barang secara terstruktur dan efisien. Aplikasi ini menyediakan pengelolaan data barang, kategori, transaksi stok masuk dan keluar, riwayat transaksi, serta manajemen pengguna dengan pembagian hak akses berdasarkan peran.

StockEase dikembangkan sebagai proyek akhir mata kuliah **Pemrograman Berbasis Platform (PBP)**, Program Studi Teknik Informatika, Universitas Negeri Surabaya.

---

## 1. Identitas Tim Pengembang

| No. | Nama | NIM | Tanggung Jawab Utama |
|---|---|---|---|
| 1 | Dhany Erlangga | 25051204192 | Pengembangan Transaksi Stok |
| 2 | Adiyandra Vlatienska Pungkaswan | 25051204066 | Autentikasi dan Manajemen Pengguna |
| 3 | Moaadh Ghamdan Ali Abdulqadeer | 25051204253 | Dashboard dan Integrasi Frontend |
| 4 | Muhammad Akmal Nabil | 25051204224 | Manajemen Barang dan Kategori |

Seluruh anggota berkontribusi dalam proses pengembangan, integrasi, dan pengujian aplikasi sesuai pembagian tanggung jawab masing-masing.

---

## 2. Tujuan Pengembangan

StockEase dikembangkan untuk:

- Mempermudah pengelolaan data inventaris barang.
- Mengelola informasi barang dan kategori secara terstruktur.
- Mencatat transaksi stok masuk (*Stock In*) dan stok keluar (*Stock Out*).
- Menyediakan riwayat transaksi yang dapat dicari dan difilter.
- Menampilkan ringkasan kondisi inventaris melalui dashboard.
- Menerapkan pembagian hak akses berdasarkan peran pengguna.

---

## 3. Fitur Aplikasi

### 3.1 Autentikasi Pengguna
- Login dan logout.
- Registrasi akun pengguna.
- Validasi data autentikasi.
- Pengelolaan sesi pengguna.

### 3.2 Dashboard
- Menampilkan jumlah barang.
- Menampilkan jumlah kategori.
- Menampilkan total stok inventaris.
- Menampilkan informasi barang dengan stok rendah.
- Menampilkan ringkasan pergerakan stok selama tujuh hari.
- Menampilkan transaksi terbaru.

### 3.3 Manajemen Kategori
- Menambahkan kategori barang.
- Menampilkan daftar kategori.
- Mengubah informasi kategori.
- Menghapus kategori.

### 3.4 Manajemen Barang
- Menambahkan data barang.
- Menampilkan daftar barang.
- Mengubah informasi barang.
- Menghapus data barang.
- Melakukan pencarian dan penyaringan data barang.

### 3.5 Transaksi Stok
- Mencatat transaksi stok masuk (*Stock In*).
- Mencatat transaksi stok keluar (*Stock Out*).
- Memilih barang yang akan ditransaksikan.
- Menentukan jumlah transaksi.
- Menambahkan catatan transaksi.
- Memperbarui jumlah stok berdasarkan transaksi.

### 3.6 Riwayat Transaksi
- Menampilkan riwayat transaksi inventaris.
- Melakukan pencarian transaksi berdasarkan nama atau kode barang.
- Memfilter transaksi berdasarkan jenis transaksi.
- Memfilter transaksi berdasarkan rentang tanggal.
- Menampilkan informasi barang, jumlah, pengguna, dan waktu transaksi.

### 3.7 Manajemen Pengguna
- Menampilkan daftar pengguna.
- Mengelola akun pengguna.
- Mengatur peran pengguna.
- Menampilkan status persetujuan akun.
- Menyetujui registrasi pengguna dengan peran Staff.

---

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
| Mengakses Manajemen Pengguna | Ya | Tidak |
| Menyetujui Registrasi Staff | Ya | Tidak |

**Admin** memiliki hak akses untuk mengelola inventaris, kategori, transaksi stok, dan akun pengguna.

**Staff** memiliki hak akses untuk melihat informasi inventaris serta melakukan transaksi stok masuk dan stok keluar.

---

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
| Node.js dan npm | Lingkungan dan dependency manager JavaScript |

---

## 6. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP versi 8.2 atau lebih baru.
- Composer.
- MySQL atau MariaDB.
- Node.js dan npm.
- Git.
- Web browser.

XAMPP dapat digunakan sebagai lingkungan pengembangan lokal untuk menjalankan Apache dan MySQL.

---

## 7. Instalasi dan Konfigurasi

### 7.1 Clone Repository

Unduh source code dari repository GitHub:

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

Salin file `.env.example` menjadi `.env`.

Untuk Windows CMD:

```bash
copy .env.example .env
```

Buka file `.env`, kemudian sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockease_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL pada perangkat masing-masing.

### 7.4 Generate Application Key

Jalankan perintah:

```bash
php artisan key:generate
```

### 7.5 Membuat Database

Buat database dengan nama:

```text
stockease_db
```

Database dapat dibuat melalui phpMyAdmin atau MySQL.

### 7.6 Menjalankan Migration

Jalankan migration untuk membuat tabel-tabel yang diperlukan aplikasi:

```bash
php artisan migrate
```

Pastikan akun Admin awal telah tersedia sebelum melakukan pengelolaan pengguna dan persetujuan registrasi Staff.

### 7.7 Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Pada terminal terpisah, jalankan Vite untuk lingkungan pengembangan:

```bash
npm run dev
```

Aplikasi dapat diakses melalui browser pada alamat:

```text
http://127.0.0.1:8000
```

### 7.8 Build Frontend untuk Produksi

Untuk menghasilkan aset frontend yang siap digunakan pada lingkungan produksi, jalankan:

```bash
npm run build
```

---

## 8. Struktur Direktori

Struktur utama proyek StockEase:

```text
StockEase/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── CategoryController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── ItemController.php
│   │   │   ├── StockTransactionController.php
│   │   │   └── UserManagementController.php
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
├── composer.lock
├── package.json
├── package-lock.json
└── vite.config.js
```

---

## 9. Identitas Akademik

| Keterangan | Informasi |
|---|---|
| Nama Proyek | StockEase |
| Mata Kuliah | Pemrograman Berbasis Platform (PBP) |
| Program Studi | Teknik Informatika |
| Fakultas | Fakultas Teknik |
| Universitas | Universitas Negeri Surabaya |
| Dosen Pengampu | Rifqi Abdillah, M.Kom. |
| Tahun | 2026 |

---

## 10. Repository GitHub

Source code StockEase dikelola menggunakan Git dan disimpan pada repository GitHub.

**Repository:**

https://github.com/DhanyErlangga192/StockEase

Repository saat ini menggunakan pengaturan akses Private.

---

## 11. Status Pengembangan

Pengembangan fitur utama StockEase telah diselesaikan dan aplikasi telah melalui pengujian fungsional pada lingkungan lokal.

Source code telah diunggah ke repository GitHub, termasuk dokumentasi proyek dan pembagian tanggung jawab tim.

Tahapan lanjutan proyek meliputi:

1. Deployment aplikasi ke layanan hosting.
2. Konfigurasi database pada lingkungan produksi.
3. Pengujian aplikasi setelah deployment.
4. Pengujian performa menggunakan PageSpeed Insights.
5. Penyelesaian laporan akhir dan persiapan presentasi proyek.

---

**StockEase — Simplifying Inventory Management.**
