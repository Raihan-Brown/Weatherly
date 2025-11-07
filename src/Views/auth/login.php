<?php require_once __DIR__ . '/../templates/header.php'; ?>

<main class="flex-grow flex items-center justify-center bg-gray-50 dark:bg-gray-800">
    <div class="w-full max-w-md bg-white dark:bg-gray-900 rounded-lg shadow-xl p-8 space-y-6">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">
                Selamat Datang Kembali!
            </h2>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Masuk untuk melanjutkan ke dashboard.
            </p>
        </div>

        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline"><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Sukses!</strong>
                <span class="block sm:inline"><?= htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?></span>
            </div>
        <?php endif; ?>

        <form class="space-y-4" action="/login" method="POST">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                <input type="email" name="email" id="email" required autocomplete="email"
                       class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                              focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white
                              placeholder-gray-400 dark:placeholder-gray-500"
                       placeholder="you@example.com"
                       value="<?= htmlspecialchars($old_input['email'] ?? '') ?>">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                <input type="password" name="password" id="password" required autocomplete="current-password"
                       class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                              focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white
                              placeholder-gray-400 dark:placeholder-gray-500">
            </div>

            <div class="flex items-center justify-between">
                <div class="text-sm">
                    <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300">
                        Lupa password?
                    </a>
                </div>
            </div>

            <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium
                           text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2
                           focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                Masuk
            </button>
            <div class="text-center text-sm text-gray-600 dark:text-gray-400">
                Belum punya akun? <a href="/register" class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300">Daftar sekarang</a>
            </div>
            
            <div class="relative flex py-5 items-center">
                <div class="flex-grow border-t border-gray-300 dark:border-gray-700"></div>
                <span class="flex-shrink mx-4 text-gray-500 dark:text-gray-400">Atau</span>
                <div class="flex-grow border-t border-gray-300 dark:border-gray-700"></div>
            </div>

            <button type="button"
                    class="w-full flex justify-center items-center py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm
                           text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50
                           dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500
                           dark:focus:ring-offset-gray-800">
                <img src="/img/google_logo.svg" alt="Google" class="w-5 h-5 mr-2"> Masuk dengan Google
            </button>
        </form>
    </div>
</main>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>