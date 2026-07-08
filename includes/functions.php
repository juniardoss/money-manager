<?php
/**
 * Kumpulan fungsi bantuan (helper) global.
 */

/** Sanitasi string input untuk mencegah XSS saat output ke HTML. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Bersihkan input teks dari whitespace berlebih & tag berbahaya. */
function clean_input(?string $value): string
{
    return trim(strip_tags($value ?? ''));
}

/** Format angka menjadi Rupiah, contoh: 1500000 -> Rp 1.500.000. */
function format_rupiah($amount): string
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

/** Parse input nominal format Indonesia (titik=ribuan, koma=desimal) menjadi float. */
function parse_rupiah(?string $value): float
{
    return (float) str_replace(['.', ','], ['', '.'], (string) ($value ?? '0'));
}

/** Format tanggal Indonesia, contoh: 2026-07-08 -> 08 Juli 2026. */
function format_tanggal(?string $date): string
{
    if (!$date) {
        return '-';
    }
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    $ts = strtotime($date);
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/** Redirect ke URL lain lalu hentikan eksekusi script. */
function redirect(string $path): never
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

/** Set flash message yang akan ditampilkan sekali di halaman berikutnya. */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

/** Ambil & hapus flash message. */
function get_flash(string $type): ?string
{
    if (!empty($_SESSION['flash'][$type])) {
        $msg = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $msg;
    }
    return null;
}

// ---------------------------------------------------------------------------
// CSRF Protection
// ---------------------------------------------------------------------------

/** Ambil token CSRF aktif, buat baru jika belum ada. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Cetak hidden input CSRF token untuk dipakai di dalam <form>. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Validasi token CSRF dari request. Hentikan request jika tidak valid. */
function csrf_verify(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(419);
        die('Sesi telah kedaluwarsa atau permintaan tidak valid. Silakan muat ulang halaman dan coba lagi.');
    }
}

/** Catat aktivitas penting ke tabel activity_logs untuk keperluan audit. */
function log_activity(?int $userId, string $action, string $description = ''): void
{
    try {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO activity_logs (user_id, action, description, ip_address, user_agent)
             VALUES (:user_id, :action, :description, :ip, :ua)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'ua' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        ]);
    } catch (Throwable $e) {
        error_log('Failed to log activity: ' . $e->getMessage());
    }
}

/** Upload file bukti transaksi dengan validasi ketat. Mengembalikan nama file atau null. */
function handle_upload(array $file, string $targetDir): ?string
{
    if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gagal mengunggah file (kode error: ' . $file['error'] . ').');
    }
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        throw new RuntimeException('Ukuran file maksimal 5MB.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, ALLOWED_UPLOAD_TYPES, true)) {
        throw new RuntimeException('Tipe file tidak diizinkan. Gunakan JPG, PNG, WEBP, atau PDF.');
    }

    $ext = match ($mime) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
        default => 'bin',
    };

    $filename = bin2hex(random_bytes(16)) . '.' . $ext;
    $destination = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Gagal menyimpan file yang diunggah.');
    }

    return $filename;
}
