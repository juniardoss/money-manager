<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - Cash Flow App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
  <div class="auth-wrapper">
    <div class="card auth-card">
      <div class="card-body p-4 p-md-5">
        <div class="text-center">
          <div class="brand-logo"><i class="bi bi-wallet2"></i></div>
          <h4 class="fw-bold mb-1">Buat Akun Baru</h4>
          <p class="text-secondary small mb-4">Mulai catat keuangan Anda hari ini</p>
        </div>

        <?php if ($msg = get_flash('error')): ?>
          <div class="alert alert-danger py-2 small"><?= e($msg) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=register&action=submit">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Kata Sandi</label>
            <input type="password" name="password" class="form-control" required minlength="8">
            <div class="form-text">Minimal 8 karakter, mengandung huruf besar & angka.</div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
            <input type="password" name="password_confirm" class="form-control" required minlength="8">
          </div>
          <button type="submit" class="btn btn-primary w-100 fw-semibold">Daftar</button>
        </form>

        <p class="text-center small text-secondary mt-4 mb-0">
          Sudah punya akun? <a href="<?= BASE_URL ?>/index.php?page=login">Masuk di sini</a>
        </p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
