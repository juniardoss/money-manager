# Panduan Pengembangan Lanjutan

Aplikasi ini dibangun dengan PHP native agar mudah dijalankan langsung di XAMPP tanpa Composer.
Berikut area yang disarankan untuk pengembangan lebih lanjut seiring skala penggunaan bertambah:

## 1. Export PDF Sesungguhnya (Server-Side)
Saat ini "Export PDF" memanfaatkan halaman cetak (`window.print()` browser → Save as PDF), agar
tidak bergantung pada library eksternal. Untuk PDF yang dihasilkan langsung oleh server:
```bash
composer require dompdf/dompdf
```
Lalu ganti isi `ReportController::exportPdf()` dan `HistoryController::exportPdf()` untuk me-render
HTML yang sama melalui `Dompdf` dan `output()`-nya sebagai response `application/pdf`.

## 2. Export Excel Sesungguhnya (.xlsx)
Saat ini export Excel menghasilkan file `.xls` berbasis tabel HTML (dibuka native oleh Microsoft
Excel, tapi bukan format `.xlsx` asli). Untuk file `.xlsx` yang valid dengan styling:
```bash
composer require phpoffice/phpspreadsheet
```

## 3. Notifikasi Email
`AuthController::forgotPassword()` saat ini hanya menulis link reset ke `error_log()`. Integrasikan
PHPMailer/SMTP (atau layanan seperti SendGrid) untuk benar-benar mengirim email:
```bash
composer require phpmailer/phpmailer
```

## 4. Multi Currency
Tambahkan kolom `currency` (VARCHAR 3, misal 'IDR', 'USD') pada tabel `income` dan `expenses`,
serta tabel `exchange_rates` (currency, rate_to_base, updated_at) jika ingin dashboard menampilkan
saldo dalam mata uang dasar tunggal.

## 5. Soft Delete
Untuk kebutuhan audit yang lebih ketat (bukan hard delete), tambahkan kolom `deleted_at DATETIME
NULL` pada tabel transaksi, ganti query `DELETE` menjadi `UPDATE ... SET deleted_at = NOW()`, dan
tambahkan `WHERE deleted_at IS NULL` pada seluruh query pembacaan.

## 6. API / Mobile App
Struktur controller saat ini memisahkan logika dari HTML output sehingga relatif mudah diarahkan
ke API: buat folder `api/` baru yang memanggil Model yang sama namun mengembalikan JSON
(`header('Content-Type: application/json')` + `json_encode`) alih-alih `require` view.

## 7. Job Terjadwal (Cron)
Untuk notifikasi tagihan otomatis (bukan hanya saat user login), buat script CLI terpisah
(`cron/check_reminders.php`) yang dijalankan via Windows Task Scheduler / XAMPP cron, mengecek
`bill_reminders` yang jatuh tempo dan menulis ke tabel `notifications`.

## 8. Testing
Belum ada automated test pada versi ini. Disarankan menambahkan PHPUnit untuk model (query logic)
dan menjalankannya terhadap database testing terpisah (`cashflow_app_test`).

## 9. Composer Autoloading
Ketika jumlah class bertambah banyak, pertimbangkan migrasi dari `require_once` manual ke Composer
PSR-4 autoloading agar dependency antar file lebih mudah dikelola.
