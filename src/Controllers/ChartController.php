<?php

namespace App\Controllers;

use App\Config\Database;
use App\Services\AnalyticsService;

class ChartController {
    
    private AnalyticsService $analytics;

    public function __construct() {
        // Cek session manual, karena ini endpoint API
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Akses ditolak']);
            exit();
        }
        
        $db = Database::getConnection();
        $this->analytics = new AnalyticsService($db, $_SESSION['user_id']);
    }

    /**
     * Menyediakan data untuk grafik time-series di dashboard.
     */
    public function getDashboardChartData(): void {
        header('Content-Type: application/json');
        $data = $this->analytics->getChartDataTimeSeries();
        echo json_encode($data);
        exit();
    }

    /**
     * (INI YANG DIPERBARUI)
     * BARU: Menyediakan data untuk grafik kategori (pie)
     */
    public function getCategoryChartData(): void {
        header('Content-Type: application/json');
        // Panggil metode baru dari AnalyticsService
        $data = $this->analytics->getChartDataCategory(); 
        echo json_encode($data);
        exit();
    }
}