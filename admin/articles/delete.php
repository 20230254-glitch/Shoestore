<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../includes/helper.php';

session_start();
requireAdmin();

$id = intval($_GET['id'] ?? 0);

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("DELETE FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header('Location: index.php');
exit;
