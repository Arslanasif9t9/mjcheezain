<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vendor['name'] ?? 'Vendor Store' }} | MJ Cheezain</title>
    <meta name="description" content="{{ $vendor['tagline'] ?? 'Vendor store on MJ Cheezain' }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#E85D85', brand: '#E85D85', brandlight: '#FF7DA0', brandwarm: '#FFC275' },
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    boxShadow: {
                        card: '0 8px 24px rgba(232,93,133,.08)',
                        cardlg: '0 16px 40px rgba(232,93,133,.12)',
                    },
                },
            },
        };
    </script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .brand-gradient { background: linear-gradient(115deg, #FF7DA0 0%, #FFC275 100%); }
        .brand-gradient-soft { background: linear-gradient(135deg, #FFF6F0 0%, #FDEFF5 100%); }

        /* Hero overlay: top-darkened for transparent header readability + right-light for image visibility */
        .hero-overlay {
            background:
                linear-gradient(to bottom, rgba(17,24,39,0.55) 0%, rgba(17,24,39,0) 35%),
                linear-gradient(105deg, rgba(17,24,39,0.78) 0%, rgba(17,24,39,0.45) 45%, rgba(17,24,39,0.10) 100%);
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ============ TRANSPARENT HEADER (turns white on scroll) ============ */
        .store-header {
            background: transparent;
            border-bottom: 1px solid transparent;
            transition: background 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .store-header.is-scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom-color: #FDE7EE;
            box-shadow: 0 4px 20px rgba(232, 93, 133, 0.08);
        }

        /* Default (scrolled) state colors */
        .store-header .sh-store-name { color: #111827; transition: color 0.3s; }
        .store-header .sh-store-tagline { color: #9ca3af; transition: color 0.3s; }
        .store-header .sh-nav-link { color: #4b5563; transition: all 0.2s; }
        .store-header .sh-nav-link:hover { color: #E85D85; background: #fdf2f8; }
        .store-header .sh-logo-box { background: linear-gradient(115deg, #FF7DA0, #FFC275); color: #fff; transition: all 0.3s; }
        .store-header .sh-back-btn { color: #E85D85; background: #fdf2f8; border: 1px solid #fce7f3; transition: all 0.3s; }
        .store-header .sh-back-btn:hover { background: #fce7f3; }
        .store-header .sh-mobile-btn { color: #6b7280; background: #fff; border: 1px solid #fce7f3; transition: all 0.3s; }
        .store-header .sh-mobile-btn:hover { color: #E85D85; border-color: #fbcfe8; }

        /* Transparent state overrides */
        .store-header:not(.is-scrolled) .sh-store-name { color: #fff; }
        .store-header:not(.is-scrolled) .sh-store-tagline { color: rgba(255, 255, 255, 0.75); }
        .store-header:not(.is-scrolled) .sh-nav-link { color: rgba(255, 255, 255, 0.9); }
        .store-header:not(.is-scrolled) .sh-nav-link:hover { color: #fff; background: rgba(255, 255, 255, 0.15); }
        .store-header:not(.is-scrolled) .sh-logo-box {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .store-header:not(.is-scrolled) .sh-back-btn {
            color: #fff;
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .store-header:not(.is-scrolled) .sh-back-btn:hover { background: rgba(255, 255, 255, 0.25); color: #fff; }
        .store-header:not(.is-scrolled) .sh-mobile-btn {
            color: #fff;
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .store-header:not(.is-scrolled) .sh-mobile-btn:hover { color: #fff; border-color: rgba(255, 255, 255, 0.4); }
    </style>
</head>

<body class="bg-[#FFF6F0] text-gray-800 antialiased">

@php
    $vendorId = $vendorId ?? 107;

    $vendor = [
        'id' => (int) $vendorId,
        'name' => 'Sana Boutique',
        'tagline' => 'Elegant pret & luxury fabrics',
        'logo' => null,
        'verified' => true,
        'city' => 'Lahore',
        'rating' => 4.7,
        'review_count' => 128,
        'member_since' => '2024',
        'product_count' => 24,

        'hero_image' => 'https://picsum.photos/seed/vendorhero' . $vendorId . '/1600/720',
        'hero_title' => 'Timeless elegance, stitched for you',
        'hero_subtitle' => 'Discover our latest pret collection — premium fabrics, hand-finished details, and delivery across Pakistan.',

        'about' => "Sana Boutique started in 2024 with a simple idea: every woman deserves a wardrobe that feels personal. What began as a small home studio in Lahore is now a trusted name for hand-finished pret, luxury fabrics, and thoughtful detailing. We work with local artisans, keep our batches small, and check every piece before it ships.",

        'products' => [
            ['id' => 101, 'name' => 'Embroidered Lawn Suit', 'price' => 3499, 'image' => 'https://picsum.photos/seed/p101/800/800', 'rating' => 4.8, 'reviews' => 24],
            ['id' => 102, 'name' => 'Printed Chiffon Dupatta', 'price' => 1499, 'image' => 'https://picsum.photos/seed/p102/800/800', 'rating' => 4.6, 'reviews' => 18],
            ['id' => 103, 'name' => 'Luxury Formal Kaftan', 'price' => 8999, 'image' => 'https://picsum.photos/seed/p103/800/800', 'rating' => 4.9, 'reviews' => 31],
            ['id' => 104, 'name' => 'Cotton Net Hijab', 'price' => 899, 'image' => 'https://picsum.photos/seed/p104/800/800', 'rating' => 4.5, 'reviews' => 42],
            ['id' => 105, 'name' => 'Handmade Khussa', 'price' => 2199, 'image' => 'https://picsum.photos/seed/p105/800/800', 'rating' => 4.7, 'reviews' => 15],
            ['id' => 106, 'name' => 'Pearl Drop Earrings', 'price' => 1299, 'image' => 'https://picsum.photos/seed/p106/800/800', 'rating' => 4.8, 'reviews' => 27],
            ['id' => 107, 'name' => 'Velvet Shawl', 'price' => 4999, 'image' => 'https://picsum.photos/seed/p107/800/800', 'rating' => 4.9, 'reviews' => 12],
            ['id' => 108, 'name' => 'Bridal Lehenga', 'price' => 18999, 'image' => 'https://picsum.photos/seed/p108/800/800', 'rating' => 5.0, 'reviews' => 9],
        ],

        'rating_breakdown' => [5 => 70, 4 => 20, 3 => 6, 2 => 3, 1 => 1],

        'reviews' => [
            ['name' => 'Ayesha K.', 'rating' => 5, 'date' => '12 Dec 2026', 'product' => 'Embroidered Lawn Suit', 'comment' => 'Fabric quality is excellent and the embroidery is even better than the pictures. Delivery was quick too.'],
            ['name' => 'Fatima R.', 'rating' => 5, 'date' => '28 Nov 2026', 'product' => 'Luxury Formal Kaftan', 'comment' => 'Ordered for a wedding and received so many compliments. The finishing is beautiful and true to size.'],
            ['name' => 'Zainab M.', 'rating' => 4, 'date' => '15 Nov 2026', 'product' => 'Printed Chiffon Dupatta', 'comment' => 'Lovely print and very lightweight. The colour is slightly deeper than the photo but I still liked it.'],
            ['name' => 'Hira S.', 'rating' => 5, 'date' => '03 Nov 2026', 'product' => 'Handmade Khussa', 'comment' => 'So comfortable and the stitching is neat. Will definitely order another pair.'],
            ['name' => 'Mariam A.', 'rating' => 5, 'date' => '22 Oct 2026', 'product' => 'Velvet Shawl', 'comment' => 'The velvet is soft and the border work is stunning. Packaging was also very nice.'],
        ],

        'faqs' => [
            ['q' => 'How long does delivery take?', 'a' => 'Orders are dispatched within 2–3 working days. Delivery across Pakistan usually takes 3–5 working days after dispatch.'],
            ['q' => 'Do you accept returns or exchanges?', 'a' => 'Yes — unworn items with original packaging can be returned within 7 days of delivery. Please see the platform return policy for details.'],
            ['q' => 'Which payment methods are available?', 'a' => 'You can pay online via card or choose Cash on Delivery. COD orders include a Rs. 100 admin fee.'],
            ['q' => 'Can I request a custom size or colour?', 'a' => 'Yes, for selected pret and formal pieces. Message us before placing the order and we will confirm availability and timeline.'],
            ['q' => 'Do you offer wholesale or bulk pricing?', 'a' => 'Yes. For bulk orders, please contact us through the platform and share your quantity and required styles.'],
        ],
    ];

    $initials = collect(explode(' ', $vendor['name']))
        ->map(fn ($word) => strtoupper($word[0] ?? ''))
        ->take(2)
        ->implode('');

    $reviewsLimited = collect($vendor['reviews'])->take(5);
    $faqsLimited = array_slice($vendor['faqs'], 0, 5);
@endphp

{{-- ============ HEADER (fixed, transparent over hero) ============ --}}
<header id="storeHeader" class="fixed top-0 inset-x-0 z-50 store-header">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-[72px] gap-3">

            <a href="#top" class="flex items-center gap-3 min-w-0">
                @if(!empty($vendor['logo']))
                    <img src="{{ $vendor['logo'] }}" alt="{{ $vendor['name'] }}" class="w-10 h-10 md:w-11 md:h-11 rounded-xl object-cover border border-white/30">
                @else
                    <span class="sh-logo-box w-10 h-10 md:w-11 md:h-11 rounded-xl font-bold text-sm flex items-center justify-center shrink-0 shadow-card">
                        {{ $initials }}
                    </span>
                @endif
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="sh-store-name font-bold text-sm md:text-base truncate">{{ $vendor['name'] }}</span>
                        @if($vendor['verified'])
                            <i class="fas fa-circle-check text-[#E85D85] text-xs" title="Verified vendor"></i>
                        @endif
                    </div>
                    <div class="sh-store-tagline text-[11px] truncate">{{ $vendor['tagline'] }}</div>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-1">
                <a href="#about" class="sh-nav-link px-3.5 py-2 rounded-full text-sm font-medium transition">About</a>
                <a href="#products" class="sh-nav-link px-3.5 py-2 rounded-full text-sm font-medium transition">Products</a>
                <a href="#reviews" class="sh-nav-link px-3.5 py-2 rounded-full text-sm font-medium transition">Reviews</a>
                <a href="#faqs" class="sh-nav-link px-3.5 py-2 rounded-full text-sm font-medium transition">FAQs</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="/" class="sh-back-btn hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs md:text-sm font-semibold transition">
                    <i class="fas fa-arrow-left text-[11px]"></i>
                    <span>Back to MJ Cheezain</span>
                </a>

                <button id="mobileMenuBtn" type="button"
                        class="sh-mobile-btn lg:hidden w-10 h-10 rounded-xl flex items-center justify-center"
                        aria-label="Open menu" aria-expanded="false">
                    <i class="fas fa-bars text-sm"></i>
                </button>
            </div>
        </div>

        <div id="mobileMenu" class="hidden lg:hidden pb-4">
            <div class="bg-white rounded-2xl border border-pink-100 shadow-card p-2 space-y-1">
                <a href="#about" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-pink-50 hover:text-[#E85D85]">About Store</a>
                <a href="#products" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-pink-50 hover:text-[#E85D85]">Products</a>
                <a href="#reviews" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-pink-50 hover:text-[#E85D85]">Reviews</a>
                <a href="#faqs" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-pink-50 hover:text-[#E85D85]">FAQs</a>
                <div class="border-t border-pink-50 my-1"></div>
                <a href="/" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-[#E85D85] hover:bg-pink-50">
                    <i class="fas fa-arrow-left text-[11px]"></i> Back to MJ Cheezain
                </a>
            </div>
        </div>
    </div>
</header>

<main id="top">

    {{-- ============ HERO — starts at top, header overlays ============ --}}
    <section class="relative overflow-hidden">
        <div class="relative min-h-[420px] md:min-h-[540px] flex items-end md:items-center">
            <img src="{{ $vendor['hero_image'] }}" alt="{{ $vendor['name'] }} hero"
                 class="absolute inset-0 w-full h-full object-cover" loading="eager">
            <div class="absolute inset-0 hero-overlay"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 md:pt-32 pb-12 md:pb-20">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-white text-[11px] font-semibold mb-4">
                        <i class="fas fa-store text-[10px]"></i>
                        {{ $vendor['city'] }} · Member since {{ $vendor['member_since'] }}
                    </span>

                    <h1 class="text-white text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight drop-shadow-lg">
                        {{ $vendor['hero_title'] }}
                    </h1>

                    <p class="text-white/85 text-sm sm:text-base md:text-lg mt-3 md:mt-4 max-w-xl leading-relaxed">
                        {{ $vendor['hero_subtitle'] }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3 mt-6 md:mt-8">
                        <a href="#products"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-white text-sm font-bold brand-gradient shadow-cardlg hover:scale-[1.02] active:scale-95 transition-all duration-300">
                            <i class="fas fa-bag-shopping text-xs"></i>
                            Browse Products
                        </a>
                        <a href="#reviews"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-white text-sm font-semibold bg-white/10 border border-white/25 backdrop-blur-sm hover:bg-white/20 transition">
                            <i class="fas fa-star text-xs text-amber-300"></i>
                            Read Reviews
                        </a>
                    </div>

                    <div class="flex items-center gap-4 mt-6 md:mt-8 text-white/80 text-xs">
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fas fa-star text-amber-300"></i>
                            {{ number_format($vendor['rating'], 1) }} · {{ number_format($vendor['review_count']) }} reviews
                        </span>
                        <span class="w-1 h-1 rounded-full bg-white/40"></span>
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fas fa-box"></i>
                            {{ $vendor['product_count'] }} products
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ ABOUT ============ --}}
    <section id="about" class="scroll-mt-24 py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-[1.4fr_1fr] gap-6 lg:gap-10 items-start">

                <div class="bg-white rounded-3xl border border-pink-100 p-6 md:p-8 shadow-card">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-8 h-8 rounded-xl brand-gradient text-white flex items-center justify-center text-xs">
                            <i class="fas fa-quote-left"></i>
                        </span>
                        <h2 class="text-lg md:text-xl font-bold text-gray-900">About {{ $vendor['name'] }}</h2>
                    </div>
                    <p class="text-sm md:text-[15px] text-gray-600 leading-relaxed whitespace-pre-line">
                        {{ $vendor['about'] }}
                    </p>

                    <div class="flex flex-wrap gap-2 mt-5">
                        <span class="px-3 py-1.5 rounded-full bg-pink-50 text-[#E85D85] text-[11px] font-semibold border border-pink-100">
                            <i class="fas fa-location-dot mr-1"></i> {{ $vendor['city'] }}
                        </span>
                        <span class="px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-[11px] font-semibold border border-green-100">
                            <i class="fas fa-circle-check mr-1"></i> Verified Vendor
                        </span>
                        <span class="px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-semibold border border-amber-100">
                            <i class="fas fa-calendar mr-1"></i> Since {{ $vendor['member_since'] }}
                        </span>
                    </div>
                </div>

                <div class="brand-gradient-soft rounded-3xl border border-pink-100 p-6 md:p-7 shadow-card">
                    <div class="flex items-center gap-3 mb-5">
                        @if(!empty($vendor['logo']))
                            <img src="{{ $vendor['logo'] }}" alt="{{ $vendor['name'] }}" class="w-14 h-14 rounded-2xl object-cover border border-pink-100 bg-white">
                        @else
                            <span class="w-14 h-14 rounded-2xl brand-gradient text-white font-bold text-lg flex items-center justify-center shadow-card">
                                {{ $initials }}
                            </span>
                        @endif
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <span class="font-bold text-gray-900 truncate">{{ $vendor['name'] }}</span>
                                @if($vendor['verified'])
                                    <i class="fas fa-circle-check text-[#E85D85] text-xs"></i>
                                @endif
                            </div>
                            <div class="text-xs text-gray-500">{{ $vendor['tagline'] }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-white/80 rounded-2xl border border-pink-100 p-3 text-center">
                            <div class="text-lg font-extrabold text-[#E85D85]">{{ number_format($vendor['rating'], 1) }}</div>
                            <div class="text-[10px] text-gray-500 font-medium">Store Rating</div>
                        </div>
                        <div class="bg-white/80 rounded-2xl border border-pink-100 p-3 text-center">
                            <div class="text-lg font-extrabold text-gray-900">{{ number_format($vendor['review_count']) }}</div>
                            <div class="text-[10px] text-gray-500 font-medium">Reviews</div>
                        </div>
                        <div class="bg-white/80 rounded-2xl border border-pink-100 p-3 text-center">
                            <div class="text-lg font-extrabold text-gray-900">{{ $vendor['product_count'] }}</div>
                            <div class="text-[10px] text-gray-500 font-medium">Products</div>
                        </div>
                    </div>

                    <div class="mt-4 text-[11px] text-gray-500 flex items-center gap-1.5">
                        <i class="fas fa-shield-halved text-[#E85D85]"></i>
                        Reviews are collected from verified orders. Vendor cannot edit or remove them.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ PRODUCTS — horizontal scroll row (same structure as category.blade.php) ============ --}}
    <section id="products" class="scroll-mt-24 pb-12 md:pb-16 relative">
        <div class="px-2 sm:px-6 lg:px-8 max-w-full mx-auto relative">
            <div class="mb-6 sm:mb-8 px-2 sm:px-0 flex items-end justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#E85D85] bg-pink-50 border border-pink-100 px-3 py-1 rounded-full">Store Products</span>
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mt-2">Shop from {{ $vendor['name'] }}</h2>
                    <p class="text-xs md:text-sm text-gray-500 mt-1">Swipe or scroll sideways — all approved products appear here automatically.</p>
                </div>
                <a href="/vendor-products/{{ $vendor['id'] }}"
                   class="hidden sm:inline-flex items-center gap-2 text-sm font-semibold text-[#E85D85] hover:underline shrink-0">
                    View all products <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="relative">
                <button id="productsRowScrollLeft" class="absolute left-1 sm:left-2 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white shadow-md rounded-full p-2 z-10 hidden" aria-label="Scroll left">&#10094;</button>
                <button id="productsRowScrollRight" class="absolute right-1 sm:right-2 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white shadow-md rounded-full p-2 z-10 hidden" aria-label="Scroll right">&#10095;</button>

                <div id="productsRowWrapper" class="overflow-x-auto scroll-smooth no-scrollbar snap-x snap-mandatory pb-2">
                    <div id="productsRow" class="flex gap-2 sm:gap-6 w-max">
                        @foreach($vendor['products'] as $product)
                            <a href="/product/{{ $product['id'] }}"
                               class="snap-start group bg-white rounded-2xl border border-pink-100 overflow-hidden shadow-card hover:shadow-cardlg hover:-translate-y-1 transition-all duration-300
                                      flex-shrink-0 w-[55vw] sm:w-60 md:w-72">
                                <div class="relative aspect-[16/10] bg-gray-50 overflow-hidden">
                                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                         loading="lazy">
                                    <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-full bg-white/90 backdrop-blur-sm text-[10px] font-bold text-[#E85D85] border border-pink-100">
                                        {{ $vendor['name'] }}
                                    </span>
                                </div>
                                <div class="px-3.5 pt-3 sm:px-4 sm:pt-3.5">
                                    <h3 class="text-[15px] sm:text-lg font-bold text-gray-900 truncate leading-snug m-0 group-hover:text-[#E85D85] transition-colors">
                                        {{ $product['name'] }}
                                    </h3>
                                    <p class="flex items-center gap-1 text-xs sm:text-sm text-gray-400 mt-1 mb-0 truncate">
                                        <span class="truncate">Fashion</span>
                                        <span class="flex-shrink-0">&nbsp;•&nbsp;<span class="text-yellow-400">★</span> {{ number_format($product['rating'], 1) }}</span>
                                    </p>
                                    <div class="flex items-baseline gap-1.5 mt-1.5 flex-wrap">
                                        <span class="text-base sm:text-lg font-extrabold text-gray-900 whitespace-nowrap">Rs. {{ number_format($product['price']) }}</span>
                                    </div>
                                </div>
                                <div class="px-3.5 pb-3.5 pt-2.5 sm:px-4 sm:pb-4 mt-auto">
                                    <button onclick="window.location.href='/product/{{ $product['id'] }}'"
                                            class="w-full py-2 sm:py-2.5 text-[11px] sm:text-sm font-semibold text-white rounded-full transition duration-200 hover:opacity-90 active:scale-[0.98]"
                                            style="background: linear-gradient(115deg, #FF7DA0 0%, #FFC275 100%); box-shadow: 0 4px 12px rgba(255, 125, 160, 0.35);">
                                        Quick View
                                    </button>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="pointer-events-none absolute top-0 right-0 bottom-3 w-12 bg-gradient-to-l from-[#FFF6F0] to-transparent hidden lg:block"></div>
            </div>

            <div class="mt-4 text-center sm:hidden">
                <a href="/vendor-products/{{ $vendor['id'] }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold text-[#E85D85] bg-pink-50 border border-pink-100 hover:bg-pink-100 transition">
                    View all products <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- ============ REVIEWS — last 5 ============ --}}
    <section id="reviews" class="scroll-mt-24 pb-12 md:pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#E85D85] bg-pink-50 border border-pink-100 px-3 py-1 rounded-full">Store Reviews</span>
                <h2 class="text-xl md:text-2xl font-bold text-gray-900 mt-2">What customers are saying</h2>
                <p class="text-xs md:text-sm text-gray-500 mt-1">Latest 5 reviews from verified orders — vendor cannot add, edit, or delete them.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.8fr] gap-6 items-start">
                <div class="bg-white rounded-3xl border border-pink-100 p-6 shadow-card lg:sticky lg:top-24">
                    <div class="text-center">
                        <div class="text-4xl font-extrabold text-gray-900">{{ number_format($vendor['rating'], 1) }}</div>
                        <div class="flex items-center justify-center gap-1 mt-1.5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-sm {{ $i <= round($vendor['rating']) ? 'text-amber-400' : 'text-gray-200' }}"></i>
                            @endfor
                        </div>
                        <div class="text-xs text-gray-500 mt-1.5">Based on {{ number_format($vendor['review_count']) }} reviews</div>
                    </div>
                    <div class="mt-5 space-y-2">
                        @foreach($vendor['rating_breakdown'] as $star => $percent)
                            <div class="flex items-center gap-2">
                                <span class="text-[11px] font-semibold text-gray-600 w-3">{{ $star }}</span>
                                <i class="fas fa-star text-amber-400 text-[9px]"></i>
                                <div class="flex-1 h-2 rounded-full bg-gray-100 overflow-hidden">
                                    <div class="h-full rounded-full brand-gradient" style="width: {{ $percent }}%"></div>
                                </div>
                                <span class="text-[10px] text-gray-400 w-8 text-right">{{ $percent }}%</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-5 p-3 rounded-2xl bg-pink-50/60 border border-pink-100 text-[11px] text-gray-600 leading-relaxed">
                        <i class="fas fa-circle-info text-[#E85D85] mr-1"></i>
                        Reviews are collected automatically from delivered orders. The vendor cannot modify them.
                    </div>
                </div>

                <div class="space-y-3">
                    @foreach($reviewsLimited as $review)
                        <div class="bg-white rounded-2xl border border-pink-100 p-4 md:p-5 shadow-card">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-10 h-10 rounded-full brand-gradient-soft border border-pink-100 text-[#E85D85] font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($review['name'], 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-sm font-semibold text-gray-800 truncate">{{ $review['name'] }}</div>
                                        <div class="text-[10px] text-gray-400">{{ $review['date'] }} · Verified order</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-0.5 shrink-0">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star text-[10px] {{ $i <= $review['rating'] ? 'text-amber-400' : 'text-gray-200' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <div class="mt-3 text-[13px] text-gray-600 leading-relaxed">{{ $review['comment'] }}</div>
                            <div class="mt-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-gray-50 border border-gray-100 text-[10px] font-semibold text-gray-500">
                                <i class="fas fa-box text-[9px]"></i> {{ $review['product'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ============ FAQS — max 5 ============ --}}
    <section id="faqs" class="scroll-mt-24 pb-12 md:pb-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#E85D85] bg-pink-50 border border-pink-100 px-3 py-1 rounded-full">FAQs</span>
                <h2 class="text-xl md:text-2xl font-bold text-gray-900 mt-2">Frequently asked questions</h2>
                <p class="text-xs md:text-sm text-gray-500 mt-1">Answers added by the store owner — max 5 FAQs.</p>
            </div>
            <div class="space-y-3">
                @foreach($faqsLimited as $index => $faq)
                    <div class="bg-white rounded-2xl border border-pink-100 shadow-card overflow-hidden">
                        <button type="button"
                                onclick="toggleFaq({{ $index }})"
                                class="w-full flex items-center justify-between gap-4 px-5 py-4 text-left hover:bg-pink-50/50 transition"
                                aria-expanded="false" aria-controls="faq-answer-{{ $index }}">
                            <span class="text-sm font-semibold text-gray-800">{{ $faq['q'] }}</span>
                            <span id="faq-icon-{{ $index }}" class="w-8 h-8 rounded-full bg-pink-50 text-[#E85D85] flex items-center justify-center shrink-0 transition-transform duration-200">
                                <i class="fas fa-plus text-xs"></i>
                            </span>
                        </button>
                        <div id="faq-answer-{{ $index }}" class="hidden px-5 pb-4 -mt-1">
                            <p class="text-[13px] text-gray-600 leading-relaxed border-t border-pink-50 pt-3">
                                {{ $faq['a'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ PLATFORM CTA ============ --}}
    <section class="pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl brand-gradient p-6 md:p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4 shadow-cardlg">
                <div class="text-white">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-white/80">Sell on MJ Cheezain</div>
                    <h3 class="text-lg md:text-2xl font-extrabold mt-1">Want a store page like this?</h3>
                    <p class="text-sm text-white/85 mt-1 max-w-xl">Join as a vendor, add your products, and get your own branded store page on MJ Cheezain.</p>
                </div>
                <a href="/vendor-zone"
                   class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-white text-[#E85D85] text-sm font-bold hover:bg-pink-50 transition shrink-0">
                    <i class="fas fa-store text-xs"></i> Open your store
                </a>
            </div>
        </div>
    </section>
</main>

<x-footer />

<script>
    /* Scroll detection — transparent → white header */
    const storeHeader = document.getElementById('storeHeader');
    if (storeHeader) {
        const updateHeader = () => {
            storeHeader.classList.toggle('is-scrolled', window.scrollY > 40);
        };
        window.addEventListener('scroll', updateHeader, { passive: true });
        updateHeader();
    }

    /* Mobile menu */
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function () {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
        });
        document.querySelectorAll('#mobileMenu a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileMenu.classList.add('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* FAQ accordion */
    function toggleFaq(index) {
        const answer = document.getElementById('faq-answer-' + index);
        const icon = document.getElementById('faq-icon-' + index);
        if (!answer || !icon) return;
        const isHidden = answer.classList.toggle('hidden');
        icon.classList.toggle('rotate-45', !isHidden);
        const button = answer.previousElementSibling;
        if (button) button.setAttribute('aria-expanded', String(!isHidden));
    }

    /* Products row scroll buttons */
    (function () {
        const wrapper = document.getElementById('productsRowWrapper');
        const leftBtn = document.getElementById('productsRowScrollLeft');
        const rightBtn = document.getElementById('productsRowScrollRight');
        if (!wrapper || !leftBtn || !rightBtn) return;

        function update() {
            const maxScroll = wrapper.scrollWidth - wrapper.clientWidth;
            leftBtn.classList.toggle('hidden', wrapper.scrollLeft <= 0);
            rightBtn.classList.toggle('hidden', wrapper.scrollLeft >= maxScroll - 5);
        }

        leftBtn.addEventListener('click', () => {
            wrapper.scrollBy({ left: -wrapper.clientWidth, behavior: 'smooth' });
            setTimeout(update, 400);
        });
        rightBtn.addEventListener('click', () => {
            wrapper.scrollBy({ left: wrapper.clientWidth, behavior: 'smooth' });
            setTimeout(update, 400);
        });
        wrapper.addEventListener('scroll', update);
        window.addEventListener('resize', update);
        update();
    })();
</script>

</body>
</html>