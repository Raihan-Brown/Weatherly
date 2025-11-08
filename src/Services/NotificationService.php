<?php

namespace App\Services;

use App\Config\Database;
use App\Models\PushSubscription;
use App\Models\NotificationLog;

// Import library dari Composer
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

class NotificationService {
    
    private \PDO $db;
    private PushSubscription $pushModel;
    private NotificationLog $logModel;
    private array $vapidKeys;

    public function __construct(\PDO $db) {
        $this->db = $db;
        $this->pushModel = new PushSubscription($db);
        $this->logModel = new NotificationLog($db);

        // GANTI SEMUA getenv() MENJADI $_ENV[]
        $this->vapidKeys = [
            'VAPID' => [
                'subject' => $_ENV['VAPID_SUBJECT'] ?? 'mailto:admin@weatherly.com',
                'publicKey' => $_ENV['VAPID_PUBLIC_KEY'] ?? null,
                'privateKey' => $_ENV['VAPID_PRIVATE_KEY'] ?? null,
            ],
        ];
    }

    /**
     * Mengirim notifikasi ke user.
     * Mencoba Web Push dulu, jika tidak ada, kirim Email (sesuai Requirement #7).
     *
     * @param int $userId ID user
     * @param string $title Judul
     * @param string $body Isi pesan
     * @param string $url URL opsional saat notif diklik
     * @return bool True jika salah satu berhasil dikirim.
     */
    public function sendNotification(int $userId, string $title, string $body, string $url = '/'): bool {
        $subscriptions = $this->pushModel->findByUserId($userId);

        if (!empty($subscriptions)) {
            // Prioritas: Kirim Web Push jika user berlangganan
            $isPushSent = $this->sendWebPush($userId, $subscriptions, $title, $body, $url);
            if ($isPushSent) {
                return true;
            }
        }
        
        // Fallback: Kirim Email (Requirement #7)
        // Kita butuh data email user
        $userModel = new \App\Models\User($this->db);
        $user = $userModel->findById($userId);
        
        if ($user && !empty($user['email'])) {
            return $this->sendEmail($userId, $user['email'], $user['username'], $title, $body);
        }

        return false;
    }

    /**
     * Logika pengiriman Web Push.
     */
    private function sendWebPush(int $userId, array $subscriptions, string $title, string $body, string $url): bool {
        if (empty($this->vapidKeys['VAPID']['publicKey']) || empty($this->vapidKeys['VAPID']['privateKey'])) {
            error_log('VAPID keys are not set. Skipping Web Push.');
            return false;
        }

        $payload = json_encode([
            'title' => $title,
            'body' => $body,
            'url' => $url,
            // 'icon' => '/img/icon.png' // Opsional
        ]);
        $webPush = new WebPush($this->vapidKeys);
        $webPush->setReuseVAPIDHeaders(true);

        $success = false;
        foreach ($subscriptions as $sub) {
            $subscription = Subscription::create([
                'endpoint' => $sub['endpoint'],
                'publicKey' => $sub['p256dh'],
                'authToken' => $sub['auth'],
            ]);
            
            $webPush->queueNotification($subscription, $payload);
        }

        foreach ($webPush->flush() as $report) {
            $endpoint = $report->getRequest()->getUri()->__toString();
            if ($report->isSuccess()) {
                $this->logModel->log($userId, 'web_push', $title, $body, 'sent');
                $success = true;
            } else {
                $this->logModel->log($userId, 'web_push', $title, "Gagal: {$report->getReason()}", 'failed');
                // Hapus subscription yang gagal/kadaluarsa
                $this->pushModel->deleteByEndpoint($endpoint);
            }
        }
        return $success;
    }

    /**
     * Logika pengiriman Email (PHPMailer).
     */
    private function sendEmail(int $userId, string $toEmail, string $toName, string $title, string $body): bool {
        $mail = new PHPMailer(true); // 'true' mengaktifkan Exceptions

        try {
            // Konfigurasi Server (ambil dari .env)
            // $mail->SMTPDebug = 2; // Aktifkan untuk debug
            $mail->isSMTP();
            // GANTI SEMUA getenv() MENJADI $_ENV[]
            $mail->Host       = $_ENV['SMTP_HOST'] ?? 'localhost';
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['SMTP_USER'] ?? '';
            $mail->Password   = $_ENV['SMTP_PASS'] ?? '';
            $mail->SMTPSecure = $_ENV['SMTP_SECURE'] ?? PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $_ENV['SMTP_PORT'] ?? 587;

            // Penerima
            $mail->setFrom($_ENV['MAIL_FROM_ADDRESS'] ?? 'no-reply@example.com', $_ENV['MAIL_FROM_NAME'] ?? 'Weatherly');
            $mail->addAddress($toEmail, $toName);

            // Konten
            $mail->isHTML(true);
            $mail->Subject = $title;
            $mail->Body    = "Halo $toName,<br><br>" . nl2br($body) . "<br><br>Salam,<br>Tim Weatherly";
            $mail->AltBody = "Halo $toName,\n\n" . $body . "\n\nSalam,\nTim Weatherly";

            $mail->send();
            
            // Log ke DB
            $this->logModel->log($userId, 'email', $title, $body, 'sent');
            return true;

        } catch (PHPMailerException $e) {
            // Log ke DB
            $this->logModel->log($userId, 'email', $title, "Gagal: {$mail->ErrorInfo}", 'failed');
            return false;
        }
    }
}