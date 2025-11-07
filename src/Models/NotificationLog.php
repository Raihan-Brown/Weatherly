<?php

namespace App\Models;

use PDO;

/**
 * Class NotificationLog
 * Bertugas mencatat log pengiriman notifikasi ke tabel 'notifications'.
 */
class NotificationLog {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Mencatat (log) sebuah notifikasi yang dikirim atau gagal.
     *
     * @param int $userId ID user penerima
     * @param string $type Tipe notifikasi ('web_push' atau 'email')
     * @param string $title Judul notifikasi
     * @param string $message Isi pesan
     * @param string $status Status pengiriman ('sent' atau 'failed')
     * @return bool True jika log berhasil disimpan, false jika gagal.
     */
    public function log(int $userId, string $type, string $title, string $message, string $status): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO notifications (user_id, type, title, message, status) 
             VALUES (:user_id, :type, :title, :message, :status)"
        );
        
        return $stmt->execute([
            ':user_id' => $userId,
            ':type' => $type,
            ':title' => $title,
            ':message' => $message,
            ':status' => $status
        ]);
    }
}