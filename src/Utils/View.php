<?php

namespace App\Utils;

class View {
    /**
     * Render sebuah view dengan data yang diberikan.
     *
     * @param string $viewName Nama file view (tanpa ekstensi .php)
     * @param array $data Data yang akan dilewatkan ke view
     */
    public static function render(string $viewName, array $data = []): void {
        // Ekstrak data agar variabel bisa langsung diakses di view
        extract($data);

        // Path ke folder Views
        $viewPath = __DIR__ . '/../Views/' . $viewName . '.php';

        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("View '$viewName' tidak ditemukan.");
        }
    }
}