<?php require_once __DIR__ . '/../templates/header.php'; ?>
<?php require_once __DIR__ . '/../templates/navbar.php'; ?>

<main class="container mx-auto p-6 md:p-10 flex-grow">
    
    <!-- Header Halaman -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white">
            Kelola Lokasi Favorit
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
            Tambah, edit, atau hapus kota favorit Anda.
        </p>
    </div>

    <!-- Tampilkan Notifikasi (Success/Error) -->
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Form Tambah Lokasi (Create) -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 sticky top-24">
                <h2 class="text-2xl font-semibold text-indigo-600 dark:text-indigo-400 mb-4">Tambah Lokasi Baru</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    (Untuk saat ini, masukkan Lat/Lon manual. Gunakan Google Maps untuk mencarinya.)
                </p>
                <form action="/locations/store" method="POST" class="space-y-4">
                    <div>
                        <label for="city_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Kota</label>
                        <input type="text" name="city_name" id="city_name" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                                      focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white"
                               placeholder="Contoh: Bandung">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="latitude" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Latitude</label>
                            <input type="number" step="any" name="latitude" id="latitude" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                                          focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white"
                                   placeholder="-6.9175">
                        </div>
                        <div>
                            <label for="longitude" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Longitude</label>
                            <input type="number" step="any" name="longitude" id="longitude" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm
                                          focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-700 dark:text-white"
                                   placeholder="107.6191">
                        </div>
                    </div>
                    <button type="submit"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium
                                   text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2
                                   focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                        Tambah Lokasi
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Lokasi (Read) -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kota</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Koordinat</th>
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <?php if (empty($locations)): ?>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Anda belum menambahkan lokasi favorit.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($locations as $loc): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($loc['city_name']) ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($loc['latitude']) ?>, <?= htmlspecialchars($loc['longitude']) ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <!-- Tombol Edit (Update) -->
                                        <a href="/locations/edit?id=<?= $loc['id'] ?>" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-200">Edit</a>
                                        
                                        <!-- Tombol Hapus (Delete) -->
                                        <form action="/locations/delete" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin menghapus lokasi ini?');">
                                            <input type="hidden" name="id" value="<?= $loc['id'] ?>">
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