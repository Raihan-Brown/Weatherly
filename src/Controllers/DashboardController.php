<?php

namespace App\Controllers;

use App\Config\Database;
use App\Models\User;
use App\Models\Location;
use App\Utils\View;
use App\Utils\AuthMiddleware;
use App\Services\WeatherApiClient;
use App\Services\CacheService;
use App\Services\AnalyticsService;
use Exception;
use DateTime; // <-- TAMBAHKAN

class DashboardController {

    private User $userModel;
    private ?WeatherApiClient $weatherApi;
    private Location $locationModel;
    private AnalyticsService $analyticsService;
    private int $userId;

    public function __construct() {
        AuthMiddleware::check();
        $db = Database::getConnection();
        $this->userId = $_SESSION['user_id'];
        
        $this->userModel = new User($db);
        $this->locationModel = new Location($db);
        $this->analyticsService = new AnalyticsService($db, $this->userId);

        $cacheService = new CacheService($db, 600); // Cache 10 menit
        
        try {
            $this->weatherApi = new WeatherApiClient($cacheService);
        } catch (Exception $e) {
            error_log("Error API Client: " . $e->getMessage());
            $this->weatherApi = null; 
        }
    }

    /**
     * Menampilkan halaman dashboard utama.
     */
    public function index(): void {
        $user = $this->userModel->findById($this->userId);

        // --- Ambil Lokasi Default (Logika tidak berubah) ---
        $defaultLocation = $this->locationModel->findByUserId($this->userId)[0] ?? null;

        if ($defaultLocation) {
            $defaultLat = $defaultLocation['latitude'];
            $defaultLon = $defaultLocation['longitude'];
            $locationName = $defaultLocation['city_name'];
        } else {
            $defaultLat = -6.2088; // Jakarta
            $defaultLon = 106.8456;
            $locationName = "Jakarta (Default)"; 
        }

        // --- LOGIKA PENGAMBILAN CUACA BARU ---
        $currentWeather = null;
        $dailyForecast = [];
        $weatherAlert = null; // API Gratis tidak mendukung alert

        if ($this->weatherApi) {
            // Panggilan API #1: Cuaca Saat Ini
            $currentWeather = $this->weatherApi->getCurrentWeather($defaultLat, $defaultLon);
            
            // Panggilan API #2: Prakiraan 5 Hari
            $forecastData = $this->weatherApi->getForecast($defaultLat, $defaultLon);
            
            if ($forecastData && isset($forecastData['list'])) {
                // Proses data 40 item (per 3 jam) menjadi 5 item (per hari)
                $dailyForecast = $this->processDailyForecast($forecastData['list']);
            }
        }
        
        $analysisData = $this->analyticsService->getDashboardSummary();
        $analysisData['outdoor_percentage'] = $analysisData['outdoor_percentage'] !== 'N/A' 
            ? round((float) $analysisData['outdoor_percentage']) 
            : 0;

        View::render('dashboard/index', [
            'username' => $user['username'] ?? 'User',
            'role' => $user['role'] ?? 'user',
            'locationName' => $locationName,
            'currentWeather' => $currentWeather, // Data dari API baru
            'dailyForecast' => $dailyForecast, // Data 5 hari yang sudah diproses
            'weatherAlert' => $weatherAlert, // Selalu null
            'analysis' => $analysisData
        ]);
    }

    /**
     * FUNGSI HELPER BARU
     * Mengubah data 40 item (per 3 jam) menjadi 5 item (per hari).
     * Kita ambil data cuaca pada jam 12:00 siang setiap hari sebagai representasi harian.
     */
    private function processDailyForecast(array $forecastList): array {
        $dailyData = [];
        foreach ($forecastList as $forecast) {
            $date = new DateTime($forecast['dt_txt']);
            $day = $date->format('Y-m-d');
            $hour = $date->format('H');

            // Hanya ambil data jam 12:00 siang
            if ($hour == '12') {
                // Struktur data ini dibuat agar mirip dengan data 'daily'
                // dari API lama, sehingga view tidak perlu banyak berubah.
                $dailyData[] = [
                    'dt' => $forecast['dt'],
                    'temp' => [
                        'day' => $forecast['main']['temp']
                    ],
                    'weather' => $forecast['weather']
                ];
            }
        }
        
        // Jika tidak ada data jam 12 siang (misal API baru dipanggil jam 1 malam)
        // Ambil data pertama sebagai fallback hari ini
        if (empty($dailyData) && !empty($forecastList)) {
             $dailyData[] = [
                    'dt' => $forecastList[0]['dt'],
                    'temp' => [
                        'day' => $forecastList[0]['main']['temp']
                    ],
                    'weather' => $forecastList[0]['weather']
                ];
        }

        return $dailyData;
    }
}