<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_login();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';  

$uid = (int)$_SESSION['user_id'];
$id  = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

// Debug sementara — hapus setelah beres
// error_log("read.php uid=$uid role={$_SESSION['role']} id=$id");

if ($id <= 0) {
    header('Location: index.php'); exit;
}

// Ambil notifikasi milik user ini
$stmt = $pdo->prepare("SELECT link FROM notifications WHERE id = :id AND user_id = :uid LIMIT 1");
$stmt->execute([':id' => $id, ':uid' => $uid]);
$row = $stmt->fetch();

if (!$row) {
    http_response_code(404);
    echo "<div class='container my-5'><h4>Notifikasi tidak ditemukan.</h4>
          <a href='index.php' class='btn btn-secondary'>Kembali</a></div>";
    exit;
}

// Tandai dibaca
$stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :uid");
$stmt->execute([':id' => $id, ':uid' => $uid]);

// Redirect aman: hanya ke link dengan base URL aplikasi & role cocok
$target = $row['link'];
$base   = app_base();
if ($target && $base !== '' && strpos($target, $base . '/') === 0) {
    if (preg_match('#^' . preg_quote($base, '#') . '/(pelapor|petugas|admin)/#', $target, $m)) {
        if ($m[1] === ($_SESSION['role'] ?? '')) {
            header('Location: ' . $target);
            exit;
        }
    }
}
header('Location: index.php');
exit;