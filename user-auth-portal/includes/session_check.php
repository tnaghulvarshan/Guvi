<?php
require_once __DIR__ . '/../config/redis.php';

function getUserIdFromToken() {
    global $redis;
    
    $authHeader = '';
    if (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
    } elseif (function_exists('getallheaders')) {
        $headers = getallheaders();
        $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
    }
    
    if (empty($authHeader) && isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
    }

    if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        $token = $matches[1];
        
        try {
            $userId = $redis->get("auth_token:$token");
            if ($userId) {
                // Update expiration time (sliding session)
                $redis->expire("auth_token:$token", 3600); // 1 hour
                return [
                    'status' => true,
                    'user_id' => $userId,
                    'token' => $token
                ];
            }
        } catch (Exception $e) {
            return ['status' => false];
        }
    }
    
    return ['status' => false];
}
?>
