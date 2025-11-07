<?php

namespace App\Controllers;

use App\Config\Database;
use App\Models\Location;
use App\Utils\View;
use App\Utils\AuthMiddleware;

class LocationController {
    
    private Location $locationModel;
    private int $userId;

    public function __construct() {
        AuthMiddleware::check(); // Lindungi semua metode di controller ini
        $this->locationModel = new Location(Database::getConnection());
        $this->userId = $_SESSION['user_id'];
    }

    /**
     * Menampilkan halaman daftar lokasi dan form tambah.
     */
    public function index(): void {
        $locations = $this->locationModel->findByUserId($this->userId);
        
        View::render('locations/index', [
            'locations' => $locations,
            'success_message' => $_SESSION['success_message'] ?? null,
            'error_message' => $_SESSION['error_message'] ?? null
        ]);
        
        // Hapus pesan setelah ditampilkan
        unset($_SESSION['success_message'], $_SESSION['error_message']);
    }

    /**
     * Menyimpan lokasi baru (Create).
     */
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cityName = $_POST['city_name'] ?? '';
            $lat = (float) ($_POST['latitude'] ?? 0);
            $lon = (float) ($_POST['longitude'] ?? 0);

            if (empty($cityName) || $lat == 0 || $lon == 0) {
                $_SESSION['error_message'] = 'Semua kolom harus diisi dengan benar.';
            } else {
                // Nanti di sini kita bisa tambahkan validasi/pencarian Lat/Lon otomatis
                if ($this->locationModel->create($this->userId, $cityName, $lat, $lon)) {
                    $_SESSION['success_message'] = 'Lokasi baru berhasil ditambahkan.';
                } else {
                    $_SESSION['error_message'] = 'Gagal menambahkan lokasi.';
                }
            }
        }
        header('Location: /locations');
        exit();
    }

    /**
     * Menampilkan form edit lokasi (Read by ID).
     */
    public function edit(): void {
        $id = (int) ($_GET['id'] ?? 0);
        $location = $this->locationModel->findById($id, $this->userId);

        if (!$location) {
            $_SESSION['error_message'] = 'Lokasi tidak ditemukan atau bukan milik Anda.';
            header('Location: /locations');
            exit();
        }

        View::render('locations/edit', [
            'location' => $location
        ]);
    }

    /**
     * Memperbarui lokasi (Update).
     */
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            $cityName = $_POST['city_name'] ?? '';
            $lat = (float) ($_POST['latitude'] ?? 0);
            $lon = (float) ($_POST['longitude'] ?? 0);

            if (empty($cityName) || $lat == 0 || $lon == 0 || $id == 0) {
                $_SESSION['error_message'] = 'Data tidak lengkap untuk memperbarui.';
            } else {
                if ($this->locationModel->update($id, $this->userId, $cityName, $lat, $lon)) {
                    $_SESSION['success_message'] = 'Lokasi berhasil diperbarui.';
                } else {
                    $_SESSION['error_message'] = 'Gagal memperbarui lokasi atau Anda tidak punya izin.';
                }
            }
        }
        header('Location: /locations');
        exit();
    }

    /**
     * Menghapus lokasi (Delete).
     */
    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            
            if ($this->locationModel->delete($id, $this->userId)) {
                $_SESSION['success_message'] = 'Lokasi berhasil dihapus.';
            } else {
                $_SESSION['error_message'] = 'Gagal menghapus lokasi atau Anda tidak punya izin.';
            }
        }
        header('Location: /locations');
        exit();
    }
}