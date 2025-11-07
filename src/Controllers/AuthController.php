<?php

namespace App\Controllers;

use App\Config\Database;
use App\Models\User; // Kita akan buat User Model nanti
use App\Utils\View; // Utility untuk render view

class AuthController {

    private User $userModel;

    public function __construct() {
        $this->userModel = new User(Database::getConnection());
    }

    /**
     * Menampilkan form login.
     */
    public function showLoginForm(): void {
        View::render('auth/login');
    }

    /**
     * Memproses permintaan login.
     */
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                View::render('auth/login', ['error' => 'Email dan password harus diisi.']);
                return;
            }

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                // Login berhasil
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                header('Location: /dashboard'); // Redirect ke dashboard
                exit();
            } else {
                View::render('auth/login', ['error' => 'Email atau password salah.']);
            }
        }
    }

    /**
     * Menampilkan form registrasi.
     */
    public function showRegisterForm(): void {
        View::render('auth/register');
    }

    /**
     * Memproses permintaan registrasi.
     */
    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            $errors = [];

            if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
                $errors[] = 'Semua kolom harus diisi.';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Format email tidak valid.';
            }

            if (strlen($password) < 6) {
                $errors[] = 'Password minimal 6 karakter.';
            }

            if ($password !== $confirmPassword) {
                $errors[] = 'Konfirmasi password tidak cocok.';
            }

            if ($this->userModel->findByEmail($email)) {
                $errors[] = 'Email sudah terdaftar.';
            }
            
            if ($this->userModel->findByUsername($username)) {
                $errors[] = 'Username sudah terdaftar.';
            }

            if (empty($errors)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                if ($this->userModel->create($username, $email, $hashedPassword)) {
                    $_SESSION['success_message'] = 'Registrasi berhasil! Silakan login.';
                    header('Location: /login');
                    exit();
                } else {
                    $errors[] = 'Gagal menyimpan data pengguna. Coba lagi.';
                }
            }
            
            View::render('auth/register', ['errors' => $errors, 'old_input' => $_POST]);
        }
    }

    /**
     * Memproses permintaan logout.
     */
    public function logout(): void {
        session_unset();
        session_destroy();
        header('Location: /login');
        exit();
    }
}