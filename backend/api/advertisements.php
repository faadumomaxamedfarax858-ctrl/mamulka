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
    $stmt = $pdo->query('SELECT * FROM advertisements ORDER BY created_at DESC');
    responseJson(200, ['success' => true, 'data' => $stmt->fetchAll()]);
    break;
  case 'POST':
    $input = getJsonInput();
    $stmt = $pdo->prepare('INSERT INTO advertisements (advertiser_name, title, image, url, position, start_date, end_date, impressions, clicks, status) VALUES (?, ?, ?, ?, ?, ?, ?, 0, 0, "active")');
    $stmt->execute([$input['advertiser_name'] ?? '', $input['title'] ?? '', $input['image'] ?? '', $input['url'] ?? '', $input['position'] ?? '', $input['start_date'] ?? null, $input['end_date'] ?? null]);
    responseJson(201, ['success' => true, 'message' => 'Advertisement created']);
    break;
  default:
    responseJson(405, ['success' => false, 'message' => 'Method not allowed']);
}
