<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Venue {
    private $conn;
    private $table = 'venues';

    public $id;
    public $name;
    public $description;
    public $capacity;
    public $type;
    public $cover_image;
    
    // Relations
    public $features = [];
    public $gallery = [];

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll() {
        $query = 'SELECT * FROM ' . $this->table . ' ORDER BY id DESC';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $venues = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Populate features and gallery for each (could be optimized with JOINs but n+1 is fine for small scale)
        foreach ($venues as &$venue) {
            $venue['features'] = $this->getFeatures($venue['id']);
            $venue['gallery'] = $this->getGallery($venue['id']);
        }
        
        return $venues;
    }

    public function getById($id) {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE id = :id LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $venue = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($venue) {
            $venue['features'] = $this->getFeatures($id);
            $venue['gallery'] = $this->getGallery($id);
        }

        return $venue;
    }

    private function getFeatures($venueId) {
        $stmt = $this->conn->prepare('SELECT feature_text FROM venue_features WHERE venue_id = :id');
        $stmt->execute([':id' => $venueId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    private function getGallery($venueId) {
        $stmt = $this->conn->prepare('SELECT image_path FROM venue_gallery WHERE venue_id = :id');
        $stmt->execute([':id' => $venueId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' 
                (name, description, capacity, type, cover_image) 
                VALUES (:name, :description, :capacity, :type, :cover_image)';
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':capacity', $this->capacity);
        $stmt->bindParam(':type', $this->type);
        $stmt->bindParam(':cover_image', $this->cover_image);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            $this->saveRelations();
            return true;
        }
        return false;
    }

    public function update($id) {
        $query = 'UPDATE ' . $this->table . ' 
                SET name = :name, 
                    description = :description, 
                    capacity = :capacity, 
                    type = :type' . 
                    ($this->cover_image ? ', cover_image = :cover_image' : '') . 
                ' WHERE id = :id';
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':capacity', $this->capacity);
        $stmt->bindParam(':type', $this->type);
        $stmt->bindParam(':id', $id);
        
        if ($this->cover_image) {
            $stmt->bindParam(':cover_image', $this->cover_image);
        }

        if ($stmt->execute()) {
            $this->id = $id;
            $this->saveRelations(true);
            return true;
        }
        return false;
    }

    public function delete($id) {
        // Cascade DELETE handles relations due to Schema definition, but good practice to clean/check files
        // We rely on ON DELETE CASCADE for DB records
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    private function saveRelations($isUpdate = false) {
        if ($isUpdate) {
            $this->conn->exec("DELETE FROM venue_features WHERE venue_id = {$this->id}");
            // We DON'T delete gallery on update blindly because user might want to keep them
            // For simplicity in this iteration, we might Append gallery or Replace.
            // Let's assume we Append/Replace logic is handled in Controller or we clear if new set provided.
            // Actually, for MPV, lets clear features but handle gallery carefully.
            // If the user provides a new gallery array, we might want to wipe old. 
            // Better strategy: The Controller passes the FULL desired state.
            if (!empty($this->gallery)) {
                 $this->conn->exec("DELETE FROM venue_gallery WHERE venue_id = {$this->id}");
            }
        }

        // Insert Features
        if (!empty($this->features)) {
            $stmt = $this->conn->prepare("INSERT INTO venue_features (venue_id, feature_text) VALUES (?, ?)");
            foreach ($this->features as $feature) {
                if(!empty(trim($feature)))
                    $stmt->execute([$this->id, trim($feature)]);
            }
        }

        // Insert Gallery
        if (!empty($this->gallery)) {
             $stmt = $this->conn->prepare("INSERT INTO venue_gallery (venue_id, image_path) VALUES (?, ?)");
             foreach ($this->gallery as $img) {
                 $stmt->execute([$this->id, $img]);
             }
        }
    }
    
    // Helper to add gallery image without wiping
    public function addGalleryImage($path) {
        $stmt = $this->conn->prepare("INSERT INTO venue_gallery (venue_id, image_path) VALUES (?, ?)");
        $stmt->execute([$this->id, $path]);
    }

    public function count($search = null) {
        $query = 'SELECT COUNT(*) as total FROM ' . $this->table;
        
        if ($search) {
            $query .= ' WHERE name LIKE :search OR description LIKE :search OR type LIKE :search';
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($search) {
            $searchParam = '%' . $search . '%';
            $stmt->bindParam(':search', $searchParam);
        }
        
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function getPaginated($limit, $offset, $search = null) {
        $query = 'SELECT * FROM ' . $this->table;
        
        if ($search) {
            $query .= ' WHERE name LIKE :search OR description LIKE :search OR type LIKE :search';
        }
        
        $query .= ' ORDER BY id DESC LIMIT :limit OFFSET :offset';
        
        $stmt = $this->conn->prepare($query);
        
        if ($search) {
            $searchParam = '%' . $search . '%';
            $stmt->bindParam(':search', $searchParam);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        $venues = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Populate features and gallery for each
        foreach ($venues as &$venue) {
            $venue['features'] = $this->getFeatures($venue['id']);
            $venue['gallery'] = $this->getGallery($venue['id']);
        }
        
        return $venues;
    }
}
