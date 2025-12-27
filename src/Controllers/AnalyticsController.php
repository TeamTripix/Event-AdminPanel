<?php
namespace App\Controllers;

use App\Helpers\Auth;

class AnalyticsController {
    public function index() {
        Auth::requireLogin();
        
        $pageTitle = 'Analytics';
        
        // Mock Data for Analytics
        $stats = [
             ['label' => 'Total Views', 'value' => '124.5K', 'change' => '+12%', 'trend' => 'up'],
             ['label' => 'Bounce Rate', 'value' => '42.3%', 'change' => '-2.4%', 'trend' => 'down'], // Down is good for bounce rate but we'll style it green
             ['label' => 'Session Duration', 'value' => '4m 32s', 'change' => '+14%', 'trend' => 'up'],
        ];

        require __DIR__ . '/../../views/analytics/index.php';
    }
}
