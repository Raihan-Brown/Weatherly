<?php

namespace App\Controllers;

use App\Config\Database;
use App\Services\CsvExporter;
use App\Utils\AuthMiddleware;

/**
 * Class ReportController
 * Menangani permintaan download laporan.
 */
class ReportController {

    public function __construct() {
        AuthMiddleware::check(); // Pastikan user login
    }

    /**
     * Memicu download laporan aktivitas dalam format CSV.
     */
    public function downloadActivityReport(): void {
        $db = Database::getConnection();
        $userId = $_SESSION['user_id'];
        
        $exporter = new CsvExporter($db, $userId);
        
        // Service akan menangani header, streaming, dan exit()
        $exporter->generateActivityReport();
    }
}