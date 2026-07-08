<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - Cash Flow App</title>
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
          <h4 class="fw-bold mb-1">Cash Flow App</h4>
          <p class="text-secondary small mb-4">Masuk untuk mengelola keuangan Anda</p>
        </div>

        <?php if ($msg = get_flash('error')): ?>
          <div class="alert alert-danger py-2 small"><?= e($msg) ?></div>
        <?php endif; ?>
        <?php if ($msg = get_flash('success')): ?>
          <div class="alert alert-success py-2 small"><?= e($msg) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=login&action=submit">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Kata Sandi</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="remember">
              <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
            <a href="<?= BASE_URL ?>/index.php?page=forgot_password" class="small">Lupa kata sandi?</a>
          </div>
          <button type="submit" class="btn btn-primary w-100 fw-semibold">Masuk</button>
        </form>

        <p class="text-center small text-secondary mt-4 mb-0">
          Belum punya akun? <a href="<?= BASE_URL ?>/index.php?page=register">Daftar sekarang</a>
        </p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= BASE_URL ?>/assets/js/theme.js"></script>
</body>
</html>
