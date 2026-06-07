<?php
// config/redis.php - Redis Connection Setup

try {
    // Using native Redis extension
    $redis = new Redis();
    $redis->connect('127.0.0.1', 6379);
} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(["status" => "error", "message" => "Redis connection failed"]);
    exit;
}
?>
