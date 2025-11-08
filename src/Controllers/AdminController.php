<?php

namespace App\Controllers;

use App\Config\Database;
use App\Utils\View;
use App\Utils\AdminMiddleware;      // Panggil penjaga Admin
use App\Services\WeatherApiClient;  // Butuh untuk cek cuaca
use App\Services\NotificationService; // Butuh untuk kirim notif
use App\Services\CacheService;
use App\Models\User;
use App\Models\Location;

class AdminController {

    private PDO $db;

    public function __construct() {
        // PENTING: Lindungi seluruh controller ini
        AdminMiddleware::check(); 
        $this->db = Database::getConnection();
    }

    /**
     * Menampilkan halaman dashboard admin.
     */
    public function index(): void {
        View::render('admin/index', [
            'success_message' => $_SESSION['success_message'] ?? null,
            'error_message' => $_SESSION['error_message'] ?? null,
            'username' => $_SESSION['username']
        ]);
        unset($_SESSION['success_message'], $_SESSION['error_message']);
    }

    /**
     * Memicu pengecekan cuaca buruk DAN mengirim notifikasi.
     * Ini adalah inti dari demo Fitur #7.
     */
    public function triggerNotifications(): void {
        try {
            // Inisialisasi semua service yang dibutuhkan
            $cacheService = new CacheService($this->db, 600);
            $weatherApi = new WeatherApiClient($cacheService);
            $notificationService = new NotificationService($this->db);
            
            $userModel = new User($this->db);
            $locationModel = new Location($this->db);

            // 1. Ambil SEMUA user (di aplikasi nyata, ini butuh antrian/queue)
            $users = $userModel->findAll(); // (Kita perlu buat fungsi ini di UserModel)

            $notifCount = 0;
            
            foreach ($users as $user) {
                // 2. Ambil lokasi favorit pertama user
                $location = $locationModel->findByUserId($user['id'])[0] ?? null;
                
                if (!$location) {
                    continue; // Lewati user tanpa lokasi
                }

                // 3. Cek cuaca di lokasi user
                $weatherData = $weatherApi->getWeatherData($location['latitude'], $location['longitude']);
                
                // 4. Cek apakah ada peringatan (alerts)
                $alerts = $weatherData['alerts'] ?? [];
                
                if (!empty($alerts)) {
                    // 5. Ada cuaca buruk! Kirim notifikasi.
                    $alertEvent = $alerts[0]['event'];
                    $alertDesc = $alerts[0]['description'];
                    
                    $title = "🚨 Peringatan Cuaca: $alertEvent";
                    $body = "Peringatan cuaca untuk {$location['city_name']}: $alertDesc. Harap berhati-hati!";
                    
                    $notificationService->sendNotification($user['id'], $title, $body, '/');
                    $notifCount++;
                }
            }

            $_SESSION['success_message'] = "Pengecekan selesai. $notifCount notifikasi peringatan telah dikirim.";

        } catch (\Exception $e) {
            $_SESSION['error_message'] = "Terjadi error: " . $e->getMessage();
        }

        header('Location: /admin');
        exit();
    }
}