# 🏥 Sistem Informasi Manajemen Rumah Sakit (ERP & CRM)

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
  <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
  <img src="https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white"/>
  <img src="https://img.shields.io/badge/Alpine.js-3-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=black"/>
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
  <img src="https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white"/>
</p>

---

## 📋 Daftar Isi

- [Tentang](#tentang)
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Struktur Database](#struktur-database)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Penggunaan](#penggunaan)
- [Akun Demo](#akun-demo)
- [Hak Akses](#hak-akses)
- [Testing](#testing)
- [Lisensi](#lisensi)

---

## 🏥 Tentang

**Sistem Informasi Manajemen Rumah Sakit (ERP & CRM)** adalah aplikasi berbasis web yang dirancang untuk mengelola operasional rumah sakit atau klinik secara terintegrasi. Sistem ini menggabungkan modul **ERP** (Enterprise Resource Planning) untuk manajemen sumber daya internal dan **CRM** (Customer Relationship Management) untuk pengelolaan hubungan dengan pasien.

Dibangun dengan **Laravel 12**, sistem ini menyediakan solusi lengkap mulai dari pendaftaran pasien, penjadwalan dokter, pencatatan rekam medis, manajemen obat, hingga pembuatan laporan keuangan dan operasional.

---

## ✨ Fitur

### 👥 Manajemen Pasien
- Registrasi dan pengelolaan data pasien
- Nomor rekam medis otomatis
- Kategori pasien (Reguler, BPJS, VIP)
- Riwayat kunjungan dan rekam medis
- Informasi golongan darah, alergi, dan kontak

### 👨‍⚕️ Manajemen Dokter
- Data lengkap dokter (izin praktik, SIP, spesialisasi)
- Penjadwalan praktik per hari
- Kuota pasien per jadwal
- Riwayat medis per dokter

### 🏥 Manajemen Poliklinik
- Data poliklinik dengan kode unik
- Lokasi dan deskripsi
- Penempatan jadwal dokter

### 📅 Penjadwalan
- Jadwal praktik dokter per hari
- Kuota pasien per sesi
- Status aktif/nonaktif
- Filter berdasarkan poliklinik

### 🚶 Manajemen Kunjungan
- Pendaftaran kunjungan pasien
- Nomor antrian otomatis
- Status kunjungan (menunggu, diproses, selesai, dibatalkan)
- Tipe kunjungan (Reguler, BPJS, VIP)
- Tracking keluhan pasien

### 📋 Rekam Medis
- Pencatatan diagnosis dan tindakan
- Resep obat terintegrasi
- Terkait dengan kunjungan dan dokter
- Riwayat medis pasien

### 💊 Manajemen Obat & Farmasi
- Data master obat (kode, nama, jenis, satuan)
- Stok obat dengan peringatan stok minimum
- Mutasi stok (masuk/keluar)
- Resep obat dari rekam medis

### 💰 Billing & Pembayaran
- Pembuatan tagihan otomatis
- Diskon dan metode pembayaran (Tunai, Transfer, BPJS)
- Status pembayaran (Belum Dibayar, Sebagian, Lunas)
- Riwayat pembayaran

### 📊 Laporan
- **Laporan Kunjungan** — filter berdasarkan tanggal, status, poliklinik
- **Laporan Pendapatan** — pendapatan harian, total pendapatan
- **Laporan Obat** — statistik penggunaan obat, stok menipis
- Dashboard ringkasan dengan grafik dan statistik

### ⭐ Umpan Balik
- Rating dan pesan dari pasien
- Monitoring kepuasan pasien

### 🔔 Follow-Up
- Penjadwalan follow-up pasien
- Status pending / completed
- Notifikasi follow-up tertunda

### 👤 Manajemen Pengguna & RBAC
- 4 level peran: **Admin**, **Staff**, **Dokter**, **Pasien**
- Middleware role-based access control
- Manajemen profil pengguna

---

## 🛠️ Teknologi

### Backend
| Teknologi | Versi | Kegunaan |
|-----------|-------|----------|
| **PHP** | ^8.2 | Bahasa pemrograman |
| **Laravel** | ^12.0 | Framework web full-stack |
| **Laravel Breeze** | ^2.4 | Scaffolding autentikasi |
| **Laravel Sail** | ^1.41 | Docker development environment |
| **PHPUnit** | ^11.5 | Pengujian |

### Frontend
| Teknologi | Versi | Kegunaan |
|-----------|-------|----------|
| **Vite** | ^7.0 | Build tool & dev server |
| **Tailwind CSS** | ^3.1 | CSS framework utility-first |
| **Alpine.js** | ^3.4 | JavaScript reaktif ringan |
| **Blade** | — | Templating engine Laravel |
| **Axios** | ^1.11 | HTTP client |

### Database
| Teknologi | Kegunaan |
|-----------|----------|
| **MySQL** / **MariaDB** | Database utama |
| **SQLite** | Database development/testing |
| **PostgreSQL** / **SQL Server** | Alternatif database |
| **Redis** | Cache & session |

---

## 📦 Struktur Database

Sistem memiliki **16 tabel domain** dan **3 tabel infrastruktur**:

```
users                  👤 Akun pengguna (admin, staff, dokter, pasien)
patients               🧑‍⚕️ Data master pasien
doctors                👨‍⚕️ Data master dokter
polyclinics            🏥 Data poliklinik
schedules              📅 Jadwal praktik dokter
visits                 🚶 Kunjungan / pendaftaran pasien
medical_records        📋 Rekam medis pemeriksaan
prescriptions          💊 Resep obat
medicines              📦 Data master obat
medicine_stocks        📊 Mutasi stok obat
bills                  🧾 Tagihan / billing
bill_items             📝 Item tagihan (polymorphic)
follow_ups             🔔 Follow-up pasien
feedbacks              ⭐ Umpan balik pasien
```

---

## 🚀 Instalasi

### Prasyarat

- **PHP** >= 8.2
- **Composer** (manajer dependensi PHP)
- **Node.js** & **npm**
- **Database** (MySQL, MariaDB, PostgreSQL, SQL Server, atau SQLite)

### Instalasi Cepat (1 Perintah)

```bash
composer setup
```

Perintah di atas akan menjalankan: instalasi dependensi PHP → copy `.env` → generate key → migrasi database → instalasi npm → build aset frontend.

### Instalasi Manual

```bash
# 1. Clone repositori
git clone https://github.com/username/erp_crm_rs.git
cd erp_crm_rs

# 2. Install dependensi PHP
composer install

# 3. Konfigurasi environment
copy .env.example .env   # Windows
# cp .env.example .env   # Linux / Mac

# 4. Generate application key
php artisan key:generate

# 5. Konfigurasi database di file .env
#    Default (SQLite):
#    DB_CONNECTION=sqlite
#
#    Atau gunakan MySQL:
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=laravel_rs
#    DB_USERNAME=root
#    DB_PASSWORD=

# 6. Jalankan migrasi database
php artisan migrate

# 7. (Opsional) Seed data demo
php artisan db:seed

# 8. Install dan build aset frontend
npm install
npm run build

# 9. Jalankan server
php artisan serve
```

Akses aplikasi di **http://localhost:8000**

### Development dengan Hot-Reload

```bash
composer dev
```

Menjalankan secara bersamaan: Laravel dev server, queue worker, log viewer, dan Vite HMR.

### Docker (Laravel Sail)

```bash
php artisan sail:install
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate --seed
```

---

## 🧪 Testing

```bash
composer test
```

Menjalankan seluruh test suite menggunakan **PHPUnit** dengan SQLite in-memory untuk isolasi dan kecepatan.

---

## 👤 Akun Demo

Setelah menjalankan `php artisan db:seed`, akun berikut tersedia:

| Peran | Email | Password |
|-------|-------|----------|
| **Admin** | admin@rs.com | `password` |
| **Staff** | staff@rs.com | `password` |
| **Dokter** | budi@rs.com | `password` |
| **Dokter** | ani@rs.com | `password` |
| **Dokter** | cahyo@rs.com | `password` |
| **Dokter** | dewi@rs.com | `password` |
| **Pasien** | pasien1@rs.com s/d pasien5@rs.com | `password` |

---

## 🔐 Hak Akses

| Modul | Admin | Staff | Dokter | Pasien |
|-------|:-----:|:-----:|:------:|:------:|
| Manajemen Pasien | ✅ | ✅ | ❌ | ❌ |
| Manajemen Dokter | ✅ | ❌ | ❌ | ❌ |
| Manajemen Poliklinik | ✅ | ❌ | ❌ | ❌ |
| Penjadwalan | ✅ | ✅ | ✅ | ❌ |
| Kunjungan | ✅ | ✅ | ✅ | ❌ |
| Rekam Medis | ✅ | ✅ | ✅ | ❌ |
| Manajemen Obat | ✅ | ✅ | ❌ | ❌ |
| Billing | ✅ | ✅ | ❌ | ❌ |
| Laporan | ✅ | ❌ | ❌ | ❌ |
| Follow-Up | ✅ | ✅ | ✅ | ❌ |
| Umpan Balik | ✅ | ✅ | ✅ | ❌ |

---

## ⚙️ Konfigurasi Lingkungan

| Variabel | Default | Deskripsi |
|----------|---------|-----------|
| `APP_NAME` | `Laravel` | Nama aplikasi |
| `APP_ENV` | `local` | Environment (`local`, `production`, `testing`) |
| `APP_DEBUG` | `true` | Mode debug |
| `APP_URL` | `http://localhost` | URL aplikasi |
| `DB_CONNECTION` | `sqlite` | Driver database |
| `DB_HOST` | `127.0.0.1` | Host database |
| `DB_PORT` | `3306` | Port database |
| `DB_DATABASE` | `laravel_rs` | Nama database |
| `DB_USERNAME` | `root` | Username database |
| `DB_PASSWORD` | — | Password database |
| `SESSION_DRIVER` | `database` | Driver session |
| `QUEUE_CONNECTION` | `database` | Driver antrian |
| `MAIL_MAILER` | `log` | Driver email |

---

## 📖 Penggunaan

### Perintah Penting

```bash
# Setup lengkap
composer setup

# Development (hot-reload)
composer dev

# Migrasi database
php artisan migrate
php artisan migrate:fresh --seed   # Reset + seed data demo

# Build frontend
npm run build                      # Production
npm run dev                        # Development (HMR)

# Testing
composer test

# Maintenance
php artisan optimize               # Cache framework
php artisan config:clear           # Hapus cache konfigurasi
php artisan cache:clear            # Hapus cache aplikasi
```

---

## 🧪 Testing

```bash
composer test
```

Test menggunakan **PHPUnit** dengan SQLite in-memory untuk performa optimal. Cakupan test meliputi autentikasi, profil pengguna, dan contoh fitur.

---

## 🗺️ Roadmap

- [x] Autentikasi & RBAC
- [x] Manajemen Pasien
- [x] Manajemen Dokter
- [x] Manajemen Poliklinik
- [x] Penjadwalan
- [x] Kunjungan & Antrian
- [x] Rekam Medis & Resep
- [x] Manajemen Obat & Stok
- [x] Billing & Pembayaran
- [x] Laporan (Kunjungan, Pendapatan, Obat)
- [x] Follow-Up Pasien
- [x] Umpan Balik & Rating
- [ ] API RESTful
- [ ] Notifikasi Real-time
- [ ] Modul Laboratorium
- [ ] Modul Rawat Inap
- [ ] Integrasi Pembayaran Online
- [ ] Aplikasi Mobile

---

## 🤝 Kontribusi

Kontribusi selalu diterima! Silakan buat *pull request* atau laporkan *issue* untuk perbaikan dan saran.

---

## 📄 Lisensi

Proyek ini adalah perangkat lunak open-source yang dikembangkan untuk keperluan manajemen rumah sakit dan klinik.
