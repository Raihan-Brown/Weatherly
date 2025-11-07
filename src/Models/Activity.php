<?php

namespace App\Models;

use PDO;

class Activity {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Mengambil semua aktivitas milik seorang user.
     * @param int $userId ID user yang login
     * @param bool $onlyPlanned Hanya ambil yang statusnya 'planned'
     * @return array
     */
    public function findByUserId(int $userId, bool $onlyPlanned = false): array {
        $sql = "SELECT * FROM user_activities WHERE user_id = :user_id";
        if ($onlyPlanned) {
            $sql .= " AND status = 'planned'";
        }
        $sql .= " ORDER BY activity_date ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Mengambil satu aktivitas berdasarkan ID, memastikan milik user.
     * @param int $id ID aktivitas
     * @param int $userId ID user
     * @return array|false
     */
    public function findById(int $id, int $userId): array|false {
        $stmt = $this->db->prepare("SELECT * FROM user_activities WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        return $stmt->fetch();
    }

    /**
     * Menambahkan aktivitas baru ke database.
     * @param int $userId
     * @param string $activityName
     * @param string $activityDate (YYYY-MM-DD)
     * @param string $activityType ('indoor' atau 'outdoor')
     * @return bool
     */
    public function create(int $userId, string $activityName, string $activityDate, string $activityType): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO user_activities (user_id, activity_name, activity_date, activity_type, status) 
             VALUES (:user_id, :activity_name, :activity_date, :activity_type, 'planned')"
        );
        return $stmt->execute([
            ':user_id' => $userId,
            ':activity_name' => $activityName,
            ':activity_date' => $activityDate,
            ':activity_type' => $activityType
        ]);
    }

    /**
     * Memperbarui data aktivitas.
     * @param int $id
     * @param int $userId
     * @param string $activityName
     * @param string $activityDate
     * @param string $activityType
     * @param string $status
     * @return bool
     */
    public function update(int $id, int $userId, string $activityName, string $activityDate, string $activityType, string $status): bool {
        $stmt = $this->db->prepare(
            "UPDATE user_activities 
             SET activity_name = :activity_name, activity_date = :activity_date, 
                 activity_type = :activity_type, status = :status
             WHERE id = :id AND user_id = :user_id"
        );
        return $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId,
            ':activity_name' => $activityName,
            ':activity_date' => $activityDate,
            ':activity_type' => $activityType,
            ':status' => $status
        ]);
    }

    /**
     * Menghapus aktivitas dari database.
     * @param int $id
     * @param int $userId
     * @return bool
     */
    public function delete(int $id, int $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM user_activities WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
    }
}