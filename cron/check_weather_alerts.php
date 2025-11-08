<?php

// File ini harus dijalankan secara periodik oleh server (misal: setiap jam)
// Ini adalah pengganti fitur 'alerts' yang hilang dari API gratis.

echo "Memulai Pengecekan Cuaca Buruk (Logika Manual)...\n";

// 1. Bootstrap Aplikasi
// Pastikan path ini benar dari lokasi file cron Anda
require_once __DIR__ . '/../vendor/autoload.php';
use App\Config\Config;
use App\Config\Database;
use App\Models\User;
use App\Models\Location;
use App\Services\WeatherApiClient;
use App\Services\CacheService;
use App\Services\NotificationService;

try {
    Config::load(__DIR__ . '/..');
} catch (Exception $e) {
    die('Gagal memuat konfigurasi: ' . $e->getMessage());
}

// 2. Inisialisasi Servis
$db = Database::getConnection();
$userModel = new User($db);
$locationModel = new Location($db);
// Cache 1 jam untuk cron
$cacheService = new CacheService($db, 3600); 
$weatherApi = new WeatherApiClient($cacheService);
$notificationService = new NotificationService($db);

// 3. Ambil semua user
$users = $db->query("SELECT id, username, email FROM users")->fetchAll(PDO::FETCH_ASSOC);

if (empty($users)) {
    echo "Tidak ada user untuk diperiksa.\n";
    exit;
}

echo "Menemukan " . count($users) . " user. Memeriksa lokasi...\n";

foreach ($users as $user) {
    $userId = $user['id'];
    echo "--- Memeriksa User ID: $userId ({$user['username']}) ---\n";
    
    $locations = $locationModel->findByUserId($userId);
    if (empty($locations)) {
        echo "User ID: $userId tidak punya lokasi favorit. Dilewati.\n";
        continue;
    }

    foreach ($locations as $location) {
        echo "Memeriksa lokasi: {$location['city_name']}...\n";
        
        try {
            // PANGGIL API BARU (5-day forecast)
            $forecastData = $weatherApi->getForecast($location['latitude'], $location['longitude']);

            if (!$forecastData || empty($forecastData['list'])) {
                echo "Gagal mengambil data prakiraan untuk {$location['city_name']}.\n";
                continue;
            }

            // 4. LOGIKA ALERT MANUAL
            // Cek 8 prakiraan ke depan (8 * 3 jam = 24 jam)
            $forecastsToCheck = array_slice($forecastData['list'], 0, 8);
            
            $alertMessage = checkForecastForAlerts($forecastsToCheck);

            if ($alertMessage) {
                $title = "🚨 Peringatan Cuaca - {$location['city_name']}";
                $body = "Prakiraan cuaca buruk dalam 24 jam ke depan di {$location['city_name']}: $alertMessage";
                
                echo "MENGIRIM NOTIFIKASI ke User ID $userId: $body\n";
                
                // 5. Kirim Notifikasi (Email atau Push)
                $notificationService->sendNotification($userId, $title, $body, '/');
            } else {
                echo "Aman, tidak ada cuaca buruk terdeteksi untuk {$location['city_name']}.\n";
            }

        } catch (Exception $e) {
            error_log("Gagal mengambil data cuaca untuk location_id {$location['id']}: " . $e->getMessage());
        }
        
        sleep(1); // Jeda 1 detik agar tidak membanjiri API
    }
}

/**
 * Helper function untuk memeriksa daftar prakiraan cuaca.
 * Mengembalikan string pesan jika ada cuaca buruk.
 * * Kode Cuaca OpenWeatherMap:
 * 2xx = Badai (Thunderstorm)
 * 3xx = Gerimis (Drizzle)
 * 5xx = Hujan (Rain) - kita cari 502, 503, 504 (Hujan deras)
 * 6xx = Salju (Snow)
 * 7xx = Kabut, Asap, dll. (Atmosphere) - kita cari 781 (Tornado)
 * 800 = Cerah
 * 80x = Berawan
 */
function checkForecastForAlerts(array $forecasts): ?string {
    foreach ($forecasts as $forecast) {
        $weatherCode = $forecast['weather'][0]['id'] ?? 800;
        $description = $forecast['weather'][0]['description'] ?? 'Cerah';
        $time = (new DateTime($forecast['dt_txt']))->format('H:i');

        // Kategori 1: Badai (Paling Berbahaya)
        if ($weatherCode >= 200 && $weatherCode < 300) {
            return "Badai Petir ($description) sekitar jam $time.";
        }
        
        // Kategori 2: Tornado / Angin Ribut
        if ($weatherCode == 781) {
             return "Tornado / Angin Ribut terdeteksi sekitar jam $time.";
        }

        // Kategori 3: Hujan Sangat Lebat
        if ($weatherCode >= 502 && $weatherCode <= 504) {
             return "Hujan Sangat Lebat ($description) sekitar jam $time.";
        }
        
        // Kategori 4: Salju Lebat (jika relevan)
        if ($weatherCode >= 601 && $weatherCode <= 622) {
             return "Salju Lebat ($description) sekitar jam $time.";
        }
    }
    
    return null; // Aman
}

echo "Pengecekan Cuaca Buruk Selesai.\n";