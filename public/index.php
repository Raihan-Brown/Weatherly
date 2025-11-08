<?php

// === DAFTARKAN SEMUA CONTROLLER KITA ===
use App\Config\Config;
use App\Config\Database;
use App\Router;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\LocationController;
use App\Controllers\ActivityController;
use App\Controllers\NotificationController;
use App\Controllers\ChartController;
use App\Controllers\ReportController;
use App\Controllers\AdminController; // (BARU)

// 1. Mulai Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Load Autoloader dari Composer
require_once __DIR__ . '/../vendor/autoload.php';

// 3. Load Konfigurasi .env
try {
    Config::load(__DIR__ . '/..');
} catch (Exception $e) {
    die('Gagal memuat konfigurasi: ' . $e->getMessage());
}

// 4. Inisialisasi Database
$db = Database::getConnection();

// 5. Inisialisasi Router
$router = new Router();

// 6. Definisikan SEMUA Routes Aplikasi

// === RUTE AUTENTIKASI (Fitur #3) ===
$router->get('/login', [AuthController::class, 'showLoginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegisterForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// === RUTE DASHBOARD (Fitur #2) ===
$router->get('/', [DashboardController::class, 'index']);
$router->get('/dashboard', [DashboardController::class, 'index']);

// === RUTE CRUD LOKASI (Fitur #4) ===
$router->get('/locations', [LocationController::class, 'index']);
$router->post('/locations/store', [LocationController::class, 'store']); // (Perbaikan dari 'create' ke 'store')
$router->get('/locations/edit', [LocationController::class, 'edit']);
$router->post('/locations/update', [LocationController::class, 'update']);
$router->post('/locations/delete', [LocationController::class, 'delete']);

// === RUTE CRUD AKTIVITAS (Fitur #3) ===
$router->get('/activities', [ActivityController::class, 'index']);
$router->post('/activities/store', [ActivityController::class, 'store']); // (Perbaikan dari 'create' ke 'store')
$router->get('/activities/edit', [ActivityController::class, 'edit']);
$router->post('/activities/update', [ActivityController::class, 'update']);
$router->post('/activities/delete', [ActivityController::class, 'delete']);

// === RUTE NOTIFIKASI WEB PUSH (Fitur #7) ===
$router->post('/subscribe', [NotificationController::class, 'subscribe']);

// === RUTE API GRAFIK (Fitur #8) ===
$router->get('/api/chart-data', [ChartController::class, 'getDashboardChartData']);
$router->get('/api/chart-data/category', [ChartController::class, 'getCategoryChartData']);

// === RUTE LAPORAN CSV (Fitur #9) ===
$router->get('/reports/download/activities', [ReportController::class, 'downloadActivityReport']);

// === (BARU) RUTE HALAMAN ADMIN (Fitur #7) ===
$router->get('/admin', [AdminController::class, 'index']);
$router->post('/admin/trigger-notifications', [AdminController::class, 'triggerNotifications']);

// 7. Jalankan Router
$router->run();