<?php
namespace App\Controllers;

use App\Models\Venue;

class VirtualTourController {
    public function index() {
        // Load data from DB
        $venueModel = new Venue();
        $venues = $venueModel->getAll();
        
        // Setup view variables
        $pageTitle = "Virtual Tour - Explore Our Venues";
        
        // Load view
        require __DIR__ . '/../../views/public/virtual_tour.php';
    }

    public function gallery($id) {
        $venueModel = new Venue();
        $venue = $venueModel->getById($id);
        
        if (!$venue) {
            header("HTTP/1.0 404 Not Found");
            require __DIR__ . '/../../views/404.php'; 
            return;
        }

        $pageTitle = $venue['name'] . " - Virtual Tour"; // Updated title to name
        require __DIR__ . '/../../views/public/virtual_tour_gallery.php';
    }
}
