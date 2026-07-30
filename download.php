<?php
require_once __DIR__ . '/includes/auth.php';

require_user_role('user');
require_post();
require_csrf_token();

$userId = $_SESSION['user']['id'];

log_event($conn, $userId, 'button-click', 'download');

$filePath = __DIR__ . '/downloads/sample.exe';
$downloadName = 'sample.exe';

if (!is_file($filePath)) {
    http_response_code(404);
    die('File not found.');
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Transfer-Encoding: binary');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: no-cache, must-revalidate');

readfile($filePath);
exit;
