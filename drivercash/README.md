# 🚗 DriverCash — Sistem Keuangan Pribadi Driver Maxim

Aplikasi web pengelolaan keuangan pribadi khusus untuk driver ojol (**Maxim**) yang dibangun dengan **Laravel 13**, **Tailwind CSS**, **Alpine.js**, dan **Chart.js** dengan tema antarmuka **Dark Mode**.

---

## 🚀 Fitur Utama

1. **Dashboard Eksekutif**:
   - Total pendapatan hari ini & bulan ini.
   - Total pengeluaran operasional hari ini & bulan ini.
   - Pendapatan bersih riil (pendapatan - biaya operasional aktual).
   - Saldo Maxim saat ini (aset aktif driver).
   - Grafik interaktif tren 7 hari terakhir (Pendapatan vs Pengeluaran).
   - Transaksi pendapatan terbaru & progres alokasi dana.

2. **Pendapatan Harian**:
   - Pencatatan rekapitulasi harian (total pendapatan & jumlah order selesai).
   - Constraint 1 hari = 1 rekap unik per user.

3. **Pengeluaran Operasional**:
   - Kategori default: **Bensin**, **Makan**, **Program Fokus**, **Turbo**.
   - Metode pembayaran: **Cash**, **Saldo Maxim**, dan **Bank**.
   - Integrasi otomatis dengan transaksi Saldo Maxim jika metode pembayaran menggunakan saldo Maxim.

4. **Saldo Maxim**:
   - Pengaturan saldo awal.
   - Pencatatan transaksi top-up, pemakaian, refund, dan adjustment.
   - Penghitungan otomatis saldo akhir (aset driver, bukan biaya operasional).

5. **Alokasi Uang**:
   - Pembagian persentase pendapatan untuk pos anggaran (Tabungan, Operasional, Dana Darurat, Pribadi).

6. **Laporan Keuangan**:
   - Filter tanggal fleksibel (harian, mingguan, bulanan, custom).
   - Visualisasi grafik dan rincian pengeluaran per kategori.

7. **Desain Modern Dark Mode**:
   - Palet warna: Dark Navy (`#0B1120`), Dark Slate (`#0F172A`, `#1E293B`), Emerald Green (`#10B981`), Rose Red (`#EF4444`).
   - Responsif untuk layar Desktop, Tablet, dan Smartphone.

---

## 💻 Kebutuhan Sistem

- **PHP**: >= 8.2 (Teruji pada PHP 8.5.11)
- **Composer**: >= 2.x
- **Node.js**: >= 18.x & NPM
- **Database**: SQLite (default dev) atau MySQL / MariaDB

---

## 🛠️ Panduan Instalasi & Menjalankan

### 1. Clone atau Buka Direktori Proyek
```bash
cd d:\Drivercash\drivercash
```

### 2. Install Dependensi PHP & JavaScript
```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)
Salin file `.env.example` ke `.env` (jika belum ada) dan generate app key:
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Secara default, aplikasi menggunakan database **SQLite** (`database/database.sqlite`).
Jika ingin menggunakan **MySQL**, sesuaikan konfigurasi di `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=drivercash
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan Migrasi & Seeder
```bash
php artisan migrate --seed
```

### 6. Build Aset Frontend
```bash
npm run build
# Atau untuk mode development:
npm run dev
```

### 7. Jalankan Server Lokal
```bash
php artisan serve
```
Akses aplikasi melalui browser di: `http://localhost:8000`

---

## 🔑 Akun Demo (Bawaan Seeder)

- **Email:** `driver@drivercash.test`
- **Password:** `password`

Anda juga dapat mendaftarkan akun baru melalui menu register.
