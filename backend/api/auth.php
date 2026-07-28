<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$pdo = getDatabaseConnection();

if (!$pdo) {
    responseJson(500, ['success' => false, 'message' => 'Database connection failed']);
    exit;
}

switch ($method) {
    case 'POST':
        $input = getJsonInput();
        if (($input['action'] ?? '') === 'register') {
            $name = trim((string)($input['name'] ?? ''));
            $email = trim((string)($input['email'] ?? ''));
            $password = (string)($input['password'] ?? '');
            if (!$name || !$email || !$password) {
                responseJson(422, ['success' => false, 'message' => 'Name, email and password are required']);
                exit;
            }
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                responseJson(409, ['success' => false, 'message' => 'Email already exists']);
                exit;
            }
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role_id, status) VALUES (?, ?, ?, 7, "active")');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            responseJson(201, ['success' => true, 'message' => 'Registration successful']);
            exit;
        }

        $email = trim((string)($input['email'] ?? ''));
        $password = (string)($input['password'] ?? '');
        if (!$email || !$password) {
            responseJson(422, ['success' => false, 'message' => 'Email and password are required']);
            exit;
        }

        $stmt = $pdo->prepare('SELECT u.*, r.name AS role_name FROM users u LEFT JOIN roles r ON r.id = u.role_id WHERE u.email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role_id' => $user['role_id'],
                'role_name' => $user['role_name'],
                'status' => $user['status'],
            ];
            responseJson(200, ['success' => true, 'message' => 'Login successful', 'user' => $_SESSION['user']]);
        } else {
            responseJson(401, ['success' => false, 'message' => 'Invalid credentials']);
        }
        break;

    case 'GET':
        if (isset($_GET['logout'])) {
            session_destroy();
            responseJson(200, ['success' => true, 'message' => 'Logged out']);
            exit;
        }
        $user = currentUser();
        responseJson(200, ['success' => true, 'user' => $user]);
        break;

    default:
        responseJson(405, ['success' => false, 'message' => 'Method not allowed']);
}
