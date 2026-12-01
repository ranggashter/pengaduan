<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../../config/database.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT a.file_name, a.mime_type
    FROM complaint_attachments a
    WHERE a.id = :id
    LIMIT 1
");
$stmt->execute([':id' => $id]);
$a = $stmt->fetch();

if (!$a) {
    http_response_code(404);
    exit('Not found');
}

$path = __DIR__ . '/../../uploads/complaints/' . $a['file_name'];
if (!is_file($path)) {
    http_response_code(404);
    exit('File missing');
}

header('Content-Type: ' . $a['mime_type']);
header('Content-Length: ' . filesize($path));
readfile($path);
exit;