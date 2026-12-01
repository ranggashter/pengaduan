<?php
/**
 * includes/reply_helper.php
 * Helper untuk balasan/diskusi pengaduan.
 */

/**
 * Simpan balasan baru.
 * Return ID balasan yang dibuat.
 */
function save_reply(
    PDO $pdo,
    int $complaintId,
    int $userId,
    string $message,
    bool $isInternal = false
): int {
    if (trim($message) === '') {
        throw new InvalidArgumentException('Pesan tidak boleh kosong.');
    }
    $stmt = $pdo->prepare("
        INSERT INTO complaint_replies (complaint_id, user_id, message, is_internal)
        VALUES (:cid, :uid, :msg, :internal)
    ");
    $stmt->execute([
        ':cid'      => $complaintId,
        ':uid'      => $userId,
        ':msg'      => $message,
        ':internal' => $isInternal ? 1 : 0,
    ]);
    return (int)$pdo->lastInsertId();
}

/**
 * Ambil daftar balasan untuk sebuah pengaduan.
 * Jika $includeInternal = false, sembunyikan pesan internal (untuk pelapor).
 */
function get_replies(PDO $pdo, int $complaintId, bool $includeInternal = true): array
{
    $sql = "
        SELECT r.id, r.message, r.is_internal, r.created_at,
               u.nama AS pengirim_nama, u.role AS pengirim_role
        FROM complaint_replies r
        JOIN users u ON u.id = r.user_id
        WHERE r.complaint_id = :cid
    ";
    if (!$includeInternal) {
        $sql .= " AND r.is_internal = 0";
    }
    $sql .= " ORDER BY r.created_at ASC, r.id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $complaintId]);
    return $stmt->fetchAll();
}