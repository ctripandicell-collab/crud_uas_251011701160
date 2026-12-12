# UAS Rekayasa Web – Data Hewan Peliharaan (NIM akhir 0)

Laravel 12 + Bootstrap 5 + DataTables + DomPDF. Tanpa Breeze/Jetstream/Livewire/Filament.

## Cara pasang (di VS Code terminal)

1. Buat project baru (ganti `nim` dengan NIM Anda):
   ```bash
   composer create-project laravel/laravel crud_uas_nim
   cd crud_uas_nim
   ```
2. **Salin semua isi folder ini** (`app`, `database`, `resources`, `routes`) ke dalam folder project,
   lalu pilih *Replace* jika diminta (menimpa `routes/web.php`, migration users, dan seeder bawaan).
3. Pasang PDF:
   ```bash
   composer require barryvdh/laravel-dompdf
   ```
4. Buat database `db_uas_nim` di MySQL (phpMyAdmin / Laragon / XAMPP), lalu edit `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_nim
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
6. Buka http://127.0.0.1:8000

## Akun login
| Username | Password |
|----------|----------|
| admin    | admin123 |

## Halaman
- `/` : Halaman depan publik (kartu hewan, pencarian, filter jenis)
- `/login` : Form login
- `/hewan` : Daftar data (DataTables) – wajib login
- `/hewan/create`, `/hewan/{id}/edit`, `/hewan/{id}` : Tambah, Edit, Detail
- `/hewan/export-pdf` : Export laporan PDF

## Struktur tabel `hewan`
id_hewan, gambar, nama_hewan, jenis, usia, pemilik, ras_spesies, timestamps

## Catatan
- Pastikan ekstensi PHP `gd` aktif (untuk DomPDF) dan `fileinfo` aktif (upload gambar).
- Bootstrap/DataTables dimuat via CDN, jadi butuh internet saat demo.
- Jika `php artisan migrate` error karena tabel lama, jalankan `php artisan migrate:fresh --seed`.
