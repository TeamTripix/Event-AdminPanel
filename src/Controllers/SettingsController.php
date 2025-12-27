<?php
namespace App\Controllers;

use App\Helpers\Auth;

class SettingsController {
    public function index() {
        Auth::requireLogin();
        
        $pageTitle = 'Settings';
        $user = Auth::user();
        
        require __DIR__ . '/../../views/settings/index.php';
    }
}
