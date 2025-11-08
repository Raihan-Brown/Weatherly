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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-1 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-indigo-200 dark:border-indigo-900">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-semibold text-indigo-600 dark:text-indigo-400">Cuaca Saat Ini</h2>
                <button id="theme-toggle-dash" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-150">
                    <svg id="sun-icon" class="h-6 w-6 hidden dark:block text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg id="moon-icon" class="h-6 w-6 block dark:hidden text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
            </div>
            <div class="text-center mt-4">
                <?php if ($currentWeather): ?>
                    <p class="text-5xl font-bold text-gray-900 dark:text-white">
                        <?= htmlspecialchars(round($currentWeather['main']['temp'])) ?>°C
                    </p>
                    <p class="text-xl text-gray-500 dark:text-gray-400 capitalize">
                        <?= htmlspecialchars($currentWeather['weather'][0]['description']) ?>
                    </p>
                <?php else: ?>
                    <p class="text-5xl font-bold text-gray-900 dark:text-white">N/A</p>
                    <p class="text-xl text-gray-500 dark:text-gray-400">Gagal Memuat</p>
                <?php endif; ?>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    <?= htmlspecialchars($locationName) ?>
                </p>
            </div>
        </div>

        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Aktivitas Outdoor (7-Hari)</p>
                    <p class="text-3xl font-bold text-green-500 mt-1">
                        <?= htmlspecialchars($analysis['outdoor_percentage'] === 'N/A' ? 'N/A' : $analysis['outdoor_percentage'] . '%') ?>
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
                    <a href="/reports/download/activities" class="text-sm mt-2 inline-block text-indigo-500 font-medium hover:underline">Download CSV</a>
                </div>
                <div class="text-4xl text-indigo-400">📊</div>
            </div>
        </div>

        <?php if (!empty($weatherAlert)): ?>
        <div class="lg:col-span-3 bg-red-100 dark:bg-red-900/50 border border-red-300 dark:border-red-700 rounded-xl p-5 shadow-md flex items-center">
            <div class="text-3xl mr-4 text-red-500">⚠️</div>
            <div>
                <h3 class="text-lg font-semibold text-red-600 dark:text-red-300">Peringatan Cuaca</h3>
                <p class="text-red-700 dark:text-red-200 mt-1">
                    <?= htmlspecialchars($weatherAlert) ?>
                </p>
            </div>
        </div>
        <?php endif; ?>

        <div class="lg:col-span-3 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-semibold mb-4 text-indigo-600 dark:text-indigo-400">Prakiraan 5 Hari (Jam 12 Siang)</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <?php if (!empty($dailyForecast)): ?>
                    <?php foreach ($dailyForecast as $day): ?>
                        <div class="text-center bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?= (new DateTime('@' . $day['dt']))->format('D, d M') ?>
                            </p>
                            <img src="https://openweathermap.org/img/wn/<?= htmlspecialchars($day['weather'][0]['icon']) ?>@2x.png" alt="weather icon" class="w-16 h-16 mx-auto">
                            <p class="text-lg font-semibold text-gray-900 dark:text-white">
                                <?= round($day['temp']['day']) ?>°C
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 capitalize">
                                <?= htmlspecialchars($day['weather'][0]['description']) ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500 col-span-5 text-center">Prakiraan tidak tersedia.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-semibold mb-4 text-indigo-600 dark:text-indigo-400">Tren Suhu & Kelembapan (5 Hari Terakhir)</h2>
            <div class="h-80 relative">
                <canvas id="tempChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-1 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-semibold mb-4 text-indigo-600 dark:text-indigo-400">Rasio Aktivitas (5 Hari Terakhir)</h2>
            <div class="h-80 relative">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

    </div>
</main>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Data suhu (Dummy data karena API gratis tidak memberi data 7 hari/daily)
    // Untuk menghilangkan tulisan 'undefined' di chart, kita pakai data forecast yang pertama
    
    const chartData = <?= json_encode($dailyForecast) ?>;
    
    // Jika data cuaca berhasil dimuat, gunakan data asli
    if (chartData && chartData.length > 0) {
        const tempLabels = chartData.map(day => (new Date(day.dt * 1000)).toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric' }));
        const tempData = chartData.map(day => day.temp.day);
    
        const ctx1 = document.getElementById('tempChart');
        if (ctx1) {
            // Hapus chart lama jika ada
            if (window.tempChartInstance) window.tempChartInstance.destroy();

            window.tempChartInstance = new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: tempLabels,
                    datasets: [{
                        label: 'Suhu (°C)',
                        data: tempData,
                        // Gunakan warna yang kontras di Dark Mode
                        borderColor: '#818cf8', // indigo-400
                        backgroundColor: 'rgba(79,70,229,0.1)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            // PERBAIKAN: Mengatur warna teks pada sumbu di Dark Mode
                            ticks: {
                                color: document.documentElement.classList.contains('dark') ? '#d1d5db' : '#4b5563', // gray-300 / gray-600
                            },
                            grid: {
                                color: document.documentElement.classList.contains('dark') ? 'rgba(80, 80, 80, 0.5)' : 'rgba(200, 200, 200, 0.5)',
                            }
                        },
                        x: {
                            ticks: {
                                color: document.documentElement.classList.contains('dark') ? '#d1d5db' : '#4b5563',
                            },
                            grid: {
                                color: document.documentElement.classList.contains('dark') ? 'rgba(80, 80, 80, 0.5)' : 'rgba(200, 200, 200, 0.5)',
                            }
                        }
                    }
                }
            });
        }
    } else {
        // Fallback jika data cuaca gagal dimuat (seperti sebelumnya)
    }


    // Data kategori aktivitas
    const ctx2 = document.getElementById('categoryChart');
    if (ctx2) {
        // Hapus chart lama jika ada
        if (window.categoryChartInstance) window.categoryChartInstance.destroy();
        
        window.categoryChartInstance = new Chart(ctx2, {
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
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        position: 'bottom',
                        // PERBAIKAN: Mengatur warna teks pada legend di Dark Mode
                        labels: {
                            color: document.documentElement.classList.contains('dark') ? '#d1d5db' : '#4b5563',
                        }
                    }
                }
            }
        });
    }

    // Fungsi untuk me-render ulang chart saat tema berubah (UX)
    const renderCharts = () => {
        // Panggil ulang logika chart setelah tema berubah
        document.dispatchEvent(new Event("DOMContentLoaded"));
    };
    
    // Tambahkan event listener ke tombol tema untuk render ulang chart
    document.querySelectorAll('#theme-toggle-nav, #theme-toggle-dash').forEach(btn => {
        btn.removeEventListener('click', renderCharts); // Hapus listener duplikat
        btn.addEventListener('click', () => {
            // Tunggu sedikit agar kelas 'dark' diterapkan
            setTimeout(renderCharts, 100); 
        });
    });
});
</script>