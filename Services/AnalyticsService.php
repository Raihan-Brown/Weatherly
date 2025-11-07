<?php

namespace App\Services;

use PDO;
use App\Models\Location;
use App\Models\Activity;

/**
 * Class AnalyticsService
 * Menghitung metrik dan rekomendasi untuk dashboard.
 */
class AnalyticsService {
    
    private PDO $db;
    private int $userId;
    private Location $locationModel;
    private Activity $activityModel;

    public function __construct(PDO $db, int $userId) {
        $this->db = $db;
        $this->userId = $userId;
        $this->locationModel = new Location($db);
        $this->activityModel = new Activity($db);
    }

    /**
     * Mengambil semua data ringkasan untuk card di dashboard.
     * @return array
     */
    public function getDashboardSummary(): array {
        return [
            'outdoor_percentage' => $this->calculateOutdoorPercentage(),
            'suitable_day' => $this->findBestDayForSports(),
            'location_count' => $this->countFavoriteLocations(),
            'activities_planned' => $this->countPlannedActivities() // Tambahan
        ];
    }

    /**
     * Menghitung persentase aktivitas outdoor (Req #9)
     * Berdasarkan data 7 hari terakhir di analytics_log.
     */
    private function calculateOutdoorPercentage(): string {
        $stmt = $this->db->prepare(
            "SELECT 
                COUNT(CASE WHEN activity_type = 'outdoor' THEN 1 END) as outdoor_count,
                COUNT(CASE WHEN activity_type = 'indoor' THEN 1 END) as indoor_count
             FROM analytics_log 
             WHERE user_id = :user_id AND log_date >= CURDATE() - INTERVAL 7 DAY"
        );
        $stmt->execute([':user_id' => $this->userId]);
        $counts = $stmt->fetch();

        $total = $counts['outdoor_count'] + $counts['indoor_count'];
        if ($total == 0) {
            return 'N/A'; // Belum ada data
        }

        $percentage = ($counts['outdoor_count'] / $total) * 100;
        return round($percentage) . '%';
    }

    /**
     * Mencari hari paling cocok untuk olahraga (Req #9)
     * Logika sederhana: hari dengan suhu paling ideal (misal 25-29 C) 
     * dan tidak ada aktivitas indoor di 7 hari terakhir.
     */
    private function findBestDayForSports(): string {
        $stmt = $this->db->prepare(
            "SELECT DAYNAME(log_date) as day_name 
             FROM analytics_log
             WHERE user_id = :user_id 
               AND activity_type = 'outdoor'
               AND (temp_avg BETWEEN 25 AND 29) -- Suhu ideal
               AND log_date >= CURDATE() - INTERVAL 7 DAY
             GROUP BY day_name
             ORDER BY COUNT(id) DESC
             LIMIT 1"
        );
        $stmt->execute([':user_id' => $this->userId]);
        $result = $stmt->fetch();

        return $result['day_name'] ?? 'Belum Cukup Data';
    }

    /**
     * Menghitung jumlah lokasi favorit.
     */
    private function countFavoriteLocations(): int {
        $stmt = $this->db->prepare("SELECT COUNT(id) FROM favorite_locations WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $this->userId]);
        return $stmt->fetchColumn();
    }

    /**
     * Menghitung aktivitas yang masih 'planned'.
     */
    private function countPlannedActivities(): int {
        $stmt = $this->db->prepare("SELECT COUNT(id) FROM user_activities WHERE user_id = :user_id AND status = 'planned'");
        $stmt->execute([':user_id' => $this->userId]);
        return $stmt->fetchColumn();
    }

    /**
     * Mengambil data untuk Grafik Time-Series (Req #8)
     * @return array
     */
    public function getChartDataTimeSeries(): array {
        $stmt = $this->db->prepare(
            "SELECT 
                DATE_FORMAT(log_date, '%d %b') as label, 
                temp_avg, 
                humidity_avg 
             FROM analytics_log
             WHERE user_id = :user_id AND log_date >= CURDATE() - INTERVAL 7 DAY
             ORDER BY log_date ASC"
        );
        $stmt->execute([':user_id' => $this->userId]);
        $data = $stmt->fetchAll();

        $labels = array_column($data, 'label');
        $temps = array_column($data, 'temp_avg');
        $humidity = array_column($data, 'humidity_avg');
        
        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Suhu Rata-rata (°C)',
                    'data' => $temps,
                    'borderColor' => 'rgba(239, 68, 68, 1)', // red-500
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'tension' => 0.3,
                    'yAxisID' => 'yTemp',
                ],
                [
                    'label' => 'Kelembapan Rata-rata (%)',
                    'data' => $humidity,
                    'borderColor' => 'rgba(59, 130, 246, 1)', // blue-500
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'tension' => 0.3,
                    'yAxisID' => 'yHumidity',
                ]
            ]
        ];
    }

    /**
     * (INI YANG KURANG)
     * BARU: Mengambil data untuk Grafik Kategori (Req #8)
     * @return array
     */
    public function getChartDataCategory(): array {
        $stmt = $this->db->prepare(
            "SELECT 
                SUM(CASE WHEN activity_type = 'outdoor' THEN 1 ELSE 0 END) as outdoor,
                SUM(CASE WHEN activity_type = 'indoor' THEN 1 ELSE 0 END) as indoor
             FROM analytics_log 
             WHERE user_id = :user_id AND log_date >= CURDATE() - INTERVAL 7 DAY"
        );
        $stmt->execute([':user_id' => $this->userId]);
        $counts = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'labels' => ['Outdoor', 'Indoor'],
            'data' => [
                $counts['outdoor'] ?? 0,
                $counts['indoor'] ?? 0
            ]
        ];
    }
}
