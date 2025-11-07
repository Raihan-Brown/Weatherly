/**
 * main.js
 * Logika frontend utama untuk Weatherly App.
 *
 * Termasuk:
 * 1. Logika Dark Mode Toggle
 * 2. Logika Mobile Menu (Navbar)
 * 3. Fetch & Render Chart.js (Grafik Time-Series)
 * 4. Fetch & Render Chart.js (Grafik Kategori)
 */

document.addEventListener('DOMContentLoaded', () => {

    // --- 1. LOGIKA DARK MODE ---
    const themeToggleBtns = document.querySelectorAll('#theme-toggle-nav, #theme-toggle-dash');
    const sunIcons = document.querySelectorAll('#sun-icon');
    const moonIcons = document.querySelectorAll('#moon-icon');

    // Fungsi untuk mengupdate ikon
    const updateIcons = (isDarkMode) => {
        sunIcons.forEach(icon => {
            isDarkMode ? icon.classList.remove('hidden') : icon.classList.add('hidden');
        });
        moonIcons.forEach(icon => {
            isDarkMode ? icon.classList.add('hidden') : icon.classList.remove('hidden');
        });
    };

    // Cek tema saat load
    let isDarkMode = localStorage.theme === 'dark' || 
                     (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);
    updateIcons(isDarkMode);

    // Tambahkan event listener ke semua tombol toggle
    themeToggleBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            isDarkMode = !isDarkMode; // Balikkan status
            if (isDarkMode) {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            }
            updateIcons(isDarkMode); // Update ikon
        });
    });


    // --- 2. LOGIKA MOBILE MENU (NAVBAR) ---
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuButton && mobileMenu) {
        // Toggle menu saat tombol diklik
        mobileMenuButton.addEventListener('click', () => {
            const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
            mobileMenuButton.setAttribute('aria-expanded', !isExpanded);
            mobileMenu.classList.toggle('hidden');
            
            // Ganti ikon (hamburger/close)
            mobileMenuButton.querySelectorAll('svg').forEach(icon => {
                icon.classList.toggle('hidden');
            });
        });
    }


    // --- 3. LOGIKA GRAFIK TIME-SERIES (GARIS) ---
    const timeSeriesCanvas = document.getElementById('tempChart');
    if (timeSeriesCanvas) {
        fetchTimeSeriesChartData(timeSeriesCanvas.getContext('2d'));
    }

    // --- 4. LOGIKA GRAFIK KATEGORI (DOUGHNUT) ---
    const categoryCanvas = document.getElementById('categoryChart');
    if (categoryCanvas) {
        fetchCategoryChartData(categoryCanvas.getContext('2d'));
    }

});


/**
 * Mengambil data dari API dan merender grafik Time-Series (Suhu & Kelembapan).
 */
async function fetchTimeSeriesChartData(ctx) {
    try {
        const response = await fetch('/api/chart-data');
        if (!response.ok) throw new Error('Gagal mengambil data grafik');
        
        const data = await response.json();
        
        if (data.labels && data.labels.length > 0) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: data.datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        yTemp: { // Sumbu Y kiri untuk Suhu
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Suhu (°C)'
                            }
                        },
                        yHumidity: { // Sumbu Y kanan untuk Kelembapan
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Kelembapan (%)'
                            },
                            grid: {
                                drawOnChartArea: false, // Hanya tampilkan grid untuk yTemp
                            },
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                        }
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false
                    }
                }
            });
        } else {
            // Tampilkan pesan jika tidak ada data
            ctx.font = '16px Poppins';
            ctx.fillStyle = '#9ca3af'; // gray-400
            ctx.textAlign = 'center';
            ctx.fillText('Belum ada data analitik untuk 7 hari terakhir.', ctx.canvas.width / 2, ctx.canvas.height / 2);
        }

    } catch (error) {
        console.error('Error fetching time-series chart:', error);
        ctx.font = '16px Poppins';
        ctx.fillStyle = '#ef4444'; // red-500
        ctx.textAlign = 'center';
        ctx.fillText('Gagal memuat data grafik.', ctx.canvas.width / 2, ctx.canvas.height / 2);
    }
}


/**
 * Mengambil data dari API dan merender grafik Kategori (Outdoor vs. Indoor).
 */
async function fetchCategoryChartData(ctx) {
    try {
        const response = await fetch('/api/chart-data/category');
        if (!response.ok) throw new Error('Gagal mengambil data kategori');
        
        const data = await response.json();

        if (data.labels && (data.data[0] > 0 || data.data[1] > 0)) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.labels, // ['Outdoor', 'Indoor']
                    datasets: [{
                        label: 'Aktivitas 7 Hari Terakhir',
                        data: data.data, // [jumlah_outdoor, jumlah_indoor]
                        backgroundColor: [
                            'rgba(34, 197, 94, 0.7)',  // green-500
                            'rgba(59, 130, 246, 0.7)', // blue-500
                        ],
                        borderColor: [
                            'rgba(34, 197, 94, 1)',
                            'rgba(59, 130, 246, 1)',
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        title: {
                            display: true,
                            text: 'Rasio Aktivitas (7 Hari Terakhir)'
                        }
                    }
                }
            });
        } else {
            // Tampilkan pesan jika tidak ada data
            ctx.font = '16px Poppins';
            ctx.fillStyle = '#9ca3af'; // gray-400
            ctx.textAlign = 'center';
            ctx.fillText('Belum ada data aktivitas (Outdoor/Indoor).', ctx.canvas.width / 2, ctx.canvas.height / 2);
        }

    } catch (error) {
        console.error('Error fetching category chart:', error);
        ctx.font = '16px Poppins';
        ctx.fillStyle = '#ef4444'; // red-500
        ctx.textAlign = 'center';
        ctx.fillText('Gagal memuat data grafik.', ctx.canvas.width / 2, ctx.canvas.height / 2);
    }
}