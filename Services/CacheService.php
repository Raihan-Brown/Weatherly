<?php

namespace App\Services;

use PDO;
use Exception;

class CacheService {
    private PDO $db;
    private int $defaultTtl; // Time To Live dalam detik (misal: 600 detik = 10 menit)

    public function __construct(PDO $db, int $defaultTtl = 600) {
        $this->db = $db;
        $this->defaultTtl = $defaultTtl;
    }

    /**
     * Mengambil data dari cache berdasarkan kunci (key).
     * @param string $key Kunci cache (misal: 'weather:jakarta')
     * @return array|null Data jika ditemukan dan belum kadaluarsa, null jika tidak.
     */
    public function get(string $key): ?array {
        try {
            $stmt = $this->db->prepare("SELECT response_data, expires_at FROM api_cache WHERE cache_key = :key");
            $stmt->execute([':key' => $key]);
            $cache = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($cache) {
                // Cek apakah sudah kadaluarsa
                if (strtotime($cache['expires_at']) > time()) {
                    // Cache masih valid
                    return json_decode($cache['response_data'], true);
                } else {
                    // Cache kadaluarsa, hapus dari DB (Opsional: pembersihan)
                    $this->delete($key);
                }
            }
        } catch (Exception $e) {
            // Log error, tapi tetap kembalikan null agar aplikasi tidak crash
            error_log("Cache Service Error (GET): " . $e->getMessage());
        }

        return null;
    }

    /**
     * Menyimpan data ke dalam cache.
     * @param string $key Kunci cache
     * @param array $data Data yang akan disimpan
     * @param int|null $ttl Waktu hidup (detik), menggunakan default jika null
     * @return bool
     */
    public function set(string $key, array $data, ?int $ttl = null): bool {
        $actualTtl = $ttl ?? $this->defaultTtl;
        $expiresAt = date('Y-m-d H:i:s', time() + $actualTtl);
        $jsonData = json_encode($data);

        try {
            $stmt = $this->db->prepare("
                INSERT INTO api_cache (cache_key, response_data, expires_at)
                VALUES (:key, :data, :expires)
                ON DUPLICATE KEY UPDATE response_data = :data, expires_at = :expires
            ");
            
            return $stmt->execute([
                ':key' => $key,
                ':data' => $jsonData,
                ':expires' => $expiresAt
            ]);
        } catch (Exception $e) {
            error_log("Cache Service Error (SET): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Menghapus item dari cache.
     * @param string $key Kunci cache
     * @return bool
     */
    public function delete(string $key): bool {
        try {
            $stmt = $this->db->prepare("DELETE FROM api_cache WHERE cache_key = :key");
            return $stmt->execute([':key' => $key]);
        } catch (Exception $e) {
            error_log("Cache Service Error (DELETE): " . $e->getMessage());
            return false;
        }
    }
}