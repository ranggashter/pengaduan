<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('petugas');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/reply_helper.php';
require_once __DIR__ . '/../includes/notification_helper.php';
require_once __DIR__ . '/../includes/activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pengaduan.php'); exit;
}

$uid        = (int)$_SESSION['user_id'];
$id         = (int)($_POST['id'] ?? 0);
$msg        = trim($_POST['message'] ?? '');
$isInternal = isset($_POST['is_internal']) ? true : false;

if ($msg === '') {
    $_SESSION['flash_err'] = 'Pesan tidak boleh kosong.';
    header('Location: detail.php?id=' . $id); exit;
}
if (mb_strlen($msg) > 2000) {
    $_SESSION['flash_err'] = 'Pesan maksimal 2000 karakter.';
    header('Location: detail.php?id=' . $id); exit;
}

$stmt = $pdo->prepare("SELECT user_id, nomor_pengaduan, judul FROM complaints WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$c = $stmt->fetch();
if (!$c) {
    $_SESSION['flash_err'] = 'Pengaduan tidak ditemukan.';
    header('Location: pengaduan.php'); exit;
}

save_reply($pdo, $id, $uid, $msg, $isInternal);

// Notifikasi ke pelapor HANYA jika bukan internal
if (!$isInternal) {
    notify_user(
        $pdo,
        (int)$c['user_id'],
        'Balasan baru dari petugas',
        "Petugas membalas pengaduan {$c['nomor_pengaduan']} ({$c['judul']}).",
        '/pengaduan-sekolah/pelapor/detail.php?id=' . $id,
        $id
    );
}

log_activity($pdo, $uid, 'reply.create',
    "Balasan petugas di pengaduan #$id" . ($isInternal ? ' (internal)' : ''));

$_SESSION['flash_ok'] = $isInternal ? 'Catatan internal tersimpan.' : 'Balasan terkirim.';
header('Location: detail.php?id=' . $id);
exit;