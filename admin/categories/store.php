<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: create.php'); exit;
}

$nama     = trim($_POST['nama_kategori'] ?? '');
$isActive = isset($_POST['is_active']) ? 1 : 0;

$errors = [];
if ($nama === '')             $errors[] = 'Nama kategori wajib diisi.';
if (mb_strlen($nama) > 100)   $errors[] = 'Nama kategori maksimal 100 karakter.';

// Cek duplikasi nama (case-insensitive)
if (!$errors) {
    $stmt = $pdo->prepare("SELECT 1 FROM categories WHERE LOWER(nama_kategori) = LOWER(:n) LIMIT 1");
    $stmt->execute([':n' => $nama]);
    if ($stmt->fetch()) $errors[] = 'Nama kategori sudah digunakan.';
}

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = ['nama_kategori'=>$nama, 'is_active'=>$isActive];
    header('Location: create.php'); exit;
}

$stmt = $pdo->prepare("INSERT INTO categories (nama_kategori, is_active) VALUES (:n, :a)");
$stmt->execute([':n'=>$nama, ':a'=>$isActive]);

log_activity($pdo, (int)$_SESSION['user_id'], 'category.create', "Tambah kategori: $nama");

$_SESSION['flash_ok'] = 'Kategori berhasil ditambahkan.';
header('Location: index.php');
exit;