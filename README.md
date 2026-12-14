# Buku Tamu Digital TU Teknik Perkapalan ITS

Aplikasi Laravel 12 untuk pencatatan kunjungan mahasiswa dan tamu.

## Persyaratan
- PHP 8.2 atau lebih baru
- Composer 2
- Ekstensi PHP: PDO, pdo_sqlite, mbstring, openssl, tokenizer, xml, ctype, json, fileinfo
- Tidak membutuhkan XAMPP. Gunakan server bawaan Laravel.

## Instalasi di Windows (VS Code / CMD)
1. Ekstrak folder `buku-tamu-its`.
2. Buka terminal di folder tersebut.
3. Pastikan PHP dan Composer tersedia:
   ```bash
   php -v
   composer -V
   ```
4. Pasang dependency Laravel:
   ```bash
   composer install
   ```
5. Salin file konfigurasi:
   ```bash
   copy .env.example .env
   ```
6. Buat file database SQLite:
   ```bash
   if not exist database\database.sqlite type nul > database\database.sqlite
   ```
   Jika perintah di atas tidak berjalan di PowerShell, buat file kosong bernama `database.sqlite` di folder `database`.
7. Buat application key, jalankan migration dan akun awal:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```
8. Jalankan:
   ```bash
   php artisan serve
   ```
9. Buka `http://127.0.0.1:8000`.

## Akun awal
- Admin: username `admin`, password `admin12345`
- Dosen: username `dosen`, password `dosen12345`

Segera ubah password awal sebelum aplikasi digunakan sungguhan. Akun demo dibuat melalui `database/seeders/DatabaseSeeder.php`.

## Fitur
- Formulir kunjungan mahasiswa dan tamu tanpa login.
- Penyimpanan tanggal dan jam kunjungan otomatis.
- Login admin dan dosen.
- Dashboard statistik.
- Riwayat kunjungan, pencarian, filter jenis dan tanggal.
- Detail dan hapus data kunjungan.
- Cetak laporan melalui fitur Print browser, pilih "Save as PDF".

## QR Code
Untuk membuat QR Code, arahkan QR ke URL aplikasi yang dapat diakses mahasiswa, bukan ke `127.0.0.1` milik komputer TU. Saat pengujian dalam satu jaringan Wi-Fi, jalankan server dengan:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```
Cari alamat IP komputer TU (misalnya `192.168.1.20`) lalu QR diarahkan ke `http://192.168.1.20:8000`. Pastikan firewall dan kebijakan jaringan kampus mengizinkan akses. Untuk penggunaan resmi lintas jaringan, deploy ke hosting/server ITS dengan HTTPS.

## Catatan pengembangan
- SQLite dipilih agar setup awal sederhana. Untuk penggunaan banyak pengunjung secara bersamaan dan operasional resmi, pertimbangkan database server seperti MySQL/PostgreSQL yang dikelola kampus.
- Role `admin` dan `dosen` saat ini sama-sama dapat melihat dashboard, melihat detail, mencetak, dan menghapus data. Pembatasan hak akses lebih rinci dapat ditambahkan sesuai kebijakan TU.
- Tampilan cetak menggunakan dialog print browser sehingga pengguna dapat memilih "Save as PDF"; belum menggunakan paket PDF server-side.
