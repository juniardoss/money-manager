<h5 class="fw-bold mb-3">Pengaturan</h5>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header bg-transparent fw-semibold"><i class="bi bi-person me-2"></i>Profil Saya</div>
      <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/index.php?page=settings&action=update_profile">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="<?= e($user['name']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled>
            <div class="form-text">Email tidak dapat diubah.</div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Kata Sandi Baru (kosongkan jika tidak ingin mengubah)</label>
            <input type="password" name="new_password" class="form-control" minlength="8">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Role</label>
            <input type="text" class="form-control text-capitalize" value="<?= e($user['role']) ?>" disabled>
          </div>
          <button class="btn btn-primary">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card mb-3">
      <div class="card-header bg-transparent fw-semibold"><i class="bi bi-palette me-2"></i>Tampilan</div>
      <div class="card-body">
        <p class="small text-secondary mb-2">Gunakan tombol <i class="bi bi-moon-stars-fill"></i> / <i class="bi bi-sun-fill"></i> di pojok kanan atas untuk beralih antara mode terang dan gelap.</p>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header bg-transparent fw-semibold"><i class="bi bi-file-earmark-arrow-up me-2"></i>Import Transaksi (CSV)</div>
      <div class="card-body">
        <p class="small text-secondary">
          Format kolom CSV: <code>type,date,category,party,amount,description,payment_method,status</code><br>
          Contoh baris: <code>income,2026-07-01,Gaji,Kantor ABC,5000000,Gaji Juli,bank_transfer,completed</code>
        </p>
        <form method="POST" action="<?= BASE_URL ?>/index.php?page=settings&action=import_csv" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="input-group">
            <input type="file" name="csv_file" class="form-control" accept=".csv" required>
            <button class="btn btn-outline-primary"><i class="bi bi-upload me-1"></i>Import</button>
          </div>
        </form>
      </div>
    </div>

    <?php if (is_admin()): ?>
    <div class="card">
      <div class="card-header bg-transparent fw-semibold"><i class="bi bi-database me-2"></i>Backup &amp; Restore Database</div>
      <div class="card-body">
        <p class="small text-secondary">Fitur ini khusus Administrator.</p>
        <a href="<?= BASE_URL ?>/index.php?page=settings&action=backup" class="btn btn-outline-primary btn-sm mb-3">
          <i class="bi bi-download me-1"></i>Backup Database (.sql)
        </a>
        <form method="POST" action="<?= BASE_URL ?>/index.php?page=settings&action=restore" enctype="multipart/form-data"
              onsubmit="return confirm('Restore akan menimpa data yang ada saat ini. Lanjutkan?');">
          <?= csrf_field() ?>
          <label class="form-label small fw-semibold">Restore dari file .sql</label>
          <div class="input-group">
            <input type="file" name="sql_file" class="form-control" accept=".sql" required>
            <button class="btn btn-outline-danger"><i class="bi bi-upload me-1"></i>Restore</button>
          </div>
        </form>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
