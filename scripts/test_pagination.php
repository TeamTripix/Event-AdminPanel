<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Models\Event;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

// Simulate Controller Logic
$limit = 2; // Small limit for testing
$page = 1;
$offset = ($page - 1) * $limit;

$eventModel = new Event();
$totalEvents = $eventModel->count();
$totalPages = ceil($totalEvents / $limit);
$stmt = $eventModel->getPaginated($limit, $offset);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Total Events: $totalEvents\n";
echo "Total Pages (Limit $limit): $totalPages\n";
echo "Page $page Events Count: " . count($events) . "\n";

foreach ($events as $e) {
    echo "- " . $e['title'] . "\n";
}

// Check Page 2
if ($totalPages > 1) {
    echo "\n--- Page 2 ---\n";
    $page = 2;
    $offset = ($page - 1) * $limit;
    $stmt = $eventModel->getPaginated($limit, $offset);
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($events as $e) {
        echo "- " . $e['title'] . "\n";
    }
}
