<?php

namespace App\Controllers;

use App\Config\Database;
use App\Models\Activity;
use App\Models\Location;
use App\Services\WeatherApiClient;
use App\Services\CacheService;
use App\Utils\View;
use App\Utils\AuthMiddleware;
use DateTime;

class ActivityController {
    
    private \PDO $db;
    private Activity $activityModel;
    private Location $locationModel;
    private ?WeatherApiClient $weatherApi; // <-- Boleh null
    private int $userId;

    public function __construct() {
        AuthMiddleware::check();
        
        $this->db = Database::getConnection();
        $this->activityModel = new Activity($this->db);
        $this->locationModel = new Location($this->db);
        $this->userId = $_SESSION['user_id'];

        $cacheService = new CacheService($this->db, 600);
        try {
            $this->weatherApi = new WeatherApiClient($cacheService);
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Koneksi API Cuaca Gagal: ' . $e->getMessage();
            $this->weatherApi = null;
        }
    }

    /**
     * Menampilkan daftar aktivitas + form tambah.
     * LOGIKA DIAMBIL ULANG
     */
    public function index(): void {
        $activities = $this->activityModel->findByUserId($this->userId);
        $defaultLocation = $this->locationModel->findByUserId($this->userId)[0] ?? null;

        $activitiesWithSaran = [];
        if ($defaultLocation && $this->weatherApi) {
            // PANGGIL FUNGSI API BARU
            $forecastData = $this->weatherApi->getForecast(
                $defaultLocation['latitude'], 
                $defaultLocation['longitude']
            );
            $forecastList = $forecastData['list'] ?? [];

            foreach ($activities as $activity) {
                if ($activity['status'] === 'planned' && $activity['activity_type'] === 'outdoor') {
                    // PANGGIL LOGIKA SARAN BARU
                    $activity['saran'] = $this->getWeatherSaran($activity['activity_date'], $forecastList);
                } else {
                    $activity['saran'] = null;
                }
                $activitiesWithSaran[] = $activity;
            }
        } else {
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
     * DITULIS ULANG TOTAL UNTUK API 5 HARI / 3 JAM
     */
    private function getWeatherSaran(string $activityDate, array $forecastList): ?array {
        $today = new DateTime('today');
        $date = new DateTime($activityDate);
        $diffDays = $today->diff($date)->days;

        if ($date < $today) {
            return ['text' => 'Sudah Lewat', 'color' => 'text-gray-500'];
        }
        
        // API Gratis hanya memberi prakiraan 5 hari
        if ($diffDays > 4) {
            return ['text' => 'Prakiraan (5 hari) belum tersedia', 'color' => 'text-gray-500'];
        }

        // Cari prakiraan yang paling mendekati jam 12 siang pada hari H
        $targetForecast = null;
        $targetDateStr = $date->format('Y-m-d');

        foreach ($forecastList as $forecast) {
            // Cek apakah tanggalnya cocok
            if (strpos($forecast['dt_txt'], $targetDateStr) !== false) {
                // Ambil data jam 12 siang jika ada
                if (strpos($forecast['dt_txt'], '12:00:00') !== false) {
                    $targetForecast = $forecast;
                    break; // Ditemukan
                }
                // Jika tidak ada, simpan saja yang pertama ditemukan
                if ($targetForecast === null) {
                    $targetForecast = $forecast;
                }
            }
        }

        if (!$targetForecast) {
            return ['text' => 'Prakiraan tidak ditemukan', 'color' => 'text-gray-500'];
        }

        $weatherCode = $targetForecast['weather'][0]['id'] ?? 800;

        // Logika Saran Sederhana (Sama seperti sebelumnya)
        // 8xx = Cerah/Berawan (Bagus)
        // 7xx = Kabut/Asap (Hati-hati)
        // 5xx, 3xx, 2xx = Hujan/Badai (Buruk)
        
        if ($weatherCode >= 800) { // Cerah / Berawan
            return ['text' => 'Cuaca Cerah!', 'color' => 'text-green-500'];
        } elseif ($weatherCode >= 700) { // Kabut
             return ['text' => 'Hati-hati (Kabut)', 'color' => 'text-yellow-500'];
        } elseif ($weatherCode >= 200) { // Hujan, Gerimis, Badai
             return ['text' => 'Resiko Hujan/Badai', 'color' => 'text-red-500'];
        }
        
        return ['text' => 'Periksa Cuaca', 'color' => 'text-gray-500'];
    }


    /**
     * Menyimpan aktivitas baru (Create).
     * (TIDAK ADA PERUBAHAN)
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
     * (TIDAK ADA PERUBAHAN)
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
     * (TIDAK ADA PERUBAHAN)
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
     * (TIDAK ADA PERUBAHAN)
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