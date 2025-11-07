<?php 
// Ambil data user dari session
$currentUsername = $_SESSION['username'] ?? 'Guest';
$currentRole = $_SESSION['role'] ?? 'user';
?>

<nav class="bg-white dark:bg-gray-800 shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Logo & Nama Aplikasi -->
            <div class="flex-shrink-0 flex items-center">
                <!-- Gunakan icon cuaca/awan sederhana -->
                <svg class="h-8 w-8 text-indigo-600 dark:text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v2M12 20v2M4 12H2M22 12h-2"/><circle cx="12" cy="12" r="4"/><path d="M18.36 5.64l-1.41 1.41M6.34 17.66l-1.41 1.41M17.66 6.34l1.41 1.41M5.64 18.36l1.41-1.41"/>
                </svg>
                <span class="text-2xl font-extrabold text-gray-900 dark:text-white ml-2">
                    Weatherly
                </span>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden sm:ml-6 sm:flex sm:space-x-4 items-center">
                <a href="/" class="text-gray-500 dark:text-gray-300 hover:bg-indigo-50 hover:text-indigo-700 dark:hover:bg-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150">
                    Dashboard
                </a>
                <a href="/activities" class="text-gray-500 dark:text-gray-300 hover:bg-indigo-50 hover:text-indigo-700 dark:hover:bg-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150">
                    Aktivitas
                </a>
                <a href="/locations" class="text-gray-500 dark:text-gray-300 hover:bg-indigo-50 hover:text-indigo-700 dark:hover:bg-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150">
                    Lokasi Favorit
                </a>
                <?php if ($currentRole === 'admin'): ?>
                    <a href="/admin/reports" class="text-red-500 dark:text-red-400 hover:bg-red-50 hover:text-red-700 dark:hover:bg-gray-700 dark:hover:text-red-300 px-3 py-2 rounded-md text-sm font-medium transition duration-150">
                        Laporan
                    </a>
                <?php endif; ?>
                
                <!-- Dark Mode Toggle -->
                <button id="theme-toggle-nav" aria-label="Toggle Dark Mode" class="p-2 rounded-full text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-150">
                    <!-- Icon Matahari (Light Mode) -->
                    <svg id="sun-icon" class="h-6 w-6 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <!-- Icon Bulan (Dark Mode) -->
                    <svg id="moon-icon" class="h-6 w-6 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>

                <!-- Profile Dropdown (Menggunakan Alpine.js untuk UX yang lebih baik) -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" type="button" class="max-w-xs bg-gray-200 dark:bg-gray-700 flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800 p-1" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                        <span class="sr-only">Open user menu</span>
                        <span class="h-8 w-8 rounded-full bg-indigo-500 flex items-center justify-center text-white font-semibold text-xs"><?= substr($currentUsername, 0, 1) ?></span>
                        <span class="ml-2 mr-1 text-gray-700 dark:text-gray-200 hidden lg:inline"><?= htmlspecialchars($currentUsername) ?></span>
                    </button>

                    <!-- Profile dropdown, show/hide based on menu state. -->
                    <div x-show="open" @click.outside="open = false" 
                         x-transition:enter="transition ease-out duration-100" 
                         x-transition:enter-start="transform opacity-0 scale-95" 
                         x-transition:enter-end="transform opacity-100 scale-100" 
                         x-transition:leave="transition ease-in duration-75" 
                         x-transition:leave-start="transform opacity-100 scale-100" 
                         x-transition:leave-end="transform opacity-0 scale-95" 
                         class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white dark:bg-gray-700 ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                        
                        <div class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300 border-b dark:border-gray-600">
                             <?= htmlspecialchars($currentUsername) ?> (<?= ucfirst($currentRole) ?>)
                        </div>
                        <a href="/profile" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600" role="menuitem" tabindex="-1" id="user-menu-item-0">
                            Profil Anda
                        </a>
                        <a href="/logout" class="block px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-gray-600" role="menuitem" tabindex="-1" id="user-menu-item-2">
                            Keluar
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="-mr-2 flex sm:hidden">
                <button id="mobile-menu-button" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <!-- Icon Menu (Hapus Alpine x-cloak jika tidak pakai) -->
                    <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Icon Close (Hapus Alpine x-cloak jika tidak pakai) -->
                    <svg class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu (Menggunakan Alpine.js, akan diaktifkan oleh JS di main.js) -->
    <div x-data="{ open: false }" x-init="document.getElementById('mobile-menu-button').onclick = () => { open = !open }" class="sm:hidden" id="mobile-menu">
        <div x-show="open" class="px-2 pt-2 pb-3 space-y-1">
            <a href="/" class="text-gray-700 dark:text-gray-200 block px-3 py-2 rounded-md text-base font-medium hover:bg-indigo-50 dark:hover:bg-gray-700">Dashboard</a>
            <a href="/activities" class="text-gray-700 dark:text-gray-200 block px-3 py-2 rounded-md text-base font-medium hover:bg-indigo-50 dark:hover:bg-gray-700">Aktivitas</a>
            <a href="/locations" class="text-gray-700 dark:text-gray-200 block px-3 py-2 rounded-md text-base font-medium hover:bg-indigo-50 dark:hover:bg-gray-700">Lokasi Favorit</a>
            <?php if ($currentRole === 'admin'): ?>
                <a href="/admin/reports" class="text-red-600 dark:text-red-400 block px-3 py-2 rounded-md text-base font-medium hover:bg-red-50 dark:hover:bg-gray-700">Laporan (Admin)</a>
            <?php endif; ?>
            <a href="/logout" class="text-red-600 dark:text-red-400 block px-3 py-2 rounded-md text-base font-medium hover:bg-red-50 dark:hover:bg-gray-700 mt-2 border-t pt-2 dark:border-gray-600">Keluar</a>
        </div>
    </div>
</nav>