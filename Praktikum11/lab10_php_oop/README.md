# Praktikum 11 - Autentikasi dan Manajemen Sesi PHP

Project ini merupakan lanjutan dari base project Praktikum 10 (`lab10_php_oop`). Struktur class, module artikel, Form, Database, template, dan routing lama dipertahankan lalu ditambahkan autentikasi.

## Kebutuhan
- XAMPP (Apache dan MySQL/MariaDB)
- PHP 7.4+ dengan ekstensi mysqli
- MySQLi `get_result()` / mysqlnd
- Browser
- Visual Studio Code

## Instalasi
1. Ekstrak ZIP ke `C:\\xampp\\htdocs\\`. Folder di dalam ZIP sudah bernama `lab10_php_oop`, sesuai dengan `RewriteBase` dan URL aplikasi.
3. Jalankan Apache dan MySQL melalui XAMPP.
4. Buka `http://localhost/phpmyadmin`.
5. Import file `database.sql`. File ini membuat database `latihan_oop`, tabel `artikel`, dan tabel `users`.
6. Periksa pengaturan koneksi pada `config.php`.
7. Buka `http://localhost/lab10_php_oop/`.

## Konfigurasi Database
File `config.php` menggunakan pengaturan awal:
- host: `localhost`
- username: `root`
- password: kosong
- database: `latihan_oop`

Sesuaikan username dan password jika konfigurasi MySQL lokal berbeda.

## Perubahan Skema users
Tabel `users` memiliki kolom:
- `id`: primary key, auto increment.
- `nama`: nama pengguna.
- `email`: email unik.
- `password_hash`: hasil `password_hash()`, bukan password asli.
- `role`: hak akses, default `user`.

Registrasi publik selalu menetapkan role `user`. Role `admin` hanya diberikan melalui pengaturan database oleh pengelola.

## Daftar Route
- `/auth/register` - registrasi.
- `/auth/login` - login.
- `/auth/logout` - logout.
- `/dashboard/index` - dashboard, wajib login.
- `/dashboard/profil` - profil, wajib login.
- `/admin/kelola` - halaman khusus admin.
- `/artikel/index` - daftar artikel.
- `/artikel/tambah` - tambah artikel, wajib login.
- `/artikel/ubah?id=...` - ubah artikel, wajib login.
- `/artikel/hapus?id=...` - hapus artikel, wajib login.

## Akun Uji
Buat akun melalui halaman registrasi. Password tidak dicantumkan di README.
Akun registrasi baru otomatis memiliki role `user`.

Untuk menguji role admin, ubah role akun uji melalui phpMyAdmin, sesuaikan email:
```sql
UPDATE users SET role = 'admin'
WHERE email = 'email-akun-uji@example.com';
```
Logout lalu login kembali agar role terbaru masuk ke session.

## Langkah Pengujian
1. Buka `/auth/register`, lalu daftarkan pengguna.
2. Uji nama/email kosong, email tidak valid, password kurang dari 8 karakter, dan konfirmasi berbeda.
3. Coba registrasi menggunakan email yang sama.
4. Periksa tabel `users`; `password_hash` harus berupa hash, bukan password asli.
5. Login menggunakan password yang benar.
6. Pastikan dashboard menampilkan nama, email, dan role.
7. Refresh dashboard untuk memastikan session bertahan.
8. Logout, lalu coba buka dashboard; pengguna harus diarahkan ke login.
9. Login sebagai role `user`, lalu buka `/admin/kelola`; server harus menolak dengan status 403.
10. Ubah role akun uji menjadi `admin`, login kembali, lalu pastikan route admin dapat dibuka.
11. Pastikan route yang tidak terdaftar menghasilkan 404.
12. Pastikan daftar artikel dan fitur CRUD lama tetap tersedia; tambah, ubah, dan hapus hanya dapat diakses setelah login.

## Struktur Tambahan Praktikum 11
- `class/Auth.php`
- `module/auth/register.php`
- `module/auth/login.php`
- `module/auth/logout.php`
- `module/dashboard/index.php`
- `module/dashboard/profil.php`
- `module/admin/kelola.php`

## Catatan Kendala
Jika MySQL XAMPP tidak dapat dijalankan karena port 3306 digunakan atau terjadi kegagalan service, selesaikan masalah layanan MySQL terlebih dahulu sebelum import database dan menjalankan pengujian. Jangan menghapus folder `C:\\xampp\\mysql\\data` untuk mengatasi masalah port.

Jika muncul `404 route`, periksa `RewriteBase` pada `.htaccess`, pastikan `mod_rewrite` aktif, dan pastikan nama folder project sesuai. Jika muncul `Headers already sent`, pastikan `session_start()` berada paling awal pada `index.php` sebelum output HTML.

## Catatan Pengembangan
- `Auth::requireLogin()` memeriksa session di sisi server.
- `Auth::requireRole("admin")` membatasi route admin di sisi server.
- Menu yang disembunyikan di sidebar bukan pengganti pemeriksaan akses route.
- Password diproses menggunakan `password_hash()` dan `password_verify()`.
- Query autentikasi menggunakan prepared statement.
