<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/app.php';

require_once __DIR__ . '/../config/Database.php'; // for project path consistency if needed

$uploadKey = 'file';
if (!isset($_FILES[$uploadKey]) || $_FILES[$uploadKey]['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'No file uploaded']);
    exit;
}

$file = $_FILES[$uploadKey];
$orig = basename($file['name']);
$ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','gif','webp'];
if (!in_array($ext, $allowed)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid file type']);
    exit;
}

$name = time() . '_' . preg_replace('/[^a-z0-9._-]/i','', $orig);
$targetDir = __DIR__ . '/../assets/images/';
if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
$target = $targetDir . $name;
if (!move_uploaded_file($file['tmp_name'], $target)) {
    http_response_code(500);
    echo json_encode(['error' => 'Unable to move uploaded file']);
    exit;
}

$urlPath = BASE_URL . '/assets/images/' . $name;
header('Content-Type: application/json');
echo json_encode(['location' => $urlPath]);
exit;
