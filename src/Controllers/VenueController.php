<?php
namespace App\Controllers;

use App\Models\Venue;
use App\Helpers\Auth;

class VenueController {
    public function index() {
        Auth::requireLogin();
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        if ($limit < 1) $limit = 10;
        $offset = ($page - 1) * $limit;
        
        // Handle search
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        $search = !empty($search) ? $search : null;

        $venueModel = new Venue();
        
        // Get total count (with search filter if applicable)
        $totalVenues = $venueModel->count($search);
        $totalPages = ceil($totalVenues / $limit);
        
        // Get paginated venues (with search filter if applicable)
        $venues = $venueModel->getPaginated($limit, $offset, $search);

        require __DIR__ . '/../../views/venues/list.php';
    }

    public function create() {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $venue = new Venue();
            $venue->name = $_POST['name'];
            $venue->description = $_POST['description'];
            $venue->capacity = $_POST['capacity'];
            $venue->type = $_POST['type'];
            
            // Features
            $venue->features = array_filter($_POST['features'] ?? [], function($v) { return !empty(trim($v)); });

            // Handle Cover Image
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public_html/uploads/venues/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                
                $fileName = time() . '_' . basename($_FILES['cover_image']['name']);
                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $uploadDir . $fileName)) {
                    $venue->cover_image = '/uploads/venues/' . $fileName;
                }
            }

            // Handle Gallery Images (Multiple)
            $galleryPaths = [];
            if (isset($_FILES['gallery']) && is_array($_FILES['gallery']['name'])) {
                 $uploadDir = __DIR__ . '/../../public_html/uploads/venues/gallery/';
                 if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                 $count = count($_FILES['gallery']['name']);
                 for ($i = 0; $i < $count; $i++) {
                     if ($_FILES['gallery']['error'][$i] === UPLOAD_ERR_OK) {
                         $fileName = time() . '_' . $i . '_' . basename($_FILES['gallery']['name'][$i]);
                         if (move_uploaded_file($_FILES['gallery']['tmp_name'][$i], $uploadDir . $fileName)) {
                             $galleryPaths[] = '/uploads/venues/gallery/' . $fileName;
                         }
                     }
                 }
            }
            $venue->gallery = $galleryPaths;

            if ($venue->create()) {
                header('Location: /admin/venues');
                exit;
            } else {
                $error = "Failed to create venue.";
            }
        }

        require __DIR__ . '/../../views/venues/create.php';
    }

    public function edit($id) {
        Auth::requireLogin();
        
        $venueModel = new Venue();
        $venue = $venueModel->getById($id);

        if (!$venue) {
            header('Location: /admin/venues');
            exit;
        }

        require __DIR__ . '/../../views/venues/edit.php';
    }

    public function update($id) {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $venue = new Venue();
            $venue->name = $_POST['name'];
            $venue->description = $_POST['description'];
            $venue->capacity = $_POST['capacity'];
            $venue->type = $_POST['type'];
            
            // Features
            $venue->features = array_filter($_POST['features'] ?? [], function($v) { return !empty(trim($v)); });

            // Fetch existing to get images if not replaced
            $existing = (new Venue())->getById($id);

            // Handle Cover Image
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                // Upload new
                $uploadDir = __DIR__ . '/../../public_html/uploads/venues/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $fileName = time() . '_' . basename($_FILES['cover_image']['name']);
                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $uploadDir . $fileName)) {
                    $venue->cover_image = '/uploads/venues/' . $fileName;
                }
            } else {
                $venue->cover_image = $existing['cover_image'];
            }

            // Handle Gallery
            $galleryPaths = $existing['gallery']; // Start with existing

            // Filter out deleted
            if (isset($_POST['delete_gallery']) && is_array($_POST['delete_gallery'])) {
                $galleryPaths = array_diff($galleryPaths, $_POST['delete_gallery']);
                // Ideally also delete file from disk, but for now just remove DB reference
            }

            if (isset($_FILES['gallery']) && is_array($_FILES['gallery']['name'])) {
                 $uploadDir = __DIR__ . '/../../public_html/uploads/venues/gallery/';
                 if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                 $count = count($_FILES['gallery']['name']);
                 for ($i = 0; $i < $count; $i++) {
                     if ($_FILES['gallery']['error'][$i] === UPLOAD_ERR_OK) {
                         $fileName = time() . '_' . $i . '_' . basename($_FILES['gallery']['name'][$i]);
                         if (move_uploaded_file($_FILES['gallery']['tmp_name'][$i], $uploadDir . $fileName)) {
                             $galleryPaths[] = '/uploads/venues/gallery/' . $fileName;
                         }
                     }
                 }
            }
            $venue->gallery = $galleryPaths; // pass full list to model which replaces simple relation rows

            if ($venue->update($id)) {
                header('Location: /admin/venues');
                exit;
            } else {
                $error = "Failed to update venue.";
                $venue = $existing; // Revert for view
                require __DIR__ . '/../../views/venues/edit.php';
            }
        }
    }

    public function delete($id) {
        Auth::requireLogin();
        (new Venue())->delete($id);
        header('Location: /admin/venues');
        exit;
    }
}
