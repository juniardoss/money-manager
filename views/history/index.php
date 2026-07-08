<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">Riwayat Transaksi</h5>
  <div class="btn-group">
    <a class="btn btn-sm btn-outline-success" href="<?= BASE_URL ?>/index.php?page=history&action=export_excel&<?= http_build_query($_GET) ?>"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
    <a class="btn btn-sm btn-outline-danger" target="_blank" href="<?= BASE_URL ?>/index.php?page=history&action=export_pdf&<?= http_build_query($_GET) ?>"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
    <a class="btn btn-sm btn-outline-secondary" target="_blank" href="<?= BASE_URL ?>/index.php?page=history&action=print&<?= http_build_query($_GET) ?>"><i class="bi bi-printer me-1"></i>Print</a>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form method="GET" action="<?= BASE_URL ?>/index.php" class="row g-2">
      <input type="hidden" name="page" value="history">
      <div class="col-md-2">
        <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Cari..." value="<?= e($_GET['keyword'] ?? '') ?>">
      </div>
      <div class="col-md-2">
        <select name="type" class="form-select form-select-sm">
          <option value="">Semua Jenis</option>
          <option value="income" <?= ($_GET['type'] ?? '') === 'income' ? 'selected' : '' ?>>Uang Masuk</option>
          <option value="expense" <?= ($_GET['type'] ?? '') === 'expense' ? 'selected' : '' ?>>Uang Keluar</option>
        </select>
      </div>
      <div class="col-md-2">
        <select name="category_id" class="form-select form-select-sm">
          <option value="">Semua Kategori</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= ($_GET['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <input type="date" name="date_from" class="form-control form-control-sm" value="<?= e($_GET['date_from'] ?? '') ?>">
      </div>
      <div class="col-md-2">
        <input type="date" name="date_to" class="form-control form-control-sm" value="<?= e($_GET['date_to'] ?? '') ?>">
      </div>
      <div class="col-md-1">
        <button class="btn btn-outline-primary btn-sm w-100"><i class="bi bi-search"></i></button>
      </div>
      <div class="col-md-1">
        <a href="?page=history" class="btn btn-outline-secondary btn-sm w-100"><i class="bi bi-x-lg"></i></a>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr class="small text-secondary">
          <th><a class="text-decoration-none text-secondary" href="?page=history&sort_by=transaction_date&sort_dir=<?= ($_GET['sort_dir'] ?? '') === 'ASC' ? 'DESC' : 'ASC' ?>">Tanggal <i class="bi bi-arrow-down-up"></i></a></th>
          <th>Jenis</th>
          <th>Kategori</th>
          <th>Keterangan</th>
          <th class="text-end"><a class="text-decoration-none text-secondary" href="?page=history&sort_by=amount&sort_dir=<?= ($_GET['sort_dir'] ?? '') === 'ASC' ? 'DESC' : 'ASC' ?>">Nominal <i class="bi bi-arrow-down-up"></i></a></th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($data)): ?>
        <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada data ditemukan.</td></tr>
      <?php endif; ?>
      <?php foreach ($data as $row): ?>
        <tr>
          <td class="small"><?= format_tanggal($row['transaction_date']) ?></td>
          <td><span class="badge bg-<?= $row['flow'] === 'income' ? 'success' : 'danger' ?>"><?= $row['flow'] === 'income' ? 'Masuk' : 'Keluar' ?></span></td>
          <td class="small"><?= e($row['category_name']) ?></td>
          <td class="small text-truncate" style="max-width:200px;"><?= e($row['party']) ?><?= $row['description'] ? ' - ' . e($row['description']) : '' ?></td>
          <td class="text-end fw-semibold text-<?= $row['flow'] === 'income' ? 'success' : 'danger' ?>">
            <?= $row['flow'] === 'income' ? '+' : '-' ?> <?= format_rupiah($row['amount']) ?>
          </td>
          <td><span class="badge badge-status-<?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
          <td class="text-end">
            <a href="<?= BASE_URL ?>/index.php?page=<?= $row['flow'] ?>&action=show&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($totalPages > 1): ?>
<nav class="mt-3">
  <ul class="pagination justify-content-center">
    <?php for ($i = 1; $i <= $totalPages; $i++): $q = $_GET; $q['p'] = $i; ?>
      <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="?<?= http_build_query($q) ?>"><?= $i ?></a></li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>
