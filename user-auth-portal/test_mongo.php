<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/config/mongo.php';
try {
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->insert(['test' => 1]);
    $result = $mongoManager->executeBulkWrite('test.test', $bulk);
    echo "Success!";
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n" . $e->getTraceAsString();
}
