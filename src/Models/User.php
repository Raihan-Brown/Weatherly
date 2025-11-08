<?php

namespace App\Models;

use PDO;

class User {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Mencari user berdasarkan ID.
     * @param int $id User ID
     * @return array|false Data user atau false jika tidak ditemukan
     */
    public function findById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT id, username, email, password_hash, role FROM users WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Mencari user berdasarkan email.
     * @param string $email Email user
     * @return array|false Data user atau false jika tidak ditemukan
     */
    public function findByEmail(string $email): array|false {
        $stmt = $this->db->prepare("SELECT id, username, email, password_hash, role FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    /**
     * Mencari user berdasarkan username.
     * @param string $username Username user
     * @return array|false Data user atau false jika tidak ditemukan
     */
    public function findByUsername(string $username): array|false {
        $stmt = $this->db->prepare("SELECT id, username, email, password_hash, role FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Membuat user baru.
     * @param string $username
     * @param string $email
     * @param string $passwordHash
     * @param string $role
     * @return bool True jika berhasil, false jika gagal
     */
    public function create(string $username, string $email, string $passwordHash, string $role = 'user'): bool {
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)");
        return $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $passwordHash,
            ':role' => $role
        ]);
    }
    
    public function findAll(): array {
        $stmt = $this->db->prepare("SELECT id, username, email FROM users");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}