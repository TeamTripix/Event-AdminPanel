<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Event {
    private $conn;
    private $table = 'events';

    // Event Properties
    public $id;
    public $title;
    public $description;
    public $price;
    public $date;
    public $time;
    public $location;
    public $event_type;
    public $thumbnail;
    public $address;
    public $is_active;
    public $created_by;
    
    // New Timing Fields
    public $start_date;
    public $end_date;
    public $start_time;
    public $end_time;
    public $event_days;
    
    // Related data
    public $booth_fees = [];
    public $terms = [];
    public $liabilities = [];

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll($activeOnly = false) {
        $query = 'SELECT 
                    e.*, 
                    u.name as creator_name 
                  FROM ' . $this->table . ' e
                  LEFT JOIN users u ON e.created_by = u.id';
        
        if ($activeOnly) {
            $query .= ' WHERE e.is_active = 1';
        }
        
        $query .= ' ORDER BY e.created_at DESC';
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function count($search = null) {
        $query = 'SELECT COUNT(*) as total FROM ' . $this->table;
        
        if ($search) {
            $query .= ' WHERE title LIKE :search';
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
        $query = 'SELECT 
                    e.*, 
                    u.name as creator_name 
                  FROM ' . $this->table . ' e
                  LEFT JOIN users u ON e.created_by = u.id';
        
        if ($search) {
            $query .= ' WHERE e.title LIKE :search';
        }
        
        $query .= ' ORDER BY e.created_at DESC
                  LIMIT :limit OFFSET :offset';
        
        $stmt = $this->conn->prepare($query);
        
        if ($search) {
            $searchParam = '%' . $search . '%';
            $stmt->bindParam(':search', $searchParam);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function getByDate($date, $activeOnly = false) {
        $query = 'SELECT 
                    e.*, 
                    u.name as creator_name 
                  FROM ' . $this->table . ' e
                  LEFT JOIN users u ON e.created_by = u.id
                  WHERE DATE(e.date) = :date';
        
        if ($activeOnly) {
            $query .= ' AND e.is_active = 1';
        }
        
        $query .= ' ORDER BY e.time ASC';
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':date', $date);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE id = :id LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $event = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($event) {
            // Decode JSON fields
            if (!empty($event['event_days'])) {
                $event['event_days'] = array_values(json_decode($event['event_days'], true) ?: []);
            }

            // Fetch fees
            $stmt = $this->conn->prepare('SELECT * FROM event_booth_fees WHERE event_id = :event_id');
            $stmt->bindParam(':event_id', $id);
            $stmt->execute();
            $event['booth_fees'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Fetch terms
            $stmt = $this->conn->prepare('SELECT * FROM event_terms WHERE event_id = :event_id');
            $stmt->bindParam(':event_id', $id);
            $stmt->execute();
            $event['terms'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Fetch liabilities
            $stmt = $this->conn->prepare('SELECT * FROM event_liabilities WHERE event_id = :event_id');
            $stmt->bindParam(':event_id', $id);
            $stmt->execute();
            $event['liabilities'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $event;
    }

    public function create() {
        $query = 'INSERT INTO ' . $this->table . '
            SET
                title = :title,
                description = :description,
                price = :price,
                date = :date,
                time = :time,
                location = :location,
                event_type = :event_type,
                thumbnail = :thumbnail,
                address = :address,
                is_active = :is_active,
                created_by = :created_by,
                start_date = :start_date,
                end_date = :end_date,
                start_time = :start_time,
                end_time = :end_time,
                event_days = :event_days';

        $stmt = $this->conn->prepare($query);

        // Bind basic fields
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':date', $this->date);
        $stmt->bindParam(':time', $this->time);
        $stmt->bindParam(':location', $this->location);
        $stmt->bindParam(':event_type', $this->event_type);
        $stmt->bindParam(':thumbnail', $this->thumbnail);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':is_active', $this->is_active, PDO::PARAM_BOOL);
        $stmt->bindParam(':created_by', $this->created_by);
        
        // Bind timing fields
        $stmt->bindParam(':start_date', $this->start_date);
        $stmt->bindParam(':end_date', $this->end_date);
        $stmt->bindParam(':start_time', $this->start_time);
        $stmt->bindParam(':end_time', $this->end_time);
        $eventDaysJson = !empty($this->event_days) ? json_encode($this->event_days) : null;
        $stmt->bindParam(':event_days', $eventDaysJson);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            
            // Handle Booth Fees
            if (!empty($this->booth_fees)) {
                $this->addBoothFees($this->id, $this->booth_fees);
            }

            // Handle Terms
            if (!empty($this->terms)) {
                $this->addTerms($this->id, $this->terms);
            }

            // Handle Liabilities
            if (!empty($this->liabilities)) {
                $this->addLiabilities($this->id, $this->liabilities);
            }

            return true;
        }
        return false;
    }

    private function addBoothFees($event_id, $fees) {
        $query = 'INSERT INTO event_booth_fees (event_id, title, description, price, included_features, is_active) VALUES (:event_id, :title, :description, :price, :included_features, :is_active)';
        $stmt = $this->conn->prepare($query);

        foreach ($fees as $fee) {
            $included = isset($fee['includedFeatures']) ? json_encode($fee['includedFeatures']) : null;
            $isActive = isset($fee['isActive']) ? $fee['isActive'] : true;
            
            $stmt->bindParam(':event_id', $event_id);
            $stmt->bindParam(':title', $fee['title']);
            $stmt->bindParam(':description', $fee['description']);
            $stmt->bindParam(':price', $fee['price']);
            $stmt->bindParam(':included_features', $included);
            $stmt->bindParam(':is_active', $isActive, PDO::PARAM_BOOL);
            $stmt->execute();
        }
    }

    private function addTerms($event_id, $terms) {
        $query = 'INSERT INTO event_terms (event_id, term_text, term_id) VALUES (:event_id, :term_text, :term_id)';
        $stmt = $this->conn->prepare($query);

        foreach ($terms as $term) {
            // Support both old format (string) and new format (array with text/id)
            $text = is_array($term) ? ($term['text'] ?? $term['term_text']) : $term;
            $termId = is_array($term) ? ($term['id'] ?? $term['term_id'] ?? null) : null;
            
            $stmt->bindParam(':event_id', $event_id);
            $stmt->bindParam(':term_text', $text);
            $stmt->bindParam(':term_id', $termId);
            $stmt->execute();
        }
    }

    private function addLiabilities($event_id, $items) {
        $query = 'INSERT INTO event_liabilities (event_id, liability_text, liability_id) VALUES (:event_id, :text, :id)';
        $stmt = $this->conn->prepare($query);

        foreach ($items as $item) {
            $text = is_array($item) ? ($item['text'] ?? $item['liability_text']) : $item;
            $id = is_array($item) ? ($item['id'] ?? $item['liability_id'] ?? null) : null;
            
            $stmt->bindParam(':event_id', $event_id);
            $stmt->bindParam(':text', $text);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        }
    }

    public function delete($id) {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    public function update($id) {
        $query = 'UPDATE ' . $this->table . '
            SET
                title = :title,
                description = :description,
                price = :price,
                date = :date,
                time = :time,
                location = :location,
                event_type = :event_type,
                address = :address,
                is_active = :is_active,
                start_date = :start_date,
                end_date = :end_date,
                start_time = :start_time,
                end_time = :end_time,
                event_days = :event_days
            WHERE id = :id';
            
        // Only update thumbnail if set
        if (!empty($this->thumbnail)) {
            $query = 'UPDATE ' . $this->table . '
            SET
                title = :title,
                description = :description,
                price = :price,
                date = :date,
                time = :time,
                location = :location,
                event_type = :event_type,
                thumbnail = :thumbnail,
                address = :address,
                is_active = :is_active,
                start_date = :start_date,
                end_date = :end_date,
                start_time = :start_time,
                end_time = :end_time,
                event_days = :event_days
            WHERE id = :id';
        }

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':date', $this->date);
        $stmt->bindParam(':time', $this->time);
        $stmt->bindParam(':location', $this->location);
        $stmt->bindParam(':event_type', $this->event_type);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':is_active', $this->is_active, PDO::PARAM_BOOL);
        $stmt->bindParam(':id', $id);

        // Bind timing fields
        $stmt->bindParam(':start_date', $this->start_date);
        $stmt->bindParam(':end_date', $this->end_date);
        $stmt->bindParam(':start_time', $this->start_time);
        $stmt->bindParam(':end_time', $this->end_time);
        $eventDaysJson = !empty($this->event_days) ? json_encode($this->event_days) : null;
        $stmt->bindParam(':event_days', $eventDaysJson);
        
        if (!empty($this->thumbnail)) {
            $stmt->bindParam(':thumbnail', $this->thumbnail);
        }

        if($stmt->execute()) {
            // Replace fees, terms, liabilities (delete all and re-create)
            $this->conn->exec("DELETE FROM event_booth_fees WHERE event_id = $id");
            $this->conn->exec("DELETE FROM event_terms WHERE event_id = $id");
            $this->conn->exec("DELETE FROM event_liabilities WHERE event_id = $id");

            if (!empty($this->booth_fees)) {
                $this->addBoothFees($id, $this->booth_fees);
            }

            if (!empty($this->terms)) {
                $this->addTerms($id, $this->terms);
            }

            if (!empty($this->liabilities)) {
                $this->addLiabilities($id, $this->liabilities);
            }

            return true;
        }
        return false;
    }
}
