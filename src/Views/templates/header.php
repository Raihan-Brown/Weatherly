<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weatherly | Perencana Aktivitas Cuaca</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* Menggunakan font Poppins di seluruh body */
        body {
            font-family: 'Poppins', sans-serif;
            @apply bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300;
        }
        /* Style untuk mode gelap yang lebih baik */
        [x-cloak] { display: none !important; }
        
        /* Tambahan style untuk body agar Dark Mode diterapkan */
        .dark {
            color-scheme: dark; /* Membantu browser merender form inputs dengan tema gelap */
        }
        /* PERBAIKAN: Memaksa Chart.js menggunakan background transparan di Dark Mode */
        .dark canvas {
             background-color: transparent !important;
        }
    </style>
    
    <script>
        // Mencegah FOUC (Flash of Unstyled Content) dengan segera menerapkan tema
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

</head>
<body class="flex flex-col min-h-screen"> 

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Cek apakah Service Worker dan Push API didukung browser
        if ('serviceWorker' in navigator && 'PushManager' in window) {
            console.log('Service Worker dan Push didukung.');

            // 1. Daftarkan Service Worker
            navigator.serviceWorker.register('/js/sw.js')
                .then(function(swReg) {
                    console.log('Service Worker berhasil didaftarkan:', swReg);
                    
                    // Cek apakah kita sudah berlangganan
                    swReg.pushManager.getSubscription()
                        .then(function(subscription) {
                            if (subscription === null) {
                                // Jika belum, minta izin dan subscribe
                                console.log('Belum subscribe, minta izin...');
                                askForNotificationPermission(swReg);
                            } else {
                                // Jika sudah, kirim ulang ke server (untuk jaga-jaga)
                                console.log('Sudah subscribe:', subscription);
                                sendSubscriptionToServer(subscription);
                            }
                        });
                })
                .catch(function(error) {
                    console.error('Registrasi Service Worker Gagal:', error);
                });
        }
    });

    /**
     * Meminta izin notifikasi kepada user.
     */
    function askForNotificationPermission(swReg) {
        // (PENTING) Ambil VAPID Public Key dari .env (dilempar oleh PHP)
        const vapidPublicKey = "<?= htmlspecialchars($_ENV['VAPID_PUBLIC_KEY'] ?? '') ?>";
        
        if (!vapidPublicKey) {
            console.error('VAPID Public Key tidak di-set di .env!');
            return;
        }

        Notification.requestPermission().then(function(permissionResult) {
            if (permissionResult === 'granted') {
                console.log('Izin notifikasi diberikan.');
                
                // Konversi VAPID key
                const applicationServerKey = urlBase64ToUint8Array(vapidPublicKey);
                
                // Subscribe ke Push Manager
                swReg.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: applicationServerKey
                })
                .then(function(subscription) {
                    console.log('User berhasil subscribe.');
                    sendSubscriptionToServer(subscription);
                })
                .catch(function(err) {
                    console.error('Gagal subscribe:', err);
                });
            } else {
                console.warn('Izin notifikasi ditolak.');
            }
        });
    }

    /**
     * Mengirim data subscription ke server (via /subscribe).
     */
    function sendSubscriptionToServer(subscription) {
        fetch('/subscribe', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(subscription)
        })
        .then(function(response) {
            if (response.ok) {
                console.log('Subscription berhasil dikirim ke server.');
            } else {
                console.error('Gagal mengirim subscription ke server.');
            }
        })
        .catch(function(err) {
            console.error('Error saat fetch /subscribe:', err);
        });
    }

    /**
     * Helper function untuk konversi VAPID key.
     */
    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/-/g, '+')
            .replace(/_/g, '/');

        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);

        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }
</script>
</head>
<body class="flex flex-col min-h-screen">