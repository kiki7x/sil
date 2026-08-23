<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIL-PPD | Sistem Informasi Layanan Pencairan Dana Elektronik') - Politeknik Pariwisata Lombok</title>
    <meta name="description" content="Portal Pengadaan Barang & Jasa (PBJ) dan Layanan Pencairan Dana Elektronik Berbasis Progres Fisik & Termin Politeknik Pariwisata Lombok. Transparan, Akuntabel, dan Terintegrasi.">
    <meta name="keywords" content="SIL-PPD, Poltekpar Lombok, PBJ Poltekpar, Pencairan Dana Elektronik, BAPK, SP2D, BAST, Pengadaan Lombok">
    <meta name="author" content="Politeknik Pariwisata Lombok">

    <!-- Favicon & Icons -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23059669'><path d='M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5'/></svg>">

    <!-- Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Tailwind CDN for robust standalone styling + Alpine.js for interactivity -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Outfit"', 'sans-serif'],
                    },
                    colors: {
                        poltek: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            950: '#022c22',
                        },
                        navy: {
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#020617',
                        },
                        gold: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    },
                    boxShadow: {
                        'glow': '0 0 25px -5px rgba(16, 185, 129, 0.3)',
                        'glow-lg': '0 0 40px -10px rgba(16, 185, 129, 0.4)',
                        'card': '0 10px 30px -5px rgba(15, 23, 42, 0.08), 0 0 1px 1px rgba(15, 23, 42, 0.04)',
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        
        .bg-grid-pattern {
            background-size: 30px 30px;
            background-image: 
                linear-gradient(to right, rgba(16, 185, 129, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(16, 185, 129, 0.05) 1px, transparent 1px);
        }

        .bg-dots-pattern {
            background-image: radial-gradient(rgba(16, 185, 129, 0.15) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .glass-dark {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .gradient-border {
            position: relative;
            background: linear-gradient(60deg, #10b981, #0284c7, #f59e0b);
            padding: 1px;
            border-radius: 1rem;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        .animate-float {
            animation: floatSlow 5s ease-in-out infinite;
        }
    </style>

    @stack('styles')
</head>
<body class="font-sans antialiased text-slate-800 bg-slate-50 selection:bg-poltek-500 selection:text-white min-h-screen flex flex-col justify-between">

    <!-- 1. Top Announcement Header Bar -->
    <header class="bg-gradient-to-r from-poltek-900 via-poltek-800 to-navy-900 text-white text-xs py-2 px-4 border-b border-poltek-700/50">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-2 text-slate-200">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-poltek-500 text-white animate-pulse">
                    PORTAL RESMI
                </span>
                <span>Politeknik Pariwisata Lombok &bull; Kemenparekraf / BPSDMP RI</span>
            </div>
            <div class="flex items-center gap-6 text-slate-300">
                <div class="hidden sm:flex items-center gap-1.5 hover:text-white transition">
                    <svg class="w-3.5 h-3.5 text-poltek-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Layanan Pengadaan: Senin - Jumat (08.00 - 16.00 WITA)</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="https://wa.me/6281936708899" target="_blank" class="flex items-center gap-1 text-poltek-300 hover:text-white transition">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.299.144.347.491 1.2.534 1.288.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.087-.179.181-.077.355.101.173.45 1.011 1.218 1.488.768.477 1.415.545 1.616.657.202.116.321.101.44-.043.116-.145.492-.574.622-.77.13-.196.26-.163.433-.099.173.064 1.097.517 1.285.611.188.094.313.141.359.22.046.079.046.458-.098.863z"/></svg>
                        <span>Helpdesk WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- 2. Main Navigation Bar -->
    <nav x-data="{ mobileMenuOpen: false, scrolled: false }" 
         x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })"
         :class="{ 'bg-white/95 backdrop-blur-md shadow-md py-3': scrolled, 'bg-white py-4 shadow-sm': !scrolled }"
         class="sticky top-0 z-50 transition-all duration-300 border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            
            <!-- Brand Logo & Name -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-poltek-600 to-poltek-800 flex items-center justify-center text-white shadow-md shadow-poltek-600/30 group-hover:scale-105 transition-transform duration-300">
                    <svg class="w-6 h-6 text-emerald-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-heading font-extrabold text-xl tracking-tight text-slate-900 group-hover:text-poltek-700 transition">SIL-PPD</span>
                        <span class="text-[10px] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 border border-emerald-200">v1.0</span>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">Politeknik Pariwisata Lombok</p>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <div class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="#beranda" class="hover:text-poltek-600 transition py-1 border-b-2 border-transparent hover:border-poltek-600">Beranda</a>
                <a href="#lacak" class="hover:text-poltek-600 transition py-1 border-b-2 border-transparent hover:border-poltek-600 flex items-center gap-1">
                    <span>Lacak Berkas</span>
                    <span class="w-2 h-2 rounded-full bg-poltek-500 animate-ping"></span>
                </a>
                <a href="#alur" class="hover:text-poltek-600 transition py-1 border-b-2 border-transparent hover:border-poltek-600">8 Alur PBJ</a>
                <a href="#paket" class="hover:text-poltek-600 transition py-1 border-b-2 border-transparent hover:border-poltek-600">Paket Pengadaan</a>
                <a href="#rekanan" class="hover:text-poltek-600 transition py-1 border-b-2 border-transparent hover:border-poltek-600">Portal Rekanan</a>
                <a href="#unduhan" class="hover:text-poltek-600 transition py-1 border-b-2 border-transparent hover:border-poltek-600">Unduh Template</a>
                <a href="#faq" class="hover:text-poltek-600 transition py-1 border-b-2 border-transparent hover:border-poltek-600">FAQ</a>
            </div>

            <!-- Action Buttons -->
            <div class="hidden sm:flex items-center gap-3">
                <a href="#lacak" class="px-3.5 py-2 text-sm font-semibold text-slate-700 hover:text-poltek-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-poltek-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Cek Status</span>
                </a>
                <a href="{{ url('/admin/login') }}" class="px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-poltek-600 to-poltek-700 hover:from-poltek-700 hover:to-poltek-800 rounded-lg shadow-md shadow-poltek-600/25 hover:shadow-lg transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    <span>Masuk SIM</span>
                </a>
            </div>

            <!-- Mobile Menu Trigger -->
            <div class="lg:hidden flex items-center gap-2">
                <a href="{{ url('/admin/login') }}" class="px-3 py-1.5 text-xs font-semibold text-white bg-poltek-600 rounded-md">
                    Masuk
                </a>
                <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition focus:outline-none" aria-label="Menu Navigasi">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen" 
             x-cloak 
             @click.away="mobileMenuOpen = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden bg-white border-t border-slate-200 px-4 pt-3 pb-6 space-y-2 shadow-xl">
            <a @click="mobileMenuOpen = false" href="#beranda" class="block px-3 py-2 rounded-md text-base font-semibold text-slate-700 hover:bg-slate-50 hover:text-poltek-600">Beranda</a>
            <a @click="mobileMenuOpen = false" href="#lacak" class="block px-3 py-2 rounded-md text-base font-semibold text-slate-700 hover:bg-slate-50 hover:text-poltek-600">Lacak Berkas Pengadaan</a>
            <a @click="mobileMenuOpen = false" href="#alur" class="block px-3 py-2 rounded-md text-base font-semibold text-slate-700 hover:bg-slate-50 hover:text-poltek-600">8 Alur Layanan PBJ</a>
            <a @click="mobileMenuOpen = false" href="#paket" class="block px-3 py-2 rounded-md text-base font-semibold text-slate-700 hover:bg-slate-50 hover:text-poltek-600">Paket Pengadaan</a>
            <a @click="mobileMenuOpen = false" href="#rekanan" class="block px-3 py-2 rounded-md text-base font-semibold text-slate-700 hover:bg-slate-50 hover:text-poltek-600">Portal Rekanan</a>
            <a @click="mobileMenuOpen = false" href="#unduhan" class="block px-3 py-2 rounded-md text-base font-semibold text-slate-700 hover:bg-slate-50 hover:text-poltek-600">Unduh Template Dokumen</a>
            <a @click="mobileMenuOpen = false" href="#faq" class="block px-3 py-2 rounded-md text-base font-semibold text-slate-700 hover:bg-slate-50 hover:text-poltek-600">FAQ & Bantuan</a>
            <div class="pt-4 border-t border-slate-200">
                <a href="{{ url('/admin/login') }}" class="w-full text-center px-4 py-2.5 text-sm font-semibold text-white bg-poltek-600 hover:bg-poltek-700 rounded-lg shadow block">
                    Masuk ke Sistem SIL-PPD
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content Slot -->
    <main>
        @yield('content')
    </main>

    <!-- 3. Rich Government Footer -->
    <footer class="bg-navy-950 text-slate-300 pt-16 pb-8 border-t border-slate-800 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-800">
                
                <!-- Col 1: Instansi & Deskripsi (2 Cols) -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-poltek-600 flex items-center justify-center text-white font-bold text-lg shadow-md">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div>
                            <h3 class="text-white font-heading font-bold text-lg">SIL-PPD</h3>
                            <p class="text-xs text-poltek-400 font-medium">Politeknik Pariwisata Lombok</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Sistem Informasi Layanan Pencairan Dana Elektronik (SIL-PPD) adalah platform digital terpadu untuk menjamin transparansi, akuntabilitas, serta percepatan proses Pengadaan Barang & Jasa (PBJ) dan pencairan dana termin di lingkungan Politeknik Pariwisata Lombok.
                    </p>
                    <div class="pt-2 text-xs text-slate-400 space-y-2">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-poltek-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>{{ $settings['institution_address'] }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-poltek-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>{{ $settings['institution_email'] }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-poltek-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $settings['institution_phone'] }} &bull; Helpdesk WA: {{ $settings['whatsapp_helpdesk'] }}</span>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Layanan & Fitur -->
                <div class="space-y-3">
                    <h4 class="text-white font-heading font-semibold text-sm tracking-wider uppercase">Layanan Utama</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#lacak" class="hover:text-poltek-400 transition">E-Tracking Status Berkas</a></li>
                        <li><a href="#alur" class="hover:text-poltek-400 transition">8 Alur Pengadaan PBJ</a></li>
                        <li><a href="#paket" class="hover:text-poltek-400 transition">Paket Pengadaan Aktif</a></li>
                        <li><a href="#rekanan" class="hover:text-poltek-400 transition">Registrasi Rekanan / Vendor</a></li>
                        <li><a href="#unduhan" class="hover:text-poltek-400 transition">Template Surat & SPK</a></li>
                        <li><a href="{{ url('/admin/login') }}" class="hover:text-poltek-400 transition">Portal Verifikasi BAPK</a></li>
                    </ul>
                </div>

                <!-- Col 3: Unit Kerja / Prodi -->
                <div class="space-y-3">
                    <h4 class="text-white font-heading font-semibold text-sm tracking-wider uppercase">Program Studi & Unit</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        @foreach($workUnits->take(5) as $unit)
                            <li class="truncate hover:text-slate-200 transition">{{ $unit->name }}</li>
                        @endforeach
                    </ul>
                </div>

                <!-- Col 4: Tautan Terkait -->
                <div class="space-y-3">
                    <h4 class="text-white font-heading font-semibold text-sm tracking-wider uppercase">Tautan Resmi</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="https://kemenparekraf.go.id" target="_blank" class="hover:text-poltek-400 transition flex items-center gap-1.5"><span>Kemenparekraf RI</span><svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg></a></li>
                        <li><a href="https://poltekparlombok.ac.id" target="_blank" class="hover:text-poltek-400 transition flex items-center gap-1.5"><span>Website Poltekpar Lombok</span><svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg></a></li>
                        <li><a href="https://lpse.kemenparekraf.go.id" target="_blank" class="hover:text-poltek-400 transition flex items-center gap-1.5"><span>SPSE / LPSE Kemenparekraf</span><svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg></a></li>
                        <li><a href="https://siman.kemenkeu.go.id" target="_blank" class="hover:text-poltek-400 transition flex items-center gap-1.5"><span>SIMAN DJKN / BMN</span><svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg></a></li>
                        <li><a href="https://inaproc.lkpp.go.id" target="_blank" class="hover:text-poltek-400 transition flex items-center gap-1.5"><span>INAPROC LKPP</span><svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg></a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Subfooter -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>&copy; {{ date('Y') }} <strong>SIL-PPD</strong> &bull; Politeknik Pariwisata Lombok. Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-6">
                    <span>Sistem Informasi Tata Kelola Keuangan & PBJ Digital</span>
                    <a href="{{ url('/admin/login') }}" class="text-poltek-400 hover:underline">Panel Administrasi</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
