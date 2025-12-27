<?php
namespace App\Controllers;

use App\Models\User;
use App\Helpers\Auth;
use PDO;

class UserController {
    public function index() {
        Auth::requireAdmin();
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        if ($limit < 1) $limit = 10;
        $offset = ($page - 1) * $limit;
        
        // Handle search
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        $search = !empty($search) ? $search : null;

        $userModel = new User();
        
        // Get total count (with search filter if applicable)
        $totalUsers = $userModel->count($search);
        $totalPages = ceil($totalUsers / $limit);
        
        // Get paginated users (with search filter if applicable)
        $stmt = $userModel->getPaginated($limit, $offset, $search);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../views/users/list.php';
    }

    public function create() {
        Auth::requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = new User();
            $user->name = $_POST['name'];
            $user->email = $_POST['email'];
            $user->password = $_POST['password'];
            $user->role = $_POST['role'];
            
            if ($user->create()) {
                header('Location: /admin/users');
                exit;
            }
        }
        
        require __DIR__ . '/../../views/users/create.php';
    }

    public function delete($id) {
        Auth::requireAdmin();

        // Prevent self-deletion
        $currentUser = Auth::user();
        if ($currentUser['id'] == $id) {
            // Ideally use a flash message session here, but for now just redirect or die
            // die("You cannot delete your own account.");
             header('Location: /admin/users?error=self_delete');
             exit;
        }

        // Simple delete query for now
        $db = new \App\Config\Database();
        $conn = $db->connect();
        $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        header('Location: /admin/users');
        exit;
    }
}
