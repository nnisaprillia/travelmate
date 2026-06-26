<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use App\Services\WeatherService;
use App\Models\Destination;

new #[Layout('layouts.app')] class extends Component {
    public $userName;
    
    // Fitur Pencarian
    public string $searchQuery = '';
    public ?object $searchedWeather = null;
    public $searchedDestinations = [];
    public bool $hasSearched = false;
    
    // State/Data Dummy (Statistik & Histori)
    public $totalBookings = 12;
    public $favoriteDestination = 'Bali (Outdoor)';
    public $todayWeather = 'Cerah (28°C)';
    public $todayRecommendation = 'Pantai Kuta (Outdoor)';

    public array $recentRecommendations = [
        [
            'id' => 1,
            'old_destination' => 'Tangkuban Perahu',
            'new_destination' => 'Trans Studio Bandung',
            'reason' => 'Cuaca menunjukkan Rain. Agen telah mengalihkan ke destinasi Indoor alternatif.',
            'date' => '2026-06-25'
        ],
        [
            'id' => 2,
            'old_destination' => 'Candi Borobudur',
            'new_destination' => 'Museum Ullen Sentalu',
            'reason' => 'Cuaca menunjukkan Thunderstorm. Agen merekomendasikan destinasi Indoor.',
            'date' => '2026-06-22'
        ],
    ];

    public function mount()
    {
        $this->userName = Auth::user()->name ?? 'Pengguna';
    }

    public function searchLocation(WeatherService $weatherService)
    {
        if (empty(trim($this->searchQuery))) {
            return;
        }

        $this->hasSearched = true;
        
        // 1. Ambil Cuaca dari WeatherService
        $this->searchedWeather = $weatherService->getCurrentWeather($this->searchQuery);

        // 2. Ambil Rekomendasi Destinasi (Fallback ke Dummy jika DB kosong/tabel belum siap)
        try {
            $destinations = Destination::where('city', 'LIKE', "%{$this->searchQuery}%")
                                       ->where('is_open', true)
                                       ->orderBy('rating', 'desc')
                                       ->take(4)
                                       ->get();
            $this->searchedDestinations = $destinations->isEmpty() ? [] : $destinations;
        } catch (\Exception $e) {
            $this->searchedDestinations = [];
        }

        // Data Dummy untuk presentasi visual jika belum ada data di Database
        if (empty($this->searchedDestinations)) {
            $this->searchedDestinations = [
                (object) [
                    'name' => 'Taman Kota ' . ucfirst($this->searchQuery),
                    'category' => 'Outdoor',
                    'rating' => 4.7,
                    'image' => 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?w=400&q=80',
                ],
                (object) [
                    'name' => 'Museum ' . ucfirst($this->searchQuery),
                    'category' => 'Indoor',
                    'rating' => 4.9,
                    'image' => 'https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?w=400&q=80',
                ]
            ];
        }
    }
    
    public function resetSearch()
    {
        $this->hasSearched = false;
        $this->searchQuery = '';
    }
};
?>

