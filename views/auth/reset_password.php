<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Kata Sandi - Cash Flow App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
  <div class="auth-wrapper">
    <div class="card auth-card">
      <div class="card-body p-4 p-md-5">
        <div class="text-center">
          <div class="brand-logo"><i class="bi bi-shield-lock"></i></div>
          <h4 class="fw-bold mb-1">Buat Kata Sandi Baru</h4>
        </div>

        <?php if ($msg = get_flash('error')): ?>
          <div class="alert alert-danger py-2 small"><?= e($msg) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=reset_password&action=submit">
          <?= csrf_field() ?>
          <input type="hidden" name="token" value="<?= e($_GET['token'] ?? '') ?>">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Kata Sandi Baru</label>
            <input type="password" name="password" class="form-control" required minlength="8" autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
            <input type="password" name="password_confirm" class="form-control" required minlength="8">
          </div>
          <button type="submit" class="btn btn-primary w-100 fw-semibold">Simpan Kata Sandi</button>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
