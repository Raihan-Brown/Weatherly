<?php

namespace App\Config; 

use PDO;
use PDOException;

class Database {
    
    private static ?PDO $instance = null;

    // Buat constructor private agar tidak bisa di-instansiasi dari luar
    private function __construct() {}

    // Buat clone private agar tidak bisa di-clone
    private function __clone() {}

    /**
     * Mendapatkan koneksi PDO (Singleton Pattern).
     *
     * @return PDO
     */
    public static function getConnection(): PDO {
        if (self::$instance === null) {
            // GANTI SEMUA getenv() MENJADI $_ENV[]
            $dbHost = $_ENV['DB_HOST'] ?? 'localhost';
            $dbPort = $_ENV['DB_PORT'] ?? '3306';
            $dbName = $_ENV['DB_NAME'] ?? 'weather_app';
            $dbUser = $_ENV['DB_USER'] ?? 'root';
            $dbPass = $_ENV['DB_PASS'] ?? '';

            $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, $dbUser, $dbPass, $options);
            } catch (PDOException $e) {
                // Jangan tampilkan detail error di produksi
                // Di sini kita tampilkan untuk mempermudah debug
                die("Koneksi Database Gagal: " . $e->getMessage());
            }
        }
        
        return self::$instance;
    }
}