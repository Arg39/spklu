# SPKLU

Aplikasi **SPKLU** berbasis **Laravel 12** (PHP 8.2+) dengan bundler frontend **Vite 7** dan **Tailwind CSS 4**.

---

## Stack & Versi

### Backend

<img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" />
<img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
<img src="https://img.shields.io/badge/Composer-2.x-885630?style=for-the-badge&logo=composer&logoColor=white" />

### Composer Packages

<img src="https://img.shields.io/badge/laravel%2Fframework-%5E12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
<img src="https://img.shields.io/badge/laravel%2Ftinker-%5E2.10.1-1F2937?style=for-the-badge" />

### Dev Tools

<img src="https://img.shields.io/badge/phpunit%2Fphpunit-%5E11.5.3-3C9CD7?style=for-the-badge&logo=phpunit&logoColor=white" />
<img src="https://img.shields.io/badge/laravel%2Fpint-%5E1.24-1F2937?style=for-the-badge" />
<img src="https://img.shields.io/badge/laravel%2Fsail-%5E1.41-2496ED?style=for-the-badge&logo=docker&logoColor=white" />
<img src="https://img.shields.io/badge/nunomaduro%2Fcollision-%5E8.6-1F2937?style=for-the-badge" />
<img src="https://img.shields.io/badge/fakerphp%2Ffaker-%5E1.23-1F2937?style=for-the-badge" />
<img src="https://img.shields.io/badge/mockery%2Fmockery-%5E1.6-1F2937?style=for-the-badge" />
<img src="https://img.shields.io/badge/laravel%2Fboost-%5E1.8-1F2937?style=for-the-badge" />
<img src="https://img.shields.io/badge/laravel%2Fpail-%5E1.2.2-1F2937?style=for-the-badge" />

### Frontend

<img src="https://img.shields.io/badge/Node.js-LTS-339933?style=for-the-badge&logo=nodedotjs&logoColor=white" />
<img src="https://img.shields.io/badge/npm-latest-CB3837?style=for-the-badge&logo=npm&logoColor=white" />
<img src="https://img.shields.io/badge/Vite-%5E7.0.7-646CFF?style=for-the-badge&logo=vite&logoColor=white" />
<img src="https://img.shields.io/badge/TailwindCSS-%5E4.0.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" />
<img src="https://img.shields.io/badge/%40tailwindcss%2Fvite-%5E4.0.0-06B6D4?style=for-the-badge" />
<img src="https://img.shields.io/badge/laravel--vite--plugin-%5E2.0.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
<img src="https://img.shields.io/badge/axios-%5E1.11.0-5A29E4?style=for-the-badge&logo=axios&logoColor=white" />
<img src="https://img.shields.io/badge/concurrently-%5E9.0.1-1F2937?style=for-the-badge" />

---

## Requirement

### Backend

- PHP **^8.2**
- Composer
- Database (sesuaikan dengan `.env`)
    - Disarankan: SQLite/MySQL/MariaDB/PostgreSQL

### Frontend

- Node.js (disarankan versi LTS terbaru)
- npm

---

## Setup Cepat

### 1) Install dependency backend

```bash
composer install
```

### 2) Buat file environment

```bash
cp .env.example .env
php artisan key:generate
```

#### Penyesuaian `.env` terhadap `.env.example`

Sesuaikan beberapa nilai environment agar sesuai kebutuhan lokal maupun default Laravel:

- APP_URL untuk server lokal (artisan serve memakai port 8000):

```ini
APP_URL=http://localhost:8000
```

- Kredensial database:

```ini
DB_CONNECTION=your_db
DB_HOST=your_host
DB_PORT=your_port
```

- Session driver:

```ini
SESSION_DRIVER=file
```

Aktifkan cookie aman di produksi (HTTPS):

```ini
SESSION_SECURE_COOKIE=true
```

- Queue & cache menggunakan database:

```ini
QUEUE_CONNECTION=database
CACHE_STORE=database
```

### 3) Konfigurasi database dan tabel pendukung

Jika memakai driver berbasis database (CACHE_STORE, QUEUE_CONNECTION, atau SESSION_DRIVER=database), buat tabel pendukung ini sebelum migrasi:

```bash
# Cache (tabel: cache)
php artisan cache:table

# Queue (tabel: jobs, job_batches, failed_jobs)
php artisan queue:table
php artisan queue:batches-table
php artisan queue:failed-table

# Session (tabel: sessions) — hanya jika SESSION_DRIVER=database
php artisan session:table

# Jalankan semua migrasi
php artisan migrate
```

### 4) Install dependency frontend

```bash
npm install
```

### 5) Build asset

```bash
npm run build
```

---

## Perintah yang Tersedia

### Development server (Vite)

```bash
npm run dev
```

### Build production (Vite)

```bash
npm run build
```

### Menjalankan test (Laravel)

```bash
composer test
```

---

## Script Composer yang Disediakan

Project ini menyediakan script berikut (lihat `composer.json`):

### Setup all-in-one

Menjalankan install backend, generate key, migrate, install frontend, dan build:

```bash
composer run setup
```

### Dev (multi process)

Menjalankan server Laravel, queue listener, log viewer (Pail), dan Vite bersamaan:

```bash
composer run dev
```

---

## Catatan

- Pastikan `.env` sudah benar sebelum migrasi.
- Jika menggunakan SESSION_DRIVER=file, pastikan direktori `storage/framework/sessions` writable.
- Untuk produksi, jalankan build frontend terlebih dahulu (`npm run build`) dan gunakan konfigurasi web server sesuai kebutuhan.

---
