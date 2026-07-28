<?php
session_start();

function getDatabaseConnection(): ?PDO {
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $db   = getenv('DB_NAME') ?: 'nawaal_digital_media';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        return null;
    }
}

function getDataFilePath(): string {
    return __DIR__ . '/../data/fallback.json';
}

function ensureFallbackData(): array {
    $path = getDataFilePath();
    if (!file_exists($path)) {
        $data = [
            'users' => [
                ['id' => 1, 'name' => 'Abdullahi Farah', 'email' => 'admin@nawaalmedia.so', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'role_id' => 1, 'status' => 'active']
            ],
            'roles' => [['id' => 1, 'name' => 'Super Admin']],
            'categories' => [["id" => 1, "name" => "Wararka Garowe", "slug" => "wararka-garowe", "is_active" => 1]],
            'articles' => [],
            'comments' => [],
            'videos' => [],
            'podcasts' => [],
            'gallery_albums' => [],
            'gallery_images' => [],
            'advertisements' => [],
            'subscribers' => [],
            'notifications' => [],
            'analytics' => []
        ];
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
        return $data;
    }

    $content = file_get_contents($path);
    return $content ? json_decode($content, true) : [];
}

function readFallbackData(): array {
    $data = ensureFallbackData();
    return is_array($data) ? $data : [];
}

function saveFallbackData(array $data): void {
    $dir = dirname(getDataFilePath());
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    file_put_contents(getDataFilePath(), json_encode($data, JSON_PRETTY_PRINT));
}

function responseJson(int $status, array $payload): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($payload);
}

function getJsonInput(): array {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function requireJsonBody(array $requiredFields): array {
    $input = getJsonInput();
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || trim((string)$input[$field]) === '') {
            responseJson(422, ['success' => false, 'message' => "Missing field: $field"]);
            exit;
        }
    }
    return $input;
}

function generateSlug(string $title): string {
    return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $title), '-'));
}

function currentUser(): ?array {
    if (!isset($_SESSION['user'])) return null;
    return $_SESSION['user'];
}

function isLoggedIn(): bool {
    return isset($_SESSION['user']) && !empty($_SESSION['user']);
}

function requireAuth(): array {
    if (!isLoggedIn()) {
        responseJson(401, ['success' => false, 'message' => 'Authentication required']);
        exit;
    }
    return $_SESSION['user'];
}
