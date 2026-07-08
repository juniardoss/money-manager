<?php
/** Partial form tambah/edit transaksi bersama untuk Uang Masuk & Uang Keluar. */
$action = $mode === 'edit' ? 'update' : 'store';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0"><?= e($pageTitle) ?></h5>
  <a href="<?= BASE_URL ?>/index.php?page=<?= $listPage ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="card">
  <div class="card-body">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=<?= $listPage ?>&action=<?= $action ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <?php if ($mode === 'edit'): ?><input type="hidden" name="id" value="<?= $transaction['id'] ?>"><?php endif; ?>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Tanggal</label>
          <input type="date" name="transaction_date" class="form-control" required
                 value="<?= e($transaction['transaction_date'] ?? date('Y-m-d')) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Nominal (Rp)</label>
          <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="text" name="amount" class="form-control rupiah-input" inputmode="numeric" required
                   placeholder="0"
                   value="<?= isset($transaction['amount']) ? e(number_format((float) $transaction['amount'], 0, ',', '.')) : '' ?>">
          </div>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Kategori</label>
          <select name="category_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= (($transaction['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold"><?= e($partyLabel) ?></label>
          <input type="text" name="<?= $partyField ?>" class="form-control" required
                 value="<?= e($transaction[$partyField] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Metode Pembayaran</label>
          <select name="payment_method" class="form-select">
            <?php foreach (['cash' => 'Tunai', 'bank_transfer' => 'Transfer Bank', 'e_wallet' => 'E-Wallet', 'credit_card' => 'Kartu Kredit', 'other' => 'Lainnya'] as $val => $label): ?>
              <option value="<?= $val ?>" <?= (($transaction['payment_method'] ?? 'cash') === $val) ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Status</label>
          <select name="status" class="form-select">
            <?php foreach (['completed' => 'Selesai', 'pending' => 'Pending', 'cancelled' => 'Dibatalkan'] as $val => $label): ?>
              <option value="<?= $val ?>" <?= (($transaction['status'] ?? 'completed') === $val) ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Keterangan</label>
          <textarea name="description" class="form-control" rows="2"><?= e($transaction['description'] ?? '') ?></textarea>
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Bukti Transaksi (JPG/PNG/WEBP/PDF, maks 5MB)</label>
          <input type="file" name="proof_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf">
          <?php if (!empty($transaction['proof_file'])): ?>
            <div class="form-text">File saat ini: <?= e($transaction['proof_file']) ?> (unggah file baru untuk mengganti)</div>
          <?php endif; ?>
        </div>
      </div>

      <div class="mt-4">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
        <a href="<?= BASE_URL ?>/index.php?page=<?= $listPage ?>" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
