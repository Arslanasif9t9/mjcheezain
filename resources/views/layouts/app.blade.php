<!DOCTYPE html>
<html lang="en">
<head>
    @if(config('services.meta_pixel'))
    <script>
    !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
    n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
    document,'script','https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '{{ config('services.meta_pixel') }}');
    fbq('track', 'PageView');
    </script>
    @endif
    <script src="{{ asset('js/img-fallback.js') }}"></script>
    <script src="{{ asset('js/page-loader.js') }}?v={{ @filemtime(public_path('js/page-loader.js')) ?: 1 }}"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#FF7DA0">
    <title>
        @yield('title', 'MJCheezain — Your Online Marketplace for Quality Products in Pakistan')
    </title>

    @include('partials.seo-meta')

    <!-- CSS Links -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/tailwind.css') }}?v={{ @filemtime(public_path('css/tailwind.css')) ?: 1 }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Serif:wght@400;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:wght@300;400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Material Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0">

    <link rel="stylesheet" href="{{ asset('css/d-mode.css') }}?v={{ @filemtime(public_path('css/d-mode.css')) ?: 1 }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ @filemtime(public_path('css/style.css')) ?: 1 }}">

    <style>
        html { -webkit-text-size-adjust: 100%; }
        html, body { overflow-x: clip; max-width: 100vw; }
        body { -webkit-tap-highlight-color: transparent; }
        img, svg { max-width: 100%; }
        .search-bar { border: 1px solid #ccc; border-radius: 4px; }
        .icon-button:hover { background-color: #444; }
        .input::placeholder { color: #999; }
        .cat-con { flex-wrap: wrap; justify-content: center; align-items: center; }
        .cat-con a img { border-radius: 50%; border: 1px solid black; height: 100px; width: 100px; background-color: rgb(229, 229, 229); }
        .cat-con a { width: 100px !important; }
        .cat-con a span { display: block; font-weight: bold; }
        .pb-con a img { width: 100px; height: 100px; border-radius: 50%; }
        .header-front { background: url("{{ asset('img/front-header-bg.jpeg') }}"); background-position: center; background-size: cover; }
        .header-front .container { grid-template-columns: 1fr; }
        .header-front .container .text-left { justify-self: start; }
        * { font-family: "Poppins", sans-serif; }
        .PFDI {
            font-family: "Playfair Display", serif;
            font-weight: 900;
            font-optical-sizing: auto;
            font-style: italic;
        }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
        .scrollbar-none::-webkit-scrollbar { display: none; }

        /* ===== Floating Scroll-to-Bottom Button (ALWAYS VISIBLE) ===== */
        #scroll-to-bottom {
            position: fixed;
            top: 150px;          /* moved lower on mobile to clear search bar */
            right: 16px;
            z-index: 50;
            width: 44px;
            height: 44px;
            border-radius: 9999px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            background: linear-gradient(115deg, #FF7DA0 0%, #FFC275 100%);
            box-shadow: 0 6px 18px rgba(255, 125, 160, 0.45);
            cursor: pointer;
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0) scale(1);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        #scroll-to-bottom:hover {
            box-shadow: 0 8px 22px rgba(232, 93, 133, 0.55);
            transform: translateY(-2px) scale(1.05);
        }
        #scroll-to-bottom:active { transform: scale(0.95); }
        @media (min-width: 640px) {
            #scroll-to-bottom {
                top: 100px;
                right: 24px;
                width: 48px;
                height: 48px;
            }
        }
    </style>
</head>
<body class="">
    @if ($errors->any())
        <div class="alert alert-danger mb-0 alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <div class="flex-grow-1">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <x-header :user="$user ?? null" :profile="$profile ?? null" :dashboardPage="$dashboardPage ?? null" :imgPath="$imgPath ?? null" />

    <main id="main">
        @yield('content')
        <x-categories />
        <x-vendors />
        @foreach (\App\Support\CategoryCatalog::forHomeStocked() as $homeCat)
            @include('products.category', [
                'category' => $homeCat->name,
                'id'       => \Illuminate\Support\Str::slug($homeCat->name) ?: 'cat-' . $homeCat->id,
                'related'  => false,
            ])
        @endforeach

        @if (request()->routeIs('home'))
            <x-infinite-products-section title="Keep Exploring — All Products" />
        @endif
    </main>

    <x-footer />

    <!-- Floating Scroll-to-Bottom Button -->
    <button id="scroll-to-bottom" aria-label="Scroll to bottom / footer">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <!-- Floating Back-to-Top Button -->
    <button id="back-to-top" aria-label="Back to top">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"></path>
        </svg>
    </button>

    <script>
        (function() {
            const topBtn = document.getElementById('back-to-top');
            const bottomBtn = document.getElementById('scroll-to-bottom');

            if (topBtn) {
                topBtn.addEventListener('click', function() {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }

            if (bottomBtn) {
                bottomBtn.addEventListener('click', function() {
                    if (window.infiniteScrollController && typeof window.infiniteScrollController.scrollToBottomWithPause === 'function') {
                        window.infiniteScrollController.scrollToBottomWithPause();
                    } else {
                        window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'smooth' });
                    }
                });
            }

            function updateTopBtn() {
                if (!topBtn) return;
                if (window.scrollY > 500) topBtn.classList.add('is-visible');
                else topBtn.classList.remove('is-visible');
            }
            window.addEventListener('scroll', updateTopBtn, { passive: true });
            updateTopBtn();
        })();
    </script>

    <script src="{{ asset('js/search.js') }}?v={{ @filemtime(public_path('js/search.js')) ?: 1 }}"></script>
    <script src="{{ asset('js/javascript.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function userType(type, x) {
            if (x == 'sign') document.getElementById('userTypeSign').value = type;
            else if (x == 'log') document.getElementById('userTypeLog').value = type;
        }
    </script>
    <script src="{{ asset('js/product-card.js') }}?v={{ @filemtime(public_path('js/product-card.js')) ?: 1 }}"></script>
    <script src="{{ asset('js/category_fetch_v2.js') }}?v={{ @filemtime(public_path('js/category_fetch_v2.js')) ?: 1 }}"></script>

    <x-customer.global-nav />

    @stack('scripts')
</body>
</html>