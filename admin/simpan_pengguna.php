<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah_pengguna.php'); exit;
}

$nama     = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? '';

$errors = [];

if ($nama === '')          $errors[] = 'Nama wajib diisi.';
if (mb_strlen($nama) > 100) $errors[] = 'Nama maksimal 100 karakter.';
if ($username === '')      $errors[] = 'Username wajib diisi.';
if (mb_strlen($username) > 50) $errors[] = 'Username maksimal 50 karakter.';
if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
if (!in_array($role, ['pelapor','petugas','admin'], true)) $errors[] = 'Role tidak valid.';

// Cek duplikasi username
if (!$errors) {
    $stmt = $pdo->prepare("SELECT 1 FROM users WHERE username = :u LIMIT 1");
    $stmt->execute([':u' => $username]);
    if ($stmt->fetch()) $errors[] = 'Username sudah digunakan.';
}

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = ['nama'=>$nama,'username'=>$username,'role'=>$role];
    header('Location: tambah_pengguna.php'); exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (nama, username, password, role) VALUES (:n,:u,:p,:r)");
$stmt->execute([':n'=>$nama, ':u'=>$username, ':p'=>$hash, ':r'=>$role]);
log_activity($pdo, (int)$_SESSION['user_id'], 'user.create', "Tambah user: $username ($role)");
$_SESSION['flash_ok'] = "Pengguna '$username' berhasil ditambahkan.";
header('Location: pengguna.php');
exit;