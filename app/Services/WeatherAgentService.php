<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\RecommendationLog;
use Illuminate\Support\Facades\DB;

class WeatherAgentService
{
    /**
     * WeatherAgentService bertindak sebagai Rule-Based AI Core.
     * Melalui Dependency Injection, service ini dapat memanggil komponen lain dengan rapi.
     */
    public function __construct(
        private readonly WeatherService $weatherService,
        private readonly RecommendationService $recommendationService
    ) {}

    /**
     * Alur kerja utama Agen:
     * 1. Terima parameter Booking (memastikan relasi siap).
     * 2. Cek cuaca melalui WeatherService.
     * 3. Ambil keputusan berdasarkan Rules Cuaca.
     *
     * @param Booking $booking
     * @return array
     */
    public function analyzeAndRecommend(Booking $booking): array
    {
        // 1. Memastikan relasi Destination dan User dimuat agar tidak terkena N+1 Query Problem
        $booking->loadMissing(['destination', 'user']);
        $originalDestination = $booking->destination;

        if (!$originalDestination) {
            return $this->formatResponse('error', 'Data Booking tidak memiliki relasi destinasi yang valid.', null);
        }

        // 2. Mengambil data cuaca berdasarkan nama kota pada destinasi awal
        $weatherData = $this->weatherService->getCurrentWeather($originalDestination->city);

        // 3. Menentukan Rule-Based Kondisi Cuaca
        $badWeatherConditions = ['Rain', 'Drizzle', 'Thunderstorm'];
        $isBadWeather = in_array($weatherData->weather, $badWeatherConditions);

        // 4. Evaluasi Logika Keputusan Agen
        if ($isBadWeather) {
            // Cuaca buruk, panggil RecommendationService mencari alternatif Indoor terbaik
            $alternativeDestination = $this->recommendationService->findAlternativeDestination($originalDestination);

            if ($alternativeDestination) {
                // Berhasil mendapatkan destinasi alternatif
                return $this->processDestinationSwap(
                    $booking, 
                    $originalDestination, 
                    $alternativeDestination, 
                    $weatherData->weather
                );
            }
            
            // Cuaca buruk, tetapi nihil destinasi alternatif Indoor
            return $this->formatResponse(
                'unchanged', 
                "Peringatan: Cuaca diprediksi {$weatherData->weather}. Tidak ada alternatif destinasi Indoor di kota {$originalDestination->city}, sehingga rekomendasi awal tetap dipertahankan.", 
                $originalDestination
            );
        }

        // 5. Cuaca baik (Clear / Clouds), destinasi awal aman untuk dikunjungi
        return $this->formatResponse(
            'unchanged', 
            "Cuaca bersahabat ({$weatherData->weather}). Destinasi pilihan awal Anda siap untuk dinikmati.", 
            $originalDestination
        );
    }

    /**
     * Menjalankan prosedur bisnis jika agen memutuskan untuk mengganti destinasi.
     * Menerapkan DB Transaction agar Logging dan Update sinkron (ACID compliant).
     *
     * @param Booking $booking
     * @param Destination $oldDestination
     * @param Destination $newDestination
     * @param string $weatherCondition
     * @return array
     */
    private function processDestinationSwap(Booking $booking, Destination $oldDestination, Destination $newDestination, string $weatherCondition): array
    {
        $reason = "Pergantian Rekomendasi: Cuaca menunjukkan {$weatherCondition}. Agen telah mengalihkan ke destinasi Indoor alternatif ({$newDestination->name}).";

        DB::transaction(function () use ($booking, $oldDestination, $newDestination, $reason) {
            // Update destinasi pada Booking pengguna
            $booking->update([
                'destination_id' => $newDestination->id
            ]);

            // Menyimpan riwayat perubahan agen ke log melalui method terpisah
            $this->logRecommendationChange($booking->id, $oldDestination->id, $newDestination->id, $reason);
        });

        return $this->formatResponse('changed', $reason, $newDestination);
    }

    /**
     * Mencatat riwayat perubahan rekomendasi destinasi oleh agen ke dalam database.
     * Dipisahkan menjadi method tersendiri agar mudah digunakan kembali (reusable).
     *
     * @param int $bookingId
     * @param int $oldDestinationId
     * @param int $newDestinationId
     * @param string $reason
     * @return void
     */
    private function logRecommendationChange(int $bookingId, int $oldDestinationId, int $newDestinationId, string $reason): void
    {
        RecommendationLog::create([
            'booking_id' => $bookingId,
            'old_destination_id' => $oldDestinationId,
            'new_destination_id' => $newDestinationId,
            'reason' => $reason,
        ]);
    }

    /**
     * Standarisasi format pengembalian (return array) yang dikeluarkan oleh agen.
     *
     * @param string $status
     * @param string $message
     * @param Destination|null $destination
     * @return array
     */
    private function formatResponse(string $status, string $message, ?Destination $destination): array
    {
        return [
            'status' => $status,
            'message' => $message,
            'destination' => $destination,
        ];
    }
}
