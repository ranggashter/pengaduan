<?php
session_start();

require_once __DIR__ . '/../config/database.php';

// Hanya izinkan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi dasar
if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Username atau password salah.';
    header('Location: login.php');
    exit;
}

// Cari user berdasarkan username (prepared statement)
$stmt = $pdo->prepare("SELECT id, nama, username, password, role FROM users WHERE username = :u LIMIT 1");
$stmt->execute([':u' => $username]);
$user = $stmt->fetch();

// Verifikasi password dengan hash
if (!$user || !password_verify($password, $user['password'])) {
    // Pesan umum — jangan bocorkan mana yang salah
    $_SESSION['login_error'] = 'Username atau password salah.';
    header('Location: login.php');
    exit;
}

// Login berhasil → regenerasi session ID (cegah session fixation)
session_regenerate_id(true);

$_SESSION['user_id']  = $user['id'];
$_SESSION['nama']     = $user['nama'];
$_SESSION['username'] = $user['username'];
$_SESSION['role']     = $user['role'];
require_once __DIR__ . '/../includes/activity_logger.php';
log_activity($pdo, (int)$user['id'], 'auth.login', 'Login berhasil sebagai ' . $user['role']);
// Redirect sesuai role
switch ($user['role']) {
    case 'pelapor': header('Location: ../pelapor/dashboard.php'); break;
    case 'petugas': header('Location: ../petugas/dashboard.php'); break;
    case 'admin':   header('Location: ../admin/dashboard.php');   break;
    default:
        session_destroy();
        header('Location: login.php');
        exit;
}
exit;