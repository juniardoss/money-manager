<?php
/**
 * Partial daftar transaksi bersama untuk Uang Masuk & Uang Keluar.
 * Variabel disediakan oleh BaseTransactionController::index().
 */
$isIncome = $flowType === 'income';
$flowColor = $isIncome ? 'success' : 'danger';
$flowSign = $isIncome ? '+' : '-';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0"><?= e($pageTitle) ?></h5>
  <a href="<?= BASE_URL ?>/index.php?page=<?= $listPage ?>&action=create" class="btn btn-primary btn-sm">
    <i class="bi bi-plus-lg me-1"></i>Tambah <?= e($pageTitle) ?>
  </a>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form method="GET" action="<?= BASE_URL ?>/index.php" class="row g-2">
      <input type="hidden" name="page" value="<?= $listPage ?>">
      <div class="col-md-3">
        <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Cari keterangan / <?= e($partyLabel) ?>" value="<?= e($_GET['keyword'] ?? '') ?>">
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
      <div class="col-md-2">
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <?php foreach (['pending' => 'Pending', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $label): ?>
            <option value="<?= $val ?>" <?= ($_GET['status'] ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-1">
        <button class="btn btn-outline-primary btn-sm w-100"><i class="bi bi-search"></i></button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr class="small text-secondary">
          <th><a class="text-decoration-none text-secondary" href="?page=<?= $listPage ?>&sort_by=transaction_date&sort_dir=<?= ($_GET['sort_dir'] ?? '') === 'ASC' ? 'DESC' : 'ASC' ?>">Tanggal <i class="bi bi-arrow-down-up"></i></a></th>
          <th>Kategori</th>
          <th><?= e($partyLabel) ?></th>
          <th>Metode</th>
          <th class="text-end"><a class="text-decoration-none text-secondary" href="?page=<?= $listPage ?>&sort_by=amount&sort_dir=<?= ($_GET['sort_dir'] ?? '') === 'ASC' ? 'DESC' : 'ASC' ?>">Nominal <i class="bi bi-arrow-down-up"></i></a></th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($result['data'])): ?>
        <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada data.</td></tr>
      <?php endif; ?>
      <?php foreach ($result['data'] as $row): ?>
        <tr>
          <td class="small"><?= format_tanggal($row['transaction_date']) ?></td>
          <td><span class="badge" style="background-color:<?= e($row['category_color']) ?>"><?= e($row['category_name']) ?></span></td>
          <td class="small"><?= e($row[$partyField]) ?></td>
          <td class="small text-capitalize"><?= e(str_replace('_', ' ', $row['payment_method'])) ?></td>
          <td class="text-end fw-semibold text-<?= $flowColor ?>"><?= $flowSign ?> <?= format_rupiah($row['amount']) ?></td>
          <td><span class="badge badge-status-<?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
          <td class="text-end">
            <a href="<?= BASE_URL ?>/index.php?page=<?= $listPage ?>&action=show&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
            <a href="<?= BASE_URL ?>/index.php?page=<?= $listPage ?>&action=edit&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="<?= BASE_URL ?>/index.php?page=<?= $listPage ?>&action=delete" class="d-inline" onsubmit="return confirm('Hapus transaksi ini?');">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($result['total_pages'] > 1): ?>
<nav class="mt-3">
  <ul class="pagination justify-content-center">
    <?php for ($i = 1; $i <= $result['total_pages']; $i++): ?>
      <?php
        $q = $_GET;
        $q['p'] = $i;
      ?>
      <li class="page-item <?= $i === $result['page'] ? 'active' : '' ?>">
        <a class="page-link" href="?<?= http_build_query($q) ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>
