<?php

namespace App\Models;

use PDO;

class Location {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Mengambil semua lokasi favorit milik seorang user.
     * @param int $userId ID user yang login
     * @return array
     */
    public function findByUserId(int $userId): array {
        $stmt = $this->db->prepare("SELECT * FROM favorite_locations WHERE user_id = :user_id ORDER BY city_name ASC");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Mengambil satu lokasi berdasarkan ID, memastikan milik user.
     * @param int $id ID lokasi
     * @param int $userId ID user
     * @return array|false
     */
    public function findById(int $id, int $userId): array|false {
        $stmt = $this->db->prepare("SELECT * FROM favorite_locations WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        return $stmt->fetch();
    }

    /**
     * Menambahkan lokasi baru ke database.
     * @param int $userId
     * @param string $cityName
     * @param float $lat
     * @param float $lon
     * @return bool
     */
    public function create(int $userId, string $cityName, float $lat, float $lon): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO favorite_locations (user_id, city_name, latitude, longitude) 
             VALUES (:user_id, :city_name, :lat, :lon)"
        );
        return $stmt->execute([
            ':user_id' => $userId,
            ':city_name' => $cityName,
            ':lat' => $lat,
            ':lon' => $lon
        ]);
    }

    /**
     * Memperbarui data lokasi.
     * @param int $id
     * @param int $userId
     * @param string $cityName
     * @param float $lat
     * @param float $lon
     * @return bool
     */
    public function update(int $id, int $userId, string $cityName, float $lat, float $lon): bool {
        $stmt = $this->db->prepare(
            "UPDATE favorite_locations 
             SET city_name = :city_name, latitude = :lat, longitude = :lon 
             WHERE id = :id AND user_id = :user_id"
        );
        return $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId,
            ':city_name' => $cityName,
            ':lat' => $lat,
            ':lon' => $lon
        ]);
    }

    /**
     * Menghapus lokasi dari database.
     * @param int $id
     * @param int $userId
     * @return bool
     */
    public function delete(int $id, int $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM favorite_locations WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
    }
}