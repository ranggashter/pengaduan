<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pengguna.php'); exit;
}

$id = (int)($_POST['id'] ?? 0);

// Proteksi: jangan hapus diri sendiri
if ($id === (int)$_SESSION['user_id']) {
    $_SESSION['flash_err'] = 'Anda tidak dapat menghapus akun sendiri.';
    header('Location: pengguna.php'); exit;
}

// Cek apakah user masih punya pengaduan (FK RESTRICT akan mencegah, tapi kita beri pesan jelas)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM complaints WHERE user_id = :id");
$stmt->execute([':id'=>$id]);
if ((int)$stmt->fetchColumn() > 0) {
    $_SESSION['flash_err'] = 'Tidak dapat menghapus: pengguna masih memiliki riwayat pengaduan.';
    header('Location: pengguna.php'); exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute([':id'=>$id]);
    $_SESSION['flash_ok'] = 'Pengguna berhasil dihapus.';
} catch (PDOException $e) {
    $_SESSION['flash_err'] = 'Gagal menghapus pengguna.';
}
log_activity($pdo, (int)$_SESSION['user_id'], 'user.delete', "Hapus user #$id");
header('Location: pengguna.php');
exit;