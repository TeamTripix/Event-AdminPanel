<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Config\Database;
use App\Models\Event;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

// Get first user
$db = (new Database())->connect();
$stmt = $db->query("SELECT id FROM users LIMIT 1");
$user = $stmt->fetch();
if (!$user) {
    die("Error: No users found in database. Create a user first.\n");
}
$userId = $user['id'];

$events = [
    [
        'title' => 'Rose Rose Gold Gala',
        'description' => 'An evening of elegant networking and celebration.',
        'price' => 150.00,
        'location' => 'Grand Ballroom',
        'event_type' => 'Gala',
        'address' => '123 Luxury Lane, Las Vegas',
        'start_date' => '2025-12-24',
        'end_date' => '2025-12-24',
        'start_time' => '18:00',
        'end_time' => '22:00',
        'thumbnail' => 'assets/venue-ballroom.jpg'
    ],
    [
        'title' => 'Tech Synergy 2025',
        'description' => 'Explore the latest in agentic coding and AI.',
        'price' => 500.00,
        'location' => 'Convention Center',
        'event_type' => 'Conference',
        'address' => '456 Innovation Way, San Jose',
        'start_date' => '2025-12-26',
        'end_date' => '2025-12-28',
        'start_time' => '09:00',
        'end_time' => '17:00',
        'thumbnail' => 'assets/hero-conference.jpg'
    ],
    [
        'title' => 'Winter Wonderland Craft Fair',
        'description' => 'Local artisans showcase their holiday creations.',
        'price' => 0.00,
        'location' => 'Central Plaza',
        'event_type' => 'Fair',
        'address' => '789 Festival St, Denver',
        'start_date' => '2025-12-21',
        'end_date' => '2025-12-23',
        'start_time' => '10:00',
        'end_time' => '18:00',
        'thumbnail' => 'assets/hero-exhibition.jpg'
    ],
    [
        'title' => 'Executive Leadership Summit',
        'description' => 'Exclusive gathering for industry leaders.',
        'price' => 1200.00,
        'location' => 'Mountain Resort',
        'event_type' => 'Summit',
        'address' => '1 Aspen Ridge, Aspen',
        'start_date' => '2025-12-29',
        'end_date' => '2025-12-30',
        'start_time' => '08:00',
        'end_time' => '20:00',
        'thumbnail' => 'assets/venue-conference.jpg'
    ]
];

foreach ($events as $data) {
    $event = new Event();
    $event->title = $data['title'];
    $event->description = $data['description'];
    $event->price = $data['price'];
    $event->location = $data['location'];
    $event->event_type = $data['event_type'];
    $event->address = $data['address'];
    $event->thumbnail = $data['thumbnail'];
    $event->created_by = $userId;
    $event->is_active = 1;

    $event->start_date = $data['start_date'];
    $event->end_date = $data['end_date'];
    $event->start_time = $data['start_time'];
    $event->end_time = $data['end_time'];
    
    // Legacy support
    $event->date = $data['start_date'];
    $event->time = $data['start_time'];

    // Generate event days
    $days = [];
    $curr = new DateTime($data['start_date']);
    $end = new DateTime($data['end_date']);
    $end->modify('+1 day');
    
    $interval = new DateInterval('P1D');
    $period = new DatePeriod($curr, $interval, $end);

    foreach ($period as $d) {
        $days[] = [
            'date' => $d->format('Y-m-d'),
            'active' => '1',
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time']
        ];
    }
    $event->event_days = $days;

    if ($event->create()) {
        echo "Created event: " . $data['title'] . "\n";
    } else {
        echo "Failed to create event: " . $data['title'] . "\n";
    }
}
