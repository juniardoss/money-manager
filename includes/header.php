<?php
/**
 * Header + Sidebar + pembukaan tag <body>.
 * Variabel opsional: $pageTitle
 */
$pageTitle = $pageTitle ?? 'Dashboard';
$currentPage = $_GET['page'] ?? 'dashboard';

$upcomingReminders = [];
if (is_logged_in()) {
    require_once BASE_PATH . '/models/Reminder.php';
    $upcomingReminders = (new Reminder())->upcoming(current_user_id(), 7);
}

function nav_active(string $page, string $current): string
{
    return $page === $current ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> - Cash Flow App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="app-sidebar p-3" id="appSidebar">
  <div class="d-flex align-items-center gap-2 mb-4 px-2">
    <div class="brand-logo" style="width:40px;height:40px;font-size:1.1rem;margin:0;"><i class="bi bi-wallet2"></i></div>
    <span class="fw-bold fs-5">Cash Flow</span>
  </div>

  <ul class="nav flex-column">
    <li class="nav-item">
      <a class="nav-link <?= nav_active('dashboard', $currentPage) ?>" href="<?= BASE_URL ?>/index.php?page=dashboard">
        <i class="bi bi-grid-1x2 me-2"></i> Dashboard
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= nav_active('income', $currentPage) ?>" href="<?= BASE_URL ?>/index.php?page=income">
        <i class="bi bi-arrow-down-circle me-2 text-success"></i> Uang Masuk
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= nav_active('expense', $currentPage) ?>" href="<?= BASE_URL ?>/index.php?page=expense">
        <i class="bi bi-arrow-up-circle me-2 text-danger"></i> Uang Keluar
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= nav_active('history', $currentPage) ?>" href="<?= BASE_URL ?>/index.php?page=history">
        <i class="bi bi-clock-history me-2"></i> Riwayat Transaksi
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= nav_active('statistics', $currentPage) ?>" href="<?= BASE_URL ?>/index.php?page=statistics">
        <i class="bi bi-bar-chart-line me-2"></i> Statistik
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= nav_active('report', $currentPage) ?>" href="<?= BASE_URL ?>/index.php?page=report">
        <i class="bi bi-file-earmark-text me-2"></i> Laporan
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= nav_active('category', $currentPage) ?>" href="<?= BASE_URL ?>/index.php?page=category">
        <i class="bi bi-tags me-2"></i> Kategori
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= nav_active('calendar', $currentPage) ?>" href="<?= BASE_URL ?>/index.php?page=calendar">
        <i class="bi bi-calendar3 me-2"></i> Kalender Transaksi
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= nav_active('reminders', $currentPage) ?>" href="<?= BASE_URL ?>/index.php?page=reminders">
        <i class="bi bi-bell me-2"></i> Pengingat Tagihan
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= nav_active('settings', $currentPage) ?>" href="<?= BASE_URL ?>/index.php?page=settings">
        <i class="bi bi-gear me-2"></i> Pengaturan
      </a>
    </li>
    <li class="nav-item mt-2">
      <a class="nav-link text-danger" href="<?= BASE_URL ?>/index.php?page=logout">
        <i class="bi bi-box-arrow-right me-2"></i> Keluar
      </a>
    </li>
  </ul>
</nav>

<div class="app-main">
  <header class="app-topbar d-flex align-items-center justify-content-between px-3 px-md-4 py-2">
    <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle">
      <i class="bi bi-list"></i>
    </button>
    <h6 class="mb-0 fw-semibold d-none d-md-block"><?= e($pageTitle) ?></h6>
    <div class="d-flex align-items-center gap-3">
      <button id="themeToggle" class="btn btn-sm btn-outline-secondary border-0" title="Ganti tema">
        <i id="themeIcon" class="bi bi-moon-stars-fill"></i>
      </button>
      <div class="dropdown">
        <button class="btn btn-sm border-0 position-relative" data-bs-toggle="dropdown" title="Notifikasi">
          <i class="bi bi-bell fs-5"></i>
          <?php if (!empty($upcomingReminders)): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;">
              <?= count($upcomingReminders) ?>
            </span>
          <?php endif; ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-end" style="min-width:280px;">
          <li><h6 class="dropdown-header">Tagihan Jatuh Tempo (7 hari)</h6></li>
          <?php if (empty($upcomingReminders)): ?>
            <li><span class="dropdown-item-text small text-secondary">Tidak ada tagihan mendatang.</span></li>
          <?php endif; ?>
          <?php foreach ($upcomingReminders as $rem): ?>
            <li>
              <a class="dropdown-item small" href="<?= BASE_URL ?>/index.php?page=reminders">
                <strong><?= e($rem['title']) ?></strong><br>
                <span class="text-secondary"><?= format_tanggal($rem['due_date']) ?><?= $rem['amount'] ? ' - ' . format_rupiah($rem['amount']) : '' ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="dropdown">
        <button class="btn btn-sm d-flex align-items-center gap-2 border-0" data-bs-toggle="dropdown">
          <i class="bi bi-person-circle fs-5"></i>
          <span class="d-none d-md-inline small fw-semibold"><?= e($_SESSION['user_name'] ?? '') ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><span class="dropdown-item-text small text-secondary"><?= e($_SESSION['user_email'] ?? '') ?></span></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="<?= BASE_URL ?>/index.php?page=settings"><i class="bi bi-person me-2"></i>Profil</a></li>
          <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/index.php?page=logout"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
        </ul>
      </div>
    </div>
  </header>

  <main class="p-3 p-md-4">
    <?php if ($msg = get_flash('success')): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    <?php if ($msg = get_flash('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
