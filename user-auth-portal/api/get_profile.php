<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/mongo.php';

$auth = getUserIdFromToken();
if (!$auth['status']) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$userId = $auth['user_id'];

try {
    // 1. Fetch primary details from MySQL
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(['status' => 'error', 'message' => 'User not found']);
        exit;
    }

    // 2. Fetch extended profile from MongoDB
    $filter = ['user_id' => (int)$userId];
    $query = new MongoDB\Driver\Query($filter);
    $cursor = $mongoManager->executeQuery("user_auth_portal.profiles", $query);
    $profile = current($cursor->toArray());

    $profileData = $profile ? [
        'age' => $profile->age ?? '',
        'dob' => $profile->dob ?? '',
        'contact' => $profile->contact ?? '',
        'address' => $profile->address ?? ''
    ] : null;

    echo json_encode([
        'status' => 'success',
        'data' => [
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'profile' => $profileData
        ]
    ]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error fetching profile data']);
}
?>
