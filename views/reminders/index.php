<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">Pengingat Tagihan</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddReminder">
    <i class="bi bi-plus-lg me-1"></i>Tambah Pengingat
  </button>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr class="small text-secondary"><th>Jatuh Tempo</th><th>Judul</th><th>Nominal</th><th>Pengulangan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
        <?php if (empty($reminders)): ?>
          <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada pengingat tagihan.</td></tr>
        <?php endif; ?>
        <?php foreach ($reminders as $r):
          $isOverdue = !$r['is_paid'] && strtotime($r['due_date']) < strtotime(date('Y-m-d'));
        ?>
        <tr class="<?= $isOverdue ? 'table-danger' : '' ?>">
          <td class="small"><?= format_tanggal($r['due_date']) ?></td>
          <td><?= e($r['title']) ?></td>
          <td><?= $r['amount'] ? format_rupiah($r['amount']) : '-' ?></td>
          <td class="text-capitalize small"><?= e($r['repeat_type'] === 'none' ? 'Tidak berulang' : $r['repeat_type']) ?></td>
          <td>
            <?php if ($r['is_paid']): ?>
              <span class="badge bg-success">Lunas</span>
            <?php elseif ($isOverdue): ?>
              <span class="badge bg-danger">Terlambat</span>
            <?php else: ?>
              <span class="badge bg-warning text-dark">Belum Lunas</span>
            <?php endif; ?>
          </td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEditReminder<?= $r['id'] ?>"><i class="bi bi-pencil"></i></button>
            <form method="POST" action="<?= BASE_URL ?>/index.php?page=reminders&action=delete" class="d-inline" onsubmit="return confirm('Hapus pengingat ini?');">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= $r['id'] ?>">
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalAddReminder" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=reminders&action=store" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header"><h6 class="modal-title fw-bold">Tambah Pengingat Tagihan</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label small fw-semibold">Judul Tagihan</label><input type="text" name="title" class="form-control" required></div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Nominal (opsional)</label>
          <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="text" name="amount" class="form-control rupiah-input" inputmode="numeric" placeholder="0">
          </div>
        </div>
        <div class="mb-3"><label class="form-label small fw-semibold">Tanggal Jatuh Tempo</label><input type="date" name="due_date" class="form-control" required></div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Pengulangan</label>
          <select name="repeat_type" class="form-select">
            <option value="none">Tidak berulang</option>
            <option value="weekly">Mingguan</option>
            <option value="monthly">Bulanan</option>
            <option value="yearly">Tahunan</option>
          </select>
        </div>
        <div class="mb-3"><label class="form-label small fw-semibold">Catatan</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan</button></div>
    </form>
  </div>
</div>

<?php foreach ($reminders as $r): ?>
<div class="modal fade" id="modalEditReminder<?= $r['id'] ?>" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=reminders&action=update" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $r['id'] ?>">
      <div class="modal-header"><h6 class="modal-title fw-bold">Edit Pengingat</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label small fw-semibold">Judul Tagihan</label><input type="text" name="title" class="form-control" value="<?= e($r['title']) ?>" required></div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Nominal</label>
          <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="text" name="amount" class="form-control rupiah-input" inputmode="numeric"
                   value="<?= $r['amount'] ? e(number_format((float) $r['amount'], 0, ',', '.')) : '' ?>">
          </div>
        </div>
        <div class="mb-3"><label class="form-label small fw-semibold">Tanggal Jatuh Tempo</label><input type="date" name="due_date" class="form-control" value="<?= e($r['due_date']) ?>" required></div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Pengulangan</label>
          <select name="repeat_type" class="form-select">
            <?php foreach (['none' => 'Tidak berulang', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'yearly' => 'Tahunan'] as $val => $label): ?>
              <option value="<?= $val ?>" <?= $r['repeat_type'] === $val ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3"><label class="form-label small fw-semibold">Catatan</label><textarea name="notes" class="form-control" rows="2"><?= e($r['notes']) ?></textarea></div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_paid" value="1" id="paid<?= $r['id'] ?>" <?= $r['is_paid'] ? 'checked' : '' ?>>
          <label class="form-check-label small" for="paid<?= $r['id'] ?>">Sudah lunas</label>
        </div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan</button></div>
    </form>
  </div>
</div>
<?php endforeach; ?>
