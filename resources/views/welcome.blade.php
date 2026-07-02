<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Pendaftaran Esport MLBB</title>
    <link rel="icon" type="image/png" href="{{ asset('MLBB CUP LOGO.png') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=orbitron:400,500,600,700,800|inter:400,500,600" rel="stylesheet" />
    
    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0F172A; color: white; }
        h1, h2, h3, h4, h5, h6, .esport-font { font-family: 'Orbitron', sans-serif; }
        .text-glow-blue { text-shadow: 0 0 10px #3B82F6, 0 0 20px #3B82F6; }
        .text-glow-purple { text-shadow: 0 0 10px #8B5CF6, 0 0 20px #8B5CF6; }
        .bg-glow-blue { box-shadow: 0 0 15px #3B82F6; }
        .bg-glow-purple { box-shadow: 0 0 15px #8B5CF6; }
        
        /* Hero Pattern Background */
        .hero-pattern {
            background-image: radial-gradient(circle at center, rgba(59, 130, 246, 0.15) 0%, rgba(15, 23, 42, 1) 100%);
        }
        .mobile-menu { transition: all 0.3s ease; }
    </style>
</head>
<body class="antialiased overflow-x-hidden">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-esport-dark/80 backdrop-blur-md border-b border-esport-blue/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex-shrink-0 flex items-center">
                    <img src="{{ asset('MLBB CUP LOGO.png') }}" class="h-10 w-10 mr-2 object-cover" alt="Logo">
                    <span class="text-2xl font-bold esport-font text-white">MLBB<span class="text-esport-blue">CUP</span></span>
                </div>
                <!-- Mobile menu button -->
                <button id="mobile-menu-btn" class="md:hidden text-gray-300 hover:text-white focus:outline-none" onclick="toggleMobileMenu()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="#about" class="text-gray-300 hover:text-esport-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">Tentang</a>
                        <a href="#prizes" class="text-gray-300 hover:text-esport-purple px-3 py-2 rounded-md text-sm font-medium transition-colors">Hadiah</a>
                        <a href="#timeline" class="text-gray-300 hover:text-esport-blue px-3 py-2 rounded-md text-sm font-medium transition-colors">Timeline</a>
                        <a href="#faq" class="text-gray-300 hover:text-esport-purple px-3 py-2 rounded-md text-sm font-medium transition-colors">FAQ</a>
                    </div>
                </div>
                <div>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-white bg-gradient-to-r from-esport-blue to-esport-purple hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center mr-2 mb-2 transition-all shadow-lg bg-glow-purple esport-font">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-white bg-transparent border border-esport-blue hover:bg-esport-blue focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center mr-2 mb-2 transition-all">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="text-white bg-esport-blue hover:bg-blue-600 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center mr-2 mb-2 transition-all bg-glow-blue esport-font">Daftar Sekarang</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="fixed top-20 left-0 right-0 z-40 bg-gray-900/95 backdrop-blur-md border-b border-gray-800 hidden md:hidden">
        <div class="px-4 py-4 space-y-3">
            <a href="#about" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-esport-blue py-2 text-sm font-medium transition-colors">Tentang</a>
            <a href="#prizes" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-esport-purple py-2 text-sm font-medium transition-colors">Hadiah</a>
            <a href="#timeline" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-esport-blue py-2 text-sm font-medium transition-colors">Timeline</a>
            <a href="#faq" onclick="toggleMobileMenu()" class="block text-gray-300 hover:text-esport-purple py-2 text-sm font-medium transition-colors">FAQ</a>
            @auth
            <a href="{{ url('/dashboard') }}" class="block text-center text-white bg-gradient-to-r from-esport-blue to-esport-purple rounded-lg py-2 text-sm font-bold">Dashboard</a>
            @else
            <a href="{{ route('login') }}" class="block text-center text-white border border-esport-blue rounded-lg py-2 text-sm">Log in</a>
            <a href="{{ route('register') }}" class="block text-center text-white bg-esport-blue rounded-lg py-2 text-sm font-bold">Daftar Sekarang</a>
            @endauth
        </div>
    </div>

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 sm:pt-40 sm:pb-24 hero-pattern min-h-screen flex items-center">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl sm:text-7xl font-extrabold tracking-tight text-white esport-font mb-4">
                <span class="block">CHAMPIONSHIP</span>
                <span class="block text-transparent bg-clip-text bg-gradient-to-r from-esport-blue to-esport-purple text-glow-blue">MOBILE LEGENDS</span>
            </h1>
            <p class="mt-4 max-w-2xl text-xl text-gray-300 mx-auto">
                Buktikan kehebatan timmu di turnamen Mobile Legends terbesar tahun ini. Rebut total hadiah puluhan juta rupiah dan jadilah legenda!
            </p>
            <div class="mt-10 flex justify-center gap-4 flex-wrap">
                <a href="{{ route('register') }}" class="px-8 py-4 text-lg font-bold rounded-full text-white bg-gradient-to-r from-esport-blue to-esport-purple hover:from-blue-600 hover:to-purple-600 bg-glow-blue transition-all transform hover:scale-105 esport-font uppercase tracking-wider">
                    Daftar Sekarang
                </a>
                <a href="#about" class="px-8 py-4 text-lg font-bold rounded-full text-white border-2 border-esport-purple hover:bg-esport-purple/20 transition-all esport-font uppercase tracking-wider">
                    Pelajari Lebih Lanjut
                </a>
            </div>

            <!-- Stats & Countdown -->
            <div class="mt-12 flex flex-wrap justify-center gap-8">
                <div class="text-center">
                    <div class="text-3xl font-bold text-esport-blue esport-font">{{ App\Models\Team::count() }}</div>
                    <div class="text-sm text-gray-400 mt-1">Tim Terdaftar</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-esport-purple esport-font">{{ App\Models\Team::where('status', 'Diterima')->count() }}</div>
                    <div class="text-sm text-gray-400 mt-1">Tim Terverifikasi</div>
                </div>
                @php
                    $settings = App\Models\TournamentSetting::find(1);
                    $endDate = $settings ? $settings->registration_end_date : null;
                @endphp
                @if($endDate)
                <div class="text-center" id="countdown">
                    <div class="text-3xl font-bold text-yellow-400 esport-font">
                        <span id="countdown-days">0</span><span class="text-sm">d</span>
                        <span id="countdown-hours">0</span><span class="text-sm">h</span>
                        <span id="countdown-mins">0</span><span class="text-sm">m</span>
                        <span id="countdown-secs">0</span><span class="text-sm">s</span>
                    </div>
                    <div class="text-sm text-gray-400 mt-1">Pendaftaran Ditutup</div>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Decorative elements -->
        <div class="absolute top-1/4 left-10 w-32 h-32 bg-esport-blue rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
        <div class="absolute bottom-1/4 right-10 w-40 h-40 bg-esport-purple rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style="animation-delay: 1s;"></div>
    </div>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-900 border-y border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold esport-font text-white sm:text-4xl">TENTANG <span class="text-esport-blue">TURNAMEN</span></h2>
                <div class="w-24 h-1 bg-gradient-to-r from-esport-blue to-esport-purple mx-auto mt-4 rounded"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700 shadow-2xl relative overflow-hidden group hover:border-esport-blue/50 transition-colors">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-esport-blue opacity-10 rounded-full blur-xl group-hover:opacity-30 transition-opacity"></div>
                    <h3 class="text-2xl font-bold text-white mb-4 esport-font">Siapkan Dirimu!</h3>
                    <p class="text-gray-400 leading-relaxed mb-6">
                        Turnamen bergengsi ini mempertemukan 64 tim amatir dan profesional dari seluruh Nusantara. Pertandingan akan disiarkan secara langsung dengan sistem bracket kompetitif. Tunjukkan sinergi, strategi, dan mekanik makro mikro timmu.
                    </p>
                    <ul class="space-y-3 text-gray-300">
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-esport-blue" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> Format: 5v5 Draft Pick</li>
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-esport-blue" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> Mode: Custom - Tournament Mode</li>
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-esport-blue" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> Sistem: Single Elimination (BO1), Semifinal & Final (BO3)</li>
                    </ul>
                </div>
                <div class="relative h-full min-h-[300px] rounded-2xl overflow-hidden bg-gray-800 border border-gray-700 flex items-center justify-center">
                    <div class="text-esport-purple opacity-50 flex flex-col items-center">
                        <svg class="w-24 h-24 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="esport-font tracking-widest uppercase">Teaser Trailer</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Prizes Section -->
    <section id="prizes" class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold esport-font text-white sm:text-4xl">PRIZE <span class="text-esport-purple">POOL</span></h2>
                <div class="w-24 h-1 bg-gradient-to-r from-esport-blue to-esport-purple mx-auto mt-4 rounded"></div>
                <p class="mt-4 text-xl text-gray-400">Total Hadiah Rp 50.000.000</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-end justify-center">
                <!-- 2nd Place -->
                <div class="bg-gray-800 rounded-t-2xl p-6 border-t-4 border-l border-r border-gray-600 text-center transform transition-transform hover:-translate-y-2">
                    <div class="text-4xl mb-4">🥈</div>
                    <h3 class="text-2xl font-bold esport-font text-gray-300 mb-2">JUARA 2</h3>
                    <div class="text-3xl font-bold text-white mb-4">Rp 15.000.000</div>
                    <p class="text-gray-400 text-sm">Medali Perak + Sertifikat</p>
                </div>
                
                <!-- 1st Place -->
                <div class="bg-gradient-to-b from-gray-800 to-gray-900 rounded-t-2xl p-8 border-t-4 border-l border-r border-yellow-400 text-center shadow-[0_-10px_30px_rgba(250,204,21,0.2)] transform transition-transform hover:-translate-y-4 md:-mt-8 z-10">
                    <div class="text-6xl mb-4 animate-bounce">🏆</div>
                    <h3 class="text-3xl font-bold esport-font text-yellow-400 mb-2">JUARA 1</h3>
                    <div class="text-4xl font-bold text-white mb-4">Rp 25.000.000</div>
                    <p class="text-gray-400 text-sm">Piala + Medali Emas + Sertifikat</p>
                </div>
                
                <!-- 3rd Place -->
                <div class="bg-gray-800 rounded-t-2xl p-6 border-t-4 border-l border-r border-amber-700 text-center transform transition-transform hover:-translate-y-2">
                    <div class="text-4xl mb-4">🥉</div>
                    <h3 class="text-2xl font-bold esport-font text-amber-600 mb-2">JUARA 3</h3>
                    <div class="text-3xl font-bold text-white mb-4">Rp 7.500.000</div>
                    <p class="text-gray-400 text-sm">Medali Perunggu + Sertifikat</p>
                </div>
            </div>
            <div class="mt-8 text-center bg-gray-800 p-6 rounded-2xl max-w-md mx-auto border border-esport-purple/30">
                <div class="text-2xl mb-2">🌟</div>
                <h3 class="text-xl font-bold esport-font text-esport-purple mb-1">MVP PLAYER</h3>
                <div class="text-2xl font-bold text-white mb-2">Rp 2.500.000</div>
                <p class="text-gray-400 text-sm">Plakat MVP Keren</p>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section id="timeline" class="py-20 bg-gray-900 border-y border-gray-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold esport-font text-white sm:text-4xl">TIMELINE <span class="text-esport-blue">ACARA</span></h2>
                <div class="w-24 h-1 bg-gradient-to-r from-esport-blue to-esport-purple mx-auto mt-4 rounded"></div>
            </div>
            
            <ol class="relative border-l border-gray-700 ml-4 md:ml-0">                  
                <li class="mb-10 ml-6">            
                    <span class="absolute flex items-center justify-center w-8 h-8 rounded-full -left-4 ring-4 ring-gray-900 bg-esport-blue">
                        <svg class="w-3.5 h-3.5 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
                        </svg>
                    </span>
                    <h3 class="flex items-center mb-1 text-lg font-semibold text-white esport-font">Pendaftaran <span class="bg-blue-100 text-blue-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded ml-3">Now Open</span></h3>
                    <time class="block mb-2 text-sm font-normal leading-none text-gray-500">1 - 20 Agustus 2026</time>
                    <p class="mb-4 text-base font-normal text-gray-400">Pendaftaran dibuka. Tim segera daftarkan skuad sebelum kuota 64 slot terpenuhi.</p>
                </li>
                <li class="mb-10 ml-6">
                    <span class="absolute flex items-center justify-center w-8 h-8 rounded-full -left-4 ring-4 ring-gray-900 bg-esport-purple">
                        <svg class="w-3 h-3 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                        </svg>
                    </span>
                    <h3 class="mb-1 text-lg font-semibold text-white esport-font">Technical Meeting</h3>
                    <time class="block mb-2 text-sm font-normal leading-none text-gray-500">22 Agustus 2026</time>
                    <p class="text-base font-normal text-gray-400">Seluruh kapten tim wajib menghadiri TM yang dilakukan via Discord official.</p>
                </li>
                <li class="mb-10 ml-6">
                    <span class="absolute flex items-center justify-center w-8 h-8 rounded-full -left-4 ring-4 ring-gray-900 bg-gray-700">
                        <svg class="w-3 h-3 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                        </svg>
                    </span>
                    <h3 class="mb-1 text-lg font-semibold text-white esport-font">Babak Penyisihan (Group Stage)</h3>
                    <time class="block mb-2 text-sm font-normal leading-none text-gray-500">24 - 25 Agustus 2026</time>
                    <p class="text-base font-normal text-gray-400">Sistem gugur Best of 1 (BO1). Berjuang hingga sisa 4 tim menuju semifinal.</p>
                </li>
                <li class="ml-6">
                    <span class="absolute flex items-center justify-center w-8 h-8 rounded-full -left-4 ring-4 ring-gray-900 bg-gray-700">
                        <svg class="w-4 h-4 text-yellow-300" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </span>
                    <h3 class="mb-1 text-lg font-semibold text-white esport-font">Semifinal & Grand Final</h3>
                    <time class="block mb-2 text-sm font-normal leading-none text-gray-500">27 Agustus 2026</time>
                    <p class="text-base font-normal text-gray-400">Penentuan Sang Legenda. Best of 3 (BO3) untuk Semifinal dan perebutan Juara 3. Best of 5 (BO5) untuk Grand Final.</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- FAQ & Syarat -->
    <section id="faq" class="py-20 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold esport-font text-white sm:text-4xl">FAQ & <span class="text-esport-purple">SYARAT</span></h2>
                <div class="w-24 h-1 bg-gradient-to-r from-esport-blue to-esport-purple mx-auto mt-4 rounded"></div>
            </div>
            
            <div id="accordion-collapse" data-accordion="collapse" class="space-y-4">
                <h2 id="accordion-collapse-heading-1">
                    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-white border border-gray-700 rounded-xl focus:ring-4 focus:ring-gray-800 bg-gray-900 hover:bg-gray-800 gap-3 transition-colors" data-accordion-target="#accordion-collapse-body-1" aria-expanded="true" aria-controls="accordion-collapse-body-1">
                        <span>Berapa biaya pendaftarannya?</span>
                        <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                        </svg>
                    </button>
                </h2>
                <div id="accordion-collapse-body-1" class="hidden" aria-labelledby="accordion-collapse-heading-1">
                    <div class="p-5 border border-gray-700 rounded-xl bg-gray-800 mt-1 text-gray-300">
                        <p class="mb-2">Biaya pendaftaran adalah Rp 100.000 per tim. Pembayaran dilakukan via transfer Bank atau E-Wallet yang akan diinfokan setelah kamu membuat akun.</p>
                    </div>
                </div>
                
                <h2 id="accordion-collapse-heading-2">
                    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-white border border-gray-700 rounded-xl focus:ring-4 focus:ring-gray-800 bg-gray-900 hover:bg-gray-800 gap-3 transition-colors" data-accordion-target="#accordion-collapse-body-2" aria-expanded="false" aria-controls="accordion-collapse-body-2">
                        <span>Berapa maksimal pemain dalam 1 tim?</span>
                        <svg data-accordion-icon class="w-3 h-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                        </svg>
                    </button>
                </h2>
                <div id="accordion-collapse-body-2" class="hidden" aria-labelledby="accordion-collapse-heading-2">
                    <div class="p-5 border border-gray-700 rounded-xl bg-gray-800 mt-1 text-gray-300">
                        <p class="mb-2">Setiap tim terdiri dari maksimal 5 pemain utama dan 2 pemain cadangan (opsional).</p>
                    </div>
                </div>
                
                <h2 id="accordion-collapse-heading-3">
                    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-white border border-gray-700 rounded-xl focus:ring-4 focus:ring-gray-800 bg-gray-900 hover:bg-gray-800 gap-3 transition-colors" data-accordion-target="#accordion-collapse-body-3" aria-expanded="false" aria-controls="accordion-collapse-body-3">
                        <span>Apakah boleh menggunakan Tablet/iPad?</span>
                        <svg data-accordion-icon class="w-3 h-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                        </svg>
                    </button>
                </h2>
                <div id="accordion-collapse-body-3" class="hidden" aria-labelledby="accordion-collapse-heading-3">
                    <div class="p-5 border border-gray-700 rounded-xl bg-gray-800 mt-1 text-gray-300">
                        <p class="mb-2">Ya, tablet dan iPad diperbolehkan. Emulator PC (seperti BlueStacks, LDPlayer) DILARANG keras.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 border-t border-gray-800">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex justify-center md:justify-start md:order-2 space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <span class="sr-only">Instagram</span>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.476 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
                <div class="mt-8 md:mt-0 md:order-1 text-center md:text-left">
                    <span class="text-xl font-bold esport-font text-white block mb-2">MLBBCUP <span class="text-esport-blue">2026</span></span>
                    <p class="text-base text-gray-400">
                        &copy; 2026 Panitia Turnamen MLBB. All rights reserved.
                    </p>
                    <p class="text-sm text-gray-500 mt-1">Contact: WA +62 812 3456 7890 (Admin)</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    }

    @if($endDate)
    // Countdown Timer
    const endDate = new Date('{{ $endDate }}').getTime();
    function updateCountdown() {
        const now = new Date().getTime();
        const diff = endDate - now;
        if (diff <= 0) {
            document.getElementById('countdown-days').textContent = '0';
            document.getElementById('countdown-hours').textContent = '0';
            document.getElementById('countdown-mins').textContent = '0';
            document.getElementById('countdown-secs').textContent = '0';
            return;
        }
        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const secs = Math.floor((diff % (1000 * 60)) / 1000);
        document.getElementById('countdown-days').textContent = days;
        document.getElementById('countdown-hours').textContent = String(hours).padStart(2, '0');
        document.getElementById('countdown-mins').textContent = String(mins).padStart(2, '0');
        document.getElementById('countdown-secs').textContent = String(secs).padStart(2, '0');
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);
    @endif
    </script>
</body>
</html>
