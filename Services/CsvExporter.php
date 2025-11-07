<?php

namespace App\Services;

use PDO;
use App\Models\Activity;

/**
 * Class CsvExporter
 * Bertugas membuat dan mengirimkan file CSV.
 */
class CsvExporter {
    
    private PDO $db;
    private int $userId;
    private Activity $activityModel;

    public function __construct(PDO $db, int $userId) {
        $this->db = $db;
        $this->userId = $userId;
        $this->activityModel = new Activity($db);
    }

    /**
     * Membuat dan mengirimkan (streaming) laporan aktivitas sebagai file CSV.
     */
    public function generateActivityReport(): void {
        $filename = "laporan_aktivitas_" . date('Ymd_His') . ".csv";

        // Set header HTTP agar browser men-download file
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // Ambil data aktivitas
        $activities = $this->activityModel->findByUserId($this->userId);

        // Buka 'php://output' untuk menulis langsung ke response body
        $output = fopen('php://output', 'w');
        
        // Tulis baris Header (Judul Kolom)
        fputcsv($output, ['ID', 'Nama Aktivitas', 'Tanggal', 'Tipe', 'Status']);

        // Tulis data baris per baris
        if (!empty($activities)) {
            foreach ($activities as $activity) {
                fputcsv($output, [
                    $activity['id'],
                    $activity['activity_name'],
                    $activity['activity_date'],
                    $activity['activity_type'],
                    $activity['status']
                ]);
            }
        }
        
        fclose($output);
        exit(); // Hentikan eksekusi script
    }
}