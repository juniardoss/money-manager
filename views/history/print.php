<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Riwayat Transaksi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { padding: 2rem; }
    @media print { .no-print { display: none; } }
  </style>
</head>
<body>
  <div class="no-print text-end mb-3">
    <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / Simpan sebagai PDF</button>
  </div>

  <div class="text-center mb-4">
    <h4 class="fw-bold mb-0">Laporan Riwayat Transaksi</h4>
    <p class="text-secondary small">Dicetak pada <?= format_tanggal(date('Y-m-d')) ?> pukul <?= date('H:i') ?></p>
  </div>

  <?php
    $totalIncome = array_sum(array_map(fn($r) => $r['flow'] === 'income' ? $r['amount'] : 0, $rows));
    $totalExpense = array_sum(array_map(fn($r) => $r['flow'] === 'expense' ? $r['amount'] : 0, $rows));
  ?>
  <div class="row mb-3 text-center">
    <div class="col-4"><strong>Total Masuk</strong><br><?= format_rupiah($totalIncome) ?></div>
    <div class="col-4"><strong>Total Keluar</strong><br><?= format_rupiah($totalExpense) ?></div>
    <div class="col-4"><strong>Selisih</strong><br><?= format_rupiah($totalIncome - $totalExpense) ?></div>
  </div>

  <table class="table table-bordered table-sm">
    <thead class="table-light">
      <tr><th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Keterangan</th><th class="text-end">Nominal</th><th>Status</th></tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
      <tr>
        <td><?= format_tanggal($row['transaction_date']) ?></td>
        <td><?= $row['flow'] === 'income' ? 'Masuk' : 'Keluar' ?></td>
        <td><?= e($row['category_name']) ?></td>
        <td><?= e($row['party']) ?><?= $row['description'] ? ' - ' . e($row['description']) : '' ?></td>
        <td class="text-end"><?= format_rupiah($row['amount']) ?></td>
        <td><?= e(ucfirst($row['status'])) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
