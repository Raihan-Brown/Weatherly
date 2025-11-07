<?php

namespace App\Utils;

class AuthMiddleware {
    
    /**
     * Memeriksa apakah user sudah login. Jika belum, redirect ke halaman login.
     */
    public static function check(): void {
        if (!isset($_SESSION['user_id'])) {
            // Jika belum login, simpan pesan error
            $_SESSION['error_message'] = 'Anda harus login untuk mengakses halaman ini.';
            
            // Redirect ke halaman login
            header('Location: /login');
            exit();
        }
    }
}