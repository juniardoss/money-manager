# Panduan Penggunaan Aplikasi

## Login & Role
- **Administrator**: dapat melihat dan mengelola seluruh data semua pengguna, serta memiliki akses ke Backup/Restore Database.
- **User**: hanya dapat melihat dan mengelola data transaksi miliknya sendiri.

## Dashboard
Menampilkan ringkasan real-time: total saldo, total pemasukan/pengeluaran, jumlah transaksi, ringkasan hari ini & bulan ini, grafik cash flow 12 bulan, persentase pemasukan vs pengeluaran, serta daftar transaksi terbaru.

## Kategori Transaksi
- Kategori **Default** (badge abu-abu) dibuat oleh sistem dan tidak dapat diubah/dihapus, tapi dapat dipakai semua pengguna.
- Kategori buatan sendiri dapat diedit dan dihapus, selama belum dipakai pada transaksi manapun (mencegah data transaksi menjadi yatim).

## Uang Masuk & Uang Keluar
1. Klik **Tambah** untuk membuka form input.
2. Isi tanggal, nominal, kategori, sumber dana/tujuan pengeluaran, metode pembayaran, status, dan (opsional) unggah bukti transaksi (JPG/PNG/WEBP/PDF, maksimal 5MB).
3. Data dapat diedit dan dihapus melalui ikon aksi pada tabel.

## Riwayat Transaksi
Gabungan seluruh transaksi Uang Masuk & Uang Keluar dengan fitur:
- **Search**: cari berdasarkan kata kunci pada keterangan/sumber/tujuan.
- **Filter**: berdasarkan jenis, kategori, rentang tanggal, status.
- **Sort**: klik header kolom Tanggal/Nominal untuk mengurutkan.
- **Export**: Excel (.xls), PDF (halaman cetak — gunakan "Save as PDF" pada dialog print browser), dan tombol Print.

## Statistik
Menyediakan Line Chart (trend bulanan), Bar Chart (perbandingan bulanan), dua Pie Chart (distribusi kategori pemasukan/pengeluaran), dan Area Chart (perbandingan 5 tahun terakhir), lengkap dengan kartu analisis pemasukan/pengeluaran terbesar.

## Laporan
Pilih periode: Harian, Mingguan, Bulanan, Tahunan, atau Rentang Tanggal Kustom. Laporan dapat diexport ke Excel, PDF, dan CSV.

## Pengingat Tagihan & Kalender Transaksi
- Tambahkan tagihan berikut tanggal jatuh tempo dan pengulangan (tidak berulang/mingguan/bulanan/tahunan).
- Notifikasi lonceng di pojok kanan atas menampilkan tagihan yang jatuh tempo dalam 7 hari ke depan.
- Menu Kalender Transaksi menampilkan ringkasan pemasukan/pengeluaran harian dalam tampilan kalender bulanan.

## Pengaturan
- **Profil**: ubah nama dan password.
- **Import CSV**: unggah file CSV untuk mengimpor transaksi secara massal (format kolom dijelaskan pada halaman).
- **Backup/Restore Database** (khusus Administrator): unduh seluruh isi database sebagai file `.sql`, atau pulihkan dari file `.sql` yang diunggah.

## Dark Mode / Light Mode
Klik ikon bulan/matahari di pojok kanan atas topbar. Preferensi tersimpan otomatis di browser (localStorage).
