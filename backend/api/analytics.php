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
    $stats = [
      'articles' => (int)$pdo->query('SELECT COUNT(*) FROM articles')->fetchColumn(),
      'published' => (int)$pdo->query("SELECT COUNT(*) FROM articles WHERE status = 'Published'")->fetchColumn(),
      'comments' => (int)$pdo->query('SELECT COUNT(*) FROM comments')->fetchColumn(),
      'subscribers' => (int)$pdo->query('SELECT COUNT(*) FROM subscribers')->fetchColumn(),
      'videos' => (int)$pdo->query('SELECT COUNT(*) FROM videos')->fetchColumn(),
      'ads' => (int)$pdo->query('SELECT COUNT(*) FROM advertisements')->fetchColumn(),
    ];
    responseJson(200, ['success' => true, 'data' => $stats]);
    break;
  default:
    responseJson(405, ['success' => false, 'message' => 'Method not allowed']);
}
