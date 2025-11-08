<?php

namespace App\Utils;

/**
 * Class AdminMiddleware
 * Memeriksa apakah user adalah admin.
 */
class AdminMiddleware {
    
    /**
     * Memeriksa apakah user adalah admin. Jika bukan, redirect ke dashboard.
     */
    public static function check(): void {
        // Panggil AuthMiddleware dulu untuk memastikan user sudah login
        AuthMiddleware::check();

        // Sekarang cek rolenya
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            // Jika bukan admin, tendang ke dashboard
            $_SESSION['error_message'] = 'Hanya admin yang dapat mengakses halaman ini.';
            header('Location: /dashboard');
            exit();
        }
    }
}