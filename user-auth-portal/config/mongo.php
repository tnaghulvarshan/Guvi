<?php
// config/mongo.php - MongoDB Connection Setup

try {
    // Using PHP native MongoDB driver
    $mongoManager = new MongoDB\Driver\Manager("mongodb://127.0.0.1:27017");
} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(["status" => "error", "message" => "MongoDB connection failed"]);
    exit;
}
?>
