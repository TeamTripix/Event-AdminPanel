<?php
namespace App\Controllers;

use App\Helpers\Auth;
use App\Models\Event;

class CalendarController {
    public function index() {
        Auth::requireLogin();
        
        $pageTitle = 'Calendar';
        
        // In a real app, we would fetch events with dates
        // $events = (new Event())->getAll();
        // For now, mock some events for the calendar
        $calendarEvents = [
            [
                'title' => 'Tech Conference 2024',
                'date' => date('Y-m-d', strtotime('+2 days')),
                'type' => 'conference',
                'color' => 'bg-blue-500'
            ],
            [
                'title' => 'Product Launch',
                'date' => date('Y-m-d', strtotime('+5 days')),
                'type' => 'launch',
                'color' => 'bg-purple-500'
            ],
            [
                'title' => 'Team Meeting',
                'date' => date('Y-m-d', strtotime('+10 days')),
                'type' => 'meeting',
                'color' => 'bg-green-500'
            ]
        ];

        require __DIR__ . '/../../views/calendar/index.php';
    }
}
