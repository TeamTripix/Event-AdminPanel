<?php
namespace App\Controllers;

use App\Config\Database;
use PDO;
use Exception;

class SystemResetController {
    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function reset() {
        // 1. Security Check
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method Not Allowed. Use POST.']);
            return;
        }

        $resetKey = $_ENV['SYSTEM_RESET_KEY'] ?? null;
        $providedKey = $_POST['reset_key'] ?? $_SERVER['HTTP_X_RESET_KEY'] ?? null;

        if (!$resetKey || $providedKey !== $resetKey) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Unauthorized. Invalid or missing reset key.']);
            return;
        }

        try {
            // 2. Clear Database Data
            $this->truncateTables();

            // 3. Clear Files
            if (isset($_POST['nuclear_option']) && $_POST['nuclear_option'] === 'true') {
                $this->wipeCodebase();
                echo json_encode(['success' => true, 'message' => 'System NUCLEAR RESET successful. All data and codebase cleared (uploads folder preserved).']);
            } else {
                $this->clearUploads();
                echo json_encode(['success' => true, 'message' => 'System successfully reset. All data and uploads cleared.']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error during reset: ' . $e->getMessage()]);
        }
    }

    private function wipeCodebase() {
        // Project root is usually one level up from src or public_html
        $projectRoot = realpath(__DIR__ . '/../../');
        $uploadsDir = realpath(__DIR__ . '/../../public_html/uploads');
        
        if (!$projectRoot || !is_dir($projectRoot)) {
            throw new Exception("Could not determine project root.");
        }

        // We delete everything EXCEPT the uploads folder
        $this->deleteDirectoryContents($projectRoot, false, $uploadsDir);
    }

    private function truncateTables() {
        // Get all tables in the current database
        $stmt = $this->db->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Disable foreign key checks to allow truncation
        $this->db->exec("SET FOREIGN_KEY_CHECKS = 0");

        foreach ($tables as $table) {
            // Optional: Skip specific tables if needed (e.g., users if you want to keep admin account)
            // For now, as per "delete all data", we truncate all.
            $this->db->exec("TRUNCATE TABLE `$table`");
        }

        // Re-enable foreign key checks
        $this->db->exec("SET FOREIGN_KEY_CHECKS = 1");
    }

    private function clearUploads() {
        $uploadsDir = __DIR__ . '/../../public_html/uploads';
        
        if (!is_dir($uploadsDir)) {
            return;
        }

        $this->deleteDirectoryContents($uploadsDir, false);
    }

    private function deleteDirectoryContents($dir, $deleteSelf = false, $excludePath = null) {
        $realDir = realpath($dir);
        if ($excludePath && $realDir === realpath($excludePath)) {
            return; // Skip the excluded directory
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . DIRECTORY_SEPARATOR . $file;
            $realPath = realpath($path);

            if ($excludePath && $realPath === realpath($excludePath)) {
                continue; // Skip the excluded folder/file
            }

            if (is_dir($path)) {
                $this->deleteDirectoryContents($path, true, $excludePath);
            } else {
                @unlink($path);
            }
        }
        
        if ($deleteSelf && (!$excludePath || $realDir !== realpath($excludePath))) {
            @rmdir($dir);
        }
    }
}
