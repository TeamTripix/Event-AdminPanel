<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $name;
    public $email;
    public $password;
    public $role;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Create User
    public function create() {
        $query = 'INSERT INTO ' . $this->table . '
            SET
                name = :name,
                email = :email,
                password = :password,
                role = :role';

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->role = htmlspecialchars(strip_tags($this->role));

        // Hash password
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);

        // Bind data
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':role', $this->role);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Find user by email
    public function findByEmail($email) {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE email = :email LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->id = $row['id'];
            $this->name = $row['name'];
            $this->email = $row['email'];
            $this->password = $row['password']; // Hashed
            $this->role = $row['role'];
            return true;
        }
        return false;
    }

    // Login check
    public function verifyPassword($password) {
        return password_verify($password, $this->password);
    }

    public function count($search = null) {
        $query = 'SELECT COUNT(*) as total FROM ' . $this->table;
        
        if ($search) {
            $query .= ' WHERE name LIKE :search OR email LIKE :search';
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
            $query .= ' WHERE name LIKE :search OR email LIKE :search';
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
