<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Config\Database;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$db = new Database();
$conn = $db->connect();

try {
    $result = $conn->query("SHOW TABLES LIKE 'event_liabilities'");
    if ($result->rowCount() > 0) {
        echo "Table 'event_liabilities' exists.\n";
    } else {
        echo "Table 'event_liabilities' DOES NOT exist.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
