<?php

namespace App\Services;

use App\Models\Destination;
use Illuminate\Database\Eloquent\Builder;

class RecommendationService
{
    /**
     * Mencari destinasi alternatif berdasarkan destinasi awal yang dipilih pengguna.
     * Menggunakan Eloquent ORM secara bertahap agar mudah dikembangkan (extensible)
     * jika ada penambahan filter harga, jarak, atau kriteria lain di masa depan.
     *
     * @param Destination $destination
     * @return Destination|null
     */
    public function findAlternativeDestination(Destination $destination): ?Destination
    {
        // Memulai Eloquent Query Builder dari model Destination
        $query = Destination::query();

        // 1. Filter Dasar: Harus di kota yang sama dan bukan destinasi itu sendiri
        $query->where('city', $destination->city)
              ->where('id', '!=', $destination->id);

        // 2. Filter Status Buka: Tempat harus sedang buka
        $query->where('is_open', true);

        // 3. Filter Kategori Adaptif (Cuaca): 
        // Jika destinasi awal adalah Outdoor, kita cari yang Indoor.
        if (strtolower($destination->category) === 'outdoor') {
            $query->where('category', 'Indoor');
        }

        /**
         * -------------------------------------------------------------------
         * EXTENSIBILITY POINT:
         * Di masa depan, filter harga atau jarak bisa ditambahkan di sini.
         * Contoh:
         * if ($request->has('max_price')) {
         *     $query->where('price', '<=', $request->max_price);
         * }
         * -------------------------------------------------------------------
         */

        // 4. Prioritas: Ambil yang memiliki rating tertinggi
        $query->orderBy('rating', 'desc');

        // Kembalikan satu hasil teratas, atau null jika tidak ada yang cocok
        return $query->first();
    }
}
