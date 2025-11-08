<?php

namespace App\Services;

use App\Services\CacheService;
use Exception;

class WeatherApiClient {
    private string $apiKey;
    private string $apiUrlCurrent = "https://api.openweathermap.org/data/2.5/weather?";
    private string $apiUrlForecast = "https://api.openweathermap.org/data/2.5/forecast?";
    private CacheService $cacheService;

    public function __construct(CacheService $cacheService) {
        $apiKey = $_ENV['OPENWEATHER_API_KEY'] ?? null;
        if (empty($apiKey)) {
            throw new Exception("OPENWEATHER_API_KEY tidak ditemukan di .env.");
        }
        $this->apiKey = $apiKey;
        $this->cacheService = $cacheService;
    }

    /**
     * FUNGSI BARU: Mengambil data cuaca SAAT INI.
     */
    public function getCurrentWeather(float $lat, float $lon): ?array {
        $cacheKey = "weather:current:{$lat},{$lon}";
        
        $cachedData = $this->cacheService->get($cacheKey);
        if ($cachedData) {
            error_log("Current weather fetched from cache for key: " . $cacheKey);
            return $cachedData;
        }

        $url = $this->apiUrlCurrent . http_build_query([
            'lat' => $lat,
            'lon' => $lon,
            'appid' => $this->apiKey,
            'units' => 'metric',
            'lang' => 'id'
        ]);
        
        $response = $this->fetchUrl($url);

        if ($response && isset($response['weather'])) {
            $this->cacheService->set($cacheKey, $response);
            error_log("Current weather fetched from API and saved to cache: " . $cacheKey);
            return $response;
        }

        return null;
    }

    /**
     * FUNGSI BARU: Mengambil data prakiraan 5 HARI / 3 JAM.
     */
    public function getForecast(float $lat, float $lon): ?array {
        $cacheKey = "weather:forecast:{$lat},{$lon}";

        $cachedData = $this->cacheService->get($cacheKey);
        if ($cachedData) {
            error_log("Forecast fetched from cache for key: " . $cacheKey);
            return $cachedData;
        }

        $url = $this->apiUrlForecast . http_build_query([
            'lat' => $lat,
            'lon' => $lon,
            'appid' => $this->apiKey,
            'units' => 'metric',
            'lang' => 'id'
        ]);
        
        $response = $this->fetchUrl($url);

        if ($response && isset($response['list'])) {
            $this->cacheService->set($cacheKey, $response);
            error_log("Forecast fetched from API and saved to cache: " . $cacheKey);
            return $response;
        }

        return null;
    }
    
    /**
     * Helper function (INI YANG DIPERBAIKI)
     */
    private function fetchUrl(string $url): ?array {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        // =======================================
        // PERBAIKAN FINAL: BYPASS SSL
        // Kita paksa nonaktifkan verifikasi SSL di sini
        // karena php.ini tidak terbaca dengan benar.
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        // =======================================

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            error_log("cURL Error (App): " . curl_error($ch));
            curl_close($ch);
            return null;
        }
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log("API Error (App): HTTP code {$httpCode}. Response: " . $response);
            return null;
        }

        return json_decode($response, true);
    }
}