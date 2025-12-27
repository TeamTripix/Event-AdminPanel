<?php
namespace App\Controllers;

use App\Models\User;
use App\Helpers\Auth;

class AuthController {
    public function login() {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = new User();
            if ($user->findByEmail($email)) {
                if ($user->verifyPassword($password)) {
                    Auth::login($user);
                    Auth::login($user);
                    header('Location: /admin/dashboard');
                    exit;
                } else {
                    $error = "Invalid password.";
                }
            } else {
                $error = "User not found.";
            }
        }
        
        // Render view
        require __DIR__ . '/../../views/auth/login.php';
    }

    public function logout() {
        Auth::logout();
        header('Location: /login');
        exit;
    }
}
