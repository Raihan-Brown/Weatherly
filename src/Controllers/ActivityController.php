<?php

namespace App\Controllers;

use App\Config\Database;
use App\Models\Activity;
use App\Models\Location; // Kita butuh ini untuk tahu lokasi user
use App\Services\WeatherApiClient;
use App\Services\CacheService;
use App\Utils\View;
use App\Utils\AuthMiddleware;
use DateTime;

class ActivityController {
    
    private PDO $db;
    private Activity $activityModel;
    private Location $locationModel;
    private WeatherApiClient $weatherApi;
    private int $userId;

    public function __construct() {
        AuthMiddleware::check(); // Lindungi
        
        $this->db = Database::getConnection();
        $this->activityModel = new Activity($this->db);
        $this->locationModel = new Location($this->db);
        $this->userId = $_SESSION['user_id'];

        $cacheService = new CacheService($this->db, 600); // Cache 10 menit
        try {
            $this->weatherApi = new WeatherApiClient($cacheService);
        } catch (\Exception $e) {
            // Tangani jika API key tidak ada
            $_SESSION['error_message'] = 'Koneksi API Cuaca Gagal: ' . $e->getMessage();
            $this->weatherApi = null;
        }
    }

    /**
     * Menampilkan daftar aktivitas + form tambah.
     * Di sinilah kita menambahkan 'saran' cuaca.
     */
    public function index(): void {
        $activities = $this->activityModel->findByUserId($this->userId);
        
        // Ambil lokasi pertama user sebagai lokasi default untuk cuaca
        // Ini adalah penyederhanaan; idealnya, user memilih lokasi saat membuat aktivitas
        $defaultLocation = $this->locationModel->findByUserId($this->userId)[0] ?? null;

        $activitiesWithSaran = [];
        if ($defaultLocation && $this->weatherApi) {
            // Ambil data prakiraan cuaca 7 hari
            $weatherData = $this->weatherApi->getWeatherData(
                $defaultLocation['latitude'], 
                $defaultLocation['longitude']
            );
            $dailyForecasts = $weatherData['daily'] ?? [];

            foreach ($activities as $activity) {
                // Beri saran hanya untuk 'planned' & 'outdoor'
                if ($activity['status'] === 'planned' && $activity['activity_type'] === 'outdoor') {
                    $activity['saran'] = $this->getWeatherSaran($activity['activity_date'], $dailyForecasts);
                } else {
                    $activity['saran'] = null;
                }
                $activitiesWithSaran[] = $activity;
            }
        } else {
            // Jika tidak ada lokasi/API, tampilkan tanpa saran
            $activitiesWithSaran = $activities;
            if (!$defaultLocation) {
                 $_SESSION['info_message'] = 'Tambahkan Lokasi Favorit terlebih dahulu untuk mendapatkan saran cuaca pada aktivitas Anda.';
            }
        }

        View::render('activities/index', [
            'activities' => $activitiesWithSaran,
            'success_message' => $_SESSION['success_message'] ?? null,
            'error_message' => $_SESSION['error_message'] ?? null,
            'info_message' => $_SESSION['info_message'] ?? null
        ]);
        
        unset($_SESSION['success_message'], $_SESSION['error_message'], $_SESSION['info_message']);
    }

