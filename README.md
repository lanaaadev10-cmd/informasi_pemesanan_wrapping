# Sistem Informasi & Pemesanan Wrapping Kendaraan (Dantie Stiker)
> **Dokumentasi Resmi Arsitektur, Alur Integrasi Sistem, Panel Administrasi & Panduan Teknis Lengkap**

[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![Filament Version](https://img.shields.io/badge/Filament-5.0-F59E0B?style=flat-square&logo=filament)](https://filamentphp.com)
[![PHP Version](https://img.shields.io/badge/PHP-%5E8.2-777BB4?style=flat-square&logo=php)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-v3.1-38B2AC?style=flat-square&logo=tailwind-css)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-v3.4-8BC0D0?style=flat-square&logo=alpine.js)](https://alpinejs.dev)
[![Vite](https://img.shields.io/badge/Vite-v6.0-646CFF?style=flat-square&logo=vite)](https://vitejs.dev)
[![Test Suite](https://img.shields.io/badge/Tests-133%20Passed%20(581%20assertions)-success?style=flat-square&logo=pest)](https://pestphp.com)
[![License](https://img.shields.io/badge/License-Politeknik%20Negeri%20Banyuwangi-blue?style=flat-square)](#lisensi)

---
# Sistem Informasi & Pemesanan Wrapping Kendaraan (Dantie Stiker)

> **Web app untuk booking, kasir, dan manajemen bengkel wrapping kendaraan.**
> Dokumentasi lengkap: cara install, cara pakai, arsitektur, alur sistem, testing, deployment, dan workflow tim.

[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![Filament Version](https://img.shields.io/badge/Filament-5.0-F59E0B?style=flat-square&logo=filament)](https://filamentphp.com)
[![PHP Version](https://img.shields.io/badge/PHP-%5E8.2-777BB4?style=flat-square&logo=php)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-v3.4-38B2AC?style=flat-square&logo=tailwind-css)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-v3-8BC0D0?style=flat-square&logo=alpine.js)](https://alpinejs.dev)
[![Vite](https://img.shields.io/badge/Vite-v6-646CFF?style=flat-square&logo=vite)](https://vitejs.dev)
[![Test Suite](https://img.shields.io/badge/Tests-144%20Passed%20(630%20assertions)-success?style=flat-square&logo=pest)](https://pestphp.com)
[![License](https://img.shields.io/badge/License-Politeknik%20Negeri%20Banyuwangi-blue?style=flat-square)](#22-lisensi--kontributor)

---

## Quick Start (TL;DR)

Sudah punya **PHP 8.2+, Composer, Node.js 18+, dan MySQL**? Jalankan ini di terminal, di folder tempat kamu mau menyimpan proyek:

```bash
git clone https://github.com/lanaaadev10-cmd/informasi_pemesanan_wrapping.git
cd informasi_pemesanan_wrapping

composer install
npm install

cp .env.example .env          # Windows PowerShell: copy .env.example .env
php artisan key:generate

# Buat database kosong (misal: db_wrapping), lalu atur DB_* di file .env

php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka **http://localhost:8000** untuk halaman publik dan **http://localhost:8000/admin** untuk panel admin.

> **Baru pertama kali?** Baca [bagian 6 (Installation & Setup)](#6-installation--setup), di sana tiap langkah dijelaskan lengkap dengan alasannya.
> **Sudah punya proyeknya dan mau update?** Langsung ke [bagian 19-E (Cara Update setelah Pull)](#e-cara-update-setelah-git-pull).

---

## Daftar Isi

1. [Project Overview](#1-project-overview)
2. [Features (Fitur Utama)](#2-features-fitur-utama)
3. [Tech Stack (Teknologi Aktual)](#3-tech-stack-teknologi-aktual)
4. [Architecture (Arsitektur Sistem)](#4-architecture-arsitektur-sistem)
5. [Directory Structure (Struktur Folder)](#5-directory-structure)
6. [Installation & Setup](#6-installation--setup)
7. [Environment Configuration](#7-environment-configuration)
8. [Database Schema & Migrations](#8-database-schema--migrations)
9. [Admin Panel (Filament 5.x)](#9-admin-panel-filament-5x)
10. [User Flow (Alur Pengguna)](#10-user-flow-alur-pengguna)
11. [Admin Flow (Alur Pengelola Toko)](#11-admin-flow-alur-pengelola-toko)
12. [Order Flow (Booking & Walk-In)](#12-order-flow-booking--walk-in)
13. [Payment & Verification Flow](#13-payment--verification-flow)
14. [WhatsApp Custom Flow](#14-whatsapp-custom-flow)
15. [Frontend ↔ Backend Architecture](#15-frontend--backend-architecture)
16. [Testing & Quality Assurance](#16-testing--quality-assurance)
17. [Production Deployment](#17-production-deployment)
18. [Troubleshooting & Common Issues](#18-troubleshooting--common-issues)
19. [Development Workflow & Naming Conventions](#19-development-workflow--naming-conventions)
20. [Technology Decisions](#20-technology-decisions)
21. [FAQ (Pertanyaan Umum)](#21-faq-pertanyaan-umum)
22. [Lisensi & Kontributor](#22-lisensi--kontributor)

---

## 1. Project Overview

**Sistem Informasi Pemesanan Wrapping Kendaraan (Dantie Stiker)** adalah aplikasi web terintegrasi untuk digitalisasi operasional bengkel spesialis stiker dan wrapping kendaraan (mobil dan motor).

Dibuat untuk dua jenis pengguna:

| Pengguna | Apa yang bisa dilakukan |
| :--- | :--- |
| **Customer / Pelanggan** | Lihat katalog, booking jadwal, bayar (DP/Lunas), pantau progres pengerjaan, unduh invoice & garansi, beri rating |
| **Admin / Pengelola Bengkel** | Verifikasi booking & pembayaran, kelola jadwal & layanan, kasir walk-in, update progres pengerjaan, laporan keuangan |

### Masalah yang diselesaikan

Sistem ini memecahkan 5 kendala utama bisnis wrapping fisik:

1. **Pencegahan Overbooking:** Kapasitas workshop dibatasi maksimal **5 slot kendaraan per hari** secara otomatis, dengan penanganan konkurensi database dan cache lock (dua orang tidak bisa mengambil slot terakhir secara bersamaan).
2. **Katalog Terstandar & Selector 2 Tingkat:** Harga jelas lewat katalog terstruktur. Tingkat 1: jenis kendaraan (Mobil, Motor, Semua). Tingkat 2: kebutuhan (Jasa Pasang, Full Wrap, Custom, Aksesoris). Jasa Pasang & Custom diarahkan ke konsultasi WhatsApp.
3. **Penyatuan Pesanan Online & Kasir Offline (Walk-in):** Pelanggan yang datang langsung tanpa akun tetap tercatat lewat kasir Filament (`order_source = 'offline'`).
4. **Keamanan Transaksi & Dokumen Resmi:** Pembayaran berjenjang (DP 30% atau Lunas), verifikasi transfer oleh admin, invoice PDF berkode QR, dan sertifikat E-Warranty.
5. **Ekosistem Review Tertutup (Closed-Loop Trust):** Rating bintang 1-5 **hanya** bisa diberikan pelanggan yang pengerjaannya sudah berstatus `COMPLETED`.

---

## 2. Features (Fitur Utama)

### A. Customer & Public Facing

- **Landing Page Dinamis:** Katalog terpopuler, hero banner, galeri portofolio proyek nyata, dan testimoni terverifikasi.
- **Katalog E-Commerce & 2-Tier Cascading Selector:** Filter tingkat 1 (Mobil, Motor, Semua) dan tingkat 2 (Jasa Pasang, Full Wrap, Custom, Aksesoris). Tampilan 2 kolom di HP, counter badge dinamis, tombol WhatsApp dan Booking/Keranjang dipisah sesuai jenis layanan.
- **Booking Wizard 4 Langkah:** Pilih layanan, data kendaraan & addon, tanggal, lalu skema pembayaran. Ditampilkan sebagai stepper yang responsif (ada bilah bawah khusus layar HP).
- **Kalender Kuota Real-time:** Ketersediaan slot per hari (0-5), tanggal libur (*blocked dates*) otomatis tertutup, pilihan ukuran kendaraan (Small, Medium, Large).
- **Keranjang Belanja (Cart Hub):** Maksimal **3 paket aktif** per pelanggan (dijaga oleh `KeranjangLimitService`).
- **Hub Transaksi Terpadu (`/transaksi`):** Pantau pesanan online dan booking, dengan filter tab: Semua, Menunggu Pembayaran, Diproses, Selesai, Dibatalkan.
- **Pusat Tagihan (`/transaksi/tagihan`):** Daftar tagihan yang menunggu unggahan bukti transfer.
- **Dokumen PDF Resmi:** Invoice dan sertifikat garansi elektronik (*E-Warranty*) dengan kode QR dan barcode.
- **Rating Tertutup:** Modal ulasan bintang 1-5, filter kata kasar (*ContentGuard*), dan unggah hingga 2 foto dokumentasi.
- **Dashboard Pelanggan:** Widget kalender booking, booking aktif, paket unggulan, pengingat ulasan, galeri, dan menu aksi cepat.
- **Verifikasi Email & Autentikasi:** Register, login, lupa/reset password, dan verifikasi email (Laravel Breeze).

### B. Admin & Workshop Management (Filament Panel)

- **Dashboard Eksekutif:** Omzet, jumlah unit masuk, pemanfaatan slot, pesanan terbaru.
- **Workshop Kanban Board:** Papan visual alur pengerjaan unit secara real-time.
- **Manajemen Booking Online:** Cek data kendaraan & plat nomor, persetujuan slot, verifikasi bukti bayar, update status, foto progres, dan catatan mekanik.
- **Kasir Cepat Walk-In:** Form pesanan tamu langsung di toko, bayar tunai, mesin EDC, atau transfer instan.
- **Manajemen Layanan & Addon:** Harga, deskripsi, checklist fitur, kategori kendaraan, foto contoh, status aktif/nonaktif.
- **Master Kendaraan:** Merek dan model kendaraan dengan klasifikasi ukuran (*small*, *medium*, *large*).
- **Tanggal Libur (*Blocked Dates*):** Kunci tanggal untuk perawatan alat, libur nasional, atau cuti bersama.
- **Moderasi Testimoni & Balasan Resmi:** Setujui rating yang tampil publik, tambahkan balasan dari pemilik bengkel.
- **Laporan Finansial (`/admin/laporan`):** Rekonsiliasi arus kas gabungan booking online dan kasir fisik.

---

## 3. Tech Stack (Teknologi Aktual)

### Backend Core

| Komponen | Teknologi | Fungsi |
| :--- | :--- | :--- |
| Framework | Laravel 12 (`laravel/framework: ^12.0`) | Kerangka utama aplikasi |
| Bahasa | PHP 8.2+ | Typed properties, Enums, Match expressions |
| Admin Panel | Filament 5 (`filament/filament: ^5.0`) | Panel admin CRUD, widget, kanban |
| PDF | Barryvdh DomPDF 3.1 | Invoice & sertifikat garansi |
| API Token | Laravel Sanctum 4.3 | Autentikasi REST API |
| Hak Akses | Spatie Laravel Permission 7.3 | Role `admin` dan `user` |
| Pengaturan | Spatie Laravel Settings | Profil perusahaan, konten, dan layanan yang bisa diubah dari admin |
| Cache Client | Predis 3.6 | Koneksi Redis (opsional) |
| Scaffolding | Laravel Breeze 2.4 | Login, register, reset password, verifikasi email |

### Frontend & Styling

| Komponen | Teknologi |
| :--- | :--- |
| Template | Laravel Blade |
| CSS | Tailwind CSS 3.4 + `@tailwindcss/forms` |
| Interaktivitas | Alpine.js 3 |
| HTTP Client | Axios |
| Bundler | Vite 6 + `laravel-vite-plugin` |
| Ikon | Phosphor Icons |

> Font yang dipakai didefinisikan di `tailwind.config.js` dan `resources/css/app.css`.

### Database

- **MySQL 8.0+ / MariaDB 10.4+** untuk pengembangan dan produksi.
- **SQLite** untuk pengujian otomatis (cepat, tidak menyentuh database aplikasi).

### Quality Assurance

- **Pest PHP 4** dan **PHPUnit 11** sebagai test runner, **Mockery** untuk mocking.
- **144 test lulus (630 assertion)**.

---

## 4. Architecture (Arsitektur Sistem)

Pola **Clean Modular MVC** yang diperkuat **Service Layer**. Controller hanya menerima request dan validasi, logika bisnis berat ada di Service.

```
┌────────────────────────────────────────────────────────────────────────┐
│                          PRESENTATION LAYER                            │
│   Landing Pages (Blade)  │  Customer Hub (Alpine)  │  Filament Admin   │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │ HTTP Requests / AJAX
┌───────────────────────────────────▼────────────────────────────────────┐
│                           ROUTING & SECURITY                           │
│   Route Model Binding  │  Sanctum Token  │  Throttling & CSRF Shield   │
│   Spatie Role Middleware ('role:admin', 'role:user')  │  ContentGuard  │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │
┌───────────────────────────────────▼────────────────────────────────────┐
│                           CONTROLLER LAYER                             │
│  LandingPageController │ ReservasiController │ PelangganController     │
│  PesananController     │ PenilaianController │ TransaksiController     │
│  KeranjangController   │ BookingController   │ RatingController        │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │ Business Actions
┌───────────────────────────────────▼────────────────────────────────────┐
│                            SERVICE LAYER                               │
│  • SlotKuotaService       : Kalkulasi & cache-locking 5 slot/hari      │
│  • BookingService         : Alur reservasi, status & transaksi         │
│  • KeranjangService       : Logika keranjang belanja                   │
│  • KeranjangLimitService  : Batas maksimal 3 paket di keranjang        │
│  • OfflinePesananService  : Pesanan walk-in dari kasir                 │
│  • RatingService          : Kebijakan tertutup, validasi skor & teks   │
│  • CacheService           : Cache pengaturan perusahaan & layanan      │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │ ORM Queries & Events
┌───────────────────────────────────▼────────────────────────────────────┐
│                        DATA PERSISTENCE LAYER                          │
│  Eloquent Models: Reservasi, Pesanan, Layanan, Penilaian, User, dst.   │
│  Database Tables: puluhan migrasi dengan Foreign Keys & Index          │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 5. Directory Structure

```
informasi_pemesanan_wrapping/
├── app/
│   ├── Enums/                     # BookingStatus, OrderStatus, PaymentStatus
│   ├── Events/                    # Domain events (BookingCreated, BookingCompleted, dll.)
│   ├── Exceptions/                # SlotPenuhException, BookingFullException
│   ├── Filament/
│   │   ├── Pages/                 # Halaman kustom (WorkshopKanban)
│   │   ├── Resources/             # Resource CRUD admin (Bookings, Pesanans, dll.)
│   │   └── Widgets/               # Widget dashboard admin
│   ├── Helpers/                   # WhatsAppHelper, StaticContent
│   ├── Http/
│   │   ├── Controllers/           # Controller web (Booking, Keranjang, Rating, dll.)
│   │   │   ├── Api/               # Controller REST API (Sanctum), mis. AuthController
│   │   │   └── Auth/              # Register, login, dll. (Breeze)
│   │   ├── Middleware/            # Role, IP throttler, walk-in guards
│   │   ├── Requests/              # Form Request validasi terpusat
│   │   └── Resources/             # API Resources (serialisasi JSON)
│   ├── Listeners/                 # Listener event (notifikasi, email, status)
│   ├── Models/                    # Model Eloquent (nama domain Bahasa Indonesia)
│   │   ├── Reservasi.php          # Booking slot workshop (tabel 'bookings')
│   │   ├── Booking.php            # Model booking (dipakai BookingController & RatingController)
│   │   ├── BookingPayment.php     # Pembayaran booking (DP / lunas)
│   │   ├── Penilaian.php          # Rating & ulasan (tabel 'ratings')
│   │   ├── MediaPenilaian.php     # Foto ulasan
│   │   ├── Layanan.php            # Paket jasa wrapping
│   │   ├── Pesanan.php            # Pesanan e-commerce & walk-in
│   │   ├── DetailPesanan.php      # Item dalam pesanan
│   │   ├── Keranjang.php          # Keranjang belanja
│   │   ├── DetailKeranjang.php    # Item dalam keranjang
│   │   ├── Pembayaran.php         # Pembayaran pesanan
│   │   ├── PembayaranReservasi.php
│   │   ├── Tambahan.php           # Addon layanan
│   │   ├── TambahanReservasi.php  # Addon yang dipilih di reservasi
│   │   ├── MerekKendaraan.php     # Master merek
│   │   ├── ModelKendaraan.php     # Master model + ukuran
│   │   ├── TanggalDiblokir.php    # Tanggal libur workshop
│   │   ├── FotoProgresReservasi.php # Foto progres pengerjaan unit
│   │   ├── GaransiElektronik.php  # Sertifikat E-Warranty
│   │   ├── FormulirPesanan.php    # Data formulir pesanan
│   │   ├── Galeri.php             # Portofolio
│   │   ├── Notifikasi.php         # Notifikasi pengguna
│   │   └── User.php
│   ├── Observers/                 # Model observers (SettingsObserver)
│   ├── Policies/                  # Otorisasi (ReservasiPolicy, PesananPolicy, dst.)
│   ├── Providers/                 # Service providers
│   ├── Services/                  # Logika bisnis (lihat bagian 4)
│   └── Settings/                  # Kelas Spatie Settings (Company, Content, dll.)
├── bootstrap/
│   ├── app.php                    # Inisialisasi Laravel 12
│   ├── providers.php              # Registrasi service provider
│   └── model_aliases.php          # Alias model (kompatibilitas nama lama)
├── config/                        # Konfigurasi Laravel & Filament
├── database/
│   ├── factories/                 # Factory untuk testing
│   ├── migrations/                # Skema database
│   └── seeders/                   # Seeder (layanan, user, role, settings)
├── public/
│   ├── build/                     # Hasil build Vite (dibuat oleh npm run build)
│   ├── css/  js/  images/         # Aset statis (js/booking-wizard.js = wizard booking)
│   ├── docs/                      # Dokumentasi alur & audit sistem
│   └── downloads/                 # Diagram alur & dokumen unduhan
├── resources/
│   ├── css/                       # app.css (Tailwind) & dashboard.css
│   ├── js/                        # app.js (Alpine, Axios)
│   └── views/
│       ├── admin/                 # Cetak laporan finansial
│       ├── auth/                  # Login, register, reset, verifikasi email
│       ├── components/            # Komponen Blade reusable
│       ├── customer/booking/      # Wizard booking (partials langkah 1-4, kalender, stepper)
│       ├── dashboard/customer/    # Dashboard, keranjang, pesanan, transaksi, rating
│       ├── filament/              # Kustomisasi tampilan admin Filament
│       ├── landing/               # Beranda, katalog, booking, galeri, testimoni
│       ├── layouts/               # tampilan-utama, dashboard-customer, guest, customer/
│       └── profile/               # Edit profil, ganti password, hapus akun
├── routes/
│   ├── web.php                    # Rute web publik & terproteksi
│   ├── api.php                    # REST API (Sanctum, rate limited)
│   ├── auth.php                   # Rute autentikasi Breeze
│   └── console.php                # Perintah artisan kustom
├── storage/                       # Upload, bukti transfer, PDF, log
└── tests/
    ├── Feature/                   # Test fungsional (auth, booking, keamanan, rating, dll.)
    └── Unit/                      # Test logika mandiri
```

---

## 6. Installation & Setup

### A. Prasyarat Sistem

| Kebutuhan | Versi | Cek dengan |
| :--- | :--- | :--- |
| PHP | >= 8.2 | `php -v` |
| Composer | 2.x | `composer -V` |
| Node.js & NPM | Node >= 18 | `node -v` dan `npm -v` |
| MySQL / MariaDB | MySQL 8.0+ atau MariaDB 10.4+ | `mysql --version` |
| Git | terbaru | `git --version` |

Ekstensi PHP yang wajib aktif: `pdo`, `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `gd`, `zip`.

> **Pengguna Windows:** paling mudah pakai [Laragon](https://laragon.org). Satu paket sudah berisi PHP, MySQL, Composer, dan Node.js. Taruh proyek di `C:\laragon\www\`, lalu jalankan semua perintah di bawah lewat terminal Laragon atau PowerShell.

### B. Langkah-Langkah Instalasi

**1. Clone repositori**
```bash
git clone https://github.com/lanaaadev10-cmd/informasi_pemesanan_wrapping.git
cd informasi_pemesanan_wrapping
```
*Mengunduh seluruh kode proyek ke komputermu.*

**2. Pasang dependensi backend (PHP)**
```bash
composer install
```
*Mengunduh semua paket PHP (Laravel, Filament, dll.) sesuai `composer.lock` agar versinya sama dengan tim.*

**3. Pasang dependensi frontend (JavaScript)**
```bash
npm install
```
*Mengunduh paket JS (Vite, Tailwind, Alpine) sesuai `package-lock.json`.*

**4. Buat file environment dan app key**
```bash
cp .env.example .env
php artisan key:generate
```
*Windows PowerShell: pakai `copy .env.example .env`. File `.env` berisi pengaturan khusus komputermu dan **tidak ikut ke Git**. `key:generate` membuat kunci enkripsi aplikasi.*

**5. Buat database dan atur koneksinya**

Buat database kosong, misalnya `db_wrapping` (lewat phpMyAdmin, HeidiSQL, atau CLI):
```sql
CREATE DATABASE db_wrapping CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
Lalu isi di `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_wrapping
DB_USERNAME=root
DB_PASSWORD=
```

**6. Jalankan migrasi dan seeder**
```bash
php artisan migrate --seed
```
*`migrate` membuat semua tabel. `--seed` mengisi data awal: role, akun contoh, layanan, dan pengaturan.*

Jika hanya ingin membuat ulang akun contoh:
```bash
php artisan db:seed --class=UserTableSeeder
```

**7. Tautkan folder penyimpanan**
```bash
php artisan storage:link
```
*Supaya gambar layanan dan bukti transfer yang diunggah bisa tampil di browser.*

**8. Build aset frontend**
```bash
# Mode produksi / sekali build (disarankan untuk mencoba aplikasi):
npm run build

# ATAU mode pengembangan dengan auto-reload (biarkan terminal ini tetap terbuka):
npm run dev
```

**9. Jalankan server lokal**
```bash
php artisan serve
```
Aplikasi dapat diakses di **http://localhost:8000**.

> **Pakai Laragon?** Folder di `C:\laragon\www\` biasanya otomatis mendapat alamat `http://nama-folder.test`. Pastikan Apache/Nginx dan MySQL Laragon sudah *Start*, lalu atur `APP_URL` di `.env` sesuai alamat tersebut.

### C. Cek Instalasi Berhasil

- [ ] Halaman beranda terbuka di `http://localhost:8000`
- [ ] Panel admin terbuka di `/admin` dan bisa login dengan akun admin dari seeder
- [ ] Gambar dan font tampil normal
- [ ] `php artisan test` menampilkan semua test hijau

---

## 7. Environment Configuration

Variabel penting di file `.env`:

| Key | Default / Rekomendasi | Deskripsi |
| :--- | :--- | :--- |
| `APP_NAME` | `"Dantie Stiker"` | Nama aplikasi (judul web dan invoice) |
| `APP_ENV` | `local` (dev) / `production` | Mode lingkungan |
| `APP_DEBUG` | `true` (dev) / **`false` (prod)** | Menampilkan detail error. **Wajib `false` di produksi** |
| `APP_URL` | `http://localhost:8000` | URL dasar aplikasi |
| `DB_CONNECTION` | `mysql` | Driver database |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` | Alamat server database |
| `DB_DATABASE` | `db_wrapping` | Nama database |
| `DB_USERNAME` / `DB_PASSWORD` | `root` / *(kosong di Laragon)* | Kredensial database |
| `CACHE_STORE` | `file` / `redis` | Penyimpanan cache kuota slot |
| `SESSION_DRIVER` | `file` / `redis` | Penyimpanan sesi login |
| `QUEUE_CONNECTION` | `sync` (dev) / `database` atau `redis` (prod) | Antrean job |
| `FILESYSTEM_DISK` | `public` | Lokasi bukti transfer |
| `MAIL_MAILER` | `log` (dev) / `smtp` (prod) | Pengiriman email verifikasi. Dengan `log`, email ditulis ke `storage/logs/laravel.log` |

> **Penting:** jangan pernah commit file `.env`. Berisi password dan kunci rahasia. Gunakan `.env.example` sebagai template yang aman dibagikan.

---

## 8. Database Schema & Migrations

Semua tabel dibuat lewat migrasi di `database/migrations/` dengan foreign key dan indeks performa.

```
[ users ]
   │ 1:N
   ├───< [ keranjangs ] ─── 1:N ───< [ detail_keranjangs ] >─── N:1 ───> [ layanans ]
   │
   ├───< [ pesanans ] ─── 1:N ───< [ detail_pesanans ] >─── N:1 ───> [ layanans ]
   │         │ 1:1
   │         ├───< [ form_pesanans ]
   │         ├───< [ pembayarans ]
   │
   ├───< [ bookings ] ─── 1:1 ───< [ booking_payments ]
   │         │ N:1
   │         ├───> [ layanans ]
   │         ├───> [ vehicle_models ] ─── N:1 ───> [ vehicle_brands ]
   │         └─── 1:N ───< [ booking_addons ] >─── N:1 ───> [ addons ]
   │
   └───< [ ratings ] ─── 1:N ───< [ rating_medias ]
```

### Indeks Performa Utama

- `pesanans`: gabungan `(id_user, status)` dan `(kode_pesanan)`
- `bookings`: `(user_id, status)`, `(booking_code)`, dan `(booking_date)`
- `pembayarans` & `booking_payments`: indeks status dan tanggal transaksi untuk laporan keuangan cepat

### Perintah Database yang Sering Dipakai

| Perintah | Fungsi | Aman untuk data? |
| :--- | :--- | :--- |
| `php artisan migrate` | Jalankan migrasi baru saja | Aman |
| `php artisan migrate:status` | Lihat migrasi mana yang sudah jalan | Aman |
| `php artisan migrate:rollback` | Batalkan batch migrasi terakhir | Hati-hati, bisa hapus kolom/tabel |
| `php artisan migrate:fresh --seed` | Hapus **semua** tabel lalu buat ulang | **Menghapus seluruh data** |

> **Jangan pernah** menjalankan `migrate:fresh` atau `migrate:refresh` di database yang berisi data penting.

---

## 9. Admin Panel (Filament 5.x)

Akses di: **`http://localhost:8000/admin`**

### Akun Contoh (dari Seeder)

Akun dibuat otomatis oleh `database/seeders/UserTableSeeder.php` saat `php artisan migrate --seed`.

| Peran | Hak akses |
| :--- | :--- |
| `admin` | Akses penuh ke panel admin (semua permission Spatie) |
| `user` | Akun pelanggan untuk uji coba alur booking |

> **Lihat email dan password awal di file seeder tersebut.** Akun ini hanya untuk **pengembangan lokal**. Jika aplikasi dipasang di server sungguhan, ganti password admin dan jangan pakai nilai bawaan seeder.

### Fitur Utama Admin

1. **Persetujuan Booking & Penjadwalan:** konfirmasi ketersediaan teknisi, update status pengerjaan bertahap.
2. **Entri Kasir Walk-In:** input pelanggan fisik tanpa akun, cukup nomor WhatsApp.
3. **Master Data Layanan & Addon:** atur visibilitas (`is_active`), harga dasar, dan deskripsi.
4. **Pengaturan Perusahaan (Spatie Settings):** ubah nomor WhatsApp toko, alamat, dan jam buka. Perubahan langsung tersinkron ke seluruh tampilan web.
5. **Workshop Kanban:** geser kartu unit antar tahap pengerjaan.

---

## 10. User Flow (Alur Pengguna)

```
[ Pengunjung ]
     │
     ├──► Menjelajahi Katalog (/katalog-layanan)
     │         │
     │         ├── Opsi A: Pilih Paket & Klik Booking Sekarang
     │         └── Opsi B: Custom / Jasa Pasang ──► Konsultasi WhatsApp
     │
     ▼
[ Otentikasi Pelanggan ] (Wajib login & email terverifikasi)
     │
     ▼
[ Wizard Booking 4 Langkah (/booking/buat) ]
     ├── Langkah 1: Pilih Layanan
     ├── Langkah 2: Pilih Merek & Model Kendaraan (+ Addon)
     ├── Langkah 3: Pilih Tanggal di Kalender (kuota real-time /5)
     └── Langkah 4: Pilih Skema Bayar (DP 30% / Lunas) & Konfirmasi
     │
     ▼
[ Transaksi Terbentuk ] (Status: PENDING)
     │
     ▼ (Admin mengonfirmasi ketersediaan)
[ Status: CONFIRMED / AWAITING_PAYMENT ]
     │
     ▼
[ Pelanggan Mengunggah Bukti Transfer ] ──► (Status: PAYMENT_UPLOADED)
     │
     ▼ (Admin memvalidasi pembayaran)
[ Status: APPROVED ] (Slot terkunci sah)
     │
     ▼
[ Pengerjaan di Bengkel ] ──► (Status: IN_PROGRESS)
     │
     ▼
[ Unit Selesai ] ──► (Status: COMPLETED)
     │
     ├──► Unduh Invoice PDF & Sertifikat Garansi
     └──► Berikan Rating & Ulasan Bintang 1-5
```

> Pengguna yang belum verifikasi email akan diarahkan ke halaman pemberitahuan verifikasi saat membuka halaman booking.

---

## 11. Admin Flow (Alur Pengelola Toko)

1. **Pantau Dasbor:** cek kuota hari ini dan notifikasi pesanan baru.
2. **Validasi Booking:**
   - Buka menu **Bookings**.
   - Periksa kelayakan bahan dan waktu pengerjaan.
   - Ubah status ke `confirmed` agar pelanggan menerima instruksi transfer.
3. **Periksa Bukti Pembayaran:**
   - Lihat struk transfer di tab pembayaran.
   - Klik aksi `Setujui Pembayaran` (status menjadi `approved`).
4. **Update Pengerjaan:**
   - Kendaraan tiba di bengkel: ubah ke `in_progress`.
   - Stiker terpasang dan lolos QC: ubah ke `completed`.
   - Unggah **foto progres** selama pengerjaan agar pelanggan bisa memantau.
5. **Entri Walk-In:** menu **Pesanans** lalu tombol `Buat Pesanan Walk-In`.
6. **Laporan:** buka `/admin/laporan` untuk rekap keuangan.

---

## 12. Order Flow (Booking & Walk-In)

| Parameter | Booking Online Mandiri | Pesanan Walk-In Kasir |
| :--- | :--- | :--- |
| **Inisiator** | Pelanggan lewat browser | Admin kasir di bengkel |
| **Akun** | Wajib register & login | Fleksibel: tamu (*guest*) atau member |
| **Batas Slot Harian** | Maksimal 5 unit/hari | Bisa *Admin Override* jika darurat |
| **Pembayaran** | Transfer Bank / E-Wallet + unggah struk | Tunai, kartu EDC, atau QRIS kasir |
| **Verifikasi** | 2 tahap: user upload lalu admin validasi | Instan di kasir (*directly verified*) |
| **Format Kode** | `BKG-YYYYMMDD-XXXXX` | `PSN-OFF-XXXXXX` |
| **Dokumen** | Invoice PDF otomatis | Kwitansi kasir & SPK fisik |

---

## 13. Payment & Verification Flow

1. **Down Payment (DP 30%):** minimal 30% dari total (atau batas dasar Rp 500.000) untuk mengikat jadwal teknisi.
2. **Pelunasan Penuh (Lunas 100%):** bayar seluruh tagihan di awal.
3. **Pelunasan Sisa:** pelanggan DP melunasi sisanya (tunai atau transfer) saat mengambil kendaraan.
4. **Keamanan Upload Bukti:**
   - Maksimal **5 MB** per file.
   - Format: `image/jpeg`, `image/png`, `image/webp`, atau `application/pdf`.
   - Disimpan di disk terisolasi dengan nama acak (hash) agar tidak bisa dieksekusi sebagai skrip.

---

## 14. WhatsApp Custom Flow

Pesanan khusus atau non-standar diarahkan ke WhatsApp resmi bengkel:

- **Kebutuhan Custom:** desain stiker modifikasi kompleks, cetak kustom, atau kendaraan khusus yang tidak ada di katalog.
- **Nomor Terpusat:** nomor tidak ditulis manual di banyak tempat. Diambil dari Spatie Company Settings (`$profil->nomor_telepon`) dengan cadangan `StaticContent::COMPANY_WHATSAPP`. Ubah lewat panel admin, tanpa perlu edit kode.
- **Template Pesan Otomatis:**
  ```
  Halo Tim Dantie Stiker, saya ingin konsultasi konsep desain & estimasi harga proyek Custom stiker kendaraan [Motor/Mobil]...
  ```
- Setelah admin mengirim penawaran (*quotation*), sistem menyiapkan tautan WhatsApp berisi detail kesepakatan dan nominal DP.

---

## 15. Frontend ↔ Backend Architecture

Aturan alur data: **Admin Panel → Database → Backend → Frontend**.

- **Bukan data hardcoded:** judul layanan, harga, fitur, foto contoh, merek kendaraan, dan portofolio diambil dari database lewat Eloquent.
- **Eager loading anti N+1:** relasi dimuat dengan `with()` dan `withCount()`.
- **Tampilan:** tema e-commerce minimalis, aksen oranye `#ff6b00`, kontras tinggi, dan responsif penuh (HP, tablet, desktop).
- **Mobile-first:** wizard booking punya bilah bawah dan ringkasan khusus layar HP.

---

## 16. Testing & Quality Assurance

### Menjalankan Test

```bash
# Seluruh test
php artisan test

# Berhenti di kegagalan pertama
php artisan test --stop-on-failure

# Test spesifik
php artisan test --filter=KeamananAplikasiTest
php artisan test --filter=TwoTierCascadingSelectorTest
php artisan test --filter=AlurPemesananJasaCustomTest
```

### Hasil Terakhir

```
Tests:    144 passed (630 assertions)
```

Durasi bervariasi (sekitar 40 detik sampai beberapa menit) tergantung spesifikasi komputer.

### Hal yang Perlu Diketahui

- Test memakai **database terpisah** (SQLite, lihat `phpunit.xml`), sehingga data pengembangan aman.
- Test berjalan **tanpa perlu `npm run build`**, karena Vite dinonaktifkan di `tests/TestCase.php` (`$this->withoutVite()`).
- Jalankan `php artisan test` **sebelum push** dan sebelum merge ke `main`.

### Cakupan Pengujian

| Area | Test Class | Yang Diuji |
| :--- | :--- | :--- |
| Selector 2 tingkat | `TwoTierCascadingSelectorTest` | Filter kendaraan & 4 pilar, pemisahan tombol WhatsApp vs keranjang, state kosong |
| Alur custom | `AlurPemesananJasaCustomTest` | Konsultasi WhatsApp untuk Jasa Pasang dan Custom tanpa checkout langsung |
| Keamanan | `KeamananAplikasiTest` | IDOR, isolasi antar-user, upload berbahaya, XSS, SQL Injection, privilege escalation |
| Reservasi | `ReservasiTest`, `IntegrasiReservasiTest`, `ReservasiCreationTest` | Alur booking, kuota 5 slot, DP/Lunas, invoice, verifikasi email sebelum booking |
| Rating | `PenilaianTest` | Rating tertutup, filter kata kasar, moderasi, modal ulasan |
| Workshop | `WorkshopFiturBaruTest` | PDF E-Warranty, foto progres, otorisasi Kanban |
| Fitur umum | `FiturAplikasiTest` | Katalog, filter, keranjang, invoice checkout |
| Transaksi & dashboard | `TransaksiTest`, `DashboardPelangganTest` | Hub transaksi, tagihan, aksi cepat dashboard |
| Autentikasi | `AuthenticationTest`, `RegistrationTest`, `ProfilTest` | Login, registrasi (langsung terverifikasi), verifikasi email, profil |

### Cara Menambah Test Baru

1. Buat file di `tests/Feature/NamaFiturTest.php` (atau `tests/Unit/` untuk logika murni).
2. Jalankan `php artisan test --filter=NamaFiturTest` sampai hijau.
3. Jalankan seluruh test sekali lagi sebelum commit.

---

## 17. Production Deployment

Langkah deployment di server Linux (Ubuntu + Nginx):

1. **Ambil kode dan pasang dependensi tanpa paket dev:**
   ```bash
   git pull origin main
   composer install --no-dev --optimize-autoloader
   ```
2. **Atur `.env` produksi:** `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` sesuai domain, koneksi database, dan konfigurasi `MAIL_*`.
3. **Kompilasi aset:**
   ```bash
   npm ci
   npm run build
   ```
4. **Migrasi database** (aman untuk data, hanya menambah yang baru):
   ```bash
   php artisan migrate --force
   ```
5. **Optimasi cache Laravel:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan event:cache
   ```
6. **Hak akses direktori:**
   ```bash
   chown -R www-data:www-data storage bootstrap/cache
   chmod -R 775 storage bootstrap/cache
   php artisan storage:link
   ```
7. **Web server (Nginx):** arahkan `root` ke folder `/public` dan set `client_max_body_size` minimal `10M`.
8. **Queue worker (jika dipakai):** jalankan `php artisan queue:work` lewat Supervisor.
9. **Monitoring (opsional):** tersedia `docker-compose.yml` dan `prometheus.yml` untuk metrik lewat endpoint `/metrics`:
   ```bash
   docker compose up -d
   ```

> **Checklist keamanan produksi:** `APP_DEBUG=false`, password admin sudah diganti, `.env` tidak ter-commit, HTTPS aktif, dan backup database terjadwal.

---

## 18. Troubleshooting & Common Issues

| Gejala | Penyebab | Solusi |
| :--- | :--- | :--- |
| **Error 419 (Page Expired)** saat logout / submit form | Sesi kedaluwarsa atau token CSRF tidak cocok | Muat ulang halaman. Tersedia rute penyelamat `GET /logout` yang membersihkan sesi |
| Gambar layanan / bukti transfer tidak muncul | Symlink storage belum dibuat | `php artisan storage:link` |
| Kuota kalender terkunci padahal belum 5 unit | Tanggal ada di tabel `blocked_dates` | Admin → menu **Blocked Dates** → ubah status tanggal |
| `Class "App\Models\..." not found` setelah pull | Autoload belum diperbarui | `composer install` lalu `composer dump-autoload` |
| `Vite manifest not found` | Aset belum di-build | `npm run build` (atau jalankan `npm run dev`) |
| Tampilan / font masih versi lama | Cache browser atau Laravel | `php artisan optimize:clear`, lalu refresh keras `Ctrl + F5` |
| `table/column not found` | Migrasi belum dijalankan | `php artisan migrate` |
| `table already exists` saat migrate | Database lokal sudah punya tabel itu | **Jangan** `migrate:fresh`. Tanyakan ke tim atau cek `php artisan migrate:status` |
| Email verifikasi tidak masuk | `MAIL_MAILER=log` (default dev) | Buka `storage/logs/laravel.log` dan salin tautan verifikasi dari sana |
| `Permission denied` pada `storage/` (Linux) | Hak akses folder | `chmod -R 775 storage bootstrap/cache` |
| Port 8000 sudah dipakai | Server lain berjalan | `php artisan serve --port=8001` |
| `Your local changes would be overwritten` saat pull | Ada perubahan lokal belum disimpan | `git stash push -u`, lalu pull, lalu `git stash pop` |
| Editor menandai `Undefined type` pada model | Cache index editor (Intelephense) atau penamaan alias | Cek nama model di `app/Models/`, lalu di VS Code jalankan *Intelephense: Clear Cache and Reload Window* |

> Masih error? Jalankan `php artisan optimize:clear`, lalu cek `storage/logs/laravel.log` untuk pesan error lengkap.

---

## 19. Development Workflow & Naming Conventions

### A. Standar Penamaan Bahasa Indonesia (Indonesian-First Domain Models)

Domain bisnis memakai Bahasa Indonesia di level Model dan Web Controller:

- **Model utama:** `Reservasi`, `Penilaian`, `MediaPenilaian`, `Tambahan`, `TambahanReservasi`, `PembayaranReservasi`, `TanggalDiblokir`, `MerekKendaraan`, `ModelKendaraan`, `FormulirPesanan`, `FotoProgresReservasi`, `GaransiElektronik`, `Keranjang`, `DetailKeranjang`, `DetailPesanan`.
- **Nama lama (Inggris):** beberapa kode memakai nama `Booking`, `Rating`, `Addon`. Kompatibilitasnya dijaga lewat `bootstrap/model_aliases.php` atau alias `use`, contoh di `RatingController`:
  ```php
  use App\Models\Penilaian as Rating;
  ```
  Artinya `Rating::` di controller tersebut menunjuk ke `App\Models\Penilaian`.

> **Catatan:** `Reservasi` dan `Booking` sama-sama berkaitan dengan tabel `bookings`. Sebelum menambah logika baru (mis. cache kuota di event `saved`), cek model mana yang dipakai oleh alur yang kamu ubah.

### B. Pola Controller & Service

- Rute web memakai controller dengan nama deskriptif: `PelangganController`, `ReservasiController`, `PenilaianController`.
- Controller tersebut mewarisi controller inti (`CustomerController`, `BookingController`, `RatingController`) agar REST API dan integrasi lama tetap berjalan tanpa menduplikasi logika.
- **Aturan emas:** logika bisnis ditaruh di `app/Services/`, **bukan** di Controller atau Blade.

### C. Konvensi Tampilan Blade & Partials

- **Halaman utama:** nama RESTful tanpa prefix: `index.blade.php`, `create.blade.php`, `show.blade.php`, `edit.blade.php`.
- **Partial/komponen:** **wajib diawali garis bawah** dan memakai Bahasa Indonesia deskriptif:

  | Pakai | Jangan |
  | :--- | :--- |
  | `_bagian_utama.blade.php` | `_hero.blade.php` |
  | `_kisi_galeri.blade.php` | `_grid.blade.php` |
  | `_penyaring.blade.php` | `_filter.blade.php` |
  | `_paket_vertikal.blade.php` | `_packages.blade.php` |
  | `_bilah_navigasi.blade.php` | `_navbar.blade.php` |
  | `_kaki_halaman.blade.php` | `_footer.blade.php` |
  | `_paket_unggulan.blade.php` | *(2-tier selector & katalog dashboard)* |
  | `_menu_aksi_cepat.blade.php` | *(grid menu aksi dashboard)* |

### D. Kontribusi (Opsional)

Ingin ikut mengembangkan atau memperbaiki proyek ini? Berikut panduan singkatnya.
Jika kamu hanya menjalankan aplikasi untuk mencoba, bagian ini boleh dilewati.

**Aturan utama:** jangan commit langsung ke `main`. Selalu lewat branch baru dan kemudian lakukan Pull Request.

**1. Buat branch baru dari `main` terbaru**
```bash
git switch main
git pull origin main
git switch -c feature/nama-fitur
```

**2. Beri nama branch sesuai tujuannya:**

| Awalan | Untuk | Contoh |
| :--- | :--- | :--- |
| `feature/` | Fitur baru | `feature/laporan-bulanan` |
| `fix/` | Perbaikan bug | `fix/kuota-slot` |
| `style/` atau `repair/` | Tampilan / tipografi | `repair/font` |
| `docs/` | Dokumentasi | `docs/readme` |

**3. Tulis pesan commit dengan format `tipe(ruang-lingkup): deskripsi**
```
tipe(ruang-lingkup): deskripsi singkat
```

| Tipe | Arti | Contoh |
| :--- | :--- | :--- |
| `feat` | Fitur baru | `feat(keranjang): tambah batas maksimal 3 paket` |
| `fix` | Perbaikan bug | `fix(seeder): set email_verified_at lewat forceFill` |
| `style` | Tampilan / format | `style(ui): perbarui tipografi halaman auth` |
| `test` | Menambah/memperbaiki test | `test: tambah test verifikasi email pada registrasi` |
| `docs` | Dokumentasi | `docs: lengkapi README` |
| `chore` | Perawatan | `chore(deps): perbarui package-lock` |

**4. Sebelum push, pastikan test hijau**
```bash
git status                  # pastikan hanya file yang kamu maksud
php artisan test            # wajib hijau
git push -u origin nama-branch
```

**5. Buka Pull Request ke `main`** di GitHub, tulis ringkasan perubahan, minta minimal satu teman me-review, lalu merge.

**6. Buka Pull Request ke `main`** di GitHub, lalu minta satu orang me-review sebelum di-merge.

**Jangan di-commit:** `.env`, `vendor/`, `node_modules/`, kredensial, dan berkas pribadi.

### E. Cara Update setelah `git pull`

Jalankan **berurutan** setiap kali ada pembaruan dari tim:

```bash
git stash push -u -m "wip sebelum pull"   # lewati jika git status bersih
git fetch origin
git switch main
git pull origin main
composer install
npm install
npm run build
php artisan migrate
php artisan optimize:clear
git stash pop                              # jika tadi di-stash
php artisan test                           # opsional tapi disarankan
```

| Langkah | Alasannya |
| :--- | :--- |
| `git stash` | Menyimpan pekerjaan lokal agar tidak bentrok saat pull |
| `composer install` | Menyamakan paket PHP dan autoload dengan tim (class baru bisa muncul) |
| `npm install` | Menyamakan versi Vite/Tailwind/Alpine |
| `npm run build` | Tampilan dan font baru baru terlihat setelah aset di-build |
| `php artisan migrate` | Membuat/menyesuaikan tabel sesuai kode terbaru |
| `php artisan optimize:clear` | Menghapus cache config/route/view lama |

### F. Konvensi Menambah Fitur Baru

1. Buat branch dari `main` (lihat bagian D).
2. Jika menambah tabel/kolom, buat **migrasi baru** (jangan edit migrasi lama yang sudah dipakai tim) dengan indeks pada kolom yang sering difilter.
3. Taruh logika bisnis di `app/Services/`.
4. Tulis test di `tests/Feature/NamaFiturTest.php`.
5. Jalankan `php artisan test` sampai hijau, lalu ajukan Pull Request.

---

## 20. Technology Decisions

| Keputusan Teknologi | Alasan Arsitektural |
| :--- | :--- |
| **Laravel 12 + Filament 5** | Kombinasi cepat dan andal untuk panel admin kaya fitur tanpa menulis ratusan form CRUD manual |
| **Service Layer** | Logika bisnis terpusat, mudah dites, dan tidak menumpuk di controller |
| **Closed-Loop Rating** | Ulasan hanya berasal dari transaksi nyata yang sudah selesai |
| **Split-Payment (DP 30%)** | Menurunkan hambatan belanja untuk layanan bernilai tinggi dan melindungi bengkel dari risiko pelanggan tidak datang |
| **Penyatuan Pesanan Walk-In** | Pembukuan akurat: transaksi kasir fisik dan web berada di satu sistem |
| **Integrasi WhatsApp Sentral** | Negosiasi proyek custom butuh interaksi manusia, tanpa form kaku |
| **Cache Lock untuk Slot** | Mencegah overbooking saat banyak pelanggan memesan bersamaan |
| **Pest + PHPUnit** | Test ringkas dan mudah dibaca, kompatibel dengan ekosistem Laravel |

---

## 21. FAQ (Pertanyaan Umum)

**Q: Aplikasi tidak mau jalan setelah clone. Apa yang salah?**
A: Biasanya salah satu langkah terlewat. Cek berurutan: `composer install`, `npm install`, file `.env` ada dan database terisi, `php artisan key:generate`, `php artisan migrate --seed`, dan `npm run build`.

**Q: Bedanya `npm run dev` dan `npm run build`?**
A: `npm run dev` untuk saat mengembangkan (auto-reload, terminal harus tetap terbuka). `npm run build` membuat file final sekali jalan, cocok untuk mencoba aplikasi atau produksi.

**Q: Bagaimana cara login sebagai admin?**
A: Buka `/admin` dan pakai akun admin dari `UserTableSeeder.php` (lihat bagian 9).

**Q: Kenapa email verifikasi tidak sampai?**
A: Di mode development, email ditulis ke `storage/logs/laravel.log` (`MAIL_MAILER=log`). Salin tautan verifikasi dari sana, atau atur SMTP asli di `.env`.

**Q: Kenapa test saya merah padahal tidak mengubah apa pun?**
A: Jalankan `composer install` dan `php artisan optimize:clear` dulu. Jika masih merah, kirim pesan error lengkapnya ke tim.

**Q: Boleh menjalankan `migrate:fresh`?**
A: Hanya di database lokal yang datanya boleh hilang dan datanya masih dummy. Jangan di server atau database yang berisi data - data penting.

**Q: Bagaimana mengganti nomor WhatsApp toko?**
A: Lewat Admin Panel, menu pengaturan perusahaan. Tidak perlu mengubah kode.

**Q: Kenapa ada nama `Booking` dan `Reservasi`?**
A: Itu hasil penamaan Bahasa Indonesia yang diterapkan bertahap. Lihat bagian 19-A.

---

## 22. Lisensi & Kontributor

Aplikasi ini dikembangkan dalam rangka kemitraan Proyek Berbasis Masalah (PBL) antara **Politeknik Negeri Banyuwangi (POLIWANGI)** dan **Bengkel Dantie Stiker**.

### Tim Pengembang

| Nama | Peran | Email |
| :--- | :--- | :--- |
| Yogi Maulana   | Backend - Tech Lead - Software Architect|
| Hillmi Nazwar  | Scrum Master - Backend - QA Engineer    |
| Ahmad Septa    | Backend - Front End - System Analyst    |
| Zen Vero       | UI/UX - Front End - QA Engineer:        |

---

Hak Cipta &copy; 2026 Bengkel Dantie Stiker & Tim Pengembang POLIWANGI. Seluruh hak cipta dilindungi undang-undang.