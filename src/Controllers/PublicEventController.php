<?php
namespace App\Controllers;

use App\Models\Event;
use App\Models\Booking;
use App\Helpers\PayPalHelper;

class PublicEventController {
    public function calendar() {
        require __DIR__ . '/../../views/public/calendar.php';
    }

    public function show($id) {
        $id = (int)$id;
        $eventModel = new Event();
        $event = $eventModel->getById($id);

        if (!$event || !$event['is_active']) {
            http_response_code(404);
            echo "Event not found";
            return;
        }

        $paypalClientId = $_ENV['PAYPAL_CLIENT_ID'] ?? '';

        require __DIR__ . '/../../views/public/events/show.php';
    }

    public function initiatePayment($id) {
        $id = (int)$id;
        $eventModel = new Event();
        $event = $eventModel->getById($id);

        if (!$event) {
            die("Event not found");
        }

        // Calculate Price
        $total = (float)$event['price'];
        $booth_fee_id = $_POST['booth_fee_id'] ?? null;
        if ($booth_fee_id) {
            foreach ($event['booth_fees'] as $fee) {
                if ($fee['id'] == $booth_fee_id) {
                    $total += (float)$fee['price'];
                    break;
                }
            }
        }

        // Create Pending Booking
        $booking = new Booking();
        $booking->event_id = $id;
        $booking->booth_fee_id = $booth_fee_id;
        $booking->attendee_name = $_POST['attendee_name'] ?? '';
        $booking->attendee_email = $_POST['attendee_email'] ?? '';
        $booking->selected_days = json_encode($_POST['selected_days'] ?? []);
        $booking->status = 'pending';

        if (!$booking->create()) {
            header("Location: /events/$id?booked=error&message=db_error");
            exit;
        }

        // Initialize PayPal
        $baseUrl = "http://" . $_SERVER['HTTP_HOST'];
        $paypal = new PayPalHelper();
        $approvalUrl = $paypal->createOrder(
            $total,
            "$baseUrl/events/$id/pay-success?booking_id={$booking->id}",
            "$baseUrl/events/$id/pay-cancel?booking_id={$booking->id}",
            "Booking for " . $event['title']
        );

        if ($approvalUrl) {
            header("Location: $approvalUrl");
        } else {
            header("Location: /events/$id?booked=error&message=paypal_error");
        }
        exit;
    }

    public function paySuccess($id) {
        $id = (int)$id;
        $orderId = $_GET['token'] ?? null;
        $bookingId = $_GET['booking_id'] ?? null;

        if (!$orderId || !$bookingId) {
            header("Location: /events/$id?booked=error&message=invalid_callback");
            exit;
        }

        $paypal = new PayPalHelper();
        $capture = $paypal->captureOrder($orderId);

        if ($capture && $capture['status'] === 'COMPLETED') {
            // Update Booking
            $db = (new \App\Config\Database())->connect();
            $stmt = $db->prepare("UPDATE bookings SET status = 'confirmed', transaction_id = ? WHERE id = ?");
            if ($stmt->execute([$orderId, $bookingId])) {
                header("Location: /events/$id?booked=success");
            } else {
                header("Location: /events/$id?booked=error&message=update_error");
            }
        } else {
            header("Location: /events/$id?booked=error&message=payment_failed");
        }
        exit;
    }

    public function payCancel($id) {
        $id = (int)$id;
        header("Location: /events/$id?booked=error&message=payment_cancelled");
        exit;
    }

    public function book($id) {
        // ... (existing book method remains for legacy/free if needed, but we prefer capturePayment for paid)
    }

    public function capturePayment($id) {
        // Redundant with the new redirect flow, but we can keep it as a fallback or remove it.
        // For now, let's keep it empty to avoid routing errors if still referenced.
    }

    public function getEventsJson() {
        header('Content-Type: application/json');
        $eventModel = new Event();
        $stmt = $eventModel->getAll(true);
        $events = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Return data needed for calendar
        $mappedEvents = array_map(function($event) {
            return [
                'id' => $event['id'],
                'title' => $event['title'],
                'date' => $event['date'], // YYYY-MM-DD (legacy/fallback)
                'start_date' => $event['start_date'],
                'end_date' => $event['end_date'],
                'start_time' => $event['start_time'],
                'end_time' => $event['end_time'],
                'event_days' => array_values(json_decode($event['event_days'] ?? '', true) ?: []),
                'location' => $event['location'],
                'price' => $event['price'],
                'thumbnail' => $event['thumbnail'],
                'event_type' => $event['event_type']
            ];
        }, $events);

        echo json_encode($mappedEvents);
        exit;
    }
}
