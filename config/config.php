<?php
/**
 * Konfigurasi utama aplikasi.
 */

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error reporting: tampilkan saat development, matikan di production
define('APP_ENV', 'development'); // ganti ke 'production' saat live
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Base path & URL
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', '/app_pencatatan%20uang'); // sesuaikan dengan nama folder di htdocs

// Upload constraints
define('UPLOAD_DIR_INCOME', BASE_PATH . '/uploads/income/');
define('UPLOAD_DIR_EXPENSE', BASE_PATH . '/uploads/expense/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_UPLOAD_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'application/pdf']);

// ---------------------------------------------------------------------------
// Session security: pengaturan harus dilakukan SEBELUM session_start()
// ---------------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_samesite', 'Lax');
    // Aktifkan cookie_secure jika sudah berjalan di HTTPS
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }
    session_start();

    // Regenerasi ID sesi secara berkala untuk mencegah session fixation
    if (empty($_SESSION['last_regenerate'])) {
        $_SESSION['last_regenerate'] = time();
    } elseif (time() - $_SESSION['last_regenerate'] > 900) { // 15 menit
        session_regenerate_id(true);
        $_SESSION['last_regenerate'] = time();
    }
}

require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/includes/functions.php';
require_once BASE_PATH . '/includes/auth.php';
