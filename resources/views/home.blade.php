@extends('layouts.app')

@section('title', 'Beranda - Katalog Produk')

@section('content')
    <!-- GSAP ScrollTrigger Plugin -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <style>
        /* 1. Perpetual Infinite Marquee */
        @keyframes marqueeInfinite {
            0% { transform: translate3d(0%, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }

        /* 2. Perpetual Drifting Architectural Grid */
        @keyframes gridDrift {
            0% { background-position: 0px 0px; }
            100% { background-position: 56px 56px; }
        }

        /* 3. Counter-Rotating Orbital Rings */
        @keyframes spinClockwise {
            from { transform: translateY(-50%) rotate(0deg); }
            to { transform: translateY(-50%) rotate(360deg); }
        }

        @keyframes spinCounterClockwise {
            from { transform: translateY(-50%) rotate(360deg); }
            to { transform: translateY(-50%) rotate(0deg); }
        }

        /* 4. Organic Morphing Aurora Orbs */
        @keyframes floatOrbA {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1) rotate(0deg); }
            33% { transform: translate3d(-35px, 25px, 0) scale(1.1) rotate(12deg); }
            66% { transform: translate3d(20px, -18px, 0) scale(0.94) rotate(-8deg); }
        }

        @keyframes floatOrbB {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(40px, -30px, 0) scale(1.14); }
        }

        /* 5. Travelling Grid Light Beams */
        @keyframes beamHorizontal {
            0% { transform: translateX(-100%); opacity: 0; }
            15% { opacity: 1; }
            85% { opacity: 1; }
            100% { transform: translateX(250%); opacity: 0; }
        }

        @keyframes beamVertical {
            0% { transform: translateY(-100%); opacity: 0; }
            15% { opacity: 1; }
            85% { opacity: 1; }
            100% { transform: translateY(250%); opacity: 0; }
        }

        /* 6. Floating Ambient Micro-Crosshairs */
        @keyframes floatCrosshair {
            0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0.35; }
            50% { transform: translateY(-14px) rotate(90deg); opacity: 0.75; }
        }

        .animate-grid-drift {
            background-image: 
                linear-gradient(to right, rgba(79, 70, 229, 0.055) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(79, 70, 229, 0.055) 1px, transparent 1px);
            background-size: 56px 56px;
            animation: gridDrift 14s linear infinite;
            mask-image: radial-gradient(ellipse 85% 85% at 50% 45%, black 55%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 85% 85% at 50% 45%, black 55%, transparent 100%);
        }

        .animate-orbit-cw {
            animation: spinClockwise 50s linear infinite;
        }

        .animate-orbit-ccw {
            animation: spinCounterClockwise 34s linear infinite;
        }

        .animate-orb-a {
            animation: floatOrbA 14s ease-in-out infinite;
        }

        .animate-orb-b {
            animation: floatOrbB 18s ease-in-out infinite;
        }

        .animate-beam-h {
            animation: beamHorizontal 9s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }

        .animate-beam-v {
            animation: beamVertical 11s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }

        .animate-crosshair {
            animation: floatCrosshair 8s ease-in-out infinite;
        }

        .marquee-track {
            display: flex;
            width: max-content;
            animation: marqueeInfinite 28s linear infinite;
            will-change: transform;
        }

        .marquee-wrapper:hover .marquee-track {
            animation-play-state: paused;
        }

        .hero-line-inner,
        .hero-fade-el,
        .hero-marquee-el,
        .katalog-header-el,
        .product-card-el,
        .chat-header-el,
        .chat-panel-el,
        .bento-header-el,
        .bento-card-el,
        .cta-reveal-el {
            will-change: transform, opacity;
        }

        /* Efek Cahaya Kursor di Permukaan Kartu */
        .spotlight-surface {
            position: relative;
            transform-style: preserve-3d;
        }

        .spotlight-surface::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(
                380px circle at var(--mouse-x, 50%) var(--mouse-y, 50%),
                rgba(79, 70, 229, 0.14),
                transparent 65%
            );
            opacity: 0;
            transition: opacity 0.35s ease;
            pointer-events: none;
            z-index: 20;
        }

        .js-interactive-card:hover .spotlight-surface::before {
            opacity: 1;
        }
    </style>

    <!-- =================================================================
         HERO SECTION: Extended Generative Architectural Background
         ================================================================= -->
    <section id="hero-stage" class="relative bg-white border-b border-gray-200 overflow-hidden">
        <!-- Layer 1: Drifting Architectural Blueprint Grid -->
        <div class="hero-fade-el absolute inset-0 animate-grid-drift pointer-events-none"></div>

        <!-- Layer 2: Interactive Mouse-Parallax Aurora Orbs -->
        <div id="hero-parallax-layer" class="absolute inset-0 pointer-events-none">
            <div class="hero-fade-el absolute -top-32 -right-20 w-[32rem] h-[32rem] bg-indigo-500/12 rounded-full blur-3xl animate-orb-a"></div>
            <div class="hero-fade-el absolute top-1/3 left-1/4 w-[24rem] h-[24rem] bg-violet-500/8 rounded-full blur-3xl animate-orb-b"></div>
            <div class="hero-fade-el absolute -bottom-36 -left-24 w-[28rem] h-[28rem] bg-sky-400/10 rounded-full blur-3xl animate-orb-a" style="animation-delay: -6s;"></div>
        </div>

        <!-- Layer 3: Travelling Light Beams Along Grid Lines -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute top-[28%] left-0 w-64 h-[1px] bg-gradient-to-r from-transparent via-indigo-500/50 to-transparent animate-beam-h"></div>
            <div class="absolute top-[72%] left-0 w-80 h-[1px] bg-gradient-to-r from-transparent via-indigo-400/40 to-transparent animate-beam-h" style="animation-delay: -4.5s;"></div>
            <div class="absolute top-0 left-[22%] w-[1px] h-56 bg-gradient-to-b from-transparent via-indigo-500/45 to-transparent animate-beam-v" style="animation-delay: -2s;"></div>
            <div class="absolute top-0 right-[30%] w-[1px] h-64 bg-gradient-to-b from-transparent via-violet-500/40 to-transparent animate-beam-v" style="animation-delay: -7s;"></div>
        </div>

        <!-- Layer 4: Concentric Counter-Rotating Orbital System -->
        <div class="hero-fade-el hidden lg:block pointer-events-none">
            <div class="absolute -right-44 top-1/2 w-[40rem] h-[40rem] rounded-full border border-dashed border-indigo-200/80 animate-orbit-cw">
                <span class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-2.5 h-2.5 rounded-full bg-indigo-600/50 shadow-[0_0_12px_rgba(79,70,229,0.6)]"></span>
                <span class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
            </div>
            <div class="absolute -right-24 top-1/2 w-[30rem] h-[30rem] rounded-full border border-indigo-100/90 animate-orbit-ccw">
                <span class="absolute top-1/2 left-0 -translate-x-1/2 -translate-y-1/2 w-2 h-2 rotate-45 border border-indigo-500/60 bg-white"></span>
            </div>
        </div>

        <!-- Layer 5: Floating Architectural Crosshair Markers (+) -->
        <div class="hero-fade-el hidden sm:block pointer-events-none text-indigo-400/60 font-mono text-xs select-none">
            <span class="absolute top-28 left-[12%] animate-crosshair">+</span>
            <span class="absolute bottom-24 left-[42%] animate-crosshair" style="animation-delay: -3s;">+</span>
            <span class="absolute top-36 right-[38%] animate-crosshair" style="animation-delay: -5.5s;">+</span>
        </div>

        <!-- Foreground Hero Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-20 sm:pt-24 sm:pb-28">
            <!-- Top Live Metadata Bar -->
            <div class="hero-fade-el relative flex flex-wrap items-center justify-between gap-4 pb-5 mb-12 text-xs font-mono uppercase tracking-widest text-gray-400">
                <div class="flex items-center gap-2.5 text-indigo-600 font-semibold">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                    </span>
                    <span>KatalogKu // Live Archive</span>
                </div>

                <!-- Live Cursor Telemetry -->
                <div class="hidden sm:flex items-center gap-6 text-[11px] text-gray-400">
                    <span>POS // <strong id="cursor-coords" class="font-medium text-gray-700">000, 000</strong></span>
                    <span class="text-gray-300">|</span>
                    <span>KOLEKSI: <strong class="font-semibold text-indigo-600">{{ str_pad($produks->count(), 2, '0', STR_PAD_LEFT) }}</strong></span>
                </div>

                <!-- Garis Pembatas Bawah -->
                <div class="hero-divider absolute bottom-0 left-0 right-0 h-px bg-gray-200/80 origin-left"></div>
            </div>

            <!-- Grid Asimetris Editorial -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-end">
                <div class="lg:col-span-8">
                    <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-[-0.04em] leading-[1.04] text-gray-950">
                        <span class="block overflow-hidden pb-1">
                            <span class="hero-line-inner block">Temukan Produk</span>
                        </span>
                        <span class="block overflow-hidden pb-1">
                            <span class="hero-line-inner block">
                                <span class="text-indigo-600">Terbaik</span> untuk
                            </span>
                        </span>
                        <span class="block overflow-hidden pb-1">
                            <span class="hero-line-inner block">Kebutuhan Anda.</span>
                        </span>
                    </h1>
                </div>

                <div class="lg:col-span-4 flex flex-col justify-between space-y-8">
                    <p class="hero-fade-el text-base text-gray-500 leading-relaxed">
                        Jelajahi kurasi produk berkualitas tinggi dengan standar harga transparan dan pembaruan stok secara real-time.
                    </p>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#katalog" class="hero-fade-el js-smooth-scroll js-magnetic group relative inline-flex items-center gap-2.5 px-6 py-3.5 bg-gray-950 text-white text-xs font-semibold uppercase tracking-wider rounded-full overflow-hidden hover:bg-indigo-600 transition-colors duration-300 shadow-sm hover:shadow-indigo-500/25 hover:shadow-lg">
                            <span>Lihat Katalog</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </a>

                        <a href="/produk" class="hero-fade-el js-magnetic group inline-flex items-center gap-2 px-6 py-3.5 bg-white text-gray-900 border border-gray-300 text-xs font-semibold uppercase tracking-wider rounded-full hover:border-indigo-600 hover:text-indigo-600 transition-colors duration-300">
                            <span>Kelola Produk</span>
                            <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         PERPETUAL INFINITE MARQUEE TICKER
         ================================================================= -->
    <div class="hero-marquee-el marquee-wrapper relative z-10 bg-gray-950 text-white border-b border-gray-800 py-3.5 overflow-hidden select-none">
        <div class="marquee-track flex items-center gap-8 text-xs font-mono uppercase tracking-[0.25em]">
            @for($i = 0; $i < 2; $i++)
                <div class="flex items-center gap-8 shrink-0">
                    <span class="text-indigo-400">✦</span>
                    <span>Katalog Produk Terkurasi</span>
                    <span class="text-indigo-400">✦</span>
                    <span>Stok Real-Time</span>
                    <span class="text-indigo-400">✦</span>
                    <span>Kualitas Terjamin</span>
                    <span class="text-indigo-400">✦</span>
                    <span>{{ $produks->count() }} Pilihan Tersedia</span>
                    <span class="text-indigo-400">✦</span>
                    <span>Edisi Terbaru {{ date('Y') }}</span>
                </div>
            @endfor
        </div>
    </div>

    <!-- =================================================================
         SEKSI 01: KATALOG PRODUK (INTERACTIVE SHOWCASE)
         ================================================================= -->
    <section id="katalog" class="relative overflow-hidden py-16 sm:py-24">
        <!-- Ambient Background Layer untuk Area Katalog -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(#4f46e518_1px,transparent_1px)] [background-size:28px_28px] opacity-60"></div>
            <div class="katalog-scroll-orb absolute top-16 -right-32 w-[30rem] h-[30rem] bg-indigo-500/8 rounded-full blur-3xl animate-orb-b"></div>
            <div class="katalog-scroll-orb absolute bottom-10 -left-32 w-[26rem] h-[26rem] bg-indigo-400/10 rounded-full blur-3xl animate-orb-a" style="animation-delay: -4s;"></div>
            <span class="hidden md:block absolute top-24 left-[6%] text-indigo-400/50 font-mono text-xs animate-crosshair">+</span>
            <span class="hidden md:block absolute bottom-32 right-[8%] text-indigo-400/50 font-mono text-xs animate-crosshair" style="animation-delay: -3.5s;">+</span>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Seksi -->
            <div class="relative flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-14 pb-6">
                <div>
                    <span class="katalog-header-el inline-flex items-center gap-2 text-xs font-mono uppercase tracking-widest text-indigo-600 font-semibold mb-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 animate-ping"></span>
                        01 / Interactive Showcase
                    </span>
                    <h2 class="katalog-header-el text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-950">
                        Katalog Produk
                    </h2>
                </div>
                <p class="katalog-header-el text-sm text-gray-500 max-w-xs">
                    Arahkan kursor pada setiap produk untuk melihat detail stok dan pencahayaan interaktif.
                </p>

                <!-- Garis Pembatas Katalog -->
                <div class="katalog-divider absolute bottom-0 left-0 right-0 h-px bg-gray-200 origin-left"></div>
            </div>

            <!-- Grid Kartu Produk -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-12" style="perspective: 1200px;">
                @forelse($produks as $index => $produk)
                    <article class="product-card-el js-interactive-card group flex flex-col">
                        <!-- Bingkai Gambar Tinggi -->
                        <div class="spotlight-surface relative aspect-[4/5] w-full bg-white rounded-2xl border border-gray-200/90 overflow-hidden mb-4 shadow-sm transition-shadow duration-500 group-hover:shadow-2xl group-hover:shadow-indigo-950/10">
                            
                            <div class="card-media-reveal w-full h-full">
                                @if($produk->file_foto)
                                    <img 
                                        src="{{ asset('storage/' . $produk->file_foto) }}" 
                                        alt="{{ $produk->nama }}" 
                                        class="w-full h-full object-cover object-center transition-transform duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:scale-108"
                                    >
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gray-50 text-gray-400 p-6 text-center transition-colors duration-300 group-hover:bg-indigo-50/40">
                                        <span class="font-mono text-[11px] uppercase tracking-widest mb-1">[ No Visual ]</span>
                                        <span class="text-xs">Tidak ada foto</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Overlay Gelap Tipis Saat Hover -->
                            <div class="absolute inset-0 bg-gray-950/0 group-hover:bg-gray-950/15 transition-colors duration-500 z-10 pointer-events-none"></div>

                            <!-- Nomor Urut & Badge Status Mengambang -->
                            <div class="card-badge-el absolute top-3 left-3 right-3 flex items-center justify-between z-30 pointer-events-none">
                                <span class="px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-md text-[11px] font-mono font-semibold text-gray-900 border border-gray-200/50 transition-transform duration-300 group-hover:scale-105">
                                    #{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                @if($produk->tersedia && $produk->stok > 0)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/90 text-gray-900 backdrop-blur-md border border-gray-200/50 shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/90 text-rose-600 backdrop-blur-md border border-gray-200/50 shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Habis
                                    </span>
                                @endif
                            </div>

                            <!-- Pill Info Stok -->
                            <div class="absolute bottom-3 left-3 right-3 translate-y-3 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] z-30">
                                <div class="bg-gray-950/90 backdrop-blur-md text-white px-4 py-2.5 rounded-xl flex items-center justify-between text-xs shadow-lg border border-white/10">
                                    <span class="text-gray-300">Sisa Stok</span>
                                    <span class="font-mono font-semibold text-indigo-300">{{ $produk->stok }} unit</span>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Teks Minimalis -->
                        <div class="card-meta-el flex flex-col flex-grow justify-between px-1">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-base font-bold tracking-tight text-gray-950 group-hover:text-indigo-600 transition-colors duration-300 line-clamp-1" title="{{ $produk->nama }}">
                                        {{ $produk->nama }}
                                    </h3>
                                    <span class="text-xs text-indigo-600 opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300">↗</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1 line-clamp-2 leading-relaxed">
                                    {{ $produk->deskripsi ?? 'Tidak ada deskripsi produk.' }}
                                </p>
                            </div>

                            <div class="mt-4 pt-3 border-t border-gray-200/80 flex items-baseline justify-between">
                                <span class="text-[11px] font-mono uppercase tracking-wider text-gray-400">Harga</span>
                                <p class="text-sm font-bold text-indigo-600 transition-transform duration-300 origin-right group-hover:scale-105">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="product-card-el col-span-full bg-white/90 backdrop-blur-sm rounded-3xl border border-dashed border-gray-300 p-16 text-center">
                        <span class="font-mono text-xs uppercase tracking-widest text-indigo-600 font-semibold block mb-2">[ 00 — Kosong ]</span>
                        <p class="text-xl font-bold text-gray-900">Belum ada produk di katalog.</p>
                        <p class="text-sm text-gray-500 mt-1">Silakan tambahkan produk melalui menu Produk di atas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- =================================================================
         SEKSI AI ASSISTANT: LOCAL MODEL PRODUCT CONCIERGE
         ================================================================= -->
    <section id="ai-concierge" class="relative bg-gray-100 border-t border-gray-200 py-20 sm:py-28 overflow-hidden">
        <!-- Latar Grid & Cahaya Ambient -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#4f46e508_1px,transparent_1px),linear-gradient(to_bottom,#4f46e508_1px,transparent_1px)] bg-[size:3.5rem_3.5rem] pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[36rem] h-[36rem] bg-indigo-500/8 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Seksi -->
            <div class="relative flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12 pb-6">
                <div>
                    <span class="chat-header-el inline-flex items-center gap-2 text-xs font-mono uppercase tracking-widest text-indigo-600 font-semibold mb-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                        AI Concierge // Local LLM Powered
                    </span>
                    <h2 class="chat-header-el text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-950">
                        Tanya Asisten Produk.
                    </h2>
                </div>
                <p class="chat-header-el text-sm text-gray-500 max-w-xs">
                    Konsultasikan rekomendasi produk, perbandingan harga, dan ketersediaan stok langsung dengan AI lokal.
                </p>
                <div class="chat-divider absolute bottom-0 left-0 right-0 h-px bg-gray-200 origin-left"></div>
            </div>

            <!-- Grid Layout: Info Panel Kiri (4 Kolom) + Terminal Chat Kanan (8 Kolom) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Panel Informasi & Prompt Cepat -->
                <div class="chat-panel-el lg:col-span-4 flex flex-col justify-between bg-white border border-gray-200/90 rounded-3xl p-7 shadow-sm">
                    <div>
                        <div class="flex items-center justify-between pb-5 mb-6 border-b border-gray-100">
                            <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 font-mono text-[11px] font-semibold uppercase tracking-wider">
                                On-Premise Model
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-mono text-gray-500">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Localhost
                            </span>
                        </div>

                        <h3 class="text-lg font-bold tracking-tight text-gray-950 mb-2">
                            Pertanyaan Populer
                        </h3>
                        <p class="text-xs text-gray-500 leading-relaxed mb-6">
                            Klik salah satu topik di bawah untuk langsung bertanya mengenai isi katalog saat ini:
                        </p>

                        <!-- Quick Prompt Chips -->
                        <div class="flex flex-col gap-2.5">
                            <button type="button" class="js-quick-prompt text-left px-4 py-3 rounded-2xl bg-gray-50 hover:bg-indigo-50 border border-gray-200/80 hover:border-indigo-300 text-xs font-medium text-gray-700 hover:text-indigo-700 transition-all duration-200 flex items-center justify-between group cursor-pointer">
                                <span>Produk apa saja yang tersedia saat ini?</span>
                                <span class="font-mono text-gray-400 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-transform">↗</span>
                            </button>
                            <button type="button" class="js-quick-prompt text-left px-4 py-3 rounded-2xl bg-gray-50 hover:bg-indigo-50 border border-gray-200/80 hover:border-indigo-300 text-xs font-medium text-gray-700 hover:text-indigo-700 transition-all duration-200 flex items-center justify-between group cursor-pointer">
                                <span>Rekomendasikan produk dengan harga termurah</span>
                                <span class="font-mono text-gray-400 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-transform">↗</span>
                            </button>
                            <button type="button" class="js-quick-prompt text-left px-4 py-3 rounded-2xl bg-gray-50 hover:bg-indigo-50 border border-gray-200/80 hover:border-indigo-300 text-xs font-medium text-gray-700 hover:text-indigo-700 transition-all duration-200 flex items-center justify-between group cursor-pointer">
                                <span>Produk mana yang stoknya paling banyak?</span>
                                <span class="font-mono text-gray-400 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-transform">↗</span>
                            </button>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-gray-100 flex items-center justify-between text-[11px] font-mono text-gray-400">
                        <span>CONTEXT // {{ $produks->count() }} ITEMS</span>
                        <span>PRIVACY-FIRST</span>
                    </div>
                </div>

                <!-- Jendela Percakapan Utama -->
                <div class="chat-panel-el lg:col-span-8 bg-white border border-gray-200/90 rounded-3xl shadow-sm flex flex-col overflow-hidden h-[500px]">
                    <!-- Top Bar Chat -->
                    <div class="px-6 py-4 bg-gray-950 text-white flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center font-mono text-xs font-bold">
                                AI
                            </div>
                            <div>
                                <p class="text-xs font-bold tracking-wide">KatalogKu Assistant</p>
                                <p class="text-[11px] font-mono text-indigo-300">Terhubung ke Database Katalog</p>
                            </div>
                        </div>
                        <button type="button" id="js-clear-chat" class="text-[11px] font-mono uppercase tracking-wider text-gray-400 hover:text-white transition-colors cursor-pointer">
                            Reset Chat
                        </button>
                    </div>

                    <!-- Area Riwayat Pesan -->
                    <div id="chat-messages" class="flex-1 p-6 overflow-y-auto space-y-4 bg-gray-50/50 scroll-smooth">
                        <!-- Pesan Pembuka dari AI -->
                        <div class="flex items-start gap-3 max-w-[85%]">
                            <div class="w-7 h-7 rounded-full bg-indigo-600 text-white flex items-center justify-center font-mono text-[10px] font-bold shrink-0 mt-0.5">
                                AI
                            </div>
                            <div class="bg-white border border-gray-200/90 rounded-2xl rounded-tl-sm px-4 py-3 text-sm text-gray-700 shadow-xs leading-relaxed">
                                Halo! Saya asisten produk lokal Anda. Tanyakan apa saja mengenai daftar produk, harga, deskripsi, atau sisa stok di katalog kami.
                            </div>
                        </div>
                    </div>

                    <!-- Form Input Pesan -->
                    <form id="chat-form" class="p-4 bg-white border-t border-gray-200/80 flex items-center gap-3">
                        <input
                            type="text"
                            id="chat-input"
                            placeholder="Tulis pertanyaan seputar produk..."
                            autocomplete="off"
                            required
                            class="flex-1 bg-gray-100/80 border border-transparent focus:border-indigo-500 focus:bg-white rounded-full px-5 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition-all"
                        >
                        <button
                            type="submit"
                            id="chat-submit"
                            class="js-magnetic inline-flex items-center gap-2 px-6 py-3 bg-gray-950 hover:bg-indigo-600 disabled:opacity-50 text-white text-xs font-semibold uppercase tracking-wider rounded-full transition-colors duration-300 cursor-pointer"
                        >
                            <span>Kirim</span>
                            <span>→</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         SEKSI 02: ARSITEKTUR & KEUNGGULAN KATALOG (BENTO SHOWCASE)
         ================================================================= -->
    <section id="keunggulan" class="relative bg-white border-t border-gray-200 py-20 sm:py-28 overflow-hidden">
        <!-- Latar Grid Tipis -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#4f46e506_1px,transparent_1px),linear-gradient(to_bottom,#4f46e506_1px,transparent_1px)] bg-[size:3.5rem_3.5rem] pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Seksi 02 -->
            <div class="relative flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-14 pb-6">
                <div>
                    <span class="bento-header-el inline-flex items-center gap-2 text-xs font-mono uppercase tracking-widest text-indigo-600 font-semibold mb-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                        02 / Sistem & Standar
                    </span>
                    <h2 class="bento-header-el text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-950">
                        Dirancang untuk Presisi.
                    </h2>
                </div>
                <p class="bento-header-el text-sm text-gray-500 max-w-xs">
                    Transparansi data produk dan kemudahan pengelolaan inventaris dalam satu antarmuka terpadu.
                </p>
                <div class="bento-divider absolute bottom-0 left-0 right-0 h-px bg-gray-200 origin-left"></div>
            </div>

            <!-- Bento Grid 12 Kolom -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6" style="perspective: 1200px;">
                <!-- Kartu Bento Utama (Kiri - 7 Kolom) -->
                <div class="bento-card-el js-interactive-card md:col-span-7">
                    <div class="spotlight-surface h-full bg-gray-50/80 border border-gray-200/90 rounded-3xl p-8 sm:p-10 flex flex-col justify-between transition-shadow duration-500 hover:shadow-xl hover:shadow-indigo-950/5">
                        <div class="flex items-center justify-between mb-10">
                            <span class="px-3 py-1 rounded-full bg-white border border-gray-200 text-[11px] font-mono uppercase tracking-wider text-indigo-600 font-semibold">
                                Live Inventory Sync
                            </span>
                            <span class="font-mono text-xs text-gray-400">SYS // 01</span>
                        </div>

                        <div>
                            <div class="flex items-baseline gap-3 mb-3">
                                <span class="js-counter text-5xl sm:text-6xl font-extrabold tracking-tighter text-gray-950" data-target="{{ $produks->sum('stok') }}">
                                    0
                                </span>
                                <span class="text-sm font-mono uppercase tracking-wider text-indigo-600 font-semibold">
                                    Total Unit Tersedia
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 max-w-md leading-relaxed">
                                Setiap perubahan jumlah stok dan status ketersediaan langsung tercermin pada etalase publik secara instan tanpa jeda.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Kartu Bento Kanan Atas (5 Kolom) -->
                <div class="bento-card-el js-interactive-card md:col-span-5">
                    <div class="spotlight-surface h-full bg-gray-950 text-white border border-gray-800 rounded-3xl p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
                        <div class="absolute -top-16 -right-16 w-48 h-48 bg-indigo-500/20 rounded-full blur-2xl pointer-events-none"></div>

                        <div class="flex items-center justify-between mb-10 relative z-10">
                            <span class="px-3 py-1 rounded-full bg-white/10 border border-white/10 text-[11px] font-mono uppercase tracking-wider text-indigo-300">
                                Curated Quality
                            </span>
                            <span class="font-mono text-xs text-gray-500">SYS // 02</span>
                        </div>

                        <div class="relative z-10">
                            <div class="flex items-baseline gap-3 mb-3">
                                <span class="js-counter text-5xl sm:text-6xl font-extrabold tracking-tighter text-white" data-target="{{ $produks->where('tersedia', true)->where('stok', '>', 0)->count() }}">
                                    0
                                </span>
                                <span class="text-sm font-mono uppercase tracking-wider text-emerald-400">
                                    Item Siap Kirim
                                </span>
                            </div>
                            <p class="text-sm text-gray-400 leading-relaxed">
                                Produk terverifikasi dengan informasi harga dan visual yang jelas untuk memudahkan keputusan Anda.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 3 Kartu Langkah Alur di Baris Bawah (Masing-masing 4 Kolom) -->
                @php
                    $steps = [
                        ['num' => '01', 'title' => 'Eksplorasi Katalog', 'desc' => 'Telusuri koleksi produk lengkap dengan visual resolusi tinggi dan rincian harga transparan.'],
                        ['num' => '02', 'title' => 'Validasi Ketersediaan', 'desc' => 'Pantau indikator status aktif dan sisa unit secara langsung pada setiap kartu produk.'],
                        ['num' => '03', 'title' => 'Kelola Data Produk', 'desc' => 'Tambah, perbarui foto, atau atur stok produk kapan saja melalui panel manajemen terintegrasi.'],
                    ];
                @endphp

                @foreach($steps as $step)
                    <div class="bento-card-el js-interactive-card group md:col-span-4">
                        <div class="spotlight-surface h-full bg-white border border-gray-200/90 rounded-3xl p-7 flex flex-col justify-between transition-colors duration-300 hover:border-indigo-300">
                            <div class="flex items-center justify-between mb-6">
                                <span class="w-9 h-9 rounded-full bg-indigo-50 text-indigo-600 font-mono text-xs font-bold flex items-center justify-center">
                                    {{ $step['num'] }}
                                </span>
                                <span class="text-gray-300 group-hover:text-indigo-500 transition-colors">→</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold tracking-tight text-gray-950 mb-2">
                                    {{ $step['title'] }}
                                </h3>
                                <p class="text-xs text-gray-500 leading-relaxed">
                                    {{ $step['desc'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =================================================================
         SEKSI 03: EDITORIAL CALL-TO-ACTION & INTERACTIVE ASCII FOOTER
         ================================================================= -->
    <section id="cta-footer" class="relative bg-[#11131e] text-white overflow-hidden">
        <!-- Drifting Grid & Ambient Glow -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff06_1px,transparent_1px),linear-gradient(to_bottom,#ffffff06_1px,transparent_1px)] bg-[size:3.5rem_3.5rem] pointer-events-none"></div>
        <div class="absolute -bottom-32 left-1/2 -translate-x-1/2 w-[42rem] h-[24rem] bg-indigo-600/20 rounded-full blur-3xl pointer-events-none animate-orb-a"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-12 sm:pt-28">
            <div class="cta-reveal-el flex flex-col lg:flex-row lg:items-end justify-between gap-10 pb-16 border-b border-white/10">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-widest text-indigo-400 mb-4">
                        <span class="w-2 h-2 rounded-full bg-indigo-400 animate-ping"></span>
                        03 / Manajemen Inventaris
                    </span>
                    <h2 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-[-0.03em] leading-[1.05]">
                        Siap memperbarui <br>
                        <span class="text-indigo-400">koleksi produk</span> Anda?
                    </h2>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <a href="/produk" class="js-magnetic group inline-flex items-center gap-3 px-8 py-4 bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest rounded-full hover:bg-indigo-500 transition-all duration-300 shadow-lg shadow-indigo-600/30">
                        <span>Buka Panel Produk</span>
                        <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                    </a>
                    <a href="#hero-stage" class="js-smooth-scroll js-magnetic inline-flex items-center gap-2 px-6 py-4 border border-white/15 text-gray-300 text-xs font-mono uppercase tracking-widest rounded-full hover:bg-white/10 hover:text-white transition-colors duration-300">
                        <span>Ke Atas ↑</span>
                    </a>
                </div>
            </div>

            <!-- Interactive ASCII Footer Stage ("MMOSHI DEV") -->
            <div id="ascii-footer-stage" class="relative w-full h-[220px] sm:h-[260px] lg:h-[300px] my-6 select-none cursor-pointer overflow-hidden rounded-2xl border border-white/5 bg-black/20">
                <!-- Canvas untuk layar besar (>= 768px) -->
                <canvas id="ascii-footer-canvas" class="hidden md:block w-full h-full"></canvas>

                <!-- Fallback teks statis tajam untuk layar mobile (< 768px) -->
                <div class="flex md:hidden w-full h-full items-center justify-center px-4">
                    <span class="text-3xl sm:text-5xl font-extrabold tracking-[0.2em] text-gray-200 font-mono">
                        MMOSHI DEV
                    </span>
                </div>

                <!-- Petunjuk Interaksi -->
                <div class="hidden md:flex items-center gap-2 absolute bottom-3 right-4 text-[10px] font-mono uppercase tracking-widest text-gray-500 pointer-events-none">
                    <span id="ascii-phase-label">Hover / Klik untuk berinteraksi</span>
                </div>
            </div>

            <!-- Footer Bar Minimalis -->
            <footer class="pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono text-gray-400">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                    <span class="text-white font-semibold tracking-tight">MMOSHI DEV</span>
                    <span>— KatalogKu Archive</span>
                </div>
                <div>
                    <span>&copy; {{ date('Y') }} Hak Cipta Dilindungi.</span>
                </div>
            </footer>
        </div>
    </section>

    <!-- =================================================================
         SCRIPT GSAP: Choreography, Chatbot Lokal, Parallax & Interactions
         ================================================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof gsap === 'undefined') return;
            gsap.registerPlugin(ScrollTrigger);

            const hadShutter = document.getElementById('transition-grid')?.children.length > 0;
            const initialDelay = hadShutter ? 0.35 : 0.05;

            // =========================================================
            // 1. KOREOGRAFI SHOW-UP HERO & MARQUEE
            // =========================================================
            gsap.set('.hero-line-inner', { yPercent: 115, skewY: 2, opacity: 0 });
            gsap.set('.hero-fade-el', { y: 24, opacity: 0 });
            gsap.set('.hero-divider', { scaleX: 0 });
            gsap.set('.hero-marquee-el', { y: 20, opacity: 0 });

            const heroTl = gsap.timeline({ delay: initialDelay });

            heroTl
                .to('.hero-divider', {
                    scaleX: 1,
                    duration: 0.9,
                    ease: 'power4.out'
                })
                .to('.hero-fade-el', {
                    y: 0,
                    opacity: 1,
                    duration: 0.85,
                    stagger: 0.06,
                    ease: 'power3.out'
                }, '-=0.75')
                .to('.hero-line-inner', {
                    yPercent: 0,
                    skewY: 0,
                    opacity: 1,
                    duration: 1,
                    stagger: 0.11,
                    ease: 'power4.out'
                }, '-=0.75')
                .to('.hero-marquee-el', {
                    y: 0,
                    opacity: 1,
                    duration: 0.75,
                    ease: 'power3.out'
                }, '-=0.55');

            // =========================================================
            // 2. KOREOGRAFI SHOW-UP HEADER KATALOG
            // =========================================================
            gsap.set('.katalog-header-el', { y: 28, opacity: 0 });
            gsap.set('.katalog-divider', { scaleX: 0 });

            const katalogHeaderTl = gsap.timeline({
                scrollTrigger: {
                    trigger: '#katalog',
                    start: 'top 84%',
                    once: true
                }
            });

            katalogHeaderTl
                .to('.katalog-divider', {
                    scaleX: 1,
                    duration: 0.85,
                    ease: 'power4.out'
                })
                .to('.katalog-header-el', {
                    y: 0,
                    opacity: 1,
                    duration: 0.8,
                    stagger: 0.1,
                    ease: 'power3.out'
                }, '-=0.65');

            // =========================================================
            // 3. KOREOGRAFI SHOW-UP KARTU PRODUK (BATCHED STAGGER)
            // =========================================================
            const cards = gsap.utils.toArray('.product-card-el');
            if (cards.length) {
                gsap.set(cards, { y: 45, opacity: 0 });
                gsap.set('.card-media-reveal', { clipPath: 'polygon(0 100%, 100% 100%, 100% 100%, 0 100%)' });
                gsap.set('.card-badge-el', { y: -10, opacity: 0 });
                gsap.set('.card-meta-el', { y: 16, opacity: 0 });

                ScrollTrigger.batch(cards, {
                    start: 'top 88%',
                    once: true,
                    onEnter: (batch) => {
                        batch.forEach((card, idx) => {
                            const media = card.querySelector('.card-media-reveal');
                            const badge = card.querySelector('.card-badge-el');
                            const meta = card.querySelector('.card-meta-el');
                            const staggerOffset = idx * 0.09;

                            const cardTl = gsap.timeline({ delay: staggerOffset });

                            cardTl.to(card, {
                                y: 0,
                                opacity: 1,
                                duration: 0.85,
                                ease: 'power4.out'
                            });

                            if (media) {
                                cardTl.to(media, {
                                    clipPath: 'polygon(0 0%, 100% 0%, 100% 100%, 0 100%)',
                                    duration: 0.95,
                                    ease: 'power4.inOut'
                                }, '<0.05');
                            }

                            if (badge) {
                                cardTl.to(badge, {
                                    y: 0,
                                    opacity: 1,
                                    duration: 0.55,
                                    ease: 'power3.out'
                                }, '-=0.45');
                            }

                            if (meta) {
                                cardTl.to(meta, {
                                    y: 0,
                                    opacity: 1,
                                    duration: 0.65,
                                    ease: 'power3.out'
                                }, '-=0.5');
                            }
                        });
                    }
                });
            }

            // =========================================================
            // 4. KOREOGRAFI SHOW-UP & LOGIKA CHATBOT LOKAL
            // =========================================================
            gsap.set('.chat-header-el', { y: 28, opacity: 0 });
            gsap.set('.chat-divider', { scaleX: 0 });
            gsap.set('.chat-panel-el', { y: 40, opacity: 0 });

            const chatTl = gsap.timeline({
                scrollTrigger: {
                    trigger: '#ai-concierge',
                    start: 'top 82%',
                    once: true
                }
            });

            chatTl
                .to('.chat-divider', { scaleX: 1, duration: 0.85, ease: 'power4.out' })
                .to('.chat-header-el', { y: 0, opacity: 1, duration: 0.75, stagger: 0.1, ease: 'power3.out' }, '-=0.65')
                .to('.chat-panel-el', { y: 0, opacity: 1, duration: 0.85, stagger: 0.12, ease: 'power4.out' }, '-=0.45');

            const chatForm = document.getElementById('chat-form');
            const chatInput = document.getElementById('chat-input');
            const chatMessages = document.getElementById('chat-messages');
            const chatSubmit = document.getElementById('chat-submit');
            const clearChatBtn = document.getElementById('js-clear-chat');

            function escapeHtml(str) {
                const div = document.createElement('div');
                div.textContent = str;
                return div.innerHTML;
            }

            function appendMessage(role, text) {
                const wrapper = document.createElement('div');
                const safeText = escapeHtml(text).replace(/\n/g, '<br>');

                if (role === 'user') {
                    wrapper.className = 'flex items-start justify-end gap-3 ml-auto max-w-[85%]';
                    wrapper.innerHTML = `
                        <div class="bg-gray-950 text-white rounded-2xl rounded-tr-sm px-4 py-3 text-sm shadow-xs leading-relaxed">
                            ${safeText}
                        </div>
                    `;
                } else {
                    wrapper.className = 'flex items-start gap-3 max-w-[85%]';
                    wrapper.innerHTML = `
                        <div class="w-7 h-7 rounded-full bg-indigo-600 text-white flex items-center justify-center font-mono text-[10px] font-bold shrink-0 mt-0.5">
                            AI
                        </div>
                        <div class="bg-white border border-gray-200/90 rounded-2xl rounded-tl-sm px-4 py-3 text-sm text-gray-700 shadow-xs leading-relaxed">
                            ${safeText}
                        </div>
                    `;
                }

                chatMessages.appendChild(wrapper);
                gsap.fromTo(wrapper, { y: 14, opacity: 0 }, { y: 0, opacity: 1, duration: 0.4, ease: 'power3.out' });
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            function appendTypingIndicator() {
                const loader = document.createElement('div');
                loader.id = 'ai-typing-loader';
                loader.className = 'flex items-start gap-3 max-w-[85%]';
                loader.innerHTML = `
                    <div class="w-7 h-7 rounded-full bg-indigo-600 text-white flex items-center justify-center font-mono text-[10px] font-bold shrink-0 mt-0.5">
                        AI
                    </div>
                    <div class="bg-white border border-gray-200/90 rounded-2xl rounded-tl-sm px-4 py-3.5 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-bounce"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-bounce" style="animation-delay: 0.15s;"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-bounce" style="animation-delay: 0.3s;"></span>
                    </div>
                `;
                chatMessages.appendChild(loader);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            async function sendQuestion(questionText) {
                const message = questionText.trim();
                if (!message) return;

                appendMessage('user', message);
                chatInput.value = '';
                chatInput.disabled = true;
                chatSubmit.disabled = true;
                appendTypingIndicator();

                try {
                    const response = await fetch("{{ route('chatbot.produk') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ message })
                    });

                    const data = await response.json();
                    document.getElementById('ai-typing-loader')?.remove();
                    appendMessage('ai', data.reply || 'Maaf, terjadi kendala saat memproses jawaban.');
                } catch (err) {
                    document.getElementById('ai-typing-loader')?.remove();
                    appendMessage('ai', 'Gagal terhubung ke server Laravel atau model lokal.');
                } finally {
                    chatInput.disabled = false;
                    chatSubmit.disabled = false;
                    chatInput.focus();
                }
            }

            if (chatForm) {
                chatForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    sendQuestion(chatInput.value);
                });
            }

            document.querySelectorAll('.js-quick-prompt').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const text = btn.querySelector('span')?.textContent || '';
                    sendQuestion(text);
                });
            });

            if (clearChatBtn) {
                clearChatBtn.addEventListener('click', () => {
                    chatMessages.innerHTML = '';
                    appendMessage('ai', 'Riwayat percakapan dibersihkan. Silakan ajukan pertanyaan baru seputar produk kami.');
                });
            }

            // =========================================================
            // 5. KOREOGRAFI SHOW-UP SEKSI 02 (BENTO & ANIMATED COUNTER)
            // =========================================================
            gsap.set('.bento-header-el', { y: 28, opacity: 0 });
            gsap.set('.bento-divider', { scaleX: 0 });
            gsap.set('.bento-card-el', { y: 40, opacity: 0, scale: 0.98 });

            const bentoTl = gsap.timeline({
                scrollTrigger: {
                    trigger: '#keunggulan',
                    start: 'top 82%',
                    once: true
                }
            });

            bentoTl
                .to('.bento-divider', {
                    scaleX: 1,
                    duration: 0.85,
                    ease: 'power4.out'
                })
                .to('.bento-header-el', {
                    y: 0,
                    opacity: 1,
                    duration: 0.75,
                    stagger: 0.1,
                    ease: 'power3.out'
                }, '-=0.65')
                .to('.bento-card-el', {
                    y: 0,
                    opacity: 1,
                    scale: 1,
                    duration: 0.85,
                    stagger: 0.1,
                    ease: 'power4.out'
                }, '-=0.45');

            document.querySelectorAll('.js-counter').forEach((counter) => {
                const targetVal = parseInt(counter.getAttribute('data-target') || '0', 10);
                const obj = { val: 0 };

                gsap.to(obj, {
                    val: targetVal,
                    duration: 1.6,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: counter,
                        start: 'top 88%',
                        once: true
                    },
                    onUpdate: () => {
                        counter.textContent = Math.round(obj.val).toLocaleString('id-ID');
                    }
                });
            });

            // =========================================================
            // 6. KOREOGRAFI SHOW-UP SEKSI 03 (DARK CTA & FOOTER)
            // =========================================================
            gsap.set('.cta-reveal-el', { y: 36, opacity: 0 });

            gsap.to('.cta-reveal-el', {
                y: 0,
                opacity: 1,
                duration: 0.95,
                ease: 'power4.out',
                scrollTrigger: {
                    trigger: '#cta-footer',
                    start: 'top 85%',
                    once: true
                }
            });

            // =========================================================
            // 7. BACKGROUND MOUSE & SCROLL PARALLAX
            // =========================================================
            const coordsEl = document.getElementById('cursor-coords');
            const parallaxLayer = document.getElementById('hero-parallax-layer');

            window.addEventListener('mousemove', (e) => {
                if (coordsEl) {
                    const x = String(Math.round(e.clientX)).padStart(3, '0');
                    const y = String(Math.round(e.clientY)).padStart(3, '0');
                    coordsEl.textContent = `${x}, ${y}`;
                }

                if (parallaxLayer) {
                    const normX = (e.clientX / window.innerWidth - 0.5) * 35;
                    const normY = (e.clientY / window.innerHeight - 0.5) * 35;
                    gsap.to(parallaxLayer, {
                        x: normX,
                        y: normY,
                        duration: 1.4,
                        ease: 'power2.out'
                    });
                }
            }, { passive: true });

            gsap.to('.katalog-scroll-orb', {
                y: -60,
                ease: 'none',
                scrollTrigger: {
                    trigger: '#katalog',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1.2
                }
            });

            // =========================================================
            // 8. INTERAKSI KARTU (3D TILT + SPOTLIGHT) & MAGNETIC BUTTONS
            // =========================================================
            document.querySelectorAll('.js-interactive-card').forEach((card) => {
                const surface = card.querySelector('.spotlight-surface');
                if (!surface) return;

                card.addEventListener('mousemove', (e) => {
                    const rect = surface.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    surface.style.setProperty('--mouse-x', `${x}px`);
                    surface.style.setProperty('--mouse-y', `${y}px`);

                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    const rotateX = ((y - centerY) / centerY) * -4;
                    const rotateY = ((x - centerX) / centerX) * 4;

                    gsap.to(surface, {
                        rotateX,
                        rotateY,
                        duration: 0.4,
                        ease: 'power2.out'
                    });
                });

                card.addEventListener('mouseleave', () => {
                    gsap.to(surface, {
                        rotateX: 0,
                        rotateY: 0,
                        duration: 0.65,
                        ease: 'elastic.out(1, 0.5)'
                    });
                });
            });

            document.querySelectorAll('.js-magnetic').forEach((btn) => {
                btn.addEventListener('mousemove', (e) => {
                    const rect = btn.getBoundingClientRect();
                    const x = (e.clientX - rect.left - rect.width / 2) * 0.25;
                    const y = (e.clientY - rect.top - rect.height / 2) * 0.25;
                    gsap.to(btn, { x, y, duration: 0.3, ease: 'power2.out' });
                });

                btn.addEventListener('mouseleave', () => {
                    gsap.to(btn, { x: 0, y: 0, duration: 0.55, ease: 'elastic.out(1, 0.4)' });
                });
            });

            document.querySelectorAll('.js-smooth-scroll').forEach((anchor) => {
                anchor.addEventListener('click', function (e) {
                    const targetId = this.getAttribute('href');
                    const targetEl = document.querySelector(targetId);
                    if (targetEl) {
                        e.preventDefault();
                        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });
        });
    </script>

    <!-- =================================================================
         SCRIPT INTERACTIVE ASCII FOOTER ("MMOSHI DEV")
         ================================================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const stage = document.getElementById('ascii-footer-stage');
            const canvas = document.getElementById('ascii-footer-canvas');
            const phaseLabel = document.getElementById('ascii-phase-label');
            if (!stage || !canvas) return;

            const ctx = canvas.getContext('2d');
            const pixelRatio = window.devicePixelRatio || 1;

            // Konfigurasi Grid & Fisika
            const TEXT_CONTENT = 'MMOSHI DEV';
            const CELL_SIZE = 7;
            const CELL_GAP = 2;
            const CELL_STEP = CELL_SIZE + CELL_GAP;
            const ASCII_COLOR = '#e2e8f0';
            const ASCII_CHARS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%&*+';
            const BRIGHTNESS_THRESHOLD = 0.35;
            const ASCII_MIN_WIDTH = 768;

            const HOVER_RADIUS = 11;
            const HOVER_PUSH = 7;
            const HOVER_EASE = 0.1;
            const SCATTER_RANGE = 24;
            const SCATTER_EASE = 0.075;
            const GRAVITY = 0.055;
            const BOUNCE = 0.28;
            const RESET_EASE = 0.08;
            const STAGGER_FRAMES = 18;

            let phase = 'logo'; // 'logo' | 'scattered' | 'fallen' | 'returning'
            const cursor = { col: -999, row: -999 };
            let gridCols = 0;
            let gridRows = 0;
            let asciiCells = [];

            function randomAsciiChar() {
                return ASCII_CHARS[Math.floor(Math.random() * ASCII_CHARS.length)];
            }

            function buildAsciiFromText() {
                const rect = stage.getBoundingClientRect();
                if (window.innerWidth < ASCII_MIN_WIDTH || rect.width === 0 || rect.height === 0) {
                    asciiCells = [];
                    return;
                }

                gridCols = Math.floor(rect.width / CELL_STEP);
                gridRows = Math.floor(rect.height / CELL_STEP);

                canvas.width = rect.width * pixelRatio;
                canvas.height = rect.height * pixelRatio;
                ctx.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);

                // Offscreen sampler canvas (1 pixel = 1 sel grid)
                const sampler = document.createElement('canvas');
                sampler.width = gridCols;
                sampler.height = gridRows;
                const sCtx = sampler.getContext('2d');

                // Render teks "MMOSHI DEV" proporsional ke tengah sampler canvas
                sCtx.fillStyle = '#000000';
                sCtx.fillRect(0, 0, gridCols, gridRows);

                let fontSize = Math.floor(gridRows * 0.58);
                sCtx.font = `900 ${fontSize}px ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace`;
                let textWidth = sCtx.measureText(TEXT_CONTENT).width;

                // Pastikan teks muat maksimal 86% lebar container
                const maxTargetWidth = gridCols * 0.86;
                if (textWidth > maxTargetWidth) {
                    fontSize = Math.floor(fontSize * (maxTargetWidth / textWidth));
                    sCtx.font = `900 ${fontSize}px ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace`;
                }

                sCtx.fillStyle = '#ffffff';
                sCtx.textAlign = 'center';
                sCtx.textBaseline = 'middle';
                sCtx.fillText(TEXT_CONTENT, gridCols / 2, gridRows / 2);

                const { data } = sCtx.getImageData(0, 0, gridCols, gridRows);
                const litCells = new Set();

                for (let row = 0; row < gridRows; row++) {
                    for (let col = 0; col < gridCols; col++) {
                        const pixelIdx = (row * gridCols + col) * 4;
                        const alpha = data[pixelIdx + 3] / 255;
                        const brightness = (
                            (data[pixelIdx] * 0.299 +
                             data[pixelIdx + 1] * 0.587 +
                             data[pixelIdx + 2] * 0.114) / 255
                        ) * alpha;

                        if (brightness > BRIGHTNESS_THRESHOLD) {
                            litCells.add(`${col}:${row}`);
                        }
                    }
                }

                asciiCells = [];
                for (const key of litCells) {
                    const [col, row] = key.split(':').map(Number);
                    asciiCells.push({
                        col,
                        row,
                        char: randomAsciiChar(),
                        offsetX: 0,
                        offsetY: 0,
                        fallSpeed: 0,
                        wait: 0,
                        scatterX: (Math.random() - 0.5) * SCATTER_RANGE,
                        scatterY: (Math.random() - 0.5) * (SCATTER_RANGE * 0.65)
                    });
                }

                phase = 'logo';
                updatePhaseHint();
            }

            function easeToward(cell, targetX, targetY, ease) {
                cell.offsetX += (targetX - cell.offsetX) * ease;
                cell.offsetY += (targetY - cell.offsetY) * ease;
            }

            function staggerCells() {
                for (const cell of asciiCells) {
                    cell.wait = Math.floor(Math.random() * STAGGER_FRAMES);
                }
            }

            function updatePhaseHint() {
                if (!phaseLabel) return;
                const labels = {
                    logo: 'Hover untuk menghindar • Klik [1/3] sebar',
                    scattered: 'Klik [2/3] jatuhkan ke lantai',
                    fallen: 'Klik [3/3] susun kembali',
                    returning: 'Menyusun kembali...'
                };
                phaseLabel.textContent = labels[phase] || '';
            }

            function updateAsciiCells() {
                let everyoneHome = phase === 'returning';

                for (const cell of asciiCells) {
                    if (cell.wait > 0) {
                        cell.wait--;
                        if (phase === 'returning') everyoneHome = false;
                        continue;
                    }

                    if (phase === 'scattered') {
                        easeToward(cell, cell.scatterX, cell.scatterY, SCATTER_EASE);
                    } else if (phase === 'fallen') {
                        const floorOffset = gridRows - 1 - cell.row;
                        cell.fallSpeed += GRAVITY;
                        cell.offsetY += cell.fallSpeed;

                        if (cell.offsetY > floorOffset) {
                            cell.offsetY = floorOffset;
                            cell.fallSpeed *= -BOUNCE;
                        }
                    } else if (phase === 'returning') {
                        easeToward(cell, 0, 0, RESET_EASE);
                        if (Math.abs(cell.offsetX) > 0.05 || Math.abs(cell.offsetY) > 0.05) {
                            everyoneHome = false;
                        } else {
                            cell.offsetX = 0;
                            cell.offsetY = 0;
                        }
                    } else {
                        // Fase normal ('logo'): reaksi menghindar dari kursor
                        let targetX = 0;
                        let targetY = 0;
                        const distX = cell.col - cursor.col;
                        const distY = cell.row - cursor.row;
                        const distance = Math.sqrt(distX * distX + distY * distY);

                        if (distance < HOVER_RADIUS && distance > 0) {
                            const push = (1 - distance / HOVER_RADIUS) * HOVER_PUSH;
                            targetX = (distX / distance) * push;
                            targetY = (distY / distance) * push;

                            // Efek flicker karakter acak saat didekati kursor
                            if (Math.random() < 0.25) {
                                cell.char = randomAsciiChar();
                            }
                        }

                        easeToward(cell, targetX, targetY, HOVER_EASE);
                    }
                }

                if (everyoneHome) {
                    phase = 'logo';
                    updatePhaseHint();
                }
            }

            function drawAscii() {
                const rect = stage.getBoundingClientRect();
                ctx.clearRect(0, 0, rect.width, rect.height);
                ctx.font = `700 ${CELL_SIZE}px ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace`;
                ctx.textBaseline = 'top';
                ctx.textAlign = 'center';
                ctx.fillStyle = ASCII_COLOR;

                for (const { col, row, char, offsetX, offsetY } of asciiCells) {
                    const x = (col + offsetX) * CELL_STEP + CELL_SIZE / 2;
                    const y = (row + offsetY) * CELL_STEP;
                    ctx.fillText(char, x, y);
                }
            }

            function renderLoop() {
                if (asciiCells.length > 0) {
                    updateAsciiCells();
                    drawAscii();
                }
                requestAnimationFrame(renderLoop);
            }

            // Tracking posisi kursor relatif terhadap kotak footer
            stage.addEventListener('mousemove', (event) => {
                const rect = stage.getBoundingClientRect();
                cursor.col = (event.clientX - rect.left) / CELL_STEP;
                cursor.row = (event.clientY - rect.top) / CELL_STEP;
            });

            stage.addEventListener('mouseleave', () => {
                cursor.col = -999;
                cursor.row = -999;
            });

            // Siklus Klik: Logo -> Scatter -> Fall -> Return
            stage.addEventListener('click', () => {
                if (asciiCells.length === 0) return;

                if (phase === 'logo') {
                    // Acak ulang titik sebar setiap kali diklik
                    for (const cell of asciiCells) {
                        cell.scatterX = (Math.random() - 0.5) * SCATTER_RANGE;
                        cell.scatterY = (Math.random() - 0.5) * (SCATTER_RANGE * 0.65);
                    }
                    phase = 'scattered';
                    staggerCells();
                } else if (phase === 'scattered') {
                    phase = 'fallen';
                    for (const cell of asciiCells) {
                        cell.fallSpeed = 0;
                    }
                } else if (phase === 'fallen') {
                    phase = 'returning';
                    staggerCells();
                }
                updatePhaseHint();
            });

            // Inisialisasi dan respon resize
            buildAsciiFromText();
            window.addEventListener('resize', buildAsciiFromText);
            renderLoop();
        });
    </script>
@endsection