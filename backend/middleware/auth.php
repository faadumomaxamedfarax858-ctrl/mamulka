<?php
require_once __DIR__ . '/../config/database.php';

function requireRole(array $allowedRoles): void {
    $user = currentUser();
    if (!$user) {
        responseJson(401, ['success' => false, 'message' => 'Authentication required']);
        exit;
    }

    $roleName = strtolower($user['role_name'] ?? 'subscriber');
    foreach ($allowedRoles as $role) {
        if ($roleName === strtolower($role)) {
            return;
        }
    }

    responseJson(403, ['success' => false, 'message' => 'Permission denied']);
    exit;
}
