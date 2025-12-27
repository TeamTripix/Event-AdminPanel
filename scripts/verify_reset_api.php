<?php
// scripts/verify_reset_api.php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$baseUrl = $_ENV['BASE_URL'] ?? 'http://localhost:8000';
$resetKey = $_ENV['SYSTEM_RESET_KEY'] ?? 'test_key'; // For testing purpose, assume a key is set
$apiUrl = $baseUrl . '/admin/system/reset';

echo "Testing System Reset API at: $apiUrl\n";

// 1. Test GET (Should be 405)
echo "1. Testing GET request...\n";
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "HTTP Code: $httpCode | Response: $response\n\n";

// 2. Test POST without key (Should be 403)
echo "2. Testing POST without key...\n";
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "HTTP Code: $httpCode | Response: $response\n\n";

// 3. Test POST with WRONG key (Should be 403)
echo "3. Testing POST with wrong key...\n";
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, ['reset_key' => 'wrong_key']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "HTTP Code: $httpCode | Response: $response\n\n";

echo "Verification script finished. Manual trigger with correct key required for full reset test.\n";
