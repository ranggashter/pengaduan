<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/activity_logger.php';

$uid = (int)($_SESSION['user_id'] ?? 0);
if ($uid > 0) {
    log_activity($pdo, $uid, 'auth.logout', 'Logout');
}

// Bersihkan semua data session
$_SESSION = [];

// Hapus cookie session jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Hancurkan session
session_destroy();

// Kembali ke halaman login
header('Location: ' . app_base() . '/auth/login.php');
exit;