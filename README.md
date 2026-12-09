Praktikum 11 — Autentikasi dan Manajemen Sesi PHP
Project ini merupakan pengembangan dari base project Praktikum 10 (lab10_php_oop). Project Praktikum 10 tetap digunakan sebagai dasar, kemudian ditambahkan fitur registrasi, login, logout, session, profil pengguna, dan pembatasan hak akses.
Fitur
- Registrasi pengguna dengan validasi nama, email, password, dan konfirmasi password.
- Password disimpan menggunakan password_hash().
- Login menggunakan password_verify().
- Session pengguna dibuat setelah login berhasil dan ID session diperbarui menggunakan session_regenerate_id(true).
- Logout menghapus data session dan cookie session.
- Dashboard dan profil hanya dapat diakses setelah login.
- Halaman tambah, ubah, dan hapus artikel dilindungi dari akses pengguna yang belum login.
- Route pengelolaan admin dibatasi untuk pengguna dengan role admin.
- Registrasi publik otomatis memberikan role user.
- Project Praktikum 10 tetap mempertahankan class Form, class Database, modul artikel, template, dan routing berbasis whitelist.
Teknologi dan Kebutuhan
- PHP 7.4 atau lebih baru.
- XAMPP atau lingkungan PHP + Apache.
- MySQL/MariaDB.
- Ekstensi PHP mysqli.
- Driver mysqlnd untuk penggunaan mysqli_stmt::get_result().
- Browser dan Visual Studio Code (atau editor kode lain).
Struktur Direktori
lab10_php_oop/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/
│   │   ├── index.php
│   │   └── profil.php
│   └── admin/
│       └── kelola.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
File latihan dan contoh Praktikum 10 lainnya tetap berada di folder project.
Instalasi
1. Ekstrak folder lab10_php_oop ke direktori C:\xampp\htdocs\.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Buka phpMyAdmin melalui http://localhost/phpmyadmin.
4. Import file database.sql.
5. Periksa pengaturan koneksi pada config.php.
6. Buka aplikasi melalui http://localhost/lab10_php_oop/.
Pastikan nama folder project tetap lab10_php_oop, karena .htaccess dan tautan aplikasi menggunakan nama folder tersebut.
Konfigurasi Database
Pengaturan awal pada config.php:
Pengaturan	Nilai awal
Host	localhost
Username	root
Password	kosong
Database	latihan_oop


Sesuaikan nilai tersebut dengan konfigurasi MySQL/MariaDB pada komputer masing-masing.
Skema database
File database.sql menyiapkan database latihan_oop, tabel artikel, dan tabel users.

Tabel users memiliki kolom:
Kolom	Keterangan
id	Primary key, auto increment
nama	Nama pengguna
email	Email pengguna dan harus unik
password_hash	Hash password, bukan password asli
role	Hak akses pengguna; nilai awal user


Jika database Praktikum 10 sudah memiliki tabel users
Jika tabel users lama sudah ada dengan kolom id, nama, dan email, perintah CREATE TABLE IF NOT EXISTS tidak otomatis menambahkan kolom baru. Jalankan migrasi berikut melalui tab SQL di phpMyAdmin jika kolom tersebut memang belum tersedia:
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
Setelah itu, daftarkan akun baru melalui formulir registrasi. Akun lama yang belum memiliki hash tidak dapat digunakan untuk login sebelum password-nya diatur ulang menjadi hash yang valid. Setelah semua baris lama sudah memiliki hash, kolom dapat diubah menjadi wajib diisi:
ALTER TABLE users
    MODIFY COLUMN password_hash VARCHAR(255) NOT NULL;
