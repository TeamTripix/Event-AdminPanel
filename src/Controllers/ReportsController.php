<?php
namespace App\Controllers;

use App\Helpers\Auth;

class ReportsController {
    public function index() {
        Auth::requireLogin();
        
        $pageTitle = 'Reports';
        
        $reports = [
            [
                'name' => 'Monthly Sales Report',
                'type' => 'PDF',
                'date' => 'Oct 2024',
                'size' => '2.4 MB',
                'status' => 'Available'
            ],
            [
                'name' => 'User Activity Log',
                'type' => 'CSV',
                'date' => 'Sep 2024',
                'size' => '1.8 MB',
                'status' => 'Available'
            ],
            [
                'name' => 'Event Attendance',
                'type' => 'PDF',
                'date' => 'Sep 2024',
                'size' => '5.2 MB',
                'status' => 'Archived'
            ],
             [
                'name' => 'Revenue Forecast',
                'type' => 'XLSX',
                'date' => 'Q3 2024',
                'size' => '845 KB',
                'status' => 'Generating'
            ]
        ];

        require __DIR__ . '/../../views/reports/index.php';
    }
}
