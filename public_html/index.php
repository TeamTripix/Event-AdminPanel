<?php
// Production-ready error handling
// For production: errors are logged, not displayed
// For development: errors are displayed
$isProduction = ($_ENV['APP_ENV'] ?? 'development') === 'production';

if ($isProduction) {
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

// Support both local development and production deployment
// Local: vendor is at ../ 
// Production (Hostinger): vendor is at ../project_core/
if (file_exists(__DIR__ . '/../project_core/vendor/autoload.php')) {
    require_once __DIR__ . '/../project_core/vendor/autoload.php';
} else {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// Handle PHP built-in server static files
if (php_sapi_name() === 'cli-server') {
    $url = parse_url($_SERVER['REQUEST_URI']);
    $file = __DIR__ . $url['path'];
    if (is_file($file)) {
        return false;
    }
}

use Dotenv\Dotenv;
use App\Config\Database;

// Load environment variables from appropriate location
// Production (Hostinger): .env is at ../project_core/
// Local: .env is at ../
if (file_exists(__DIR__ . '/../project_core/.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../project_core/');
} else {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
}
$dotenv->safeLoad();

// Basic Router (Simple implementation for now)
$request = $_SERVER['REQUEST_URI'];
$basePath = '/'; 

// Remove query string
$requestMain = strtok($request, '?');

// Routing Logic
if ($requestMain == '/' || $requestMain == '') {
    // Public Home
    (new \App\Controllers\HomeController())->index(); 
}
elseif (preg_match('#^/virtual-tour/gallery/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\VirtualTourController())->gallery($matches[1]);
}
elseif ($requestMain == '/virtual-tour') {
    (new \App\Controllers\VirtualTourController())->index();
}
elseif ($requestMain == '/about') {
    (new \App\Controllers\PageController())->about();
}
elseif ($requestMain == '/contact') {
    (new \App\Controllers\PageController())->contact();
}
elseif ($requestMain == '/calendar') {
    (new \App\Controllers\PublicEventController())->calendar();
}
elseif (preg_match('#^/events/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\PublicEventController())->show($matches[1]);
} 
elseif (preg_match('#^/events/(\d+)/pay$#', $requestMain, $matches)) {
    (new \App\Controllers\PublicEventController())->initiatePayment($matches[1]);
}
elseif (preg_match('#^/events/(\d+)/pay-success$#', $requestMain, $matches)) {
    (new \App\Controllers\PublicEventController())->paySuccess($matches[1]);
}
elseif (preg_match('#^/events/(\d+)/pay-cancel$#', $requestMain, $matches)) {
    (new \App\Controllers\PublicEventController())->payCancel($matches[1]);
}
elseif (preg_match('#^/events/(\d+)/book$#', $requestMain, $matches)) {
    (new \App\Controllers\PublicEventController())->book($matches[1]);
}
elseif ($requestMain == '/login') {
    (new \App\Controllers\AuthController())->login();
}
elseif ($requestMain == '/logout') {
    (new \App\Controllers\AuthController())->logout();
}
elseif ($requestMain == '/api/events') {
    (new \App\Controllers\PublicEventController())->getEventsJson();
}
// Admin Routes
elseif ($requestMain == '/admin' || $requestMain == '/dashboard' || $requestMain == '/admin/dashboard') {
    (new \App\Controllers\DashboardController())->index();
}
elseif ($requestMain == '/admin/events') {
    (new \App\Controllers\EventController())->index();
}
elseif ($requestMain == '/admin/events/create') {
    (new \App\Controllers\EventController())->create();
}
elseif (preg_match('#^/admin/events/edit/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\EventController())->edit($matches[1]);
}
elseif (preg_match('#^/admin/events/update/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\EventController())->update($matches[1]);
}
elseif (preg_match('#^/admin/events/delete/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\EventController())->delete($matches[1]);
}
elseif ($requestMain == '/admin/users') {
    (new \App\Controllers\UserController())->index();
}
elseif ($requestMain == '/admin/users/create') {
    (new \App\Controllers\UserController())->create();
}
elseif (preg_match('#^/admin/users/delete/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\UserController())->delete($matches[1]);
}
elseif ($requestMain == '/admin/analytics') {
    (new \App\Controllers\AnalyticsController())->index();
}
elseif ($requestMain == '/admin/calendar') {
    (new \App\Controllers\CalendarController())->index();
}
elseif ($requestMain == '/admin/reports') {
    (new \App\Controllers\ReportsController())->index();
}
elseif ($requestMain == '/admin/settings') {
    (new \App\Controllers\SettingsController())->index();
}
// Terms Routes
elseif ($requestMain == '/admin/terms') {
    (new \App\Controllers\TermController())->index();
}
elseif ($requestMain == '/admin/terms/create') {
    (new \App\Controllers\TermController())->create();
}
elseif (preg_match('#^/admin/terms/edit/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\TermController())->edit($matches[1]);
}
elseif (preg_match('#^/admin/terms/delete/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\TermController())->delete($matches[1]);
}
// Liability Routes
elseif ($requestMain == '/admin/liabilities') {
    (new \App\Controllers\LiabilityController())->index();
}
elseif ($requestMain == '/admin/liabilities/create') {
    (new \App\Controllers\LiabilityController())->create();
}
elseif (preg_match('#^/admin/liabilities/edit/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\LiabilityController())->edit($matches[1]);
}
elseif (preg_match('#^/admin/liabilities/delete/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\LiabilityController())->delete($matches[1]);
}
// Venues
elseif ($requestMain == '/admin/venues') {
    (new \App\Controllers\VenueController())->index();
}
elseif ($requestMain == '/admin/venues/create') {
    (new \App\Controllers\VenueController())->create();
}
elseif (preg_match('#^/admin/venues/edit/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\VenueController())->edit($matches[1]);
}
elseif (preg_match('#^/admin/venues/delete/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\VenueController())->delete($matches[1]);
}
// System Reset
elseif ($requestMain == '/admin/system/reset') {
    (new \App\Controllers\SystemResetController())->reset();
}
// Newsletter Routes
elseif ($requestMain == '/newsletter/subscribe') {
    (new \App\Controllers\NewsletterController())->subscribe();
}
elseif ($requestMain == '/admin/newsletters') {
    (new \App\Controllers\NewsletterController())->index();
}
elseif ($requestMain == '/admin/newsletters/send') {
    (new \App\Controllers\NewsletterController())->sendBulkEmail();
}
elseif (preg_match('#^/admin/newsletters/delete/(\d+)$#', $requestMain, $matches)) {
    (new \App\Controllers\NewsletterController())->delete($matches[1]);
}
// Add more routes as needed
else {
    http_response_code(404);
    echo "404 Not Found";
}
