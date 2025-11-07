/**
 * Service Worker (sw.js)
 * Bertugas menerima push notification saat aplikasi tidak aktif.
 */

// 'self' merujuk ke Service Worker itu sendiri
self.addEventListener('push', function(event) {
    console.log('[Service Worker] Push Diterima.');
    
    // Ambil data JSON dari push notification
    const data = event.data ? event.data.json() : {};

    const title = data.title || 'Weatherly Notification';
    const options = {
        body: data.body || 'Ada notifikasi baru untuk Anda.',
        icon: data.icon || '/img/icon-192.png', // Ganti dengan path ikon Anda
        badge: data.badge || '/img/badge-72.png', // Ikon kecil di notif bar
        data: {
            url: data.url || '/' // URL yang akan dibuka saat notif diklik
        }
    };

    // Tampilkan notifikasi
    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

// Listener saat notifikasi diklik
self.addEventListener('notificationclick', function(event) {
    console.log('[Service Worker] Notifikasi diklik.');

    event.notification.close(); // Tutup notifikasi

    // Buka URL yang ada di data notifikasi
    const urlToOpen = event.notification.data.url || '/';
    
    event.waitUntil(
        clients.openWindow(urlToOpen)
    );
});