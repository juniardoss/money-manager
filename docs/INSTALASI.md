# Panduan Instalasi (XAMPP)

## 1. Prasyarat
- XAMPP dengan PHP 8.0+ dan MySQL/MariaDB
- Browser modern (Chrome/Edge/Firefox)
- Koneksi internet (CSS/JS Bootstrap, Bootstrap Icons, Chart.js dimuat via CDN)

## 2. Menyalin Project
Pastikan folder project berada di:
```
C:\xampp\htdocs\app_pencatatan uang\
```

## 3. Membuat Database
1. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Buka `http://localhost/phpmyadmin`.
3. Buat database baru bernama `cashflow_app` (atau import langsung, schema.sql sudah membuat database-nya).
4. Klik tab **Import**, pilih file `database/schema.sql` dari folder project, lalu klik **Go**.
5. Pastikan tabel `users`, `categories`, `income`, `expenses`, `bill_reminders`, `notifications`,
   `activity_logs`, dan `password_resets` berhasil dibuat beserta data contoh (seed).

## 4. Konfigurasi Aplikasi
Buka `config/database.php` dan sesuaikan kredensial jika berbeda dari default XAMPP:
```php
private const HOST = '127.0.0.1';
private const DB_NAME = 'cashflow_app';
private const USER = 'root';
private const PASS = '';
```

Buka `config/config.php` dan sesuaikan `BASE_URL` dengan nama folder project Anda jika berbeda:
```php
define('BASE_URL', '/app_pencatatan%20uang');
```
> Catatan: karena nama folder mengandung spasi, gunakan `%20` pada URL. Disarankan untuk ke depannya
> mengganti nama folder tanpa spasi (misal `cashflow-app`) agar URL lebih rapi, lalu sesuaikan BASE_URL.

## 5. Permission Folder Upload
Pastikan folder berikut dapat ditulis oleh web server:
```
uploads/income/
uploads/expense/
```

## 6. Menjalankan Aplikasi
Buka browser dan akses:
```
http://localhost/app_pencatatan%20uang/index.php
```

## 7. Akun Default (Seed Data)
| Role  | Email                   | Password   |
|-------|-------------------------|------------|
| Admin | admin@cashflow.local    | Admin123!  |
| User  | user@cashflow.local     | Admin123!  |

**Segera ganti password akun default ini melalui menu Pengaturan setelah login pertama kali.**

## 8. Mode Produksi
Sebelum digunakan secara nyata/live:
1. Di `config/config.php`, ubah `APP_ENV` menjadi `'production'` agar detail error tidak tampil ke pengguna.
2. Pastikan HTTPS aktif agar `session.cookie_secure` otomatis diaktifkan.
3. Buat password database yang kuat, jangan gunakan user `root` tanpa password.
