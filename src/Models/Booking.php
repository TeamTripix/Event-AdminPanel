<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Booking {
    private $conn;
    private $table = 'bookings';

    public $id;
    public $event_id;
    public $booth_fee_id;
    public $attendee_name;
    public $attendee_email;
    public $selected_days;
    public $status;
    public $transaction_id;
    public $created_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create() {
        $query = 'INSERT INTO ' . $this->table . '
            SET
                event_id = :event_id,
                booth_fee_id = :booth_fee_id,
                attendee_name = :attendee_name,
                attendee_email = :attendee_email,
                selected_days = :selected_days,
                status = :status,
                transaction_id = :transaction_id';

        $stmt = $this->conn->prepare($query);

        $this->attendee_name = htmlspecialchars(strip_tags($this->attendee_name));
        $this->attendee_email = htmlspecialchars(strip_tags($this->attendee_email));
        $this->status = $this->status ?? 'pending';

        $stmt->bindParam(':event_id', $this->event_id);
        $stmt->bindParam(':booth_fee_id', $this->booth_fee_id);
        $stmt->bindParam(':attendee_name', $this->attendee_name);
        $stmt->bindParam(':attendee_email', $this->attendee_email);
        $stmt->bindParam(':selected_days', $this->selected_days);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':transaction_id', $this->transaction_id);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }
}
