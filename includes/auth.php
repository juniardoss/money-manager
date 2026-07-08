<?php
/**
 * Fungsi otentikasi & otorisasi berbasis session.
 */

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function current_user_id(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

function current_user_role(): ?string
{
    return $_SESSION['user_role'] ?? null;
}

function is_admin(): bool
{
    return current_user_role() === 'admin';
}

/** Wajibkan pengguna login, redirect ke halaman login jika belum. */
function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Silakan login terlebih dahulu.');
        redirect('/index.php?page=login');
    }
}

/** Wajibkan role administrator. */
function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        die('Akses ditolak. Halaman ini khusus Administrator.');
    }
}

/**
 * Filter data scope berdasarkan role: admin melihat semua data,
 * user biasa hanya melihat data miliknya sendiri.
 * Mengembalikan user_id untuk dipakai di WHERE clause, atau null jika admin (tanpa filter).
 */
function scope_user_id(): ?int
{
    return is_admin() ? null : current_user_id();
}
