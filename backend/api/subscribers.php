<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');
$pdo = getDatabaseConnection();
if (!$pdo) {
  responseJson(500, ['success' => false, 'message' => 'Database connection failed']);
  exit;
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
  case 'GET':
    $stmt = $pdo->query('SELECT * FROM subscribers ORDER BY created_at DESC');
    responseJson(200, ['success' => true, 'data' => $stmt->fetchAll()]);
    break;
  case 'POST':
    $input = getJsonInput();
    $stmt = $pdo->prepare('INSERT INTO subscribers (email, name, status) VALUES (?, ?, "active")');
    $stmt->execute([$input['email'] ?? '', $input['name'] ?? '']);
    responseJson(201, ['success' => true, 'message' => 'Subscribed successfully']);
    break;
  default:
    responseJson(405, ['success' => false, 'message' => 'Method not allowed']);
}
