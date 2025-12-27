<?php
namespace App\Controllers;

use App\Helpers\Auth;

class DashboardController {
    public function index() {
        Auth::requireLogin();
        
        // Mock Data to match React App
        $stats = [
            [
                'title' => 'Total Users',
                'value' => '1,234',
                'change' => '+12.5%',
                'trend' => 'up',
                'icon' => 'users',
                'color' => 'text-blue-500',
                'bg' => 'bg-blue-500/10'
            ],
            [
                'title' => 'Page Views',
                'value' => '45,678',
                'change' => '+8.2%',
                'trend' => 'up',
                'icon' => 'eye',
                'color' => 'text-green-500',
                'bg' => 'bg-green-500/10'
            ],
            [
                'title' => 'Reports',
                'value' => '234',
                'change' => '-3.1%',
                'trend' => 'down',
                'icon' => 'file-text',
                'color' => 'text-purple-500',
                'bg' => 'bg-purple-500/10'
            ],
            [
                'title' => 'Conversion',
                'value' => '4.8%',
                'change' => '+1.7%',
                'trend' => 'up',
                'icon' => 'bar-chart-3',
                'color' => 'text-orange-500',
                'bg' => 'bg-orange-500/10'
            ]
        ];

        $activities = [
            [
                'user' => 'John Doe',
                'action' => 'added new user',
                'target' => 'Sarah Smith',
                'time' => '2 minutes ago',
                'icon' => 'user-plus',
                'color' => 'text-blue-500',
                'status' => 'success',
                'initial' => 'J'
            ],
            [
                'user' => 'Admin',
                'action' => 'updated system',
                'target' => 'Settings',
                'time' => '15 minutes ago',
                'icon' => 'settings',
                'color' => 'text-purple-500',
                'status' => 'info',
                'initial' => 'A'
            ],
            [
                'user' => 'Jane Wilson',
                'action' => 'downloaded report',
                'target' => 'Monthly Analytics',
                'time' => '1 hour ago',
                'icon' => 'download',
                'color' => 'text-green-500',
                'status' => 'success',
                'initial' => 'J'
            ],
            [
                'user' => 'System',
                'action' => 'detected issue',
                'target' => 'Database Connection',
                'time' => '3 hours ago',
                'icon' => 'alert-triangle',
                'color' => 'text-orange-500',
                'status' => 'warning',
                'initial' => 'S'
            ],
            [
                'user' => 'Robert Brown',
                'action' => 'completed task',
                'target' => 'User Migration',
                'time' => '5 hours ago',
                'icon' => 'check-circle',
                'color' => 'text-green-500',
                'status' => 'success',
                'initial' => 'R'
            ]
        ];
        
        require __DIR__ . '/../../views/dashboard/index.php';
    }
}
