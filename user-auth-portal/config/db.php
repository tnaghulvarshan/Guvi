<?php
// config/db.php - MySQL Connection Setup
$host = '127.0.0.1';
$db   = 'user_auth_portal';
$user = 'root';
$pass = ''; // Default XAMPP/WAMP password is empty
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false, // Important for secure prepared statements
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // In a real production app, we would log this instead of outputting directly
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}
?>
