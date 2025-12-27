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
    echo "ID: " . $e['id'] . " | Thumbnail: '" . $e['thumbnail'] . "'\n";
}
