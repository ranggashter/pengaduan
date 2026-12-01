<?php
/**
 * includes/notification_helper.php
 * Helper pembuat notifikasi ke tabel notifications.
 */

/**
 * Buat notifikasi untuk satu pengguna.
 */
function notify_user(
    PDO $pdo,
    int $userId,
    string $title,
    string $message,
    ?string $link = null,
    ?int $complaintId = null
): void {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO notifications (user_id, complaint_id, title, message, link)
            VALUES (:u, :c, :t, :m, :l)
        ");
        $stmt->execute([
            ':u' => $userId,
            ':c' => $complaintId,
            ':t' => $title,
            ':m' => $message,
            ':l' => $link,
        ]);
    } catch (Throwable $e) {
        error_log('notify_user gagal: ' . $e->getMessage());
    }
}

/**
 * Kirim notifikasi ke SEMUA user dengan role tertentu.
 */
function notify_role(PDO $pdo, string $role, string $title, string $message, ?string $link = null, ?int $complaintId = null): void
{
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE role = :r");
        $stmt->execute([':r' => $role]);
        foreach ($stmt->fetchAll() as $row) {
            notify_user($pdo, (int)$row['id'], $title, $message, $link, $complaintId);
        }
    } catch (Throwable $e) {
        error_log('notify_role gagal: ' . $e->getMessage());
    }
}

/**
 * Hitung jumlah notifikasi belum dibaca untuk user.
 */
function count_unread_notifications(PDO $pdo, int $userId): int
{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = :u AND is_read = 0");
    $stmt->execute([':u' => $userId]);
    return (int)$stmt->fetchColumn();
}
function detail_link_for(string $role, int $complaintId): string
{
    require_once __DIR__ . '/functions.php';
    $base = app_base();
    switch ($role) {
        case 'pelapor': return "$base/pelapor/detail.php?id=$complaintId";
        case 'petugas': return "$base/petugas/detail.php?id=$complaintId";
        case 'admin':   return "$base/admin/complaints/detail.php?id=$complaintId";
        default:        return "$base/notifications/index.php";
    }
}