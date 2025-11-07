<?php require_once __DIR__ . '/../templates/header.php'; ?>
<?php require_once __DIR__ . '/../templates/navbar.php'; ?>

<main class="container mx-auto p-6 md:p-10 flex-grow">
    
    <!-- Header Halaman -->
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white">
            Edit Lokasi: <?= htmlspecialchars($location['city_name']) ?>
        </h1>
    </div>

    <div class="max-w-xl mx-auto">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <form action="/locations/update" method="POST" class="space-y-4">
                <!-- Hidden ID untuk update -->
                <input type="hidden" name="id" value="<?= $location['id'] ?>">
                
                <div>
                    <label for="city_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Kota</label>
                    <input type="text" name="city_name" id="city_name" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                                  focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white"
                           value="<?= htmlspecialchars($location['city_name']) ?>">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="latitude" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Latitude</label>
                        <input type="number" step="any" name="latitude" id="latitude" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                                      focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white"
                               value="<?= htmlspecialchars($location['latitude']) ?>">
                    </div>
                    <div>
                        <label for="longitude" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Longitude</label>
                        <input type="number" step="any" name="longitude" id="longitude" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                                      focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white"
                               value="<?= htmlspecialchars($location['longitude']) ?>">
                    </div>
                </div>
                
                <div class="flex justify-between items-center pt-4">
                    <a href="/locations" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-indigo-500">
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