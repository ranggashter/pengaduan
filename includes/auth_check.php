<?php
/**
 * includes/auth_check.php
 * Fungsi proteksi halaman berdasarkan session dan role.
 */

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login.
 * Jika belum, redirect ke halaman login.
 */
function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: /pengaduan-sekolah/auth/login.php');
        exit;
    }
}

/**
 * Cek apakah user memiliki role tertentu.
 * Jika tidak, tampilkan akses ditolak.
 *
 * @param string|array $roles Role yang diizinkan, mis. 'admin' atau ['petugas','admin']
 */
function require_role($roles): void
{
    require_login();
    $allowed = is_array($roles) ? $roles : [$roles];
    if (!in_array($_SESSION['role'] ?? '', $allowed, true)) {
        http_response_code(403);
        echo "<h1>Akses Ditolak</h1><p>Anda tidak berhak mengakses halaman ini.</p>";
        exit;
    }
}