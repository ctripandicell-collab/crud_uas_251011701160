# UAS Rekayasa Web — Data Hewan Peliharaan (NIM Akhir 0)

- **Nama**: Wahyudin
- **NIM**: 251011701160
- **Digit Terakhir NIM**: `0` (Kategori: **Data Hewan Peliharaan**)
- **Mata Kuliah**: Rekayasa Web — Program Studi Sistem Informasi S-1, Universitas Pamulang
- **Teknologi**: Laravel 12, PHP 8.3, MySQL, Bootstrap 5, DataTables (jQuery), DomPDF

## Fitur Utama

1. **Halaman Depan Publik (`/`)** — Dapat diakses tanpa login, menampilkan statistik, kartu data hewan peliharaan, pencarian, filter berdasarkan jenis, dan modal detail.
2. **Autentikasi (`/login`, `/logout`)** — Menggunakan tabel `users` dengan kolom `username` dan `password` (tanpa Breeze/Jetstream/Livewire/Filament).
3. **CRUD Data Hewan (`/hewan`)** — Wajib login, dilengkapi DataTables, upload gambar, validasi input di `HewanController`, serta kolom wajib:
   - `id_hewan` (ID Hewan)
   - `gambar` (Gambar)
   - `nama_hewan` (Nama Hewan)
   - `jenis` (Jenis)
   - `usia` (Usia)
   - `pemilik` (Pemilik)
   - `ras_spesies` (Ras/Spesies)
4. **Export Laporan PDF (`/hewan/export-pdf`)** — Mengunduh laporan tabel data hewan peliharaan berformat PDF (DomPDF).

## Akun Login Default

| Username | Password |
|---|---|
| `admin` | `admin123` |
| `251011701160` | `wahyudin123` |

## Menjalankan Secara Lokal (Laragon / XAMPP)

1. Pastikan Apache & MySQL berjalan, lalu buat database `db_uas_251011701160`.
2. Salin `.env.example` menjadi `.env` (jika belum ada) dan sesuaikan konfigurasi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_251011701160
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan perintah berikut:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
4. Buka `http://127.0.0.1:8000` (atau `http://UAS_251011701160.test` di Laragon).

## Deploy Online (via GitHub)

Repository ini sudah dilengkapi file konfigurasi siap deploy (`Dockerfile`, `docker/entrypoint.sh`, `render.yaml`, `railway.toml`, `Procfile`):

### Opsi 1: Render (Gratis, langsung dari GitHub)
1. Push repository ini ke GitHub.
2. Masuk ke [Render](https://render.com) -> **New +** -> **Blueprint** (atau **Web Service** -> pilih repo GitHub).
3. Render otomatis membaca `render.yaml` dan `Dockerfile`, membangun container, menjalankan `migrate --force` & `db:seed`, serta mengaktifkan healthcheck `/up`.

### Opsi 2: Railway
1. Masuk ke [Railway](https://railway.app) -> **New Project** -> **Deploy from GitHub repo**.
2. Railway otomatis memakai `railway.toml` dan `Dockerfile` (bisa dihubungkan dengan service MySQL Railway dengan mengatur variabel `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, dan `APP_KEY`).
