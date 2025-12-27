<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Models\User;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$user = new User();
$email = 'admin@example.com';
$password = 'password';

if ($user->findByEmail($email)) {
    echo "User $email already exists.\n";
} else {
    $user->name = 'Admin';
    $user->email = $email;
    $user->password = $password;
    $user->role = 'admin';

    if ($user->create()) {
        echo "Admin user created successfully.\n";
    } else {
        echo "Failed to create admin user.\n";
        exit(1);
    }
}
