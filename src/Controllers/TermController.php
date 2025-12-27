<?php
namespace App\Controllers;

use App\Models\Term;
use App\Helpers\Auth;

class TermController {
    public function index() {
        Auth::requireLogin();
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        if ($limit < 1) $limit = 10;
        $offset = ($page - 1) * $limit;
        
        // Handle search
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        $search = !empty($search) ? $search : null;

        $termModel = new Term();
        
        // Get total count (with search filter if applicable)
        $totalTerms = $termModel->count($search);
        $totalPages = ceil($totalTerms / $limit);
        
        // Get paginated terms (with search filter if applicable)
        $stmt = $termModel->getPaginated($limit, $offset, $search);
        $terms = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        require __DIR__ . '/../../views/terms/list.php';
    }

    public function create() {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $term = new Term();
            $term->name = $_POST['name'];
            $term->description = $_POST['description'];
            $term->is_active = isset($_POST['is_active']);

            if ($term->create()) {
                header('Location: /admin/terms');
                exit;
            }
        }

        require __DIR__ . '/../../views/terms/create.php';
    }

    public function edit($id) {
        Auth::requireLogin();
        
        $termModel = new Term();
        $term = $termModel->getById($id);

        if (!$term) {
            header('Location: /admin/terms');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $termModel->name = $_POST['name'];
            $termModel->description = $_POST['description'];
            $termModel->is_active = isset($_POST['is_active']);

            if ($termModel->update($id)) {
                header('Location: /admin/terms');
                exit;
            }
        }

        require __DIR__ . '/../../views/terms/edit.php';
    }

    public function delete($id) {
        Auth::requireLogin();
        $term = new Term();
        $term->delete($id);
        header('Location: /admin/terms');
        exit;
    }
}
