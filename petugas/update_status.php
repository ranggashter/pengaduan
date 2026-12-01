<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('petugas');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/complaint_helper.php';
require_once __DIR__ . '/../includes/activity_logger.php';
require_once __DIR__ . '/../includes/notification_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pengaduan.php'); exit;
}

$id     = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$note   = trim($_POST['note'] ?? '');

// Validasi status di server
$allowed = ['Baru','Diproses','Selesai'];
if (!in_array($status, $allowed, true)) {
    $_SESSION['flash_err'] = 'Status tidak valid.';
    header('Location: detail.php?id=' . $id); exit;
}

try {
    $changed = change_complaint_status(
        $pdo,
        $id,
        $status,
        (int)$_SESSION['user_id'],
        $note !== '' ? $note : null
    );

    if (!$changed) {
        $_SESSION['flash_err'] = 'Status tidak berubah.';
        header('Location: detail.php?id=' . $id); exit;
    }

    // Ambil data pengaduan untuk notifikasi pelapor
    $stmt = $pdo->prepare("SELECT user_id, nomor_pengaduan, judul FROM complaints WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $c = $stmt->fetch();

    if ($c) {
        notify_user(
            $pdo,
            (int)$c['user_id'],
            'Status pengaduan diperbarui',
            "Pengaduan {$c['nomor_pengaduan']} ({$c['judul']}) berubah menjadi {$status}.",
            '/pengaduan-sekolah/pelapor/detail.php?id=' . $id,
            $id
        );
    }

    log_activity($pdo, (int)$_SESSION['user_id'], 'complaint.status',
        "Pengaduan #$id → status $status");

    $_SESSION['flash_ok'] = 'Status berhasil diperbarui menjadi ' . $status . '.';
} catch (Throwable $e) {
    $_SESSION['flash_err'] = 'Gagal memperbarui status.';
}

header('Location: detail.php?id=' . $id);
exit;