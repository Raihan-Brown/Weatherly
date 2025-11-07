<?php

namespace App\Controllers;

use App\Config\Database;
use App\Models\User;
use App\Utils\View;
use App\Utils\AuthMiddleware; 
use App\Services\WeatherApiClient; // BARU
use App\Services\CacheService;     // BARU

class DashboardController {

    private User $userModel;
    private WeatherApiClient $weatherApi;

    public function __construct() {
        AuthMiddleware::check(); // Lindungi halaman
        $db = Database::getConnection();
        $this->userModel = new User($db);
        
        // Inisialisasi CacheService (TTL 10 menit = 600 detik)
        $cacheService = new CacheService($db, 600); 
        
        // Inisialisasi WeatherApiClient
        try {
            $this->weatherApi = new WeatherApiClient($cacheService);
        } catch (\Exception $e) {
            // Jika API Key hilang, beri error
            error_log("Error API Client: " . $e->getMessage());
            // Kita tetap lanjutkan tapi set data cuaca jadi null
            $this->weatherApi = null; 
        }
    }

    /**
     * Menampilkan halaman dashboard utama.
     */
    public function index(): void {
        $userId = $_SESSION['user_id'];
        $user = $this->userModel->findById($userId);

        // --- Data Cuaca (Sementara menggunakan Jakarta) ---
        // Nanti akan diambil dari Lokasi Favorit default user
        $defaultLat = -6.2088; // Jakarta Latitude
        $defaultLon = 106.8456; // Jakarta Longitude
        $locationName = "Jakarta"; 

        $weatherData = null;
        if ($this->weatherApi) {
            $weatherData = $this->weatherApi->getWeatherData($defaultLat, $defaultLon);
        }
        
        $currentWeather = $weatherData['current'] ?? null;
        $dailyForecast = $weatherData['daily'] ?? [];
        
        // --- Data Dummy Analitik (Nanti akan diisi AnalyticsService) ---
        // Contoh data yang akan ditampilkan di card
        $analysisData = [
            'outdoor_percentage' => '75%',
            'suitable_day' => 'Jumat',
            'location_count' => 2
        ];
        
        View::render('dashboard/index', [
            'username' => $user['username'] ?? 'User',
            'role' => $user['role'] ?? 'user',
            'locationName' => $locationName,
            'currentWeather' => $currentWeather,
            'dailyForecast' => $dailyForecast,
            'analysis' => $analysisData
        ]);
    }
}