<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">Kategori Transaksi</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddCategory">
    <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
  </button>
</div>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-header bg-transparent fw-semibold"><i class="bi bi-arrow-down-circle text-success me-2"></i>Kategori Uang Masuk</div>
      <ul class="list-group list-group-flush">
        <?php foreach ($incomeCategories as $cat): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span><i class="bi <?= e($cat['icon']) ?> me-2" style="color: <?= e($cat['color']) ?>"></i><?= e($cat['name']) ?>
              <?php if ($cat['is_default']): ?><span class="badge bg-secondary ms-1">Default</span><?php endif; ?>
            </span>
            <?php if (!$cat['is_default']): ?>
            <span>
              <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $cat['id'] ?>"><i class="bi bi-pencil"></i></button>
              <form method="POST" action="<?= BASE_URL ?>/index.php?page=category&action=delete" class="d-inline" onsubmit="return confirm('Hapus kategori ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
              </form>
            </span>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-header bg-transparent fw-semibold"><i class="bi bi-arrow-up-circle text-danger me-2"></i>Kategori Uang Keluar</div>
      <ul class="list-group list-group-flush">
        <?php foreach ($expenseCategories as $cat): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span><i class="bi <?= e($cat['icon']) ?> me-2" style="color: <?= e($cat['color']) ?>"></i><?= e($cat['name']) ?>
              <?php if ($cat['is_default']): ?><span class="badge bg-secondary ms-1">Default</span><?php endif; ?>
            </span>
            <?php if (!$cat['is_default']): ?>
            <span>
              <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $cat['id'] ?>"><i class="bi bi-pencil"></i></button>
              <form method="POST" action="<?= BASE_URL ?>/index.php?page=category&action=delete" class="d-inline" onsubmit="return confirm('Hapus kategori ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
              </form>
            </span>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="modalAddCategory" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=category&action=store" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h6 class="modal-title fw-bold">Tambah Kategori</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label small fw-semibold">Nama Kategori</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Jenis</label>
          <select name="type" class="form-select" required>
            <option value="income">Uang Masuk</option>
            <option value="expense">Uang Keluar</option>
          </select>
        </div>
        <div class="row">
          <div class="col-6 mb-3">
            <label class="form-label small fw-semibold">Ikon (Bootstrap Icons)</label>
            <input type="text" name="icon" class="form-control" placeholder="bi-tag" value="bi-tag">
          </div>
          <div class="col-6 mb-3">
            <label class="form-label small fw-semibold">Warna</label>
            <input type="color" name="color" class="form-control form-control-color w-100" value="#6c757d">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?php foreach (array_merge($incomeCategories, $expenseCategories) as $cat): if ($cat['is_default']) continue; ?>
<div class="modal fade" id="modalEdit<?= $cat['id'] ?>" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=category&action=update" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $cat['id'] ?>">
      <div class="modal-header">
        <h6 class="modal-title fw-bold">Edit Kategori</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label small fw-semibold">Nama Kategori</label>
          <input type="text" name="name" class="form-control" value="<?= e($cat['name']) ?>" required>
        </div>
        <div class="row">
          <div class="col-6 mb-3">
            <label class="form-label small fw-semibold">Ikon</label>
            <input type="text" name="icon" class="form-control" value="<?= e($cat['icon']) ?>">
          </div>
          <div class="col-6 mb-3">
            <label class="form-label small fw-semibold">Warna</label>
            <input type="color" name="color" class="form-control form-control-color w-100" value="<?= e($cat['color']) ?>">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
<?php endforeach; ?>
