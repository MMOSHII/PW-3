<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Online')</title>

    <!-- 1. In <head>: Only keep the dark fallback if arriving on / or /produk -->
    <script>
        (function () {
            const cleanPath = window.location.pathname.replace(/\/+$/, '') || '/';
            const allowedPaths = ['/', '/produk'];
            if (sessionStorage.getItem('shutter_transition') === '1' && allowedPaths.includes(cleanPath)) {
                document.documentElement.classList.add('is-shuttering');
            } else {
                sessionStorage.removeItem('shutter_transition');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- GSAP CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    <style>
        /* Fallback layar gelap instan dari milidetik ke-0 */
        html.is-shuttering body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-color: #11131e;
            z-index: 9998;
            pointer-events: none;
        }

        /* Container Grid Transisi Layar Penuh */
        .transition-grid {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 9999;
            overflow: hidden;
        }

        /* Setiap Blok Shutter */
        .transition-block {
            position: absolute;
            background-color: #11131e;
            will-change: transform;
            backface-visibility: hidden;
        }

        /* Container SVG Tanda Tangan di Tengah Layar Gelap */
        .signature-overlay {
            position: fixed;
            inset: 0;
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            opacity: 0;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 font-sans antialiased flex flex-col min-h-screen">

    <!-- Overlay Grid Shutter -->
    <div id="transition-grid" class="transition-grid" aria-hidden="true"></div>

    <!-- Overlay SVG Signature (Muncul saat fase gelap) -->
    <div id="signature-overlay" class="signature-overlay" aria-hidden="true">
        <svg class="w-48 sm:w-64 h-auto overflow-visible" viewBox="0 0 280 95" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Goresan Tanda Tangan Utama (Kaligrafi Mengalir) -->
            <path 
                id="sig-stroke-1"
                d="M22 66 C34 26, 56 12, 62 24 C67 35, 38 66, 48 70 C58 74, 79 44, 88 46 C96 48, 86 67, 96 67 C107 67, 121 43, 130 46 C138 49, 129 66, 140 66 C152 66, 174 20, 181 18 C186 17, 166 67, 177 67 C188 67, 200 47, 210 49 C218 51, 212 66, 224 65 C235 64, 248 52, 260 54"
                stroke="#F8FAFC"
                stroke-width="3.2"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <!-- Garis Bawah Ekspresif (Flourish) -->
            <path 
                id="sig-stroke-2"
                d="M74 82 C125 73, 188 71, 246 76"
                stroke="#6366F1"
                stroke-width="2.6"
                stroke-linecap="round"
            />
            <!-- Titik Aksen Indigo di Akhir Tanda Tangan -->
            <circle 
                id="sig-dot"
                cx="266" 
                cy="66" 
                r="3.5" 
                fill="#818CF8"
            />
        </svg>
    </div>

    <!-- Navbar (100% Asli, Tidak Berubah) -->
    <nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo / Brand -->
                <div class="flex items-center">
                    <a href="/" class="flex items-center space-x-2">
                        <span class="text-xl font-bold text-indigo-600 tracking-tight">Laravel App</span>
                    </a>
                </div>

                <!-- Menu Navigasi (Home & Produk) -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <a href="/" 
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->is('/') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}">
                        Home
                    </a>
                    <a href="/produk" 
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->is('produk*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}">
                        Produk
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Script Alternating Grid Shutter + SVG Signature Draw -->
    <script>
        (function () {
            const ROWS = 4;
            const COLS = 16;
            const ALLOWED_PATHS = ['/', '/produk']; 

            const gridContainer = document.getElementById('transition-grid');
            const sigOverlay = document.getElementById('signature-overlay');
            const sigStroke1 = document.getElementById('sig-stroke-1');
            const sigStroke2 = document.getElementById('sig-stroke-2');
            const sigDot = document.getElementById('sig-dot');

            let blocks = [];
            let isAnimating = false;

            // Normalisasi path (menghapus trailing slash seperti /produk/ menjadi /produk)
            function normalizePath(pathname) {
                return pathname.replace(/\/+$/, '') || '/';
            }

            const currentPath = normalizePath(window.location.pathname);
            const isAllowedCurrentPage = ALLOWED_PATHS.includes(currentPath);
            const isComingFromInternal =
                sessionStorage.getItem('shutter_transition') === '1' && isAllowedCurrentPage;

            function resetSignature() {
                if (!sigStroke1 || !sigStroke2 || !sigDot) return;
                const len1 = sigStroke1.getTotalLength();
                const len2 = sigStroke2.getTotalLength();

                gsap.set(sigOverlay, { opacity: 0 });
                gsap.set(sigStroke1, { strokeDasharray: len1, strokeDashoffset: len1 });
                gsap.set(sigStroke2, { strokeDasharray: len2, strokeDashoffset: len2 });
                gsap.set(sigDot, { scale: 0, transformOrigin: 'center center' });
            }

            resetSignature();

            function createTransitionGrid(initialScaleX = 0) {
                if (!gridContainer) return;
                gridContainer.innerHTML = '';
                blocks = [];

                const blockWidth = window.innerWidth / COLS;
                const blockHeight = window.innerHeight / ROWS;

                for (let row = 0; row < ROWS; row++) {
                    for (let col = 0; col < COLS; col++) {
                        const block = document.createElement('div');
                        block.className = 'transition-block';

                        block.style.width = `${Math.ceil(blockWidth) + 2}px`;
                        block.style.height = `${Math.ceil(blockHeight) + 2}px`;
                        block.style.left = `${Math.floor(col * blockWidth)}px`;
                        block.style.top = `${Math.floor(row * blockHeight)}px`;
                        block.style.transformOrigin = row % 2 === 0 ? 'left center' : 'right center';

                        gridContainer.appendChild(block);
                        blocks.push(block);
                    }
                }

                gsap.set(blocks, { scaleX: initialScaleX, force3D: true });
            }

            function getRowBlocks(row) {
                return blocks.slice(row * COLS, (row + 1) * COLS);
            }

            function animateInWithSignature(onComplete) {
                resetSignature();
                const tl = gsap.timeline({ onComplete });

                for (let row = 0; row < ROWS; row++) {
                    const rowBlocks = getRowBlocks(row);
                    tl.to(rowBlocks, {
                        scaleX: 1,
                        duration: 0.48,
                        ease: 'power3.inOut',
                        force3D: true,
                        stagger: {
                            each: 0.018,
                            from: row % 2 === 0 ? 'start' : 'end',
                        },
                    }, 0);
                }

                tl.set(sigOverlay, { opacity: 1 }, '-=0.05')
                .to(sigStroke1, {
                    strokeDashoffset: 0,
                    duration: 0.55,
                    ease: 'power2.inOut',
                })
                .to(sigStroke2, {
                    strokeDashoffset: 0,
                    duration: 0.3,
                    ease: 'power2.out',
                }, '-=0.15')
                .to(sigDot, {
                    scale: 1,
                    duration: 0.2,
                    ease: 'back.out(2.5)',
                }, '-=0.1')
                .to(sigOverlay, {
                    opacity: 0,
                    y: -8,
                    duration: 0.22,
                    ease: 'power2.in',
                }, '+=0.15');

                return tl;
            }

            function animateOut(onComplete) {
                const tl = gsap.timeline({ onComplete });

                for (let row = 0; row < ROWS; row++) {
                    const rowBlocks = getRowBlocks(row);
                    tl.to(rowBlocks, {
                        scaleX: 0,
                        duration: 0.48,
                        ease: 'power3.inOut',
                        force3D: true,
                        stagger: {
                            each: 0.018,
                            from: row % 2 === 0 ? 'start' : 'end',
                        },
                    }, 0);
                }

                return tl;
            }

            // Jalankan animasi pembuka hanya jika mendarat di / atau /produk dari transisi internal
            if (isComingFromInternal) {
                sessionStorage.removeItem('shutter_transition');
                createTransitionGrid(1);

                requestAnimationFrame(() => {
                    document.documentElement.classList.remove('is-shuttering');
                    animateOut();
                });
            } else {
                sessionStorage.removeItem('shutter_transition');
                createTransitionGrid(0);
                document.documentElement.classList.remove('is-shuttering');
            }

            window.addEventListener('resize', () => {
                if (!isAnimating) createTransitionGrid(0);
            });

            // Tangkap klik link: HANYA jalankan transisi jika asal & tujuan ada di ALLOWED_PATHS
            document.addEventListener('click', (e) => {
                const link = e.target.closest('a[href]');
                if (!link) return;

                const href = link.getAttribute('href');
                if (
                    !href ||
                    href.startsWith('#') ||
                    href.startsWith('mailto:') ||
                    href.startsWith('tel:') ||
                    link.target === '_blank' ||
                    link.hasAttribute('download') ||
                    e.metaKey || e.ctrlKey || e.shiftKey || e.altKey
                ) {
                    return;
                }

                const destination = new URL(link.href, window.location.origin);
                const destPath = normalizePath(destination.pathname);

                // Syarat ketat: origin sama, URL berbeda, dan KEDUA path adalah '/' atau '/produk'
                const shouldTransition =
                    destination.origin === window.location.origin &&
                    destPath !== currentPath &&
                    ALLOWED_PATHS.includes(currentPath) &&
                    ALLOWED_PATHS.includes(destPath);

                if (shouldTransition) {
                    e.preventDefault();
                    if (isAnimating) return;
                    isAnimating = true;

                    sessionStorage.setItem('shutter_transition', '1');

                    animateInWithSignature(() => {
                        document.documentElement.classList.add('is-shuttering');
                        window.location.href = destination.href;
                    });
                }
            });

            window.addEventListener('pageshow', (event) => {
                if (event.persisted) {
                    isAnimating = false;
                    sessionStorage.removeItem('shutter_transition');
                    document.documentElement.classList.remove('is-shuttering');
                    resetSignature();
                    createTransitionGrid(0);
                }
            });
        })();
    </script>
</body>
</html>