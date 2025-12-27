<?php
namespace App\Controllers;

use App\Models\Newsletter;
use App\Helpers\Auth;
use App\Helpers\Mailer;

class NewsletterController {
    private $newsletterModel;

    public function __construct() {
        $this->newsletterModel = new Newsletter();
    }

    // Public: Subscribe to newsletter
    public function subscribe() {
        $email = $_POST['email'] ?? '';

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Please provide a valid email address.']);
            return;
        }

        if ($this->newsletterModel->exists($email)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'This email is already subscribed.']);
            return;
        }

        if ($this->newsletterModel->create($email)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Thank you for subscribing!']);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again later.']);
        }
    }

    // Admin: List subscribers and show compose form
    public function index() {
        Auth::requireAdmin();
        $subscribers = $this->newsletterModel->getAll();
        
        $title = 'Newsletter';
        $content = $this->render('admin/newsletters/index', ['subscribers' => $subscribers]);
        include __DIR__ . '/../../views/layouts/main.php';
    }

    // Admin: Send email to all subscribers
    public function sendBulkEmail() {
        Auth::requireAdmin();

        $subject = $_POST['subject'] ?? '';
        $message = $_POST['message'] ?? '';

        if (empty($subject) || empty($message)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Subject and message are required.']);
            return;
        }

        $subscribers = $this->newsletterModel->getAll();
        $total = count($subscribers);
        $sent = 0;

        foreach ($subscribers as $sub) {
            if (Mailer::send($sub['email'], $subject, $message)) {
                $sent++;
            }
        }

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true, 
            'message' => "Successfully sent to $sent of $total subscribers."
        ]);
    }

    public function delete($id) {
        Auth::requireAdmin();

        if ($this->newsletterModel->delete($id)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Subscriber deleted successfully.']);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Failed to delete subscriber.']);
        }
    }

    private function render($view, $data = []) {
        extract($data);
        ob_start();
        include __DIR__ . '/../../views/' . $view . '.php';
        return ob_get_clean();
    }
}
