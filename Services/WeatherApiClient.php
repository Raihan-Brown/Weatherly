<?php

namespace App\Services;

use App\Services\CacheService;
use Exception;

class WeatherApiClient {
    private string $apiKey;
    private string $apiUrl = "https://api.openweathermap.org/data/3.0/onecall?";
    private CacheService $cacheService;

    public function __construct(CacheService $cacheService) {
        $apiKey = getenv('OPENWEATHER_API_KEY');
        if (empty($apiKey)) {
            throw new Exception("OPENWEATHER_API_KEY tidak ditemukan di .env.");
        }
        $this->apiKey = $apiKey;
        $this->cacheService = $cacheService;
    }

    /**
     * Mengambil data prakiraan cuaca 7 hari dari OpenWeatherMap.
     * Menggunakan cache sebelum melakukan permintaan HTTP.
     *
     * @param float $lat Latitude lokasi
     * @param float $lon Longitude lokasi
     * @return array|null Data cuaca lengkap, atau null jika gagal.
     */
    public function getWeatherData(float $lat, float $lon): ?array {
        $cacheKey = "weather:{$lat},{$lon}";

        // 1. Coba ambil dari cache
        $cachedData = $this->cacheService->get($cacheKey);
        if ($cachedData) {
            error_log("Weather data fetched from cache for key: " . $cacheKey);
            return $cachedData;
        }

        // 2. Jika tidak ada di cache, lakukan permintaan API
        $url = $this->apiUrl . http_build_query([
            'lat' => $lat,
            'lon' => $lon,
            'appid' => $this->apiKey,
            'exclude' => 'minutely,hourly,alerts', // Kita ambil current, daily, dan historical
            'units' => 'metric', // Celcius
            'lang' => 'id' // Bahasa Indonesia
        ]);
        
        $response = $this->fetchUrl($url);

        if ($response && isset($response['current'])) {
            // 3. Simpan respons yang valid ke cache (TTL default 10 menit)
            $this->cacheService->set($cacheKey, $response);
            error_log("Weather data fetched from API and saved to cache: " . $cacheKey);
            return $response;
        }

        return null;
    }
    
    /**
     * Helper function untuk melakukan panggilan HTTP menggunakan cURL.
     * @param string $url URL API
     * @return array|null JSON decoded array atau null jika gagal
     */
    private function fetchUrl(string $url): ?array {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Timeout 10 detik

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            error_log("cURL Error: " . curl_error($ch));
            curl_close($ch);
            return null;
        }
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log("API Error: HTTP code {$httpCode}. Response: " . $response);
            return null;
        }

        return json_decode($response, true);
    }
}