Jalankan penambahan kolom hanya jika kolom password_hash dan role belum ada. Pastikan kolom email memiliki indeks unik; jika sudah memiliki indeks unik, jangan membuat indeks unik kedua. Jangan mengisi password_hash dengan password teks biasa.
Daftar Route
Route	Keterangan	Akses
/artikel/index	Daftar artikel	Publik
/artikel/tambah	Tambah artikel	Login
/artikel/ubah?id=...	Ubah artikel	Login
/artikel/hapus?id=...	Hapus artikel	Login
/auth/register	Registrasi pengguna	Publik
/auth/login	Login pengguna	Publik
/auth/logout	Logout	Mengakhiri session
/dashboard/index	Dashboard pengguna	Login
/dashboard/profil	Profil pengguna	Login
/admin/kelola	Halaman pengelolaan admin	Role admin


Pengujian
Lakukan pengujian setelah Apache dan MySQL/MariaDB berjalan dan database berhasil diimpor.
1. Buka /auth/register dan tampilkan formulir registrasi.
2. Uji validasi nama kosong, email tidak valid, password kurang dari 8 karakter, dan konfirmasi password yang berbeda.
3. Daftarkan pengguna dengan email yang belum digunakan.
4. Coba daftarkan kembali email yang sama.
5. Periksa tabel users; kolom password_hash harus berisi hash, bukan password asli.
6. Login dengan password yang benar dan password yang salah.
7. Pastikan login berhasil mengarahkan pengguna ke dashboard.
8. Refresh dashboard dan pastikan session tetap aktif.
9. Buka halaman profil dan periksa nama, email, serta role.
10. Logout, kemudian coba buka dashboard kembali; pengguna harus diarahkan ke login.
11. Coba akses route yang tidak terdaftar dan pastikan router menampilkan 404.
12. Login sebagai user, lalu akses /admin/kelola; server harus menolak akses dengan status 403.
13. Ubah role akun uji menjadi admin, login kembali, lalu pastikan halaman admin dapat dibuka.
14. Pastikan fitur CRUD artikel dari Praktikum 10 tetap tersedia dan route perubahan data hanya dapat diakses setelah login.
Mengatur akun uji menjadi admin
Registrasi publik tidak menyediakan pilihan role admin. Untuk pengujian role, ubah role akun uji melalui phpMyAdmin:
UPDATE users
SET role = 'admin'
WHERE email = 'email-akun-uji@example.com';
Ganti alamat email contoh dengan email akun uji milik sendiri. Logout dan login kembali agar role terbaru tersimpan di session. Jangan mencantumkan password akun pada README atau repository.
Catatan Implementasi
- index.php memanggil session_start() sebelum template menghasilkan output.
- class/Auth.php menyediakan pemeriksaan status login dan role.
- class/Database.php mempertahankan method CRUD dan menambahkan pencarian pengguna serta registrasi pengguna menggunakan prepared statement.
- module/auth/ berisi proses registrasi, login, dan logout.
- module/dashboard/ berisi dashboard dan profil pengguna.
- module/admin/ berisi route yang dibatasi untuk role admin.
- template/sidebar.php menampilkan menu sesuai status login dan role.
- Menu yang disembunyikan tidak menggantikan pemeriksaan akses di sisi server.
Kendala dan Pemecahan Masalah
Kendala	Pemeriksaan
MySQL tidak berjalan	Periksa log MySQL XAMPP, status service, dan port yang digunakan.
404 pada route	Periksa RewriteBase, mod_rewrite, konfigurasi Apache, dan nama folder project.
Headers already sent	Pastikan session_start() dan pemanggilan header() terjadi sebelum output HTML.
Login selalu gagal	Periksa data pada tabel users, kolom password_hash, dan hasil proses password_verify().
Session tidak bertahan	Pastikan session_start() dipanggil pada front controller setiap request.
Akses admin ditolak	Periksa nilai role pada database, lalu logout dan login kembali.


Status Pemeriksaan
Pemeriksaan sintaks PHP pada file project dilakukan menggunakan php -l dan tidak menemukan kesalahan sintaks. Pengujian runtime yang membutuhkan koneksi database tetap harus dilakukan pada lingkungan XAMPP setelah layanan MySQL/MariaDB aktif.
