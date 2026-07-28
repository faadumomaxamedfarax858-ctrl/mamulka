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
    $reports = [
      'news' => (int)$pdo->query('SELECT COUNT(*) FROM articles')->fetchColumn(),
      'comments' => (int)$pdo->query('SELECT COUNT(*) FROM comments')->fetchColumn(),
      'subscribers' => (int)$pdo->query('SELECT COUNT(*) FROM subscribers')->fetchColumn(),
      'videos' => (int)$pdo->query('SELECT COUNT(*) FROM videos')->fetchColumn(),
      'podcasts' => (int)$pdo->query('SELECT COUNT(*) FROM podcasts')->fetchColumn(),
    ];
    responseJson(200, ['success' => true, 'data' => $reports]);
    break;
  default:
    responseJson(405, ['success' => false, 'message' => 'Method not allowed']);
}
