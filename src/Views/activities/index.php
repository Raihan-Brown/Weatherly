<?php require_once __DIR__ . '/../templates/header.php'; ?>
<?php require_once __DIR__ . '/../templates/navbar.php'; ?>

<main class="container mx-auto p-6 md:p-10 flex-grow">
    
    <!-- Header Halaman -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white">
            Kelola Aktivitas Harian
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
            Rencanakan harimu dengan saran cuaca.
        </p>
    </div>

    <!-- Tampilkan Notifikasi (Success/Error/Info) -->
    <?php if (isset($success_message)): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 dark:bg-green-900/50 dark:border-green-700 dark:text-green-300 px-4 py-3 rounded-lg relative mb-6" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline"><?= htmlspecialchars($success_message) ?></span>
        </div>
    <?php endif; ?>
    <?php if (isset($error_message)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 dark:bg-red-900/50 dark:border-red-700 dark:text-red-300 px-4 py-3 rounded-lg relative mb-6" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline"><?= htmlspecialchars($error_message) ?></span>
        </div>
    <?php endif; ?>
     <?php if (isset($info_message)): ?>
        <div class="bg-blue-100 border border-blue-400 text-blue-700 dark:bg-blue-900/50 dark:border-blue-700 dark:text-blue-300 px-4 py-3 rounded-lg relative mb-6" role="alert">
            <strong class="font-bold">Info:</strong>
            <span class="block sm:inline"><?= htmlspecialchars($info_message) ?> <a href="/locations" class="font-bold underline">Tambah di sini</a>.</span>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Form Tambah Aktivitas (Create) -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 sticky top-24">
                <h2 class="text-2xl font-semibold text-indigo-600 dark:text-indigo-400 mb-4">Tambah Aktivitas Baru</h2>
                <form action="/activities/store" method="POST" class="space-y-4">
                    <div>
                        <label for="activity_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Aktivitas</label>
                        <input type="text" name="activity_name" id="activity_name" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                                      focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white"
                               placeholder="Contoh: Jogging Pagi">
                    </div>
                    <div>
                        <label for="activity_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal</label>
                        <input type="date" name="activity_date" id="activity_date" required
                               min="<?= date('Y-m-d') ?>" 
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                                      focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white"
                               value="<?= date('Y-m-d') ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipe Aktivitas</label>
                        <div class="mt-2 space-y-2">
                            <label class="inline-flex items-center">
                                <input type="radio" class="form-radio text-indigo-600" name="activity_type" value="outdoor" checked>
                                <span class="ml-2 text-gray-700 dark:text-gray-300">Outdoor 🌤️</span>
                            </label>
                            <label class="inline-flex items-center ml-4">
                                <input type="radio" class="form-radio text-indigo-600" name="activity_type" value="indoor">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">Indoor 🏠</span>
                            </label>
                        </div>
                    </div>
                    <button type="submit"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium
                                   text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2
                                   focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                        Tambah Aktivitas
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Aktivitas (Read) -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aktivitas</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Saran Cuaca</th>
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <?php if (empty($activities)): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Anda belum memiliki aktivitas terencana.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($activities as $act): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($act['activity_name']) ?></div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 capitalize"><?= htmlspecialchars($act['activity_type']) ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-white"><?= (new DateTime($act['activity_date']))->format('d M Y') ?></div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 capitalize"><?= htmlspecialchars($act['status']) ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold">
                                        <!-- FITUR SARAN CUACA -->
                                        <?php if ($act['saran']): ?>
                                            <span class="<?= htmlspecialchars($act['saran']['color']) ?>"><?= htmlspecialchars($act['saran']['text']) ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <a href="/activities/edit?id=<?= $act['id'] ?>" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-200">Edit</a>
                                        <form action="/activities/delete" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin menghapus aktivitas ini?');">
                                            <input type="hidden" name="id" value="<?= $act['id'] ?>">
                                            <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-200">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>