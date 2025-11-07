<?php require_once __DIR__ . '/../templates/header.php'; ?>
<?php require_once __DIR__ . '/../templates/navbar.php'; ?>

<main class="container mx-auto p-6 md:p-10 flex-grow">
    
    <!-- Header Halaman -->
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white">
            Edit Aktivitas: <?= htmlspecialchars($activity['activity_name']) ?>
        </h1>
    </div>

    <div class="max-w-xl mx-auto">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <form action="/activities/update" method="POST" class="space-y-4">
                <input type="hidden" name="id" value="<?= $activity['id'] ?>">
                
                <div>
                    <label for="activity_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Aktivitas</label>
                    <input type="text" name="activity_name" id="activity_name" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                                  focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white"
                           value="<?= htmlspecialchars($activity['activity_name']) ?>">
                </div>
                <div>
                    <label for="activity_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal</label>
                    <input type="date" name="activity_date" id="activity_date" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                                  focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white"
                           value="<?= htmlspecialchars($activity['activity_date']) ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipe Aktivitas</Labe>
                    <div class="mt-2 space-y-2">
                        <label class="inline-flex items-center">
                            <input type="radio" class="form-radio text-indigo-600" name="activity_type" value="outdoor"
                                <?= ($activity['activity_type'] === 'outdoor') ? 'checked' : '' ?>>
                            <span class="ml-2 text-gray-700 dark:text-gray-300">Outdoor 🌤️</span>
                        </label>
                        <label class="inline-flex items-center ml-4">
                            <input type="radio" class="form-radio text-indigo-600" name="activity_type" value="indoor"
                                <?= ($activity['activity_type'] === 'indoor') ? 'checked' : '' ?>>
                            <span class="ml-2 text-gray-700 dark:text-gray-300">Indoor 🏠</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                    <select id="status" name="status"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                                   focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white">
                        <option value="planned" <?= ($activity['status'] === 'planned') ? 'selected' : '' ?>>Terencana (Planned)</option>
                        <option value="completed" <?= ($activity['status'] === 'completed') ? 'selected' : '' ?>>Selesai (Completed)</option>
                        <option value="cancelled" <?= ($activity['status'] === 'cancelled') ? 'selected' : '' ?>>Dibatalkan (Cancelled)</option>
                    </select>
                </div>
                
                <div class="flex justify-between items-center pt-4">
                    <a href="/activities" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-indigo-500">
                        &larr; Batal
                    </a>
                    <button type="submit"
                            class="flex justify-center py-2 px-6 border border-transparent rounded-md shadow-sm text-sm font-medium
                                   text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2
                                   focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>