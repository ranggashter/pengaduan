<?php
/**
 * includes/activity_logger.php
 * Helper pencatat aktivitas pengguna ke tabel activity_logs.
 */

/**
 * Catat aktivitas ke database.
 *
 * @param PDO         $pdo
 * @param int|null    $userId     ID user pelaku (null untuk sistem)
 * @param string      $action     Jenis aksi singkat, mis. 'login', 'complaint.create'
 * @param string|null $description Keterangan bebas
 */
function log_activity(PDO $pdo, ?int $userId, string $action, ?string $description = null): void
{
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmt = $pdo->prepare("
            INSERT INTO activity_logs (user_id, action, description, ip_address)
            VALUES (:u, :a, :d, :ip)
        ");
        $stmt->execute([
            ':u'  => $userId,
            ':a'  => $action,
            ':d'  => $description,
            ':ip' => $ip,
        ]);
    } catch (Throwable $e) {
        // Jangan sampai logging mengganggu alur utama
        error_log('log_activity gagal: ' . $e->getMessage());
    }
}