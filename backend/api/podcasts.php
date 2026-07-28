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
    $stmt = $pdo->query('SELECT * FROM podcasts ORDER BY published_at DESC');
    responseJson(200, ['success' => true, 'data' => $stmt->fetchAll()]);
    break;
  case 'POST':
    $input = getJsonInput();
    $stmt = $pdo->prepare('INSERT INTO podcasts (title, description, thumbnail, audio_url, host, duration) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$input['title'] ?? '', $input['description'] ?? '', $input['thumbnail'] ?? '', $input['audio_url'] ?? '', $input['host'] ?? '', $input['duration'] ?? '']);
    responseJson(201, ['success' => true, 'message' => 'Podcast added']);
    break;
  default:
    responseJson(405, ['success' => false, 'message' => 'Method not allowed']);
}
