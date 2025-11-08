<?php require_once __DIR__ . '/../templates/header.php'; ?>
<?php require_once __DIR__ . '/../templates/navbar.php'; ?>

<main class="container mx-auto p-6 md:p-10 flex-grow">
    
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white">
            Admin Dashboard
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
            Area manajemen dan pemicu fitur.
        </p>
    </div>

    <?php if (isset($success_message) && $success_message): ?>
        <div class="mb-6 bg-green-100 dark:bg-green-900/50 border border-green-400 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline"><?= htmlspecialchars($success_message) ?></span>
        </div>
    <?php endif; ?>
    <?php if (isset($error_message) && $error_message): ?>
        <div class="mb-6 bg-red-100 dark:bg-red-900/50 border border-red-400 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline"><?= htmlspecialchars($error_message) ?></span>
        </div>
    <?php endif; ?>


    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border dark:border-gray-700">
        
        <h2 class="text-2xl font-semibold text-indigo-600 dark:text-indigo-400 mb-4">
            Pemicu Notifikasi Cuaca Buruk
        </h2>
        
        <p class="text-gray-700 dark:text-gray-300 mb-6">
            Klik tombol di bawah ini untuk **memindai cuaca buruk** di semua lokasi favorit pengguna. Jika ditemukan peringatan cuaca (misal: "Badai"), sistem akan secara otomatis mengirimkan **Web Push Notification** (atau Email) kepada setiap pengguna yang terdampak.
        </p>
        
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
            Ini adalah simulasi dari *Cron Job* yang seharusnya berjalan otomatis di server.
        </p>

        <form action="/admin/trigger-notifications" method="POST">
            <button type="submit" 
                    class="w-full sm:w-auto px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium
                           text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2
                           focus:ring-red-500 dark:focus:ring-offset-gray-800 transition duration-150 ease-in-out"
                    onclick="return confirm('Anda yakin ingin memindai dan mengirim notifikasi ke SEMUA pengguna? Ini bisa memakan waktu beberapa saat.')">
                🚨 Picu Pengecekan & Kirim Notifikasi
            </button>
        </form>

    </div>

</main>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>