<?php

namespace App\Controllers;

use App\Config\Database;
use App\Models\PushSubscription;
use App\Utils\AuthMiddleware;

class NotificationController {
    
    private PushSubscription $pushModel;
    private int $userId;

    public function __construct() {
        // Kita tidak bisa pakai AuthMiddleware::check() penuh karena ini mungkin diakses via JS
        // Kita cek session secara manual
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403); // Forbidden
            echo json_encode(['success' => false, 'message' => 'Akses ditolak. Silakan login ulang.']);
            exit();
        }
        
        $this->userId = $_SESSION['user_id'];
        $this->pushModel = new PushSubscription(Database::getConnection());
    }

    /**
     * Endpoint untuk menyimpan langganan Web Push dari frontend.
     */
    public function subscribe(): void {
        header('Content-Type: application/json');
        
        // Ambil data JSON yang dikirim oleh JavaScript
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || empty($input['endpoint']) || empty($input['keys']['p256dh']) || empty($input['keys']['auth'])) {
            http_response_code(400); // Bad Request
            echo json_encode(['success' => false, 'message' => 'Data langganan tidak lengkap.']);
            exit();
        }

        $endpoint = $input['endpoint'];
        $p256dh = $input['keys']['p256dh'];
        $auth = $input['keys']['auth'];

        if ($this->pushModel->saveSubscription($this->userId, $endpoint, $p256dh, $auth)) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500); // Internal Server Error
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan langganan ke database.']);
        }
    }
    
    // (Opsional) Buat fungsi unsubscribe() jika diperlukan
    // public function unsubscribe() { ... }
}