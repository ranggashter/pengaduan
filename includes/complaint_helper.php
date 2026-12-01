<?php
/**
 * includes/complaint_helper.php
 * Helper untuk perubahan status dan riwayat pengaduan.
 */

/**
 * Catat perubahan status dalam transaksi.
 * Jika $oldStatus == $newStatus, tidak melakukan apa pun.
 * Return true jika ada perubahan, false jika tidak.
 */
function change_complaint_status(
    PDO $pdo,
    int $complaintId,
    string $newStatus,
    int $changedBy,
    ?string $note = null
): bool {
    $allowed = ['Baru', 'Diproses', 'Selesai'];
    if (!in_array($newStatus, $allowed, true)) {
        throw new InvalidArgumentException('Status tidak valid.');
    }

    $pdo->beginTransaction();
    try {
        // Ambil status lama dengan lock
        $stmt = $pdo->prepare("SELECT status FROM complaints WHERE id = :id FOR UPDATE");
        $stmt->execute([':id' => $complaintId]);
        $row = $stmt->fetch();
        if (!$row) {
            $pdo->rollBack();
            throw new RuntimeException('Pengaduan tidak ditemukan.');
        }
        $oldStatus = $row['status'];

        if ($oldStatus === $newStatus) {
            $pdo->rollBack();
            return false; // tidak ada perubahan
        }

        // Update status
        $stmt = $pdo->prepare("UPDATE complaints SET status = :s WHERE id = :id");
        $stmt->execute([':s' => $newStatus, ':id' => $complaintId]);

        // Catat riwayat
        $stmt = $pdo->prepare("
            INSERT INTO complaint_history
                (complaint_id, old_status, new_status, changed_by, note)
            VALUES (:cid, :old, :new, :uid, :note)
        ");
        $stmt->execute([
            ':cid'  => $complaintId,
            ':old'  => $oldStatus,
            ':new'  => $newStatus,
            ':uid'  => $changedBy,
            ':note' => $note,
        ]);

        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

/**
 * Ambil timeline sebuah pengaduan (riwayat perubahan status).
 * Termasuk status awal saat pengaduan dibuat (jika ada history dengan old_status NULL).
 * Return array berurutan dari terlama ke terbaru.
 */
function get_complaint_timeline(PDO $pdo, int $complaintId): array
{
    $stmt = $pdo->prepare("
        SELECT h.id, h.old_status, h.new_status, h.note, h.created_at,
               u.nama AS changed_by_nama, u.role AS changed_by_role
        FROM complaint_history h
        LEFT JOIN users u ON u.id = h.changed_by
        WHERE h.complaint_id = :cid
        ORDER BY h.created_at ASC, h.id ASC
    ");
    $stmt->execute([':cid' => $complaintId]);
    return $stmt->fetchAll();
}