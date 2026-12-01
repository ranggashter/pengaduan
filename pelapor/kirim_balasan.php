<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('pelapor');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/reply_helper.php';
require_once __DIR__ . '/../includes/notification_helper.php';
require_once __DIR__ . '/../includes/activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: riwayat.php'); exit;
}

$uid = (int)$_SESSION['user_id'];
$id  = (int)($_POST['id'] ?? 0);
$msg = trim($_POST['message'] ?? '');

if ($msg === '') {
    $_SESSION['flash_err'] = 'Pesan tidak boleh kosong.';
    header('Location: detail.php?id=' . $id); exit;
}
if (mb_strlen($msg) > 2000) {
    $_SESSION['flash_err'] = 'Pesan maksimal 2000 karakter.';
    header('Location: detail.php?id=' . $id); exit;
}

// Pastikan pengaduan milik pelapor ini
$stmt = $pdo->prepare("SELECT user_id, nomor_pengaduan, judul FROM complaints WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$c = $stmt->fetch();
if (!$c || (int)$c['user_id'] !== $uid) {
    http_response_code(403);
    echo "Akses ditolak.";
    exit;
}

save_reply($pdo, $id, $uid, $msg, false);

// Notifikasi ke semua petugas
notify_role(
    $pdo,
    'petugas',
    'Balasan baru dari pelapor',
    "Pelapor membalas pengaduan {$c['nomor_pengaduan']} ({$c['judul']}).",
    '/pengaduan-sekolah/petugas/detail.php?id=' . $id,
    $id
);

log_activity($pdo, $uid, 'reply.create', "Balasan pelapor di pengaduan #$id");

$_SESSION['flash_ok'] = 'Balasan terkirim.';
header('Location: detail.php?id=' . $id);
exit;