<?php
/** Partial detail transaksi bersama untuk Uang Masuk & Uang Keluar. */
$uploadUrl = $flowType === 'income' ? BASE_URL . '/uploads/income/' : BASE_URL . '/uploads/expense/';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0"><?= e($pageTitle) ?></h5>
  <a href="<?= BASE_URL ?>/index.php?page=<?= $listPage ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="card">
  <div class="card-body">
    <dl class="row mb-0">
      <dt class="col-sm-3 text-secondary small">Tanggal</dt>
      <dd class="col-sm-9"><?= format_tanggal($transaction['transaction_date']) ?></dd>

      <dt class="col-sm-3 text-secondary small">Kategori</dt>
      <dd class="col-sm-9"><span class="badge" style="background-color:<?= e($transaction['category_color']) ?>"><?= e($transaction['category_name']) ?></span></dd>

      <dt class="col-sm-3 text-secondary small"><?= e($partyLabel) ?></dt>
      <dd class="col-sm-9"><?= e($transaction[$partyField]) ?></dd>

      <dt class="col-sm-3 text-secondary small">Nominal</dt>
      <dd class="col-sm-9 fw-bold"><?= format_rupiah($transaction['amount']) ?></dd>

      <dt class="col-sm-3 text-secondary small">Metode Pembayaran</dt>
      <dd class="col-sm-9 text-capitalize"><?= e(str_replace('_', ' ', $transaction['payment_method'])) ?></dd>

      <dt class="col-sm-3 text-secondary small">Status</dt>
      <dd class="col-sm-9"><span class="badge badge-status-<?= e($transaction['status']) ?>"><?= e(ucfirst($transaction['status'])) ?></span></dd>

      <dt class="col-sm-3 text-secondary small">Keterangan</dt>
      <dd class="col-sm-9"><?= e($transaction['description']) ?: '-' ?></dd>

      <dt class="col-sm-3 text-secondary small">Bukti Transaksi</dt>
      <dd class="col-sm-9">
        <?php if ($transaction['proof_file']): ?>
          <?php if (str_ends_with($transaction['proof_file'], '.pdf')): ?>
            <a href="<?= $uploadUrl . e($transaction['proof_file']) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-pdf me-1"></i>Lihat PDF</a>
          <?php else: ?>
            <a href="<?= $uploadUrl . e($transaction['proof_file']) ?>" target="_blank">
              <img src="<?= $uploadUrl . e($transaction['proof_file']) ?>" alt="Bukti" style="max-width:220px;border-radius:8px;">
            </a>
          <?php endif; ?>
        <?php else: ?>
          <span class="text-secondary">Tidak ada bukti diunggah</span>
        <?php endif; ?>
      </dd>
    </dl>
  </div>
</div>
