<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}

$id = (int)($_POST['id'] ?? 0);

$stmt = $pdo->prepare("SELECT nama_kategori, is_active FROM categories WHERE id = :id LIMIT 1");
$stmt->execute([':id'=>$id]);
$c = $stmt->fetch();
if (!$c) {
    $_SESSION['flash_err'] = 'Kategori tidak ditemukan.';
    header('Location: index.php'); exit;
}

$new = (int)$c['is_active'] === 1 ? 0 : 1;
$stmt = $pdo->prepare("UPDATE categories SET is_active = :a WHERE id = :id");
$stmt->execute([':a'=>$new, ':id'=>$id]);

log_activity($pdo, (int)$_SESSION['user_id'], 'category.toggle',
    "Kategori #$id ({$c['nama_kategori']}) → " . ($new ? 'aktif' : 'nonaktif'));

$_SESSION['flash_ok'] = 'Status kategori diperbarui.';
header('Location: index.php');
exit;