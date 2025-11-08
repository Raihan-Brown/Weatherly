<?php

// 1. Muat Autoloader dan Config
require_once __DIR__ . '/../vendor/autoload.php';
use App\Config\Config;

try {
    Config::load(__DIR__ . '/..');
} catch (Exception $e) {
    die('Gagal memuat .env: ' . $e->getMessage());
}

// 2. Ambil data dari .env
$apiKey = $_ENV['OPENWEATHER_API_KEY'] ?? 'API_KEY_TIDAK_DITEMUKAN';
$lat = -6.2088; // Jakarta
$lon = 106.8456;

echo "<h1>Tes API 'Free Plan' (Mode Bypass SSL)</h1>";
echo "<p>Menggunakan API Key: " . htmlspecialchars($apiKey) . "</p>";

// ==========================================================
// TES 1: Cuaca Saat Ini (Weather)
// ==========================================================
$url_current = "https://api.openweathermap.org/data/2.5/weather?lat={$lat}&lon={$lon}&appid={$apiKey}&units=metric";

echo "<h2>Tes 1: Cuaca Saat Ini</h2>";
echo "Mencoba menghubungi: $url_current <hr>";

$ch_current = curl_init($url_current);
curl_setopt($ch_current, CURLOPT_RETURNTRANSFER, true);

// === BYPASS SSL SEMENTARA UNTUK TES ===
// Kita menonaktifkan pemeriksaan sertifikat
curl_setopt($ch_current, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch_current, CURLOPT_SSL_VERIFYHOST, false);
// =======================================

$response_current = curl_exec($ch_current);
$http_code_current = curl_getinfo($ch_current, CURLINFO_HTTP_CODE);

if (curl_errno($ch_current)) {
    echo "<h3>KONEKSI GAGAL (CUACA SAAT INI)</h3>";
    echo "<pre>" . curl_error($ch_current) . "</pre>";
} else {
    echo "<h3>KONEKSI BERHASIL (CUACA SAAT INI)</h3>";
    echo "<b>HTTP Code: $http_code_current</b>";
    echo "<pre>";
    print_r(json_decode($response_current, true));
    echo "</pre>";
}
curl_close($ch_current);

echo "<hr><hr>";

// ==========================================================
// TES 2: Prakiraan 5 Hari (Forecast)
// ==========================================================
$url_forecast = "https://api.openweathermap.org/data/2.5/forecast?lat={$lat}&lon={$lon}&appid={$apiKey}&units=metric";

echo "<h2>Tes 2: Prakiraan 5 Hari</h2>";
echo "Mencoba menghubungi: $url_forecast <hr>";

$ch_forecast = curl_init($url_forecast);
curl_setopt($ch_forecast, CURLOPT_RETURNTRANSFER, true);

// === BYPASS SSL SEMENTARA UNTUK TES ===
curl_setopt($ch_forecast, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch_forecast, CURLOPT_SSL_VERIFYHOST, false);
// =======================================

$response_forecast = curl_exec($ch_forecast);
$http_code_forecast = curl_getinfo($ch_forecast, CURLINFO_HTTP_CODE);

if (curl_errno($ch_forecast)) {
    echo "<h3>KONEKSI GAGAL (PRAKIRAAN)</h3>";
    echo "<pre>" . curl_error($ch_forecast) . "</pre>";
} else {
    echo "<h3>KONEKSI BERHASIL (PRAKIRAAN)</h3>";
    echo "<b>HTTP Code: $http_code_forecast</b>";
    echo "<pre>";
    print_r(json_decode($response_forecast, true));
    echo "</pre>";
}
curl_close($ch_forecast);