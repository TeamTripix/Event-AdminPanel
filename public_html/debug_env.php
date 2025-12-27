<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

echo "Current Directory: " . __DIR__ . "<br>";
echo "Parent Directory: " . dirname(__DIR__) . "<br>";

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

echo "<h3>Environment Variables Check:</h3>";
echo "DB_USER from \$_ENV: " . ($_ENV['DB_USER'] ?? 'NOT SET') . "<br>";
echo "DB_USER from \$_SERVER: " . ($_SERVER['DB_USER'] ?? 'NOT SET') . "<br>";
echo "DB_USER from getenv: " . (getenv('DB_USER') ?: 'NOT SET') . "<br>";

echo "<h3>Database Connection Attempt:</h3>";
try {
    $host = $_ENV['DB_HOST'] ?? 'localhost';
    $db_name = $_ENV['DB_NAME'] ?? 'admin_panel';
    $username = $_ENV['DB_USER'] ?? 'root';
    $password = $_ENV['DB_PASS'] ?? '';
    
    echo "Connecting with User: " . $username . "<br>";
    
    $dsn = "mysql:host=" . $host . ";dbname=" . $db_name . ";charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<strong style='color:green'>SUCCESS: Connected to Database!</strong>";
} catch(PDOException $e) {
    echo "<strong style='color:red'>FAILURE: " . $e->getMessage() . "</strong>";
}
