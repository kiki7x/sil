@extends('layouts.landing')

@section('title', 'Sistem Informasi Layanan Pencairan Dana Elektronik')

@section('content')
<div x-data="landingApp()">

    <!-- ========================================================================= -->
    <!-- SECTION 1: HERO SECTION                                                   -->
    <!-- ========================================================================= -->
    <section id="beranda" class="relative overflow-hidden bg-gradient-to-b from-slate-900 via-navy-900 to-slate-900 text-white pt-12 pb-24 lg:pt-20 lg:pb-32 bg-grid-pattern">
        
        <!-- Ambient Glow Elements -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-poltek-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 -right-24 w-96 h-96 bg-blue-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 left-1/3 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Hero Text & CTA -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    
                    <!-- Badge Tagline -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-poltek-500/15 border border-poltek-400/30 text-poltek-300 text-xs font-semibold tracking-wide">
                        <span class="w-2 h-2 rounded-full bg-poltek-400 animate-pulse"></span>
                        <span>Sistem Pengadaan & Layanan Keuangan Digital</span>
                    </div>

                    <!-- Main Headline -->
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl tracking-tight leading-tight lg:leading-[1.15] text-white">
                        Layanan Pencairan Dana & PBJ <span class="bg-gradient-to-r from-emerald-400 via-teal-300 to-amber-300 bg-clip-text text-transparent">Transparan & Akuntabel</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        Platform digital terpadu Politeknik Pariwisata Lombok untuk mengelola usulan pengadaan, pemilihan rekanan, verifikasi fisik lapangan (BAPK), hingga pencairan dana termin (SP2D) dan pencatatan BMN secara real-time.
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                        <a href="#lacak" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-gradient-to-r from-poltek-500 to-poltek-600 hover:from-poltek-600 hover:to-poltek-700 text-white font-semibold text-sm shadow-lg shadow-poltek-500/30 hover:shadow-poltek-500/50 hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <span>Lacak Status Berkas</span>
                        </a>
                        <a href="#paket" class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 text-slate-200 hover:text-white font-semibold text-sm border border-slate-700 hover:border-slate-600 transition flex items-center justify-center gap-2">
                            <svg class="w-5 h-5 text-poltek-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            <span>Lihat Paket Pengadaan</span>
                        </a>
                    </div>

                    <!-- Trust indicators -->
                    <div class="pt-4 flex items-center justify-center lg:justify-start gap-6 text-xs text-slate-400">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>WhatsApp Notifikasi Fonnte</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Kepatuhan Standar PBJ & BMN</span>
                        </div>
                    </div>
                </div>

                <!-- Right Hero Feature Display / Quick Tracker Card -->
                <div class="lg:col-span-5">
                    <div class="glass-dark p-6 sm:p-8 rounded-2xl shadow-2xl border border-slate-700/80 relative animate-float">
                        
                        <!-- Floating Pill Badge -->
                        <div class="absolute -top-3 right-6 px-3 py-1 rounded-full bg-gradient-to-r from-amber-500 to-amber-600 text-white text-[11px] font-bold shadow-md uppercase tracking-wider">
                            Pencairan Real-Time
                        </div>

                        <div class="flex items-center justify-between pb-4 border-b border-slate-700/60 mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-poltek-500/20 border border-poltek-500/40 flex items-center justify-center text-poltek-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div>
                                    <h2 class="text-sm font-semibold text-white">E-Tracking Berkas Cepat</h2>
                                    <p class="text-xs text-slate-400">Cek status usulan & SP2D seketika</p>
                                </div>
                            </div>
                            <span class="text-xs text-poltek-400 font-mono bg-poltek-950/60 px-2.5 py-1 rounded border border-poltek-800">8 TAHAPAN</span>
                        </div>

                        <!-- Live Search Input Inside Hero Box -->
                        <form @submit.prevent="performTracking(heroTrackInput)" class="space-y-4">
                            <div>
                                <label for="hero-tracking-input" class="block text-xs font-medium text-slate-300 mb-1.5">Nomor Usulan / Paket / SPK / SP2D</label>
                                <div class="relative">
                                    <input 
                                        id="hero-tracking-input"
                                        type="text" 
                                        x-model="heroTrackInput" 
                                        placeholder="Contoh: PBJ-PL-2026-0041 atau DEMO"
                                        class="w-full px-4 py-3 rounded-xl bg-slate-900/90 border border-slate-700 text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-poltek-500 focus:border-transparent transition">
                                    <button 
                                        type="submit" 
                                        :disabled="loading"
                                        class="absolute right-1.5 top-1.5 bottom-1.5 px-4 bg-poltek-600 hover:bg-poltek-500 text-white text-xs font-semibold rounded-lg transition flex items-center gap-1.5">
                                        <svg x-show="!loading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                        <span x-show="!loading">Lacak</span>
                                        <svg x-show="loading" x-cloak class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Quick Keyword Chips -->
                        <div class="mt-4 pt-3 border-t border-slate-700/50 flex flex-wrap items-center gap-2 text-xs">
                            <span class="text-slate-400">Pencarian Cepat:</span>
                            <button @click="heroTrackInput = 'DEMO'; performTracking('DEMO')" type="button" class="px-2 py-0.5 rounded bg-slate-800 text-poltek-300 hover:bg-poltek-600 hover:text-white transition font-mono border border-slate-700">DEMO</button>
                            <button @click="heroTrackInput = 'PBJ-PL-2026-0041'; performTracking('PBJ-PL-2026-0041')" type="button" class="px-2 py-0.5 rounded bg-slate-800 text-poltek-300 hover:bg-poltek-600 hover:text-white transition font-mono border border-slate-700">PBJ-PL-2026-0041</button>
                            <button @click="heroTrackInput = 'PBJ-MK-2026-0038'; performTracking('PBJ-MK-2026-0038')" type="button" class="px-2 py-0.5 rounded bg-slate-800 text-poltek-300 hover:bg-poltek-600 hover:text-white transition font-mono border border-slate-700">PBJ-MK-2026-0038</button>
                        </div>

                        <!-- Live Mini Status Indicator -->
                        <div class="mt-5 p-3 rounded-xl bg-poltek-950/70 border border-poltek-800/60 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                                <span class="text-slate-300 font-medium">Gateway Fonnte & SP2D Aktif</span>
                            </div>
                            <span class="text-poltek-400 font-semibold">Realtime Sinkron</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ================================================================= -->
            <!-- LIVE KPI CARDS ROW                                                -->
            <!-- ================================================================= -->
            <div class="mt-16 pt-10 border-t border-slate-800 grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                
                <!-- Stat 1 -->
                <div class="glass-dark p-5 rounded-xl border border-slate-700/60 text-center sm:text-left">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Realisasi Anggaran</p>
                    <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-amber-400 mt-1">
                        {{ $stats['total_disbursed_formatted'] }}
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-1 flex items-center justify-center sm:justify-start gap-1">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        <span>Realisasi DIPA Berbasis SP2D</span>
                    </p>
                </div>

                <!-- Stat 2 -->
                <div class="glass-dark p-5 rounded-xl border border-slate-700/60 text-center sm:text-left">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Paket Pengadaan PBJ</p>
                    <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-emerald-400 mt-1">
                        {{ $stats['total_packages'] }} <span class="text-sm font-normal text-slate-400">Paket</span>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-1">
                        {{ $stats['active_packages'] }} Paket Aktif &bull; {{ $stats['completed_handovers'] }} BAST 100%
                    </p>
                </div>

                <!-- Stat 3 -->
                <div class="glass-dark p-5 rounded-xl border border-slate-700/60 text-center sm:text-left">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Rekanan / Vendor Aktif</p>
                    <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-teal-400 mt-1">
                        {{ $stats['total_vendors'] }} <span class="text-sm font-normal text-slate-400">Mitra</span>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-1">
                        Terverifikasi NIB, NPWP & Kualifikasi
                    </p>
                </div>

                <!-- Stat 4 -->
                <div class="glass-dark p-5 rounded-xl border border-slate-700/60 text-center sm:text-left">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Rata-Rata Pencairan</p>
                    <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-sky-400 mt-1">
                        {{ $stats['avg_sp2d_days'] }}
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-1">
                        Sejak BAPK Progres Diverifikasi
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 2: INTERACTIVE TRACKING SYSTEM (LACAK BERKAS & STATUS SP2D)       -->
    <!-- ========================================================================= -->
    <section id="lacak" class="py-16 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-poltek-700 text-xs font-bold uppercase tracking-wider border border-emerald-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Layanan Mandiri Transparansi Publik</span>
                </div>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">
                    Lacak Status Berkas Pengadaan & Pencairan Dana
                </h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Pantau posisi berkas pengadaan Anda dari 8 tahapan alur secara transparan. Masukkan nomor usulan kebutuhan, kode paket pengadaan, nomor SPK, atau nomor SP2D.
                </p>
            </div>

            <!-- Big Search Box -->
            <div class="max-w-3xl mx-auto bg-slate-50 p-4 sm:p-6 rounded-2xl border border-slate-200 shadow-sm">
                <form @submit.prevent="performTracking(trackingInput)" class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input 
                            type="text" 
                            x-model="trackingInput" 
                            placeholder="Ketik Nomor Usulan / Kode Paket / Nomor SPK (Contoh: DEMO)"
                            class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-poltek-500 focus:border-transparent transition shadow-inner">
                    </div>
                    <button 
                        type="submit" 
                        :disabled="loading"
                        class="px-8 py-3.5 rounded-xl bg-poltek-600 hover:bg-poltek-700 text-white font-semibold text-sm shadow-md transition flex items-center justify-center gap-2">
                        <span x-show="!loading">Cek Status Riil</span>
                        <span x-show="loading" x-cloak class="flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            <span>Memeriksa Database...</span>
                        </span>
                    </button>
                </form>

                <!-- Quick Examples Helper -->
                <div class="mt-3 flex items-center justify-between text-xs text-slate-500 flex-wrap gap-2">
                    <span>Contoh kode aktif:</span>
                    <div class="flex items-center gap-2 font-mono">
                        <button @click="trackingInput = 'DEMO'; performTracking('DEMO')" type="button" class="underline hover:text-poltek-600">DEMO</button>
                        <span>&bull;</span>
                        <button @click="trackingInput = 'PBJ-PL-2026-0041'; performTracking('PBJ-PL-2026-0041')" type="button" class="underline hover:text-poltek-600">PBJ-PL-2026-0041</button>
                        <span>&bull;</span>
                        <button @click="trackingInput = 'PBJ-MK-2026-0038'; performTracking('PBJ-MK-2026-0038')" type="button" class="underline hover:text-poltek-600">PBJ-MK-2026-0038</button>
                    </div>
                </div>
            </div>

            <!-- Error Banner -->
            <div x-show="trackError" x-cloak class="max-w-3xl mx-auto mt-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="flex-1">
                    <p class="font-semibold">Pencarian Tidak Ditemukan</p>
                    <p x-text="trackError" class="text-xs text-rose-600 mt-0.5"></p>
                </div>
            </div>

            <!-- Tracking Result Visual Display -->
            <div x-show="trackResult" x-cloak class="max-w-4xl mx-auto mt-8 bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
                
                <!-- Result Top Bar -->
                <div class="bg-gradient-to-r from-slate-900 to-navy-900 p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-poltek-500 text-white uppercase tracking-wider font-mono" x-text="trackResult?.tracking_code"></span>
                            <span class="text-xs text-slate-300" x-text="trackResult?.category"></span>
                        </div>
                        <h3 class="font-heading font-bold text-lg sm:text-xl text-white mt-1" x-text="trackResult?.title"></h3>
                        <p class="text-xs text-slate-300 mt-1">
                            Pengusul / Rekanan: <strong class="text-white" x-text="trackResult?.initiator"></strong> &bull; Estimasi / Nilai: <strong class="text-amber-300" x-text="trackResult?.estimated_budget"></strong>
                        </p>
                    </div>
                    <div class="text-left sm:text-right shrink-0">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30" x-text="trackResult?.current_status_label"></span>
                        <p class="text-[11px] text-slate-400 mt-1">Diperbarui: <span x-text="trackResult?.updated_at"></span></p>
                    </div>
                </div>

                <!-- Result Stepper Flow (8 Phases) -->
                <div class="p-6 sm:p-8 bg-slate-50">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-6 flex items-center gap-2">
                        <svg class="w-4 h-4 text-poltek-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Timeline Progres 8 Fase Pengadaan & Pencairan Dana</span>
                    </h4>

                    <!-- Horizontal / Vertical Responsive Stepper -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <template x-for="(step, index) in trackResult?.timeline" :key="index">
                            <div class="bg-white p-4 rounded-xl border relative shadow-sm transition"
                                 :class="{
                                     'border-emerald-500 ring-2 ring-emerald-500/20 bg-emerald-50/30': step.status === 'current',
                                     'border-slate-200 opacity-70': step.status === 'pending',
                                     'border-emerald-200 bg-white': step.status === 'done'
                                 }">
                                
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-bold font-mono px-2 py-0.5 rounded"
                                          :class="{
                                              'bg-emerald-600 text-white': step.status === 'done',
                                              'bg-amber-500 text-white animate-pulse': step.status === 'current',
                                              'bg-slate-200 text-slate-600': step.status === 'pending'
                                          }"
                                          x-text="'FASE ' + step.phase">
                                    </span>
                                    
                                    <!-- Status Icon -->
                                    <template x-if="step.status === 'done'">
                                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    </template>
                                    <template x-if="step.status === 'current'">
                                        <span class="flex h-3 w-3 relative">
                                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                          <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                                        </span>
                                    </template>
                                    <template x-if="step.status === 'pending'">
                                        <span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span>
                                    </template>
                                </div>

                                <h5 class="text-xs font-bold text-slate-800 line-clamp-2" x-text="step.name"></h5>
                                <p class="text-[11px] text-slate-500 mt-1" x-text="step.time"></p>

                                <div class="mt-2 text-[10px] font-semibold"
                                     :class="{
                                         'text-emerald-700': step.status === 'done',
                                         'text-amber-700': step.status === 'current',
                                         'text-slate-400': step.status === 'pending'
                                     }">
                                    <span x-text="step.status === 'done' ? '✓ Telah Selesai' : (step.status === 'current' ? '▶ Tahap Berjalan' : '○ Menunggu')"></span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Footer Action in Tracking -->
                    <div class="mt-6 pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-poltek-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Memerlukan klarifikasi lebih lanjut mengenai status berkas? Hubungi Tim Pengadaan PPK.</span>
                        </div>
                        <a href="https://wa.me/6281936708899" target="_blank" class="text-poltek-600 font-semibold hover:underline flex items-center gap-1">
                            <span>Hubungi Helpdesk</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 3: 8 TAHAPAN ALUR BISNIS PBJ & PENCAIRAN DANA (PRD.md)            -->
    <!-- ========================================================================= -->
    <section id="alur" class="py-20 bg-slate-100/70 border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Title -->
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-poltek-100 text-poltek-800 text-xs font-bold uppercase tracking-wider border border-poltek-200">
                    <span>Standar Tata Kelola PBJ Poltekpar Lombok</span>
                </div>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-slate-900 tracking-tight">
                    8 Tahapan Alur Layanan Pengadaan & Pencairan
                </h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Setiap proses terintegrasi secara digital dari awal pengusulan hingga pencatatan aset negara, dilengkapi validasi otomatis dan audit trail.
                </p>
            </div>

            <!-- Tabbed Stepper Navigation -->
            <div class="flex items-center overflow-x-auto pb-4 gap-2 no-scrollbar justify-start lg:justify-center mb-8">
                @foreach($flowSteps as $step)
                    <button 
                        @click="activeStep = {{ $step['step'] }}"
                        type="button" 
                        class="px-4 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition-all flex items-center gap-2 shadow-sm border"
                        :class="activeStep === {{ $step['step'] }} 
                            ? 'bg-poltek-700 text-white border-poltek-800 shadow-md ring-2 ring-poltek-600/30 scale-105' 
                            : 'bg-white text-slate-600 hover:bg-slate-50 border-slate-200'">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold"
                              :class="activeStep === {{ $step['step'] }} ? 'bg-poltek-500 text-white' : 'bg-slate-200 text-slate-700'">
                            {{ $step['step'] }}
                        </span>
                        <span>Fase {{ $step['step'] }}</span>
                    </button>
                @endforeach
            </div>

            <!-- Step Detail Card Container -->
            @foreach($flowSteps as $step)
                <div x-show="activeStep === {{ $step['step'] }}" 
                     x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-3"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="bg-white rounded-2xl border border-slate-200/90 shadow-xl overflow-hidden">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-12">
                        
                        <!-- Left Summary Column -->
                        <div class="lg:col-span-4 bg-gradient-to-br from-poltek-900 via-poltek-800 to-navy-900 p-8 text-white flex flex-col justify-between">
                            <div>
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-poltek-500/30 border border-poltek-400/40 text-emerald-300 text-xs font-mono font-bold">
                                    FASE {{ $step['step'] }} DARI 8
                                </div>
                                <h3 class="font-heading font-extrabold text-2xl text-white mt-4 leading-snug">
                                    {{ $step['title'] }}
                                </h3>
                                <div class="mt-4 pt-4 border-t border-poltek-700/60 space-y-2">
                                    <p class="text-xs text-poltek-300 font-semibold uppercase tracking-wider">Aktor Pelaksana:</p>
                                    <div class="flex items-center gap-2 text-sm font-bold text-white bg-poltek-950/40 p-2.5 rounded-lg border border-poltek-700/50">
                                        <svg class="w-4 h-4 text-poltek-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <span>{{ $step['actor'] }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 pt-4 border-t border-poltek-700/60">
                                <p class="text-xs text-poltek-300 font-semibold uppercase tracking-wider">Hasil Akhir (Output):</p>
                                <p class="text-sm font-semibold text-emerald-200 mt-1">
                                    {{ $step['output'] }}
                                </p>
                            </div>
                        </div>

                        <!-- Right Detailed Explanation Column -->
                        <div class="lg:col-span-8 p-8 space-y-6">
                            
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Deskripsi & Ruang Lingkup Aktivitas</h4>
                                <p class="text-slate-700 text-base leading-relaxed">
                                    {{ $step['description'] }}
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                                
                                <!-- Required Documents -->
                                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                    <div class="flex items-center gap-2 text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">
                                        <svg class="w-4 h-4 text-poltek-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Dokumen / Bukti Kelengkapan</span>
                                    </div>
                                    <ul class="space-y-2">
                                        @foreach($step['documents'] as $doc)
                                            <li class="flex items-start gap-2 text-xs text-slate-700">
                                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                <span>{{ $doc }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <!-- System Validation Rule -->
                                <div class="bg-amber-50/60 p-4 rounded-xl border border-amber-200">
                                    <div class="flex items-center gap-2 text-xs font-bold text-amber-900 uppercase tracking-wider mb-3">
                                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        <span>Aturan Validasi Sistem</span>
                                    </div>
                                    <p class="text-xs text-amber-800 leading-relaxed font-medium">
                                        {{ $step['validation'] }}
                                    </p>
                                    <div class="mt-3 text-[11px] text-amber-700 bg-amber-100/70 p-2 rounded flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                                        <span>Fase selanjutnya terkunci sampai status fase ini disetujui.</span>
                                    </div>
                                </div>

                            </div>

                            <!-- Next Step Trigger -->
                            <div class="pt-4 flex items-center justify-between">
                                <button 
                                    @click="activeStep = activeStep > 1 ? activeStep - 1 : 8" 
                                    type="button" 
                                    class="text-xs font-semibold text-slate-500 hover:text-slate-800 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                    <span>Fase Sebelumnya</span>
                                </button>
                                <button 
                                    @click="activeStep = activeStep < 8 ? activeStep + 1 : 1" 
                                    type="button" 
                                    class="text-xs font-bold text-poltek-700 hover:text-poltek-900 flex items-center gap-1">
                                    <span>Lanjut ke Fase Berikutnya</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>

                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 4: KATALOG PAKET PENGADAAN TERBUKA                                -->
    <!-- ========================================================================= -->
    <section id="paket" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-poltek-700 text-xs font-bold uppercase tracking-wider border border-emerald-200">
                        <span>Transparansi Informasi Publik</span>
                    </div>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">
                        Paket Pengadaan Barang & Jasa Terkini
                    </h2>
                    <p class="text-slate-600 text-sm max-w-2xl">
                        Daftar paket pekerjaan di lingkungan Poltekpar Lombok yang sedang dan telah berjalan pada tahun anggaran aktif.
                    </p>
                </div>

                <!-- Filter Method Buttons -->
                <div class="flex items-center gap-2 bg-slate-100 p-1 rounded-xl self-start md:self-auto text-xs font-semibold">
                    <button 
                        @click="packageFilter = 'all'" 
                        type="button"
                        :class="packageFilter === 'all' ? 'bg-white text-slate-900 shadow' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1.5 rounded-lg transition">
                        Semua ({{ count($packages) }})
                    </button>
                    <button 
                        @click="packageFilter = 'pl'" 
                        type="button"
                        :class="packageFilter === 'pl' ? 'bg-white text-slate-900 shadow' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1.5 rounded-lg transition">
                        Penunjukan Langsung
                    </button>
                    <button 
                        @click="packageFilter = 'mk'" 
                        type="button"
                        :class="packageFilter === 'mk' ? 'bg-white text-slate-900 shadow' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1.5 rounded-lg transition">
                        Mini Kompetisi
                    </button>
                </div>
            </div>

            <!-- Packages Grid Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($packages as $pkg)
                    @php
                        $methodCode = str_contains(strtolower($pkg->procurement_method ?? ''), 'penunjukan') ? 'pl' : 'mk';
                    @endphp
                    <div x-show="packageFilter === 'all' || packageFilter === '{{ $methodCode }}'"
                         x-transition
                         class="bg-white rounded-2xl border border-slate-200 p-6 hover:shadow-xl hover:border-poltek-300 transition-all duration-300 flex flex-col justify-between group">
                        
                        <div class="space-y-4">
                            <!-- Top meta row -->
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-mono text-xs font-bold px-2.5 py-1 rounded bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $pkg->package_number ?? 'PBJ-2026-'.$pkg->id }}
                                </span>
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $methodCode === 'pl' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                    {{ $pkg->procurement_method ?? 'Penunjukan Langsung' }}
                                </span>
                            </div>

                            <!-- Title -->
                            <h3 class="font-heading font-bold text-slate-900 text-base group-hover:text-poltek-700 transition leading-snug line-clamp-2">
                                {{ $pkg->name }}
                            </h3>

                            <!-- Work unit & MAK -->
                            <div class="text-xs text-slate-500 space-y-1">
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    <span class="truncate">{{ $pkg->work_unit_name ?? ($pkg->proposal->workUnit->name ?? 'Poltekpar Lombok') }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 font-mono">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                                    <span>MAK: {{ $pkg->mak_code ?? '521211.001' }}</span>
                                </div>
                            </div>

                            <!-- Budget & HPS Info Box -->
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 space-y-1.5">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Pagu Anggaran:</span>
                                    <strong class="text-slate-900 font-semibold">Rp {{ number_format($pkg->budget_ceiling, 0, ',', '.') }}</strong>
                                </div>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Nilai HPS:</span>
                                    <strong class="text-emerald-700 font-bold">Rp {{ number_format($pkg->hps_amount ?? $pkg->budget_ceiling, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Status & Action -->
                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span class="text-xs font-semibold text-slate-700 truncate max-w-[150px]">
                                    {{ is_object($pkg->status) ? $pkg->status->value : ($pkg->status ?? 'Aktif') }}
                                </span>
                            </div>
                            <button 
                                @click="trackingInput = '{{ $pkg->package_number ?? 'PBJ-2026-'.$pkg->id }}'; performTracking('{{ $pkg->package_number ?? 'PBJ-2026-'.$pkg->id }}'); document.getElementById('lacak').scrollIntoView({behavior: 'smooth'})"
                                type="button" 
                                class="text-xs font-bold text-poltek-600 hover:text-poltek-800 flex items-center gap-1">
                                <span>Lacak Alur</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 5: PORTAL REKANAN & PANDUAN VENDOR (VENDOR HUB)                   -->
    <!-- ========================================================================= -->
    <section id="rekanan" class="py-20 bg-gradient-to-br from-navy-950 via-slate-900 to-poltek-950 text-white relative overflow-hidden">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left: Vendor Guide & Requirements -->
                <div class="lg:col-span-7 space-y-6">
                    
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold uppercase tracking-wider border border-amber-500/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Penyedia Barang & Jasa</span>
                    </div>

                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-white tracking-tight leading-snug">
                        Bergabung Sebagai Rekanan Resmi Politeknik Pariwisata Lombok
                    </h2>

                    <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                        Sistem SIL-PPD memberikan kesempatan bagi pelaku usaha lokal dan nasional yang memenuhi kualifikasi legalitas untuk berpartisipasi dalam pengadaan barang, jasa konsultansi, maupun pengerjaan konstruksi fisik.
                    </p>

                    <!-- Mandatory Legal Requirements Checklist -->
                    <div class="bg-slate-900/80 p-6 rounded-2xl border border-slate-700/80 space-y-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-amber-400">
                            5 Dokumen Legalitas Wajib Saat Pendaftaran Rekanan:
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-slate-200">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-[10px]">1</span>
                                <span>KTP Direktur / Penanggung Jawab</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-[10px]">2</span>
                                <span>Akta Pendirian & Perubahan Terakhir</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-[10px]">3</span>
                                <span>Nomor Induk Berusaha (NIB) / OSS</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-[10px]">4</span>
                                <span>NPWP Perusahaan & Konfirmasi KSWP</span>
                            </div>
                            <div class="flex items-center gap-2 sm:col-span-2">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-[10px]">5</span>
                                <span>Bukti Laporan SPT Pajak 1 Tahun Terakhir</span>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-center gap-4 pt-2">
                        <a href="{{ url('/admin/login') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-poltek-600 hover:from-emerald-600 hover:to-poltek-700 text-white font-semibold text-sm shadow-lg transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            <span>Daftar / Masuk Akun Vendor</span>
                        </a>
                        <a href="#unduhan" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-sm border border-slate-700 transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 text-poltek-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh Template Penawaran</span>
                        </a>
                    </div>
                </div>

                <!-- Right: Benefits Cards -->
                <div class="lg:col-span-5 space-y-4">
                    
                    <div class="glass-dark p-5 rounded-2xl border border-slate-700/70 space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        </div>
                        <h3 class="font-heading font-bold text-white text-base">Notifikasi WhatsApp Instan</h3>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Undangan pengadaan, klarifikasi penawaran, serta jadwal negosiasi dikirim otomatis ke nomor WhatsApp direktur/admin vendor melalui Fonnte API Gateway.
                        </p>
                    </div>

                    <div class="glass-dark p-5 rounded-2xl border border-slate-700/70 space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h3 class="font-heading font-bold text-white text-base">Klaim Termin Berbasis Digital (BAPK)</h3>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Laporkan kemajuan fisik lapangan dan unggah berkas penagihan tanpa perlu bolak-balik membawa berkas cetak fisik sebelum jadwal verifikasi.
                        </p>
                    </div>

                    <div class="glass-dark p-5 rounded-2xl border border-slate-700/70 space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="font-heading font-bold text-white text-base">Kepastian Pencairan SP2D</h3>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Status SPJ dan penerbitan SP2D oleh Bendahara Pengeluaran dapat dimonitor secara transparan hingga dana masuk ke rekening rekanan.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 6: KEUNGGULAN & INTEGRASI SISTEM                                  -->
    <!-- ========================================================================= -->
    <section class="py-20 bg-slate-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider border border-emerald-200">
                    <span>Fitur Unggulan Arsitektur SIL-PPD</span>
                </div>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">
                    Transformasi Digital Pengadaan Terintegrasi
                </h2>
                <p class="text-slate-600 text-sm sm:text-base">
                    Dirancang dengan teknologi modern untuk memangkas birokrasi, mencegah duplikasi anggaran, dan menjamin kepatuhan audit.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Feature 1 -->
                <div class="bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Telaah Aset & Cek DIPA Otomatis</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Pemeriksaan ketersediaan aset eksisting oleh Kasubbag ADUM dan validasi pagu MAK DIPA oleh PPK sebelum paket disetujui untuk mencegah duplikasi pengadaan.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">WhatsApp Gateway (Fonnte API)</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Setiap aksi penting (undangan pengadaan, penerbitan SPK, berita acara BAPK, verifikasi SP2D) otomatis mengirim notifikasi ke nomor WhatsApp pejabat dan rekanan terkait.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Sinkronisasi NUP Aset BMN</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Setelah serah terima (BAST 100%), Pengelola BMN langsung mencatat Nomor Urut Pendaftaran (NUP) ke dalam SIMAN BMN untuk akurasi neraca aset negara.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 7: PUSAT UNDUHAN DOKUMEN & TEMPLATE RESMI                         -->
    <!-- ========================================================================= -->
    <section id="unduhan" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-poltek-700 text-xs font-bold uppercase tracking-wider border border-emerald-200">
                    <span>Dokumen Standar Pengadaan</span>
                </div>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">
                    Pusat Unduhan Format & Template Dokumen Resmi
                </h2>
                <p class="text-slate-600 text-sm sm:text-base">
                    Gunakan template resmi terstandardisasi berikut untuk kelengkapan administrasi pengusulan, penawaran rekanan, dan pencairan termin.
                </p>
            </div>

            <!-- Templates Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($templates as $tmpl)
                    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6 hover:shadow-lg hover:border-poltek-400 transition flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    {{ $tmpl->badge ?? ($tmpl->category ?? 'Template') }}
                                </span>
                                <span class="font-mono text-xs font-semibold text-slate-500">
                                    {{ $tmpl->file_format ?? 'DOCX' }}
                                </span>
                            </div>

                            <h3 class="font-heading font-bold text-slate-900 text-base leading-snug">
                                {{ $tmpl->name }}
                            </h3>

                            <p class="text-xs text-slate-600 leading-relaxed">
                                {{ $tmpl->description }}
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-200/80 flex items-center justify-between">
                            <span class="text-xs text-slate-400 font-mono">{{ $tmpl->file_size ?? 'Tersedia' }}</span>
                            <a href="{{ route('template.download', $tmpl->id) }}" class="px-3.5 py-1.5 rounded-lg bg-poltek-600 hover:bg-poltek-700 text-white text-xs font-semibold shadow-sm transition flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <span>Unduh Format</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SECTION 8: FAQ & PUSAT BANTUAN INTERAKTIF                                 -->
    <!-- ========================================================================= -->
    <section id="faq" class="py-20 bg-slate-100/70 border-t border-slate-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center space-y-3 mb-12">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-poltek-100 text-poltek-800 text-xs font-bold uppercase tracking-wider border border-poltek-200">
                    <span>Pertanyaan Umum</span>
                </div>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 tracking-tight">
                    Frequently Asked Questions (FAQ)
                </h2>
                <p class="text-slate-600 text-sm">
                    Pertanyaan yang sering diajukan seputar mekanisme PBJ dan pencairan dana di SIL-PPD.
                </p>
            </div>

            <div class="space-y-4">
                @foreach($faqs as $index => $faq)
                    <div x-data="{ open: {{ $index === 0 ? 'true' : 'false' }} }" 
                         class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm transition">
                        <button 
                            @click="open = !open" 
                            type="button" 
                            class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 focus:outline-none">
                            <span class="font-heading font-bold text-sm sm:text-base text-slate-800">
                                {{ $faq['question'] }}
                            </span>
                            <div class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 transition-transform duration-200"
                                 :class="open ? 'rotate-180 bg-poltek-50 text-poltek-600' : ''">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </button>

                        <div x-show="open" 
                             x-cloak 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="px-6 pb-5 pt-1 text-slate-600 text-xs sm:text-sm leading-relaxed border-t border-slate-100">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Need More Help Banner -->
            <div class="mt-12 bg-gradient-to-r from-poltek-800 to-navy-900 p-8 rounded-2xl text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-xl">
                <div class="space-y-1 text-center sm:text-left">
                    <h3 class="font-heading font-bold text-lg text-white">Butuh Bantuan atau Panduan Langsung?</h3>
                    <p class="text-xs sm:text-sm text-slate-300">Tim Pengadaan dan Helpdesk Keuangan Poltekpar Lombok siap membantu Anda.</p>
                </div>
                <a href="https://wa.me/6281936708899" target="_blank" class="px-6 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-xs sm:text-sm shadow-md transition flex items-center gap-2 shrink-0">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.299.144.347.491 1.2.534 1.288.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.087-.179.181-.077.355.101.173.45 1.011 1.218 1.488.768.477 1.415.545 1.616.657.202.116.321.101.44-.043.116-.145.492-.574.622-.77.13-.196.26-.163.433-.099.173.064 1.097.517 1.285.611.188.094.313.141.359.22.046.079.046.458-.098.863z"/></svg>
                    <span>Hubungi WhatsApp Helpdesk</span>
                </a>
            </div>

        </div>
    </section>

</div>

@push('scripts')
<script>
    function landingApp() {
        return {
            activeStep: 1,
            packageFilter: 'all',
            trackingInput: '',
            heroTrackInput: '',
            loading: false,
            trackResult: null,
            trackError: null,

            async performTracking(keyword) {
                if (!keyword || !keyword.trim()) {
                    this.trackError = 'Silakan masukkan nomor usulan, paket, atau SPK yang ingin dilacak.';
                    this.trackResult = null;
                    return;
                }

                this.loading = true;
                this.trackError = null;
                this.trackResult = null;

                try {
                    const response = await fetch('{{ route("tracking.search") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ keyword: keyword.trim() })
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        this.trackResult = data.data;
                        this.trackError = null;
                        this.trackingInput = keyword;
                    } else {
                        this.trackError = data.message || 'Data tidak ditemukan di sistem.';
                        this.trackResult = null;
                    }
                } catch (err) {
                    this.trackError = 'Terjadi gangguan jaringan saat menghubungi server. Silakan coba kembali.';
                    this.trackResult = null;
                } finally {
                    this.loading = false;
                }
            }
        }
    }
</script>
@endpush
@endsection
