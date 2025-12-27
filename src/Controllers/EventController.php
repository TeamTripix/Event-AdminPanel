<?php
namespace App\Controllers;

use App\Models\Event;
use App\Helpers\Auth;

class EventController {
    public function index() {
        Auth::requireLogin();
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        if ($limit < 1) $limit = 10;
        $offset = ($page - 1) * $limit;
        
        // Handle search
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        $search = !empty($search) ? $search : null;

        $eventModel = new Event();
        
        // Get total count (with search filter if applicable)
        $totalEvents = $eventModel->count($search);
        $totalPages = ceil($totalEvents / $limit);
        
        // Get paginated events (with search filter if applicable)
        $stmt = $eventModel->getPaginated($limit, $offset, $search);
        $events = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Load view
        require __DIR__ . '/../../views/events/list.php';
    }

    public function create() {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $event = new Event();
            
            $event->title = $_POST['title'];
            $event->description = $_POST['description'];
            $event->price = $_POST['price'];
            $event->date = $_POST['date'];
            $event->time = $_POST['time'];
            $event->location = $_POST['location'];
            $event->event_type = $_POST['event_type'];
            $event->address = $_POST['address'];
            $event->is_active = isset($_POST['is_active']);
            $event->created_by = Auth::user()['id'];

            // New Timing Fields
            $event->start_date = $_POST['start_date'] ?? null;
            $event->end_date = $_POST['end_date'] ?? null;
            $event->start_time = $_POST['start_time'] ?? null;
            $event->end_time = $_POST['end_time'] ?? null;
            
            // Per-day timing fields
            $postDays = $_POST['event_days'] ?? [];
            $filteredDays = array_filter($postDays, function($day) {
                return isset($day['active']) && $day['active'] == '1';
            });
            $event->event_days = array_values($filteredDays);

            // Legacy compatibility
            if (empty($event->date)) $event->date = $event->start_date;
            if (empty($event->time)) $event->time = $event->start_time;

            // Handle booth fees and terms
            if (isset($_POST['booth_fees']) && is_array($_POST['booth_fees'])) {
                $processedFees = [];
                foreach ($_POST['booth_fees'] as $fee) {
                    if (!empty($fee['title']) && !empty($fee['price'])) {
                        $processedFees[] = [
                            'title' => $fee['title'],
                            'price' => $fee['price'],
                            'description' => $fee['description'] ?? '',
                            'includedFeatures' => isset($fee['included_features']) ? array_map('trim', explode(',', $fee['included_features'])) : [],
                            'isActive' => isset($fee['is_active'])
                        ];
                    }
                }
                $event->booth_fees = $processedFees;
            }

            $allTerms = [];
            
            // Custom terms
            if (isset($_POST['terms']) && is_array($_POST['terms'])) {
                foreach ($_POST['terms'] as $term) {
                    if (!empty(trim($term))) {
                        $allTerms[] = ['text' => trim($term), 'id' => null];
                    }
                }
            }

            // Master terms
            if (isset($_POST['master_terms']) && is_array($_POST['master_terms'])) {
                $termModel = new \App\Models\Term();
                foreach ($_POST['master_terms'] as $termId) {
                    $masterTerm = $termModel->getById($termId);
                    if ($masterTerm) {
                        $allTerms[] = ['text' => $masterTerm['description'], 'id' => $masterTerm['id']];
                    }
                }
            }
            
            $event->terms = $allTerms;

            $allLiabilities = [];
            
            // Custom liabilities
            if (isset($_POST['liabilities']) && is_array($_POST['liabilities'])) {
                foreach ($_POST['liabilities'] as $liab) {
                    if (!empty(trim($liab))) {
                        $allLiabilities[] = ['text' => trim($liab), 'id' => null];
                    }
                }
            }

            // Master liabilities
            if (isset($_POST['master_liabilities']) && is_array($_POST['master_liabilities'])) {
                $liabModel = new \App\Models\Liability();
                foreach ($_POST['master_liabilities'] as $liabId) {
                    $masterLiab = $liabModel->getById($liabId);
                    if ($masterLiab) {
                        $allLiabilities[] = ['text' => $masterLiab['description'], 'id' => $masterLiab['id']];
                    }
                }
            }
            
            $event->liabilities = $allLiabilities;

            // Handle file upload
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public_html/uploads/events/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileInfo = pathinfo($_FILES['thumbnail']['name']);
                $extension = strtolower($fileInfo['extension']);
                
                if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                    $fileName = uniqid() . '.' . $extension;
                    $targetPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $targetPath)) {
                        $event->thumbnail = 'uploads/events/' . $fileName;
                    } else {
                        $error = "Failed to upload image.";
                    }
                } else {
                    $error = "Invalid image format. Only JPG and PNG are allowed.";
                }
            } else {
                 $error = "Thumbnail image is required.";
            }

            if (!isset($error)) {
                if ($event->create()) {
                    header('Location: /admin/events');
                    exit;
                } else {
                    $error = "Failed to create event.";
                }
            }
        }

        $masterTerms = (new \App\Models\Term())->getActive()->fetchAll(\PDO::FETCH_ASSOC);
        $masterLiabilities = (new \App\Models\Liability())->getActive()->fetchAll(\PDO::FETCH_ASSOC);
        require __DIR__ . '/../../views/events/create.php';
    }

    public function edit($id) {
        Auth::requireLogin();
        
        $eventModel = new Event();
        $event = $eventModel->getById($id);

        if (!$event) {
            header('Location: /admin/events');
            exit;
        }

        $masterTerms = (new \App\Models\Term())->getActive()->fetchAll(\PDO::FETCH_ASSOC);
        $masterLiabilities = (new \App\Models\Liability())->getActive()->fetchAll(\PDO::FETCH_ASSOC);
        require __DIR__ . '/../../views/events/edit.php';
    }

    public function update($id) {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $event = new Event();
            
            $event->id = $id;
            $event->title = $_POST['title'];
            $event->description = $_POST['description'];
            $event->price = $_POST['price'];
            $event->date = $_POST['date'];
            $event->time = $_POST['time'];
            $event->location = $_POST['location'];
            $event->event_type = $_POST['event_type'];
            $event->address = $_POST['address'];
            $event->is_active = isset($_POST['is_active']);

            // New Timing Fields
            $event->start_date = $_POST['start_date'] ?? null;
            $event->end_date = $_POST['end_date'] ?? null;
            $event->start_time = $_POST['start_time'] ?? null;
            $event->end_time = $_POST['end_time'] ?? null;
            $postDays = $_POST['event_days'] ?? [];
            $filteredDays = array_filter($postDays, function($day) {
                return isset($day['active']) && $day['active'] == '1';
            });
            $event->event_days = array_values($filteredDays);

            // Legacy compatibility
            if (empty($event->date)) $event->date = $event->start_date;
            if (empty($event->time)) $event->time = $event->start_time;

            // Handle booth fees and terms
            if (isset($_POST['booth_fees']) && is_array($_POST['booth_fees'])) {
                $processedFees = [];
                foreach ($_POST['booth_fees'] as $fee) {
                    if (!empty($fee['title']) && !empty($fee['price'])) {
                        $processedFees[] = [
                            'title' => $fee['title'],
                            'price' => $fee['price'],
                            'description' => $fee['description'] ?? '',
                            'includedFeatures' => isset($fee['included_features']) ? array_map('trim', explode(',', $fee['included_features'])) : [],
                            'isActive' => isset($fee['is_active'])
                        ];
                    }
                }
                $event->booth_fees = $processedFees;
            }

            $allTerms = [];
            
            // Custom terms
            if (isset($_POST['terms']) && is_array($_POST['terms'])) {
                foreach ($_POST['terms'] as $term) {
                    if (!empty(trim($term))) {
                        $allTerms[] = ['text' => trim($term), 'id' => null];
                    }
                }
            }

            // Master terms
            if (isset($_POST['master_terms']) && is_array($_POST['master_terms'])) {
                $termModel = new \App\Models\Term();
                foreach ($_POST['master_terms'] as $termId) {
                    $masterTerm = $termModel->getById($termId);
                    if ($masterTerm) {
                        $allTerms[] = ['text' => $masterTerm['description'], 'id' => $masterTerm['id']];
                    }
                }
            }
            
            $event->terms = $allTerms;

            $allLiabilities = [];
            
            // Custom liabilities
            if (isset($_POST['liabilities']) && is_array($_POST['liabilities'])) {
                foreach ($_POST['liabilities'] as $liab) {
                    if (!empty(trim($liab))) {
                        $allLiabilities[] = ['text' => trim($liab), 'id' => null];
                    }
                }
            }

            // Master liabilities
            if (isset($_POST['master_liabilities']) && is_array($_POST['master_liabilities'])) {
                $liabModel = new \App\Models\Liability();
                foreach ($_POST['master_liabilities'] as $liabId) {
                    $masterLiab = $liabModel->getById($liabId);
                    if ($masterLiab) {
                        $allLiabilities[] = ['text' => $masterLiab['description'], 'id' => $masterLiab['id']];
                    }
                }
            }
            
            $event->liabilities = $allLiabilities;

            // Handle file upload
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public_html/uploads/events/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileInfo = pathinfo($_FILES['thumbnail']['name']);
                $extension = strtolower($fileInfo['extension']);
                
                if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                    $fileName = uniqid() . '.' . $extension;
                    $targetPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $targetPath)) {
                        $event->thumbnail = 'uploads/events/' . $fileName;
                    } else {
                        $error = "Failed to upload image.";
                    }
                } else {
                    $error = "Invalid image format. Only JPG and PNG are allowed.";
                }
            }
            
            if (!isset($error)) {
                 if ($event->update($id)) {
                    header('Location: /admin/events');
                    exit;
                } else {
                    $error = "Failed to update event.";
                }
            }
            
            // If error, reload view with data (basic approach)
            // Ideally we'd pass $event back to view, but for now redirecting back or showing error
            if (isset($error)) {
                // Fetch fresh data to show form again properly
                 $eventData = $event = (new Event())->getById($id);
                 require __DIR__ . '/../../views/events/edit.php';
            }
        }
    }

    public function delete($id) {
        Auth::requireLogin();
        $event = new Event();
        $event->delete($id);
        header('Location: /admin/events');
        exit;
    }
}
