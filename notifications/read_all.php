<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_login();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}

$uid = (int)$_SESSION['user_id'];
$stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = :uid AND is_read = 0");
$stmt->execute([':uid' => $uid]);

$_SESSION['flash_ok'] = 'Semua notifikasi ditandai sudah dibaca.';

$base = app_base();
$ref = $_SERVER['HTTP_REFERER'] ?? '';
if ($base !== '' && $ref !== '') {
    $refPath = parse_url($ref, PHP_URL_PATH) ?: '';
    if (strpos($refPath, $base . '/') === 0) {
        header('Location: ' . $ref);
        exit;
    }
}
header('Location: index.php');
exit;