<div>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Hero Search Section (Sesuai Tema Landing Page) -->
            <div class="relative bg-blue-600 rounded-3xl overflow-hidden shadow-lg shadow-blue-600/30">
                <div class="absolute inset-0 bg-gradient-to-tr from-blue-700 to-blue-500 opacity-90"></div>
                <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white rounded-full mix-blend-overlay filter blur-3xl opacity-20 animate-[pulse_4s_cubic-bezier(0.4,0,0.6,1)_infinite]"></div>
                
                <div class="relative p-8 md:p-12 text-white flex flex-col md:flex-row items-center justify-between">
                    <div class="w-full md:w-2/3">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-sm text-white font-semibold text-xs mb-4 border border-white/20">
                            <span class="flex h-2 w-2 rounded-full bg-green-400 animate-pulse"></span>
                            AI Travel Assistant Ready
                        </div>
                        <h3 class="text-3xl md:text-5xl font-extrabold mb-4 tracking-tight">
                            Halo, {{ $userName }}! 🌤️
                        </h3>
                        <p class="text-blue-100 text-lg mb-8 max-w-xl leading-relaxed">
                            Cek kondisi cuaca di kota tujuanmu dan dapatkan rekomendasi tempat wisata paling adaptif secara seketika.
                        </p>
                        
                        <!-- Search Form -->
                        <form wire:submit="searchLocation" class="relative max-w-xl">
                            <div class="relative flex items-center">
                                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <input wire:model="searchQuery" type="text" placeholder="Cari kota tujuan (contoh: Bali, Bandung)..." class="w-full pl-14 pr-36 py-4 rounded-2xl border-0 focus:ring-4 focus:ring-white/30 text-gray-900 shadow-2xl placeholder-gray-400 font-medium text-lg transition-all" required>
                                <button type="submit" class="absolute right-2 top-2 bottom-2 bg-gray-900 hover:bg-black text-white px-6 rounded-xl font-semibold transition-all shadow-md flex items-center gap-2 group">
                                    <span wire:loading.remove wire:target="searchLocation">Cari</span>
                                    <svg wire:loading.remove wire:target="searchLocation" class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    
                                    <svg wire:loading wire:target="searchLocation" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="hidden md:block w-1/3 text-right">
                         <svg class="w-40 h-40 inline-block text-white opacity-90 drop-shadow-2xl animate-[bounce_3s_infinite]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Hasil Pencarian -->
            @if($hasSearched)
            <div class="animate-[fadeIn_0.5s_ease-out]">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-2xl font-bold text-gray-900">Hasil untuk: <span class="text-blue-600">"{{ ucwords($searchQuery) }}"</span></h3>
                    <button wire:click="resetSearch" class="px-4 py-2 bg-white border border-gray-200 text-gray-600 rounded-lg text-sm font-semibold hover:bg-gray-50 transition-colors shadow-sm">Tutup Pencarian</button>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Cuaca Card -->
                    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm relative overflow-hidden group hover:shadow-lg transition-all duration-300">
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                        <h4 class="text-gray-500 font-bold tracking-wide uppercase text-xs mb-6 relative z-10">Live Weather Data</h4>
                        
                        @if($searchedWeather && $searchedWeather->weather !== 'Unknown')
                            <div class="flex items-center justify-between relative z-10 mb-6">
                                <div>
                                    <div class="text-6xl font-extrabold text-gray-900 tracking-tighter">{{ round($searchedWeather->temperature) }}&deg;</div>
                                    <div class="mt-2 inline-block px-3 py-1 bg-blue-100 text-blue-700 font-bold rounded-lg">{{ $searchedWeather->weather }}</div>
                                </div>
                                <div class="text-blue-500 bg-blue-50 p-4 rounded-2xl">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                </div>
                            </div>
                            <p class="text-gray-500 capitalize font-medium relative z-10 border-b border-gray-100 pb-4 mb-4">{{ $searchedWeather->description }}</p>
                            <div class="grid grid-cols-2 gap-4 relative z-10">
                                <div>
                                    <div class="text-xs text-gray-400 font-semibold mb-1">Kelembapan</div>
                                    <div class="font-bold text-gray-900 flex items-center gap-1">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                                        {{ $searchedWeather->humidity }}%
                                    </div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-400 font-semibold mb-1">Kecepatan Angin</div>
                                    <div class="font-bold text-gray-900 flex items-center gap-1">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        {{ $searchedWeather->wind_speed }} m/s
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-red-500 font-medium relative z-10 flex flex-col items-center justify-center py-8 text-center">
                                <svg class="w-12 h-12 mb-3 text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Data cuaca tidak tersedia untuk kota ini.
                            </div>
                        @endif
                    </div>

                    <!-- Rekomendasi Destinasi -->
                    <div class="lg:col-span-2">
                        <h4 class="text-gray-500 font-bold tracking-wide uppercase text-xs mb-4">Rekomendasi di {{ ucwords($searchQuery) }}</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            @forelse($searchedDestinations as $dest)
                            <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm hover:-translate-y-1 hover:shadow-xl hover:border-blue-100 transition-all duration-300 group">
                                <div class="relative h-32 overflow-hidden">
                                    <img src="{{ $dest->image ?? 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?w=400&q=80' }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500" alt="Destination">
                                    <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider shadow-sm">
                                        {{ $dest->category ?? 'Destination' }}
                                    </div>
                                </div>
                                <div class="p-5">
                                    <h5 class="font-bold text-gray-900 group-hover:text-blue-600 transition-colors text-lg mb-2">{{ $dest->name }}</h5>
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm font-bold text-gray-700 flex items-center gap-1 bg-yellow-50 px-2 py-1 rounded-lg">
                                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                            {{ $dest->rating ?? '4.5' }}
                                        </div>
                                        <button class="text-blue-600 font-semibold text-sm hover:text-blue-800 flex items-center gap-1">
                                            Detail <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-span-2 bg-white rounded-3xl p-10 text-center text-gray-500 border border-gray-100 shadow-sm">
                                <div class="bg-gray-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <h4 class="text-gray-900 font-bold mb-1">Belum ada destinasi</h4>
                                <p class="text-sm">Tidak ditemukan destinasi wisata di kota ini.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Stats Grid (4 Cards) - Gaya disesuaikan dengan Landing Page -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Stat 1 -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-gray-500 font-medium">Total Booking</h4>
                        <div class="w-12 h-12 bg-blue-50 rounded-xl text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-gray-900">{{ $totalBookings }}</p>
                    <p class="text-sm text-emerald-500 mt-2 font-medium bg-emerald-50 inline-flex items-center px-2 py-1 rounded-md">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        +2 bulan ini
                    </p>
                </div>

                <!-- Stat 2 -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-gray-500 font-medium">Destinasi Favorit</h4>
                        <div class="w-12 h-12 bg-blue-50 rounded-xl text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                        </div>
                    </div>
                    <p class="text-xl font-bold text-gray-900 truncate" title="{{ $favoriteDestination }}">{{ $favoriteDestination }}</p>
                    <p class="text-sm text-gray-400 mt-2">Berdasarkan riwayat Anda</p>
                </div>

                <!-- Stat 3 -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-gray-500 font-medium">Cuaca Hari Ini</h4>
                        <div class="w-12 h-12 bg-amber-50 rounded-xl text-amber-500 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        </div>
                    </div>
                    <p class="text-xl font-bold text-gray-900">{{ $todayWeather }}</p>
                    <p class="text-sm text-gray-400 mt-2">Update terakhir jam 08:00</p>
                </div>

                <!-- Stat 4 -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-gray-500 font-medium flex-1">Rekomendasi Hari Ini</h4>
                        <div class="w-12 h-12 bg-blue-50 rounded-xl text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                    </div>
                    <p class="text-xl font-bold text-gray-900 truncate" title="{{ $todayRecommendation }}">{{ $todayRecommendation }}</p>
                    <p class="text-sm text-emerald-500 mt-2 font-medium bg-emerald-50 inline-flex items-center px-2 py-1 rounded-md">
                        Cocok dengan cuaca
                    </p>
                </div>
            </div>

            <!-- Content Grid (Quick Actions & Recent Recommendations) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Quick Actions Menu -->
                <div class="lg:col-span-1 bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                        Quick Action
                    </h3>
                    <div class="space-y-4">
                        <a href="#" class="flex items-center p-4 rounded-2xl bg-gray-50 hover:bg-blue-600 hover:text-white text-gray-700 transition-all border border-transparent hover:shadow-lg hover:shadow-blue-600/30 group">
                            <div class="bg-white p-2 rounded-xl text-blue-600 mr-4 transition-colors">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <span class="font-bold text-[15px]">Lihat Destinasi</span>
                            <svg class="h-5 w-5 ml-auto opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>
                        <a href="#" class="flex items-center p-4 rounded-2xl bg-gray-50 hover:bg-blue-600 hover:text-white text-gray-700 transition-all border border-transparent hover:shadow-lg hover:shadow-blue-600/30 group">
                            <div class="bg-white p-2 rounded-xl text-blue-600 mr-4 transition-colors">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                            <span class="font-bold text-[15px]">Booking Saya</span>
                            <svg class="h-5 w-5 ml-auto opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>
                        <a href="{{ route('profile') }}" class="flex items-center p-4 rounded-2xl bg-gray-50 hover:bg-blue-600 hover:text-white text-gray-700 transition-all border border-transparent hover:shadow-lg hover:shadow-blue-600/30 group">
                            <div class="bg-white p-2 rounded-xl text-blue-600 mr-4 transition-colors">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            </div>
                            <span class="font-bold text-[15px]">Profil Saya</span>
                            <svg class="h-5 w-5 ml-auto opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </div>
                </div>

                <!-- Recent Recommendations List -->
                <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                            </div>
                            Riwayat Rekomendasi Agen
                        </h3>
                        <a href="#" class="text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors bg-blue-50 px-4 py-2 rounded-xl hover:bg-blue-100">Lihat Semua</a>
                    </div>
                    
                    <div class="space-y-5">
                        @forelse($recentRecommendations as $log)
                        <div class="p-6 border border-gray-100 rounded-2xl hover:border-blue-300 hover:shadow-lg hover:shadow-blue-600/5 transition-all duration-300 bg-white group relative overflow-hidden">
                            <!-- Aksen garis biru di kiri -->
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-500 rounded-l-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            
                            <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-4 gap-3">
                                <div class="flex items-center flex-wrap gap-2 sm:gap-3">
                                    <span class="px-4 py-1.5 bg-gray-100 text-gray-500 text-xs font-bold rounded-xl line-through tracking-wide">
                                        {{ $log['old_destination'] }}
                                    </span>
                                    <div class="bg-blue-50 p-1.5 rounded-full text-blue-600">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                    </div>
                                    <span class="px-4 py-1.5 bg-blue-600 text-white text-xs font-bold rounded-xl tracking-wide shadow-md shadow-blue-600/20">
                                        {{ $log['new_destination'] }}
                                    </span>
                                </div>
                                <span class="text-xs text-gray-500 font-bold flex items-center bg-gray-50 px-3 py-1.5 rounded-xl border border-gray-100">
                                    <svg class="h-4 w-4 mr-1.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    {{ \Carbon\Carbon::parse($log['date'])->translatedFormat('d F Y') }}
                                </span>
                            </div>
                            <p class="text-[15px] text-gray-600 flex items-start leading-relaxed font-medium">
                                <svg class="h-5 w-5 mr-3 text-amber-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                {{ $log['reason'] }}
                            </p>
                        </div>
                        @empty
                        <div class="text-center py-12 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                                <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            </div>
                            <p class="text-gray-500 font-bold">Belum ada aktivitas agen.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
