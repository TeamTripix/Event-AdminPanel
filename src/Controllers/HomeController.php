<?php
namespace App\Controllers;

use App\Models\Event;

class HomeController {
    public function index() {
        // Fetch real events
        $eventModel = new Event();
        // Check for date filter
        $selectedDate = $_GET['date'] ?? null;
        
        if ($selectedDate) {
            $stmt = $eventModel->getByDate($selectedDate, true);
            $upcomingEvents = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            $pageTitle = 'Events on ' . date('M d, Y', strtotime($selectedDate));
        } else {
            $stmt = $eventModel->getAll(true);
            $upcomingEvents = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            // Filter valid events if needed (e.g., active only) - assuming getAll returns active ones or filtering here
            // For now, take top 4
            $upcomingEvents = array_slice($upcomingEvents, 0, 4);
            $pageTitle = 'Upcoming Events';
        }

        require __DIR__ . '/../../views/public/home.php';
    }
}
