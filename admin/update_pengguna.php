<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pengguna.php'); exit;
}

$id       = (int)($_POST['id'] ?? 0);
$nama     = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? '';

$errors = [];
if ($id <= 0)               $errors[] = 'ID tidak valid.';
if ($nama === '')           $errors[] = 'Nama wajib diisi.';
if ($username === '')       $errors[] = 'Username wajib diisi.';
if (!in_array($role, ['pelapor','petugas','admin'], true)) $errors[] = 'Role tidak valid.';
if ($password !== '' && strlen($password) < 6) $errors[] = 'Password baru minimal 6 karakter.';

// Cek user ada
$stmt = $pdo->prepare("SELECT id FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id'=>$id]);
if (!$stmt->fetch()) $errors[] = 'Pengguna tidak ditemukan.';

// Cek duplikasi username (selain dirinya sendiri)
if (!$errors) {
    $stmt = $pdo->prepare("SELECT 1 FROM users WHERE username = :u AND id <> :id LIMIT 1");
    $stmt->execute([':u'=>$username, ':id'=>$id]);
    if ($stmt->fetch()) $errors[] = 'Username sudah digunakan pengguna lain.';
}

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = ['nama'=>$nama,'username'=>$username,'role'=>$role];
    header('Location: edit_pengguna.php?id=' . $id); exit;
}

// Bangun query update. Password hanya diubah jika diisi
if ($password !== '') {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET nama=:n, username=:u, password=:p, role=:r WHERE id=:id");
    $stmt->execute([':n'=>$nama, ':u'=>$username, ':p'=>$hash, ':r'=>$role, ':id'=>$id]);
} else {
    $stmt = $pdo->prepare("UPDATE users SET nama=:n, username=:u, role=:r WHERE id=:id");
    $stmt->execute([':n'=>$nama, ':u'=>$username, ':r'=>$role, ':id'=>$id]);
}
log_activity($pdo, (int)$_SESSION['user_id'], 'user.update', "Edit user #$id ($username)");
$_SESSION['flash_ok'] = 'Data pengguna berhasil diperbarui.';
header('Location: pengguna.php');
exit;