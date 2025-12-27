<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Models\Event;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$eventsData = [
    [
        'title' => 'Global AI Expo 2026',
        'description' => 'Exploring the latest breakthroughs in Artificial Intelligence and Machine Learning.',
        'price' => 250.00,
        'date' => '2026-06-20',
        'time' => '10:00:00',
        'location' => 'Metropolitan Expo Center',
        'event_type' => 'Expo',
        'address' => '456 Innovation Blvd, London, UK',
        'start_date' => '2026-06-20',
        'end_date' => '2026-06-22',
        'start_time' => '10:00:00',
        'end_time' => '17:00:00',
        'event_days' => [
            ['date' => '2026-06-20', 'start_time' => '10:00:00', 'end_time' => '17:00:00'],
            ['date' => '2026-06-21', 'start_time' => '10:00:00', 'end_time' => '17:00:00'],
            ['date' => '2026-06-22', 'start_time' => '10:00:00', 'end_time' => '17:00:00']
        ],
        'booth_fees' => [
            ['title' => 'Start-up Pod', 'description' => 'Compact pod for startups', 'price' => 300.00]
        ]
    ],
    [
        'title' => 'Sustainable Energy Forum',
        'description' => 'Discussing green energy solutions for a sustainable future.',
        'price' => 150.00,
        'date' => '2026-07-10',
        'time' => '08:30:00',
        'location' => 'Green Tower',
        'event_type' => 'Forum',
        'address' => '789 Eco Lane, Berlin, Germany',
        'start_date' => '2026-07-10',
        'end_date' => '2026-07-11',
        'start_time' => '08:30:00',
        'end_time' => '16:30:00',
        'event_days' => [
            ['date' => '2026-07-10', 'start_time' => '08:30:00', 'end_time' => '16:30:00'],
            ['date' => '2026-07-11', 'start_time' => '08:30:00', 'end_time' => '16:30:00']
        ],
        'booth_fees' => [
            ['title' => 'Solar Zone', 'description' => 'Outdoor display space', 'price' => 600.00]
        ]
    ],
    [
        'title' => 'Modern Art Gallery Opening',
        'description' => 'Exclusive opening of the new contemporary art wing.',
        'price' => 75.00,
        'date' => '2026-08-05',
        'time' => '19:00:00',
        'location' => 'City Museum of Art',
        'event_type' => 'Exhibition',
        'address' => '101 Museum Row, Paris, France',
        'start_date' => '2026-08-05',
        'end_date' => '2026-08-05',
        'start_time' => '19:00:00',
        'end_time' => '22:00:00',
        'event_days' => [
            ['date' => '2026-08-05', 'start_time' => '19:00:00', 'end_time' => '22:00:00']
        ]
    ],
    [
        'title' => 'Foodie Festival 2026',
        'description' => 'A celebration of world cuisines and street food.',
        'price' => 20.00,
        'date' => '2026-09-12',
        'time' => '11:00:00',
        'location' => 'Central Park',
        'event_type' => 'Festival',
        'address' => 'Park Ave, New York, USA',
        'start_date' => '2026-09-12',
        'end_date' => '2026-09-14',
        'start_time' => '11:00:00',
        'end_time' => '21:00:00',
        'event_days' => [
            ['date' => '2026-09-12', 'start_time' => '11:00:00', 'end_time' => '21:00:00'],
            ['date' => '2026-09-13', 'start_time' => '11:00:00', 'end_time' => '21:00:00'],
            ['date' => '2026-09-14', 'start_time' => '11:00:00', 'end_time' => '21:00:00']
        ],
        'booth_fees' => [
            ['title' => 'Food Stall', 'description' => 'Standard stall with electricity', 'price' => 150.00]
        ]
    ],
    [
        'title' => 'Developer Hackathon',
        'description' => '48-hour coding marathon to solve real-world problems.',
        'price' => 0.00,
        'date' => '2026-10-23',
        'time' => '09:00:00',
        'location' => 'Hub71',
        'event_type' => 'Hackathon',
        'address' => 'Al Maryah Island, Abu Dhabi, UAE',
        'start_date' => '2026-10-23',
        'end_date' => '2026-10-25',
        'start_time' => '09:00:00',
        'end_time' => '09:00:00',
        'event_days' => [
            ['date' => '2026-10-23', 'start_time' => '09:00:00', 'end_time' => '09:00:00'],
            ['date' => '2026-10-24', 'start_time' => '09:00:00', 'end_time' => '09:00:00'],
            ['date' => '2026-10-25', 'start_time' => '09:00:00', 'end_time' => '09:00:00']
        ]
    ],
    [
        'title' => 'Jazz Nights in the City',
        'description' => 'A series of live jazz performances by local and international artists.',
        'price' => 45.00,
        'date' => '2025-12-30',
        'time' => '20:00:00',
        'location' => 'Blue Note Club',
        'event_type' => 'Concert',
        'address' => '12 Jazz Alley, Tokyo, Japan',
        'start_date' => '2025-12-30',
        'end_date' => '2025-12-31',
        'start_time' => '20:00:00',
        'end_time' => '01:00:00',
        'event_days' => [
            ['date' => '2025-12-30', 'start_time' => '20:00:00', 'end_time' => '01:00:00'],
            ['date' => '2025-12-31', 'start_time' => '20:00:00', 'end_time' => '01:00:00']
        ]
    ],
    [
        'title' => 'E-sports Championship',
        'description' => 'The ultimate showdown for competitive gamers.',
        'price' => 35.00,
        'date' => '2026-02-14',
        'time' => '12:00:00',
        'location' => 'Nexus Arena',
        'event_type' => 'Tournament',
        'address' => '55 Gaming Way, Seoul, South Korea',
        'start_date' => '2026-02-14',
        'end_date' => '2026-02-16',
        'start_time' => '12:00:00',
        'end_time' => '22:00:00',
        'event_days' => [
            ['date' => '2026-02-14', 'start_time' => '12:00:00', 'end_time' => '22:00:00'],
            ['date' => '2026-02-15', 'start_time' => '12:00:00', 'end_time' => '22:00:00'],
            ['date' => '2026-02-16', 'start_time' => '12:00:00', 'end_time' => '22:00:00']
        ],
        'booth_fees' => [
            ['title' => 'Gaming Pod', 'description' => 'Pod for pro-gear display', 'price' => 450.00]
        ]
    ],
    [
        'title' => 'Startup Pitch Night',
        'description' => 'Watch budding entrepreneurs pitch to top-tier investors.',
        'price' => 50.00,
        'date' => '2026-03-25',
        'time' => '18:30:00',
        'location' => 'Innovation Lab',
        'event_type' => 'Networking',
        'address' => '88 Venture Plaza, Tel Aviv, Israel',
        'start_date' => '2026-03-25',
        'end_date' => '2026-03-25',
        'start_time' => '18:30:00',
        'end_time' => '21:30:00',
        'event_days' => [
            ['date' => '2026-03-25', 'start_time' => '18:30:00', 'end_time' => '21:30:00']
        ]
    ],
    [
        'title' => 'Wellness and Yoga Retreat',
        'description' => 'A weekend dedicated to rejuvenation and mindful living.',
        'price' => 300.00,
        'date' => '2026-04-10',
        'time' => '07:00:00',
        'location' => 'Serenity Woods',
        'event_type' => 'Retreat',
        'address' => 'Mountain Road, Bali, Indonesia',
        'start_date' => '2026-04-10',
        'end_date' => '2026-04-12',
        'start_time' => '07:00:00',
        'end_time' => '14:00:00',
        'event_days' => [
            ['date' => '2026-04-10', 'start_time' => '07:00:00', 'end_time' => '14:00:00'],
            ['date' => '2026-04-11', 'start_time' => '07:00:00', 'end_time' => '14:00:00'],
            ['date' => '2026-04-12', 'start_time' => '07:00:00', 'end_time' => '14:00:00']
        ]
    ]
];

