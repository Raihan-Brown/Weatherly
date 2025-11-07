<?php

namespace App\Models;

use PDO;

class PushSubscription {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Menyimpan atau memperbarui data langganan Web Push user.
     * @param int $userId
     * @param string $endpoint
     * @param string $p256dh
     * @param string $auth
     * @return bool
     */
    public function saveSubscription(int $userId, string $endpoint, string $p256dh, string $auth): bool {
        // Cek dulu apakah endpoint sudah ada
        $stmt = $this->db->prepare("SELECT id FROM push_subscriptions WHERE endpoint = :endpoint AND user_id = :user_id");
        $stmt->execute([':endpoint' => $endpoint, ':user_id' => $userId]);
        
        if ($stmt->fetch()) {
            // Jika sudah ada, update (walaupun biasanya sama)
            $stmt = $this->db->prepare(
                "UPDATE push_subscriptions 
                 SET p256dh = :p256dh, auth = :auth 
                 WHERE endpoint = :endpoint AND user_id = :user_id"
            );
        } else {
            // Jika belum ada, insert baru
            $stmt = $this->db->prepare(
                "INSERT INTO push_subscriptions (user_id, endpoint, p256dh, auth) 
                 VALUES (:user_id, :endpoint, :p256dh, :auth)"
            );
        }

        return $stmt->execute([
            ':user_id' => $userId,
            ':endpoint' => $endpoint,
            ':p256dh' => $p256dh,
            ':auth' => $auth
        ]);
    }

    /**
     * Mengambil semua langganan milik seorang user.
     * @param int $userId
     * @return array
     */
    public function findByUserId(int $userId): array {
        $stmt = $this->db->prepare("SELECT endpoint, p256dh, auth FROM push_subscriptions WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Menghapus langganan (misal saat user logout).
     * @param string $endpoint
     * @return bool
     */
    public function deleteByEndpoint(string $endpoint): bool {
        $stmt = $this->db->prepare("DELETE FROM push_subscriptions WHERE endpoint = :endpoint");
        return $stmt->execute([':endpoint' => $endpoint]);
    }
}