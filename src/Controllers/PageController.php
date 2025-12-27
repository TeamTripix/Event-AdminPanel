<?php
namespace App\Controllers;

class PageController {
    public function about() {
        require __DIR__ . '/../../views/public/about.php';
    }

    public function contact() {
        require __DIR__ . '/../../views/public/contact.php';
    }
}
