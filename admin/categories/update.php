<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}

$id       = (int)($_POST['id'] ?? 0);
$nama     = trim($_POST['nama_kategori'] ?? '');
$isActive = isset($_POST['is_active']) ? 1 : 0;

$errors = [];
if ($id <= 0)               $errors[] = 'ID tidak valid.';
if ($nama === '')           $errors[] = 'Nama kategori wajib diisi.';
if (mb_strlen($nama) > 100) $errors[] = 'Nama kategori maksimal 100 karakter.';

if (!$errors) {
    $stmt = $pdo->prepare("SELECT 1 FROM categories WHERE id = :id LIMIT 1");
    $stmt->execute([':id'=>$id]);
    if (!$stmt->fetch()) $errors[] = 'Kategori tidak ditemukan.';
}
if (!$errors) {
    $stmt = $pdo->prepare("SELECT 1 FROM categories WHERE LOWER(nama_kategori)=LOWER(:n) AND id<>:id LIMIT 1");
    $stmt->execute([':n'=>$nama, ':id'=>$id]);
    if ($stmt->fetch()) $errors[] = 'Nama kategori sudah digunakan kategori lain.';
}

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = ['nama_kategori'=>$nama, 'is_active'=>$isActive];
    header('Location: edit.php?id=' . $id); exit;
}

$stmt = $pdo->prepare("UPDATE categories SET nama_kategori=:n, is_active=:a WHERE id=:id");
$stmt->execute([':n'=>$nama, ':a'=>$isActive, ':id'=>$id]);

log_activity($pdo, (int)$_SESSION['user_id'], 'category.update', "Edit kategori #$id → $nama (aktif=$isActive)");

$_SESSION['flash_ok'] = 'Kategori berhasil diperbarui.';
header('Location: index.php');
exit;