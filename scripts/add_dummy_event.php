<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Models\Event;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$event = new Event();
$event->title = "Tech Innovation Summit 2026";
$event->description = "A global summit bringing together tech leaders, innovators, and enthusiasts to discuss the future of technology.";
$event->price = 199.99;
$event->date = "2026-05-15";
$event->time = "09:00:00";
$event->location = "Convention Center, Silicon Valley";
$event->event_type = "Conference";
$event->thumbnail = "event_image.jpg"; // Placeholder
$event->address = "123 Tech Way, San Jose, CA";
$event->is_active = true;
$event->created_by = 1;

// Timing Fields
$event->start_date = "2026-05-15";
$event->end_date = "2026-05-17";
$event->start_time = "09:00:00";
$event->end_time = "18:00:00";
$event->event_days = [
    ['date' => '2026-05-15', 'start_time' => '09:00:00', 'end_time' => '18:00:00'],
    ['date' => '2026-05-16', 'start_time' => '09:00:00', 'end_time' => '18:00:00'],
    ['date' => '2026-05-17', 'start_time' => '09:00:00', 'end_time' => '18:00:00']
];

// Related Data
$event->booth_fees = [
    [
        'title' => 'Standard Booth',
        'description' => '10x10 booth space',
        'price' => 500.00,
        'includedFeatures' => ['WiFi', 'Power', '1 Table', '2 Chairs'],
        'isActive' => true
    ],
    [
        'title' => 'Premium Booth',
        'description' => '20x20 booth space in prime location',
        'price' => 1200.00,
        'includedFeatures' => ['High Speed WiFi', 'Dedicated Power', '2 Tables', '4 Chairs', 'Logo on Banner'],
        'isActive' => true
    ]
];

$event->terms = [
    "Cancellation must be made 30 days prior for full refund.",
    "Organizers are not responsible for lost items."
];

$event->liabilities = [
    "Exhibitors must provide their own insurance.",
    "No hazardous materials allowed."
];

if ($event->create()) {
    echo "SUCCESS: Dummy event added (ID: " . $event->id . ")\n";
} else {
    echo "FAILURE: Could not add dummy event.\n";
}
