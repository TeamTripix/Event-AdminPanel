<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Liability {
    private $conn;
    private $table = 'liabilities';

    public $id;
    public $name;
    public $description;
    public $is_active;
    public $created_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll() {
        $query = 'SELECT * FROM ' . $this->table . ' ORDER BY created_at DESC';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getActive() {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE is_active = 1 ORDER BY name ASC';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE id = :id LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' SET name = :name, description = :description, is_active = :is_active';
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':is_active', $this->is_active, PDO::PARAM_BOOL);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update($id) {
        $query = 'UPDATE ' . $this->table . ' SET name = :name, description = :description, is_active = :is_active WHERE id = :id';
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':is_active', $this->is_active, PDO::PARAM_BOOL);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete($id) {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function count($search = null) {
        $query = 'SELECT COUNT(*) as total FROM ' . $this->table;
        
        if ($search) {
            $query .= ' WHERE name LIKE :search OR description LIKE :search';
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
            $query .= ' WHERE name LIKE :search OR description LIKE :search';
        }
        
        $query .= ' ORDER BY created_at DESC LIMIT :limit OFFSET :offset';
        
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
}
