<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>TravelMate - Weather Adaptive Guide</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans bg-gray-50 text-gray-900">
        
        <!-- Navbar -->
        <nav class="fixed w-full z-50 top-0 bg-white/80 backdrop-blur-md border-b border-gray-100 shadow-sm transition-all">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-600/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="font-bold text-2xl text-gray-900 tracking-tight">TravelMate</span>
                    </div>

                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Home</a>
                        <a href="#destinations" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Destinations</a>
                        <a href="#how-it-works" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">How it Works</a>
                        <a href="#about" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">About</a>
                        <a href="#contact" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Contact</a>
                    </div>

                    <!-- Auth Buttons -->
                    <div class="hidden md:flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-medium transition-all shadow-lg shadow-blue-600/30 hover:shadow-blue-600/50 transform hover:-translate-y-0.5">Register</a>
                                @endif
                            @endauth
                        @endif
                    </div>

                    <!-- Mobile menu button -->
                    <div class="md:hidden flex items-center">
                        <button class="text-gray-600 hover:text-gray-900 focus:outline-none p-2">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
            <div class="absolute inset-0 bg-blue-50/50 z-0"></div>
            <!-- Decorative circle -->
            <div class="absolute top-20 right-0 -mr-20 w-72 h-72 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-[pulse_4s_cubic-bezier(0.4,0,0.6,1)_infinite]"></div>
            <div class="absolute top-40 left-20 w-72 h-72 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-[pulse_4s_cubic-bezier(0.4,0,0.6,1)_infinite]" style="animation-delay: 2s;"></div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100 text-blue-700 font-semibold text-sm mb-6">
                            <span class="flex h-2 w-2 rounded-full bg-blue-600"></span>
                            AI-Powered Travel Companion
                        </div>
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                            Travel Smarter with <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-400">Weather-Adaptive</span> Recommendations
                        </h1>
                        <p class="text-lg md:text-xl text-gray-600 mb-8 max-w-2xl mx-auto lg:mx-0">
                            Don't let bad weather ruin your trip. TravelMate automatically adapts your itinerary based on real-time weather forecasts, ensuring you always get the best experience, rain or shine.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <a href="#destinations" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all shadow-lg shadow-blue-600/30 hover:shadow-blue-600/50 transform hover:-translate-y-1 flex items-center justify-center gap-2">
                                Explore Destinations
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                            <a href="{{ route('register') ?? '#' }}" class="bg-white hover:bg-gray-50 text-gray-900 border border-gray-200 px-8 py-4 rounded-xl font-semibold text-lg transition-all shadow-sm hover:shadow-md flex items-center justify-center">
                                Get Started
                            </a>
                        </div>
                    </div>
                    <div class="relative hidden lg:block">
                        <div class="absolute inset-0 bg-gradient-to-tr from-blue-100 to-white rounded-3xl transform rotate-3 scale-105"></div>
                        <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Traveler" class="relative rounded-3xl shadow-2xl object-cover h-[500px] w-full transform transition hover:scale-[1.02] duration-500">
                        
                        <!-- Floating Card -->
                        <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-2xl shadow-xl border border-gray-100 flex items-center gap-4 animate-[bounce_3s_infinite]">
                            <div class="bg-blue-100 p-3 rounded-full text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium">Current Weather</p>
                                <p class="text-gray-900 font-bold">24°C, Sunny - Perfect for Beach!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Intelligent Travel Features</h2>
                    <p class="text-lg text-gray-600">Everything you need for a seamless journey, powered by smart technology and real-time data.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white transition-all duration-300 hover:shadow-xl hover:-translate-y-2 border border-gray-100 hover:border-blue-100 group">
                        <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Weather Adaptive</h3>
                        <p class="text-gray-600 leading-relaxed">Automatically switches suggestions between indoor and outdoor activities based on weather.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white transition-all duration-300 hover:shadow-xl hover:-translate-y-2 border border-gray-100 hover:border-blue-100 group">
                        <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Smart Booking</h3>
                        <p class="text-gray-600 leading-relaxed">Book tickets and accommodations easily with our integrated smart booking system.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white transition-all duration-300 hover:shadow-xl hover:-translate-y-2 border border-gray-100 hover:border-blue-100 group">
                        <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Interactive Maps</h3>
                        <p class="text-gray-600 leading-relaxed">Navigate destinations effortlessly with detailed, interactive maps and route planning.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white transition-all duration-300 hover:shadow-xl hover:-translate-y-2 border border-gray-100 hover:border-blue-100 group">
                        <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Personalized Guide</h3>
                        <p class="text-gray-600 leading-relaxed">Get tailored recommendations matching your preferences, budget, and travel style.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Popular Destinations -->
        <section id="destinations" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                    <div class="max-w-2xl">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Popular Destinations</h2>
                        <p class="text-lg text-gray-600">Discover handpicked locations perfectly suited for current conditions.</p>
                    </div>
                    <a href="#" class="hidden md:flex items-center gap-2 text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                        View all destinations <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @php
                        $destinations = [
                            ['name' => 'Mount Bromo', 'city' => 'East Java', 'type' => 'Outdoor', 'image' => 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', 'rating' => 4.9],
                            ['name' => 'National Museum', 'city' => 'Jakarta', 'type' => 'Indoor', 'image' => 'https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', 'rating' => 4.7],
                            ['name' => 'Kuta Beach', 'city' => 'Bali', 'type' => 'Outdoor', 'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', 'rating' => 4.8],
                            ['name' => 'Trans Studio', 'city' => 'Bandung', 'type' => 'Indoor', 'image' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', 'rating' => 4.6],
                            ['name' => 'Raja Ampat', 'city' => 'West Papua', 'type' => 'Outdoor', 'image' => 'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', 'rating' => 5.0],
                            ['name' => 'Ubud Art Market', 'city' => 'Bali', 'type' => 'Indoor', 'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', 'rating' => 4.5],
                        ];
                    @endphp

                    @foreach($destinations as $dest)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100 flex flex-col">
                        <div class="relative h-56 overflow-hidden">
                            <img src="{{ $dest['image'] }}" alt="{{ $dest['name'] }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-gray-900 text-xs font-bold uppercase tracking-wider rounded-full shadow-sm">
                                    {{ $dest['type'] }}
                                </span>
                            </div>
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-lg flex items-center gap-1 shadow-sm">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                <span class="text-sm font-bold text-gray-900">{{ $dest['rating'] }}</span>
                            </div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div>
                                <div class="flex items-center text-gray-500 text-sm mb-2 gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    {{ $dest['city'] }}
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">{{ $dest['name'] }}</h3>
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <button class="w-full text-center py-2.5 bg-gray-50 hover:bg-blue-600 hover:text-white text-gray-900 font-semibold rounded-xl transition-colors duration-300">
                                    View Detail
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-10 text-center md:hidden">
                    <a href="#" class="inline-flex items-center gap-2 bg-white border border-gray-200 px-6 py-3 rounded-xl font-semibold text-gray-900 shadow-sm">
                        View all destinations
                    </a>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section id="how-it-works" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How TravelMate Works</h2>
                    <p class="text-lg text-gray-600">Our intelligent system does the heavy lifting so you can focus on enjoying the journey.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Step 1 -->
                    <div class="relative text-center group">
                        <div class="hidden lg:block absolute top-12 left-[60%] w-[80%] h-[2px] bg-gradient-to-r from-blue-200 to-transparent"></div>
                        <div class="w-24 h-24 mx-auto bg-blue-50 rounded-full flex items-center justify-center mb-6 relative z-10 border-4 border-white shadow-lg group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 text-blue-600">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-gray-900 text-white rounded-full flex items-center justify-center font-bold text-sm border-2 border-white">1</div>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Select Destination</h3>
                        <p class="text-gray-600 text-sm">Choose your dream city or let us suggest one based on your preferences.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative text-center group">
                        <div class="hidden lg:block absolute top-12 left-[60%] w-[80%] h-[2px] bg-gradient-to-r from-blue-200 to-transparent"></div>
                        <div class="w-24 h-24 mx-auto bg-blue-50 rounded-full flex items-center justify-center mb-6 relative z-10 border-4 border-white shadow-lg group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 text-blue-600">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-gray-900 text-white rounded-full flex items-center justify-center font-bold text-sm border-2 border-white">2</div>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Check Weather API</h3>
                        <p class="text-gray-600 text-sm">System fetches real-time and forecasted weather data via OpenWeather API.</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative text-center group">
                        <div class="hidden lg:block absolute top-12 left-[60%] w-[80%] h-[2px] bg-gradient-to-r from-blue-200 to-transparent"></div>
                        <div class="w-24 h-24 mx-auto bg-blue-50 rounded-full flex items-center justify-center mb-6 relative z-10 border-4 border-white shadow-lg group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 text-blue-600">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-gray-900 text-white rounded-full flex items-center justify-center font-bold text-sm border-2 border-white">3</div>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">AI Agent Analysis</h3>
                        <p class="text-gray-600 text-sm">Our AI analyzes weather patterns to classify conditions for optimal activities.</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="relative text-center group">
                        <div class="w-24 h-24 mx-auto bg-blue-50 rounded-full flex items-center justify-center mb-6 relative z-10 border-4 border-white shadow-lg group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 text-blue-600">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.514"></path></svg>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-gray-900 text-white rounded-full flex items-center justify-center font-bold text-sm border-2 border-white">4</div>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Best Recommendation</h3>
                        <p class="text-gray-600 text-sm">Receive a curated list of indoor or outdoor destinations perfect for the weather.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Section -->
        <section class="py-20 bg-blue-600 text-white overflow-hidden relative">
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">Why Choose TravelMate?</h2>
                    <p class="text-blue-100 text-lg">We go beyond traditional travel apps to ensure your trip is perfect, regardless of circumstances.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Card 1 -->
                    <div class="bg-blue-700/50 backdrop-blur-sm rounded-2xl p-8 border border-blue-500/30 hover:bg-blue-700 hover:-translate-y-2 transition-all duration-300">
                        <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Save Time</h3>
                        <p class="text-blue-100 text-sm leading-relaxed">No more endless searching and planning. Our AI instantly matches you with the best activities for the current conditions.</p>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-blue-700/50 backdrop-blur-sm rounded-2xl p-8 border border-blue-500/30 hover:bg-blue-700 hover:-translate-y-2 transition-all duration-300">
                        <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Avoid Disappointment</h3>
                        <p class="text-blue-100 text-sm leading-relaxed">Never arrive at an outdoor attraction just as it starts raining. We keep you one step ahead of the weather.</p>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-blue-700/50 backdrop-blur-sm rounded-2xl p-8 border border-blue-500/30 hover:bg-blue-700 hover:-translate-y-2 transition-all duration-300">
                        <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Discover Hidden Gems</h3>
                        <p class="text-blue-100 text-sm leading-relaxed">Find amazing indoor alternatives and unique spots you might have otherwise missed during bad weather.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="relative">
                        <div class="absolute inset-0 bg-blue-100 rounded-3xl transform -rotate-3 scale-105"></div>
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="About Us" class="relative rounded-3xl shadow-xl object-cover h-[400px] w-full">
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100 text-blue-700 font-semibold text-sm mb-6">
                            <span class="flex h-2 w-2 rounded-full bg-blue-600"></span>
                            About TravelMate
                        </div>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Redefining the Way You Travel with AI</h2>
                        <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                            TravelMate was born out of a simple frustration: weather ruining carefully planned trips. We believe technology should work for you, adapting your plans dynamically so you never miss out on the perfect experience.
                        </p>
                        <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                            Built as a final project for Universitas Dian Nusantara by passionate students, our platform leverages the power of AI and real-time APIs to ensure your journeys are smooth, regardless of what the sky looks like.
                        </p>
                        <div class="grid grid-cols-2 gap-6">
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-3xl font-bold text-gray-900 mb-1">50K+</p>
                                <p class="text-sm text-gray-500 font-medium">Happy Travelers</p>
                            </div>
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-3xl font-bold text-gray-900 mb-1">99%</p>
                                <p class="text-sm text-gray-500 font-medium">Accuracy Rating</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Get in Touch</h2>
                    <p class="text-lg text-gray-600">Have questions or suggestions? We'd love to hear from you.</p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-5xl mx-auto">
                    <!-- Contact Info -->
                    <div class="lg:col-span-1 space-y-8">
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 mb-1">Location</h3>
                                <p class="text-sm text-gray-600">Universitas Dian Nusantara<br>Jakarta, Indonesia</p>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 mb-1">Email Us</h3>
                                <p class="text-sm text-gray-600">support@travelmate.test<br>hello@travelmate.test</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white p-8 rounded-3xl shadow-lg border border-gray-100">
                            <form action="#" method="POST" class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                        <input type="text" id="name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all outline-none" placeholder="John Doe">
                                    </div>
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                        <input type="email" id="email" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all outline-none" placeholder="john@example.com">
                                    </div>
                                </div>
                                <div>
                                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                    <input type="text" id="subject" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all outline-none" placeholder="How can we help you?">
                                </div>
                                <div>
                                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                    <textarea id="message" rows="4" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all outline-none resize-none" placeholder="Your message here..."></textarea>
                                </div>
                                <button type="button" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-xl transition-all shadow-lg shadow-blue-600/30 hover:shadow-blue-600/50 transform hover:-translate-y-0.5">
                                    Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gray-50">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                    <div class="p-10 lg:p-16 text-center">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Ready for your next adventure?</h2>
                        <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">Join thousands of smart travelers who trust TravelMate to guide their journeys, rain or shine.</p>
                        <a href="{{ route('register') ?? '#' }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all shadow-lg shadow-blue-600/30 hover:shadow-blue-600/50 transform hover:-translate-y-1">
                            Create Free Account
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-gray-300 pt-16 pb-8 border-t border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                    <!-- Brand -->
                    <div class="lg:col-span-1">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <span class="font-bold text-xl text-white tracking-tight">TravelMate</span>
                        </div>
                        <p class="text-gray-400 text-sm mb-6 leading-relaxed">
                            Your intelligent travel companion that adapts to weather conditions, ensuring a perfect trip every time.
                        </p>
                        <div class="flex space-x-4">
                            <!-- Social Placeholders -->
                            <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 hover:text-white transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 hover:text-white transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white transition-colors">Home</a></li>
                            <li><a href="#destinations" class="hover:text-white transition-colors">Destinations</a></li>
                            <li><a href="#how-it-works" class="hover:text-white transition-colors">How it Works</a></li>
                            <li><a href="#about" class="hover:text-white transition-colors">About Us</a></li>
                        </ul>
                    </div>

                    <!-- Legal -->
                    <div>
                        <h4 class="text-white font-semibold mb-4">Legal</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Terms of Service</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Cookie Policy</a></li>
                        </ul>
                    </div>

                    <!-- Academic Project Info -->
                    <div>
                        <h4 class="text-white font-semibold mb-4">Project Identity</h4>
                        <div class="bg-gray-800 p-4 rounded-xl border border-gray-700">
                            <p class="text-xs text-gray-400 mb-1">Developed as a final project for:</p>
                            <p class="text-sm font-semibold text-white">Universitas Dian Nusantara</p>
                            <p class="text-xs text-gray-400 mt-2">Faculty of Computer Science</p>
                            <p class="text-xs text-gray-400">Informatics Engineering</p>
                        </div>
                    </div>
                </div>

                <div class="pt-8 border-t border-gray-800 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-sm text-gray-500">
                        &copy; {{ date('Y') }} TravelMate. All rights reserved.
                    </p>
                    <p class="text-sm text-gray-500 flex items-center gap-1">
                        Made with <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg> for Undira
                    </p>
                </div>
            </div>
        </footer>
    </body>
</html>
