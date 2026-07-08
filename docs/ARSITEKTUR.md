# Arsitektur & Struktur Database

## ER Diagram (ringkas)

```
users (1) ───< (N) income
users (1) ───< (N) expenses
users (1) ───< (N) categories        [user_id NULL = kategori default/global]
users (1) ───< (N) bill_reminders
users (1) ───< (N) notifications
users (1) ───< (N) activity_logs
users (1) ───< (N) password_resets

categories (1) ───< (N) income        [FK category_id, ON DELETE RESTRICT]
categories (1) ───< (N) expenses      [FK category_id, ON DELETE RESTRICT]
```

## Penjelasan Desain
- **income** dan **expenses** dipisah menjadi dua tabel karena memiliki kolom spesifik yang
  berbeda maknanya (`source` = sumber dana vs `destination` = tujuan pengeluaran), sehingga
  menyimpannya di satu tabel generik "transactions" akan memaksa salah satu kolom selalu NULL
  atau memerlukan kolom polymorphic yang lebih sulit divalidasi & diindeks. Kedua tabel tetap
  berbagi tabel `categories` (dibedakan lewat kolom `type`) untuk menghindari duplikasi data
  kategori — ini yang membuat skema tetap ternormalisasi hingga 3NF.
- **categories.user_id NULL** menandakan kategori default yang dibuat sistem (Gaji, Bonus, Makan,
  dst) dan dapat dipakai oleh semua pengguna, sementara kategori dengan `user_id` terisi adalah
  kategori kustom milik pengguna tersebut.
- **ON DELETE RESTRICT** pada FK kategori mencegah kategori yang sedang dipakai transaksi
  terhapus begitu saja (menjaga integritas laporan historis).
- **ON DELETE CASCADE** pada FK user memastikan seluruh data transaksi milik user ikut terhapus
  jika akun user dihapus (opsional — untuk kebutuhan retensi data, ini bisa diganti menjadi
  soft-delete pada pengembangan lanjutan).

## Normalisasi (3NF)
Setiap tabel memiliki primary key tunggal (`id`), seluruh kolom non-key bergantung penuh pada
primary key (tidak ada partial dependency karena tidak ada composite key untuk data transaksional),
dan tidak ada transitive dependency (misal nama kategori tidak disimpan berulang di tabel income/
expenses, melainkan direferensikan lewat `category_id`).

## Struktur Folder

```
app_pencatatan uang/
├── assets/            # css, js, images (aset statis)
├── config/            # config.php, database.php (koneksi PDO)
├── controllers/       # logika aplikasi per modul
├── models/            # akses data (PDO prepared statements)
├── views/             # tampilan per modul, includes/partials/ untuk view yang dibagi
├── includes/           # header, footer, auth guard, helper functions
├── database/          # schema.sql
├── uploads/            # bukti transaksi (income/, expense/) - dilindungi dari eksekusi PHP
├── backup/             # tempat menyimpan hasil backup manual (opsional)
├── docs/               # dokumentasi ini
└── index.php           # front controller / router
```

## Pola MVC Ringan
Aplikasi ini native PHP (tanpa framework) dengan pola MVC sederhana:
- **index.php** sebagai front controller, routing berbasis `?page=xxx&action=yyy`.
- **Controller** menangani request, validasi input, dan memanggil Model.
- **Model** murni bertanggung jawab atas query database (PDO prepared statement).
- **View** hanya menampilkan data yang sudah disiapkan controller (tidak ada query di view).

### Mengapa Income & Expense Controller/Model berbagi base class?
`BaseTransactionModel` dan `BaseTransactionController` mengurangi duplikasi karena Uang Masuk dan
Uang Keluar memiliki alur CRUD, filter, pagination, dan query agregat yang 100% identik — hanya
berbeda nama tabel dan nama kolom "pihak" (source/destination). Ini murni menghindari duplikasi
kode, bukan abstraksi spekulatif untuk kebutuhan yang belum ada.

## Keamanan yang Diterapkan
| Ancaman            | Mitigasi |
|---------------------|----------|
| SQL Injection        | PDO prepared statements di seluruh query |
| XSS                   | Fungsi `e()` (htmlspecialchars) pada seluruh output ke HTML |
| CSRF                  | Token CSRF pada seluruh form POST, divalidasi via `csrf_verify()` |
| Session Hijacking     | `session_regenerate_id()` berkala, cookie httponly + samesite |
| Brute-force login     | Lockout sementara setelah 5 kali percobaan gagal (5 menit) |
| Upload shell/malware  | Validasi MIME type asli via `finfo`, nama file di-random, `.htaccess` blokir eksekusi PHP di folder uploads |
| Password lemah        | `password_hash()` BCRYPT + validasi kompleksitas minimum |
| User enumeration      | Pesan "forgot password" selalu sama baik email terdaftar maupun tidak |
| IDOR (akses data user lain) | Setiap query non-admin selalu difilter `user_id` (lihat `scope_user_id()`) |
