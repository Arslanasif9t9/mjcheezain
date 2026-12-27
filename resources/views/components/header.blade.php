@props(['user', 'profile', 'dashboardPage', 'imgPath'])

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">

<style>
    /* ===== MJ Brand Style (Cormorant Gold) ===== */
    .mj-brand-text {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        color: #D99A22;
        letter-spacing: 0.02em;
        font-size: 1.18em;
        line-height: 1;
        display: inline-block;
        transform: translateY(1px);
    }

    /* ===== Hero Image Reveal (Same as Cosmetics Hero — 1s Zoom-Out) ===== */
    @keyframes home-image-reveal {
        from {
            opacity: 0;
            transform: scale(1.08);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    .hero-image-reveal {
        width: 100%;
        height: 100%;
        animation: home-image-reveal 1s cubic-bezier(0.22, 0.61, 0.36, 1) both;
        transform-origin: center center;
        will-change: transform, opacity;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
    }

    /* ===== Brand Marquee Strip ===== */
    .brand-marquee-wrap {
        background: linear-gradient(115deg, #FF7DA0 0%, #FFC275 100%);
        overflow: hidden;
        position: relative;
        width: 100%;
        border-radius: 9999px;
        margin-top: 14px;
        box-shadow: 0 4px 14px rgba(255, 125, 160, 0.25);
    }
    .brand-marquee-track {
        display: flex;
        width: max-content;
        animation: brand-marquee 32s linear infinite;
        will-change: transform;
    }
    @keyframes brand-marquee {
        from { transform: translateX(0); }
        to   { transform: translateX(-50%); }
    }
    .brand-marquee-wrap:hover .brand-marquee-track {
        animation-play-state: paused;
    }
    .brand-marquee-item {
        flex-shrink: 0;
        padding: 0.55rem 1.5rem;
        font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
        font-size: 0.72rem;
        letter-spacing: 0.16em;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        text-shadow: 0 1px 3px rgba(232, 93, 133, 0.35);
    }
    .brand-marquee-item .mj-marquee-mj {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 900;
        font-size: 1.15em;
        letter-spacing: 0.04em;
        text-shadow: 0 1px 2px rgba(180, 110, 20, 0.45);
    }
    @media (min-width: 640px) {
        .brand-marquee-item {
            font-size: 0.82rem;
            padding: 0.65rem 2rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .hero-image-reveal {
            animation: none;
            opacity: 1;
            transform: none;
        }
        .brand-marquee-track {
            animation: none;
        }
    }
</style>

{{-- Shared site header (navbar + mobile drawer + scroll animation) --}}
<x-site-header :user="$user ?? null" :profile="$profile ?? null" :dashboardPage="$dashboardPage ?? null" :imgPath="$imgPath ?? null" />

    <!-- Main Content Area (home hero) -->
    <main class="max-w-full mx-auto px-2 md:px-6 lg:px-8 py-4">

        <!-- Title Section -->
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-6 flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex flex-col">
                <img src="{{ asset('img/short_logo.jpeg') }}" class="w-32 h-8 object-contain" style="margin-top: -7px;">
                <p class="text-gray-500" style="font-size: 0.6rem; font-weight: 400; margin-top: -2px;">Elegance in every choice</p>
            </div>
            <span class="hidden sm:inline text-gray-300 font-light">|</span>
            <span>MJ Cheezain</span>
        </h1>

        <!-- Filter Tags (Horizontally scrollable on Mobile, wrapped on Desktop) -->
        <div class="mb-10">
            <div class="flex flex-row overflow-x-auto pb-2 gap-2 whitespace-nowrap md:flex-wrap md:overflow-x-visible md:pb-0 scrollbar-none">
                <button class="btn-brand-gradient px-4 py-1.5 text-sm font-medium rounded-full transition duration-200 shadow-sm">All</button>
                <a href="/cosmetics" class="no-underline">
                    <button class="px-4 py-1.5 text-sm font-medium rounded-full bg-white text-gray-700 hover:text-pink-600 hover:border-pink-200 border border-gray-200 transition duration-200 shadow-sm">
                        <span class="mj-brand-text">MJ</span> Cosmetics
                    </button>
                </a>
                <a href="/mjperfume" class="no-underline">
                    <button class="px-4 py-1.5 text-sm font-medium rounded-full bg-white text-gray-700 hover:text-pink-600 hover:border-pink-200 border border-gray-200 transition duration-200 shadow-sm">
                        <span class="mj-brand-text">MJ</span> Fregrance
                    </button>
                </a>
            </div>

            <!-- Golden Divider Line -->
            <div class="h-[3px] bg-gradient-to-r from-yellow-600 via-yellow-400 to-yellow-600 rounded-full w-full mt-4 shadow-sm"></div>

            <!-- Brand Marquee Strip (Below Yellow Line) -->
            @php
                $brandMarqueeItems = [
                    ['type' => 'mj', 'text' => 'MJ'],
                    ['type' => 'brand', 'text' => 'Bata'],
                    ['type' => 'brand', 'text' => 'Servis'],
                    ['type' => 'brand', 'text' => 'Nike'],
                    ['type' => 'brand', 'text' => 'Adidas'],
                    ['type' => 'brand', 'text' => 'Puma'],
                    ['type' => 'brand', 'text' => 'Sapphire'],
                    ['type' => 'brand', 'text' => 'Khaadi'],
                    ['type' => 'brand', 'text' => 'Outfitters'],
                    ['type' => 'brand', 'text' => 'Levis'],
                ];
                $marqueeLoop = array_merge($brandMarqueeItems, $brandMarqueeItems, $brandMarqueeItems);
            @endphp
            <div class="brand-marquee-wrap" role="region" aria-label="Featured brands">
                <div class="brand-marquee-track" aria-hidden="true">
                    @foreach ($marqueeLoop as $item)
                        <span class="brand-marquee-item">
                            @if ($item['type'] === 'mj')
                                <span class="mj-marquee-mj">{{ $item['text'] }}</span>
                            @else
                                <span>{{ $item['text'] }}</span>
                            @endif
                            <span>✦</span>
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Content Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 md:gap-6 px-1 md:px-0">

            <!-- 1. Large Featured Card (Responsive height, whole card clickable) -->
            <a href="/cosmetics" class="block lg:col-span-2 relative h-[250px] sm:h-[350px] lg:h-[503px] rounded-2xl overflow-hidden shadow-xl group cursor-pointer transition transform duration-300">
                <div class="hero-image-reveal">
                    <img src="{{ asset('img/hero-2-pc.jpeg') }}"
                         alt="Luxury Fragrance" class="w-full h-full object-cover brightness-95 group-hover:scale-110 transition duration-500">
                </div>
            </a>

            <!-- 2. Horizontal scrollable list on mobile, stacked column on desktop -->
            <div class="lg:col-span-1 flex overflow-x-auto gap-4 scrollbar-none snap-x snap-mandatory lg:grid lg:grid-cols-1 lg:overflow-x-visible lg:gap-6 py-2 px-1" id="mobile-scroll-container">

                <!-- Top Small Card: Lipstick (tall Amazon-style card on mobile, whole card clickable) -->
                <a href="/products/all-page?category=Jewelry+%26+Accessories" class="block scroll-animate opacity-0 translate-y-12 transition-all duration-700 ease-out relative h-[430px] sm:h-[480px] lg:h-[240px] w-[80vw] lg:w-auto flex-shrink-0 snap-start rounded-2xl overflow-hidden shadow-lg group cursor-pointer">
                    <div class="hero-image-reveal">
                        <img src="{{ asset('img/hero-2.jpeg') }}"
                             alt="Red Lipstick" class="w-full h-full object-cover brightness-95 group-hover:scale-110 transition duration-500">
                    </div>
                </a>

                <!-- Bottom Small Card: Apparel/Model (tall Amazon-style card on mobile, whole card clickable) -->
                <a href="/mjperfume" class="block scroll-animate opacity-0 translate-y-12 transition-all duration-700 ease-out relative h-[430px] sm:h-[480px] lg:h-[240px] w-[80vw] lg:w-auto flex-shrink-0 snap-start rounded-2xl overflow-hidden shadow-lg group cursor-pointer" style="transition-delay: 150ms;">
                    <div class="hero-image-reveal">
                        <img src="{{ asset('img/hero-3-2.jpeg') }}"
                             alt="Summer Apparel" class="w-full h-full object-cover brightness-95 group-hover:scale-110 transition duration-500">
                    </div>
                </a>

            </div>

        </div>

    </main>

    <script>
        // Scroll Entrance Animation using IntersectionObserver
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.15
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('opacity-0', 'translate-y-12');
                        entry.target.classList.add('opacity-100', 'translate-y-0');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            const animElements = document.querySelectorAll('.scroll-animate');
            animElements.forEach(el => observer.observe(el));

            // Mobile hero cards auto-scroll carousel: every few seconds the row
            // gently slides to the other card (ping-pong left <-> right).
            // Pauses when the user touches or scrolls it, then resumes.
            const container = document.getElementById('mobile-scroll-container');
            if (container && window.innerWidth < 1024) {
                const SLIDE_EVERY_MS = 3500;
                const RESUME_AFTER_MS = 5000;
                let slideDirection = 1;
                let autoTimer = null;
                let resumeTimer = null;

                function autoSlide() {
                    const maxScroll = container.scrollWidth - container.clientWidth;
                    if (maxScroll <= 0) return;
                    const target = slideDirection > 0 ? maxScroll : 0;
                    try {
                        container.scrollTo({ left: target, behavior: 'smooth' });
                    } catch (e) {
                        container.scrollLeft = target;
                    }
                    slideDirection *= -1;
                }

                function startAutoSlide() {
                    if (!autoTimer) autoTimer = setInterval(autoSlide, SLIDE_EVERY_MS);
                }

                function pauseAutoSlide() {
                    clearInterval(autoTimer);
                    autoTimer = null;
                    clearTimeout(resumeTimer);
                    resumeTimer = setTimeout(startAutoSlide, RESUME_AFTER_MS);
                }

                container.addEventListener('touchstart', pauseAutoSlide, { passive: true });
                container.addEventListener('wheel', pauseAutoSlide, { passive: true });
                startAutoSlide();
            }
        });
    </script>