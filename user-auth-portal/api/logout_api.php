<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/session_check.php';

$auth = getUserIdFromToken();

if ($auth['status']) {
    try {
        // Remove token from Redis to invalidate session
        $redis->del("auth_token:" . $auth['token']);
        echo json_encode(['status' => 'success', 'message' => 'Logged out successfully']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error logging out']);
    }
} else {
    echo json_encode(['status' => 'success', 'message' => 'Already logged out or invalid token']);
}
?>