    /**
     * Logika untuk memberi saran cuaca.
     * @param string $activityDate Tanggal aktivitas (YYYY-MM-DD)
     * @param array $dailyForecasts Data dari API
     * @return array [saran_teks, saran_warna (Tailwind class)]
     */
    private function getWeatherSaran(string $activityDate, array $dailyForecasts): array {
        $today = new DateTime('today');
        $date = new DateTime($activityDate);
        $diffDays = $today->diff($date)->days;

        if ($date < $today) {
            return ['text' => 'Sudah Lewat', 'color' => 'text-gray-500'];
        }
        
        // API OpenWeather (free) hanya memberi prakiraan 7 hari ke depan (index 0-7)
        if ($diffDays > 7 || !isset($dailyForecasts[$diffDays])) {
            return ['text' => 'Prakiraan belum tersedia', 'color' => 'text-gray-500'];
        }

        $forecast = $dailyForecasts[$diffDays];
        $weatherCode = $forecast['weather'][0]['id'] ?? 800; // Ambil ID cuaca
        $pop = $forecast['pop'] ?? 0; // Probability of Precipitation

        // Logika Saran Sederhana:
        // 8xx = Cerah/Berawan (Bagus)
        // 7xx = Kabut/Asap (Hati-hati)
        // 6xx = Salju (Tidak relevan di ID)
        // 5xx = Hujan (Buruk)
        // 3xx = Gerimis (Buruk)
        // 2xx = Badai (Sangat Buruk)
        
        if ($weatherCode >= 800) { // Cerah / Berawan
            return ['text' => 'Cuaca Cerah!', 'color' => 'text-green-500'];
        } elseif ($weatherCode >= 700) { // Kabut
             return ['text' => 'Hati-hati (Kabut)', 'color' => 'text-yellow-500'];
        } elseif ($weatherCode >= 500) { // Hujan
             return ['text' => 'Resiko Hujan', 'color' => 'text-red-500'];
        } elseif ($weatherCode >= 300) { // Gerimis
             return ['text' => 'Resiko Gerimis', 'color' => 'text-red-500'];
        } elseif ($weatherCode >= 200) { // Badai
             return ['text' => 'Berbahaya (Badai)!', 'color' => 'text-red-700'];
        }
        
        return ['text' => 'Periksa Cuaca', 'color' => 'text-gray-500'];
    }


    /**
     * Menyimpan aktivitas baru (Create).
     */
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $activityName = $_POST['activity_name'] ?? '';
            $activityDate = $_POST['activity_date'] ?? '';
            $activityType = $_POST['activity_type'] ?? '';

            if (empty($activityName) || empty($activityDate) || empty($activityType)) {
                $_SESSION['error_message'] = 'Semua kolom harus diisi.';
            } else {
                if ($this->activityModel->create($this->userId, $activityName, $activityDate, $activityType)) {
                    $_SESSION['success_message'] = 'Aktivitas baru berhasil ditambahkan.';
                } else {
                    $_SESSION['error_message'] = 'Gagal menambahkan aktivitas.';
                }
            }
        }
        header('Location: /activities');
        exit();
    }

    /**
     * Menampilkan form edit aktivitas.
     */
    public function edit(): void {
        $id = (int) ($_GET['id'] ?? 0);
        $activity = $this->activityModel->findById($id, $this->userId);

        if (!$activity) {
            $_SESSION['error_message'] = 'Aktivitas tidak ditemukan.';
            header('Location: /activities');
            exit();
        }

        View::render('activities/edit', [
            'activity' => $activity
        ]);
    }

    /**
     * Memperbarui aktivitas (Update).
     */
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            $activityName = $_POST['activity_name'] ?? '';
            $activityDate = $_POST['activity_date'] ?? '';
            $activityType = $_POST['activity_type'] ?? '';
            $status = $_POST['status'] ?? 'planned';

            if (empty($activityName) || empty($activityDate) || empty($activityType) || $id == 0) {
                $_SESSION['error_message'] = 'Data tidak lengkap untuk memperbarui.';
            } else {
                if ($this->activityModel->update($id, $this->userId, $activityName, $activityDate, $activityType, $status)) {
                    $_SESSION['success_message'] = 'Aktivitas berhasil diperbarui.';
                } else {
                    $_SESSION['error_message'] = 'Gagal memperbarui aktivitas.';
                }
            }
        }
        header('Location: /activities');
        exit();
    }

    /**
     * Menghapus aktivitas (Delete).
     */
    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            
            if ($this->activityModel->delete($id, $this->userId)) {
                $_SESSION['success_message'] = 'Aktivitas berhasil dihapus.';
            } else {
                $_SESSION['error_message'] = 'Gagal menghapus aktivitas.';
            }
        }
        header('Location: /activities');
        exit();
    }
}