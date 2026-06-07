<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/mongo.php';

$userId = 1;

try {
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    echo "User fetched from MySQL.\n";

    $filter = ['user_id' => (int)$userId];
    $query = new MongoDB\Driver\Query($filter);
    $cursor = $mongoManager->executeQuery("user_auth_portal.profiles", $query);
    $profile = current($cursor->toArray());

    echo "Profile fetched from Mongo.\n";

} catch (Exception $e) {
    echo "Exception: " . $e->getMessage();
}
