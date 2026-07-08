<table border="1">
  <thead>
    <tr>
      <th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Pihak</th><th>Keterangan</th>
      <th>Nominal</th><th>Metode Pembayaran</th><th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $row): ?>
    <tr>
      <td><?= e($row['transaction_date']) ?></td>
      <td><?= $row['flow'] === 'income' ? 'Uang Masuk' : 'Uang Keluar' ?></td>
      <td><?= e($row['category_name']) ?></td>
      <td><?= e($row['party']) ?></td>
      <td><?= e($row['description']) ?></td>
      <td><?= (float) $row['amount'] ?></td>
      <td><?= e($row['payment_method']) ?></td>
      <td><?= e($row['status']) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
