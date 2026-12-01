<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('pelapor');
require_once __DIR__ . '/../config/database.php';

$uid  = (int)$_SESSION['user_id'];
$id   = (int)($_GET['id'] ?? 0);

// Pastikan lampiran milik pengaduan pelapor ini
$stmt = $pdo->prepare("
    SELECT a.file_name, a.mime_type
    FROM complaint_attachments a
    JOIN complaints c ON c.id = a.complaint_id
    WHERE a.id = :id AND c.user_id = :uid
    LIMIT 1
");
$stmt->execute([':id' => $id, ':uid' => $uid]);
$a = $stmt->fetch();

if (!$a) { http_response_code(404); exit('Not found'); }

$path = __DIR__ . '/../uploads/complaints/' . $a['file_name'];
if (!is_file($path)) { http_response_code(404); exit('File missing'); }

header('Content-Type: ' . $a['mime_type']);
header('Content-Length: ' . filesize($path));
readfile($path);
exit;