<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Models\Event;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$event = new Event();
$stmt = $event->getAll();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($events as $e) {
    echo "Event ID: " . $e['id'] . " - " . $e['title'] . "\n";
    $fullEvent = $event->getById($e['id']);
    if (!empty($fullEvent['booth_fees'])) {
        foreach ($fullEvent['booth_fees'] as $fee) {
            echo "  - Booth Fee ID: " . $fee['id'] . " (" . $fee['title'] . " - $" . $fee['price'] . ")\n";
        }
    } else {
        echo "  - No booth fees.\n";
    }
    echo "\n";
}
