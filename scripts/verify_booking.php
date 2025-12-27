<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Config\Database;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$db = new Database();
$pdo = $db->connect();

$stmt = $pdo->query("SELECT * FROM bookings ORDER BY id DESC LIMIT 1");
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if ($booking && $booking['attendee_email'] === 'test@example.com') {
    echo "Verification Passed: Booking found!\n";
    print_r($booking);
} else {
    echo "Verification Failed: No booking found.\n";
}
