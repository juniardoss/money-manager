<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">Laporan Keuangan</h5>
  <div class="btn-group">
    <a class="btn btn-sm btn-outline-success" href="?page=report&action=export_excel&<?= http_build_query($_GET) ?>"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
    <a class="btn btn-sm btn-outline-danger" target="_blank" href="?page=report&action=export_pdf&<?= http_build_query($_GET) ?>"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
    <a class="btn btn-sm btn-outline-secondary" href="?page=report&action=export_csv&<?= http_build_query($_GET) ?>"><i class="bi bi-filetype-csv me-1"></i>CSV</a>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <input type="hidden" name="page" value="report">
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Periode</label>
        <select name="period" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="daily" <?= $period === 'daily' ? 'selected' : '' ?>>Harian</option>
          <option value="weekly" <?= $period === 'weekly' ? 'selected' : '' ?>>Mingguan</option>
          <option value="monthly" <?= $period === 'monthly' ? 'selected' : '' ?>>Bulanan</option>
          <option value="yearly" <?= $period === 'yearly' ? 'selected' : '' ?>>Tahunan</option>
          <option value="custom" <?= $period === 'custom' ? 'selected' : '' ?>>Rentang Tanggal Kustom</option>
        </select>
      </div>
      <?php if ($period === 'custom'): ?>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Dari</label>
        <input type="date" name="date_from" class="form-control form-control-sm" value="<?= e($_GET['date_from'] ?? $from) ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Sampai</label>
        <input type="date" name="date_to" class="form-control form-control-sm" value="<?= e($_GET['date_to'] ?? $to) ?>">
      </div>
      <div class="col-md-2">
        <button class="btn btn-primary btn-sm w-100">Terapkan</button>
      </div>
      <?php endif; ?>
    </form>
    <p class="small text-secondary mt-2 mb-0">Periode: <?= format_tanggal($from) ?> &ndash; <?= format_tanggal($to) ?></p>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <div class="text-secondary small">Total Uang Masuk</div>
      <div class="fw-bold text-success fs-5"><?= format_rupiah($total_income) ?></div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <div class="text-secondary small">Total Uang Keluar</div>
      <div class="fw-bold text-danger fs-5"><?= format_rupiah($total_expense) ?></div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <div class="text-secondary small">Selisih (Net Cash Flow)</div>
      <div class="fw-bold fs-5"><?= format_rupiah($total_income - $total_expense) ?></div>
    </div></div>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr class="small text-secondary"><th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Keterangan</th><th class="text-end">Nominal</th><th>Status</th></tr></thead>
      <tbody>
      <?php if (empty($rows)): ?>
        <tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada data pada periode ini.</td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td class="small"><?= format_tanggal($row['transaction_date']) ?></td>
          <td><span class="badge bg-<?= $row['flow'] === 'income' ? 'success' : 'danger' ?>"><?= $row['flow'] === 'income' ? 'Masuk' : 'Keluar' ?></span></td>
          <td class="small"><?= e($row['category_name']) ?></td>
          <td class="small"><?= e($row['party']) ?></td>
          <td class="text-end fw-semibold text-<?= $row['flow'] === 'income' ? 'success' : 'danger' ?>"><?= format_rupiah($row['amount']) ?></td>
          <td><span class="badge badge-status-<?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
