<?php
namespace App\Data;

class VirtualTourData {
    public static function getVenues() {
        return [
            [
                'id' => 1,
                'title' => "Grand Main Hall",
                'description' => "Our flagship venue featuring state-of-the-art lighting, premium sound systems, and tiered seating for up to 2000 guests. Perfect for concerts, conferences, and large-scale productions.",
                'image' => "/assets/venue-main-hall.jpg",
                'capacity' => "2000 guests",
                'type' => "Concert Hall",
                'features' => ["Premium Sound System", "Stage Lighting", "Tiered Seating", "Backstage Facilities", "VIP Lounges"],
                'gallery' => ["/assets/venue-main-hall.jpg", "/assets/venue-theater.jpg", "/assets/venue-ballroom.jpg"]
            ],
            [
                'id' => 2,
                'title' => "Executive Conference Room",
                'description' => "Modern conference space with glass walls, high-tech presentation equipment, and panoramic city views. Ideal for corporate events and business meetings.",
                'image' => "/assets/venue-conference.jpg",
                'capacity' => "50 guests",
                'type' => "Conference",
                'features' => ["Video Conferencing", "Presentation Screen", "Glass Walls", "City Views", "High-Speed WiFi"],
                'gallery' => ["/assets/venue-conference.jpg", "/assets/venue-rooftop.jpg"]
            ],
            [
                'id' => 3,
                'title' => "Crystal Ballroom",
                'description' => "Elegant ballroom featuring magnificent chandeliers, spacious dance floor, and luxury décor. Perfect for weddings, galas, and formal celebrations.",
                'image' => "/assets/venue-ballroom.jpg",
                'capacity' => "500 guests",
                'type' => "Ballroom",
                'features' => ["Crystal Chandeliers", "Dance Floor", "Luxury Décor", "Catering Kitchen", "Bridal Suite"],
                'gallery' => ["/assets/venue-ballroom.jpg", "/assets/venue-main-hall.jpg", "/assets/venue-garden.jpg"]
            ],
            [
                'id' => 4,
                'title' => "Garden Pavilion",
                'description' => "Charming outdoor venue with string lights, beautiful landscaping, and covered pavilion. Ideal for weddings, garden parties, and intimate gatherings.",
                'image' => "/assets/venue-garden.jpg",
                'capacity' => "200 guests",
                'type' => "Outdoor",
                'features' => ["String Lights", "Garden Setting", "Covered Pavilion", "Natural Ambiance", "Water Features"],
                'gallery' => ["/assets/venue-garden.jpg", "/assets/venue-rooftop.jpg"]
            ],
            [
                'id' => 5,
                'title' => "Skyline Rooftop",
                'description' => "Premium rooftop venue with breathtaking city views, lounge seating, and ambient lighting. Perfect for cocktail parties and exclusive events.",
                'image' => "/assets/venue-rooftop.jpg",
                'capacity' => "150 guests",
                'type' => "Rooftop",
                'features' => ["City Views", "Lounge Seating", "Fire Pit", "Bar Area", "Sunset Views"],
                'gallery' => ["/assets/venue-rooftop.jpg", "/assets/venue-conference.jpg", "/assets/venue-garden.jpg"]
            ],
            [
                'id' => 6,
                'title' => "Intimate Theater",
                'description' => "Classic theater with red curtains, tiered seating, and excellent acoustics. Ideal for performances, presentations, and cultural events.",
                'image' => "/assets/venue-theater.jpg",
                'capacity' => "300 guests",
                'type' => "Theater",
                'features' => ["Stage Curtains", "Tiered Seating", "Acoustics", "Lighting Control", "Dressing Rooms"],
                'gallery' => ["/assets/venue-theater.jpg", "/assets/venue-main-hall.jpg"]
            ]
        ];
    }

    public static function getVenueById($id) {
        $venues = self::getVenues();
        foreach ($venues as $venue) {
            if ($venue['id'] == $id) {
                return $venue;
            }
        }
        return null;
    }
}
