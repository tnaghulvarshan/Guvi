<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../config/mongo.php';

$auth = getUserIdFromToken();
if (!$auth['status']) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$userId = (int)$auth['user_id'];
$age = isset($_POST['age']) && $_POST['age'] !== '' ? (int)$_POST['age'] : null;
$dob = trim($_POST['dob'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$address = trim($_POST['address'] ?? '');

try {
    $bulk = new MongoDB\Driver\BulkWrite;
    
    $filter = ['user_id' => $userId];
    $update = [
        '$set' => [
            'age' => $age,
            'dob' => $dob,
            'contact' => $contact,
            'address' => $address,
            'updated_at' => new MongoDB\BSON\UTCDateTime(time() * 1000)
        ]
    ];
    // Upsert will insert if not exists, otherwise update
    $options = ['upsert' => true];
    
    $bulk->update($filter, $update, $options);
    $result = $mongoManager->executeBulkWrite('user_auth_portal.profiles', $bulk);
    
    echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error updating profile']);
}
?>
