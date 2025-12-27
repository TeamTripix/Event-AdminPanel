<?php
namespace App\Controllers;

use App\Models\Liability;
use App\Helpers\Auth;

class LiabilityController {
    public function index() {
        Auth::requireLogin();
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        if ($limit < 1) $limit = 10;
        $offset = ($page - 1) * $limit;
        
        // Handle search
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        $search = !empty($search) ? $search : null;

        $liabilityModel = new Liability();
        
        // Get total count (with search filter if applicable)
        $totalLiabilities = $liabilityModel->count($search);
        $totalPages = ceil($totalLiabilities / $limit);
        
        // Get paginated liabilities (with search filter if applicable)
        $stmt = $liabilityModel->getPaginated($limit, $offset, $search);
        $liabilities = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        require __DIR__ . '/../../views/liabilities/list.php';
    }

    public function create() {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $liability = new Liability();
            $liability->name = $_POST['name'];
            $liability->description = $_POST['description'];
            $liability->is_active = isset($_POST['is_active']);

            if ($liability->create()) {
                header('Location: /admin/liabilities');
                exit;
            }
        }

        require __DIR__ . '/../../views/liabilities/create.php';
    }

    public function edit($id) {
        Auth::requireLogin();
        
        $liabilityModel = new Liability();
        $liability = $liabilityModel->getById($id);

        if (!$liability) {
            header('Location: /admin/liabilities');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $liabilityModel->name = $_POST['name'];
            $liabilityModel->description = $_POST['description'];
            $liabilityModel->is_active = isset($_POST['is_active']);

            if ($liabilityModel->update($id)) {
                header('Location: /admin/liabilities');
                exit;
            }
        }

        require __DIR__ . '/../../views/liabilities/edit.php';
    }

    public function delete($id) {
        Auth::requireLogin();
        $liability = new Liability();
        $liability->delete($id);
        header('Location: /admin/liabilities');
        exit;
    }
}
