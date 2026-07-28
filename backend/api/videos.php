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
    $stmt = $pdo->query('SELECT * FROM videos ORDER BY published_at DESC');
    responseJson(200, ['success' => true, 'data' => $stmt->fetchAll()]);
    break;
  case 'POST':
    $input = getJsonInput();
    $stmt = $pdo->prepare('INSERT INTO videos (title, description, thumbnail, url, category, author, status, views) VALUES (?, ?, ?, ?, ?, ?, ?, 0)');
    $stmt->execute([$input['title'] ?? '', $input['description'] ?? '', $input['thumbnail'] ?? '', $input['url'] ?? '', $input['category'] ?? '', $input['author'] ?? '', $input['status'] ?? 'Published']);
    responseJson(201, ['success' => true, 'message' => 'Video added']);
    break;
  default:
    responseJson(405, ['success' => false, 'message' => 'Method not allowed']);
}