$successCount = 0;
foreach ($eventsData as $data) {
    // Check if exists to avoid duplicates if run again
    $db = (new App\Config\Database())->connect();
    $stmt = $db->prepare("SELECT id FROM events WHERE title = ?");
    $stmt->execute([$data['title']]);
    if ($stmt->fetch()) {
        echo "SKIPPED: '{$data['title']}' already exists.\n";
        continue;
    }

    $event = new Event();
    $event->title = $data['title'];
    $event->description = $data['description'];
    $event->price = $data['price'];
    $event->date = $data['date'];
    $event->time = $data['time'];
    $event->location = $data['location'];
    $event->event_type = $data['event_type'];
    $event->thumbnail = 'event_image.jpg';
    $event->address = $data['address'];
    $event->is_active = true;
    $event->created_by = 1;
    $event->start_date = $data['start_date'];
    $event->end_date = $data['end_date'];
    $event->start_time = $data['start_time'];
    $event->end_time = $data['end_time'];
    $event->event_days = $data['event_days'] ?? [];
    $event->booth_fees = $data['booth_fees'] ?? [];
    
    if ($event->create()) {
        $successCount++;
        echo "SUCCESS: Added '{$data['title']}' (ID: {$event->id})\n";
    } else {
        echo "FAILURE: Could not add '{$data['title']}'\n";
    }
}

echo "\nTotal new events added: $successCount out of " . count($eventsData) . "\n";
