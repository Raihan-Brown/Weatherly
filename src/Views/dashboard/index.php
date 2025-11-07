<?php require_once __DIR__ . '/../templates/header.php'; ?>
<?php require_once __DIR__ . '/../templates/navbar.php'; ?>

<main class="container mx-auto p-6 md:p-10 flex-grow">
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white">
            Halo, <?= htmlspecialchars($username) ?> 👋
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
            Selamat datang di Weatherly, perencana aktivitas berbasis cuaca Anda.
        </p>
    </div>

    <!-- Grid utama -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- CARD: Cuaca Saat Ini -->
        <div class="lg:col-span-1 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-indigo-200 dark:border-indigo-900">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-semibold text-indigo-600 dark:text-indigo-400">Cuaca Saat Ini</h2>
                <button id="theme-toggle" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-150">
                    <svg class="w-6 h-6 text-yellow-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </button>
            </div>
            <div class="text-center mt-4">
                <p class="text-5xl font-bold">
                    <?= htmlspecialchars(round($currentWeather['temp'])) ?>°C
                </p>
                <p class="text-xl text-gray-500 dark:text-gray-400">
                    <?= htmlspecialchars($currentWeather['description']) ?>
                </p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    <?= htmlspecialchars($locationName) ?>
                </p>
            </div>
        </div>

        <!-- CARD: Analitik Singkat -->
        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Aktivitas Outdoor Minggu Ini</p>
                    <p class="text-3xl font-bold text-green-500 mt-1">
                        <?= htmlspecialchars($analysis['outdoor_percentage']) ?>%
                    </p>
                </div>
                <div class="text-4xl text-green-400">🌤️</div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Lokasi Favorit</p>
                    <p class="text-3xl font-bold text-blue-500 mt-1">
                        <?= htmlspecialchars($analysis['location_count']) ?> Kota
                    </p>
                </div>
                <div class="text-4xl text-blue-400">📍</div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Unduh Laporan Aktivitas</p>
                    <a href="/export/report.csv" class="text-sm mt-2 inline-block text-indigo-500 font-medium hover:underline">Download CSV</a>
                </div>
                <div class="text-4xl text-indigo-400">📊</div>
            </div>
        </div>

        <!-- CARD: Peringatan Cuaca -->
        <?php if (!empty($weatherAlert)): ?>
        <div class="lg:col-span-3 bg-red-50 dark:bg-red-900 border border-red-300 dark:border-red-700 rounded-xl p-5 shadow-md flex items-center">
            <div class="text-3xl mr-4 text-red-500">⚠️</div>
            <div>
                <h3 class="text-lg font-semibold text-red-600 dark:text-red-300">Peringatan Cuaca</h3>
                <p class="text-red-700 dark:text-red-200 mt-1">
                    <?= htmlspecialchars($weatherAlert) ?>
                </p>
            </div>
        </div>
        <?php endif; ?>

        <!-- CARD: Prakiraan 7 Hari -->
        <div class="lg:col-span-3 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-semibold mb-4 text-indigo-600 dark:text-indigo-400">Prakiraan 7 Hari</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-4">
                <?php foreach ($dailyForecast as $day): ?>
                    <div class="text-center bg-indigo-50 dark:bg-gray-700 rounded-lg p-4">
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300"><?= htmlspecialchars($day['day']) ?></p>
                        <div class="text-3xl my-2"><?= htmlspecialchars($day['icon']) ?></div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white"><?= round($day['temp']) ?>°C</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($day['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- CARD: Grafik Suhu -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-semibold mb-4 text-indigo-600 dark:text-indigo-400">Tren Suhu 7 Hari Terakhir</h2>
            <canvas id="tempChart" class="w-full h-80"></canvas>
        </div>

        <!-- CARD: Grafik Aktivitas -->
        <div class="lg:col-span-1 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-semibold mb-4 text-indigo-600 dark:text-indigo-400">Proporsi Aktivitas</h2>
            <canvas id="categoryChart" class="w-full h-80"></canvas>
        </div>

    </div>
</main>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>

<!-- Script Chart.js -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Data suhu
    const tempData = <?= json_encode(array_column($dailyForecast, 'temp')) ?>;
    const tempLabels = <?= json_encode(array_column($dailyForecast, 'day')) ?>;

    const ctx1 = document.getElementById('tempChart');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: tempLabels,
            datasets: [{
                label: 'Suhu (°C)',
                data: tempData,
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79,70,229,0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Data kategori aktivitas
    const ctx2 = document.getElementById('categoryChart');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Outdoor', 'Indoor'],
            datasets: [{
                data: [<?= $analysis['outdoor_percentage'] ?>, <?= 100 - $analysis['outdoor_percentage'] ?>],
                backgroundColor: ['#22c55e', '#3b82f6'],
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>
