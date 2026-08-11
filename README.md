# Alumni Tracer

Aplikasi Alumni Tracer berbasis Laravel untuk mengelola data alumni dan memantau kondisi alumni setelah lulus.

Project ini dibuat sebagai project portfolio untuk menunjukkan implementasi aplikasi web menggunakan Laravel dengan fitur CRUD, validasi, filtering, dashboard statistik, export data, dan automated testing.

## Fitur

- Authentication
  - Login
  - Register
  - Logout
  - Email verification
  - Password reset
  - Profile management

- Dashboard Statistik
  - Total alumni
  - Alumni bekerja
  - Alumni wirausaha
  - Alumni melanjutkan studi
  - Alumni belum bekerja

- Manajemen Data Alumni
  - Tambah alumni
  - Lihat data alumni
  - Detail alumni
  - Edit alumni
  - Hapus alumni
  - Pencarian berdasarkan nama
  - Filter berdasarkan fakultas
  - Pagination

- Tracer Study
  - Status alumni setelah lulus
  - Perusahaan / institusi
  - Jabatan
  - Bidang pekerjaan
  - Filter berdasarkan nama
  - Filter berdasarkan status

- Export Data
  - Export data Tracer Study ke CSV

- Validasi
  - Validasi data wajib
  - Validasi format email
  - Validasi email unik
  - Validasi fakultas
  - Validasi status alumni
  - Validasi tahun angkatan

- Automated Testing
  - Feature testing menggunakan Pest
  - Pengujian authentication
  - Pengujian CRUD alumni
  - Pengujian validasi
  - Pengujian Tracer Study
  - Pengujian filtering
  - Pengujian export CSV

## Teknologi

- PHP 8.2+
- Laravel 12
- Laravel Breeze
- Blade
- Tailwind CSS
- Alpine.js
- Vite
- Pest
- Faker

## Struktur Fitur

```text
Alumni Tracer
│
├── Authentication
│   ├── Login
│   ├── Register
│   ├── Email Verification
│   ├── Password Reset
│   └── Profile
│
├── Dashboard
│   └── Statistik Alumni
│
├── Data Alumni
│   ├── List
│   ├── Detail
│   ├── Tambah
│   ├── Edit
│   ├── Hapus
│   ├── Search
│   └── Filter Fakultas
│
└── Tracer Study
    ├── Statistik
    ├── Filter Nama
    ├── Filter Status
    └── Export CSV
````

## Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/Nitaa1904/alumni-tracer.git
cd alumni-tracer
```

### 2. Install Dependency PHP

```bash
composer install
```

### 3. Install Dependency Frontend

```bash
npm install
```

### 4. Konfigurasi Environment

Copy file environment:

```bash
cp .env.example .env
```

Untuk Windows:

```cmd
copy .env.example .env
```

Kemudian generate application key:

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Sesuaikan konfigurasi database pada file `.env`.

Setelah database siap, jalankan migration:

```bash
php artisan migrate
```

### 6. Jalankan Aplikasi

Terminal pertama:

```bash
php artisan serve
```

Terminal kedua:

```bash
npm run dev
```

Aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

## Testing

Automated testing dijalankan menggunakan Pest.

Untuk menjalankan seluruh test:

```bash
php artisan test
```

Hasil pengujian terakhir:

```text
Tests:       38 passed
Assertions:  97
Failed:      0
```

Seluruh test pada pengujian terakhir berhasil.

### Test yang Dicakup

* Authentication
* Registration
* Email verification
* Password reset
* Profile
* Authorization akses halaman
* CRUD Alumni
* Validasi Alumni
* Tracer Study
* Statistik Tracer Study
* Filter Tracer Study
* Export CSV

## Catatan

Project ini dikembangkan sebagai aplikasi sederhana untuk pengelolaan data alumni dan tracer study. Fokus utama pengembangan adalah fungsi inti, validasi data, kemudahan penggunaan, serta pengujian fitur utama.

## Author

Nita Fitrotul Mar’ah

````