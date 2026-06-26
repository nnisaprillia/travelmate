<?php

namespace App\Services;

use App\Models\WeatherLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    /**
     * Mengambil data cuaca terkini dari OpenWeather API berdasarkan nama kota.
     *
     * @param string $city
     * @return object
     */
    public function getCurrentWeather(string $city): object
    {
        $apiKey = config('services.openweather.key');
        $baseUrl = config('services.openweather.base_url');

        if (empty($apiKey) || empty($baseUrl)) {
            Log::error("Konfigurasi OpenWeather API tidak lengkap.");
            return $this->getFallbackWeather($city, 'Configuration Error');
        }

        try {
            $response = Http::get($baseUrl, [
                'q' => $city,
                'appid' => $apiKey,
                'units' => 'metric'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                $weatherData = (object) [
                    'city' => $city,
                    'weather' => $data['weather'][0]['main'] ?? 'Unknown',
                    'description' => $data['weather'][0]['description'] ?? 'Unknown',
                    'temperature' => $data['main']['temp'] ?? null,
                    'humidity' => $data['main']['humidity'] ?? null,
                    'wind_speed' => $data['wind']['speed'] ?? null,
                    'checked_at' => now(),
                ];

                $this->logWeather($weatherData);

                return $weatherData;
            }

            // Menangani status error HTTP (misal: 404 City Not Found, 401 Unauthorized)
            $errorMessage = $response->json('message') ?? 'Unknown API Error';
            Log::error("OpenWeather API gagal memuat kota {$city}: {$errorMessage}");
            
            return $this->getFallbackWeather($city, $errorMessage);

        } catch (\Exception $e) {
            // Menangani error dari network atau timeout
            Log::error("Exception saat memuat cuaca untuk kota {$city}: " . $e->getMessage());
            return $this->getFallbackWeather($city, 'Connection Error');
        }
    }

    /**
     * Mencatat history pengambilan data cuaca ke database.
     *
     * @param object $weatherData
     * @return void
     */
    private function logWeather(object $weatherData): void
    {
        WeatherLog::create([
            'city' => $weatherData->city,
            'weather' => $weatherData->weather,
            'temperature' => $weatherData->temperature,
            'humidity' => $weatherData->humidity,
            'checked_at' => $weatherData->checked_at,
        ]);
    }

    /**
     * Menyediakan response object konsisten jika terjadi kegagalan sistem atau koneksi.
     * Tidak melempar throw Exception ke frontend/agent untuk menjaga flow Rule-Based Agent.
     *
     * @param string $city
     * @param string $errorReason
     * @return object
     */
    private function getFallbackWeather(string $city, string $errorReason): object
    {
        return (object) [
            'city' => $city,
            'weather' => 'Unknown',
            'description' => $errorReason,
            'temperature' => null,
            'humidity' => null,
            'wind_speed' => null,
            'checked_at' => now(),
        ];
    }
}
