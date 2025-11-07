<?php require_once __DIR__ . '/templates/header.php'; ?>

<main class="flex-grow flex items-center justify-center bg-gray-50 dark:bg-gray-800">
    <div class="text-center p-8 bg-white dark:bg-gray-900 rounded-lg shadow-xl">
        <h1 class="text-6xl font-extrabold text-indigo-600 dark:text-indigo-400">404</h1>
        <p class="mt-4 text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
            Halaman Tidak Ditemukan
        </p>
        <p class="mt-4 text-base text-gray-600 dark:text-gray-400">
            Maaf, kami tidak dapat menemukan halaman yang Anda cari.
        </p>
        <div class="mt-6 flex justify-center">
            <a href="/"
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md
                      shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2
                      focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/templates/footer.php'; ?>