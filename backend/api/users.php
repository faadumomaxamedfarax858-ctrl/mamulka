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
    $stmt = $pdo->query('SELECT u.*, r.name AS role_name FROM users u LEFT JOIN roles r ON r.id = u.role_id ORDER BY u.id ASC');
    responseJson(200, ['success' => true, 'data' => $stmt->fetchAll()]);
    break;
  default:
    responseJson(405, ['success' => false, 'message' => 'Method not allowed']);
}
