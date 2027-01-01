@php
    $isPreview = $isPreview ?? true;
    $vName = optional($vendorBasicInfo)->store_name ?? optional($vendorBasicInfo)->full_name ?? (auth()->user()->full_name ?? 'Your Store');
    $vTagline = optional($vendorBasicInfo)->store_description ?? 'Store tagline appears here';
    $vCity = optional($vendorBasicInfo)->city ?? '';
    $vMemberSince = optional($vendorBasicInfo)->updated_at ? date('Y', strtotime($vendorBasicInfo->updated_at)) : date('Y');
    $vInitials = collect(explode(' ', $vName))->map(fn ($w) => strtoupper($w[0] ?? ''))->take(2)->implode('');

    // Vendor logo — profile picture
    $vLogo = optional($vendorBasicInfo)->profile_picture
        ? asset('storage/vendor/profile/' . $vendorBasicInfo->profile_picture)
        : '';

    $heroImageUrl = '';
    if (optional($page)->hero_image) {
        $p = $page->hero_image;
        $heroImageUrl = str_starts_with($p, 'uploads/') ? asset($p) : asset('storage/' . $p);
    }
    $heroTitle = optional($page)->hero_title ?? $vName;
    $heroSubtitle = optional($page)->hero_subtitle ?? 'Short subtitle describing your store.';
    $aboutText = optional($page)->about_text ?? 'About text appears here...';

    $faqs = [];
    if (optional($page)->faqs) {
        $decoded = json_decode($page->faqs, true);
        if (is_array($decoded)) $faqs = $decoded;
    }

    $productsJson = $products->map(function ($p) use ($productImages) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'selling_price' => (float) $p->selling_price,
            'mrp' => (float) ($p->mrp ?? 0),
            'category' => $p->category ?? 'Product',
            'rating' => $p->rating ?? 4.5,
            'image_url' => isset($productImages[$p->id])
                ? asset('storage/vendor/products/images/' . $productImages[$p->id])
                : asset('img/default_img.png'),
        ];
    })->values()->toArray();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isPreview ? 'Store Preview' : $vName . ' | MJ Cheezain' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { brand: '#E85D85' },
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    boxShadow: { card: '0 8px 24px rgba(232,93,133,.08)', cardlg: '0 16px 40px rgba(232,93,133,.12)' },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .brand-gradient { background: linear-gradient(115deg, #FF7DA0 0%, #FFC275 100%); }
        .brand-gradient-soft { background: linear-gradient(135deg, #FFF6F0 0%, #FDEFF5 100%); }

        .hero-overlay {
            background: linear-gradient(to bottom, rgba(17,24,39,.55) 0%, rgba(17,24,39,0) 35%), linear-gradient(105deg, rgba(17,24,39,.78) 0%, rgba(17,24,39,.45) 45%, rgba(17,24,39,.10) 100%);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ============ TRANSPARENT HEADER ============ */
        .store-header { background: transparent; border-bottom: 1px solid transparent; transition: background .3s ease, border-color .3s ease, box-shadow .3s ease; }
        .store-header.is-scrolled { background: rgba(255,255,255,.95); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom-color: #FDE7EE; box-shadow: 0 4px 20px rgba(232,93,133,.08); }

        .store-header .sh-store-name { color: #111827; transition: color .3s; }
        .store-header .sh-store-tagline { color: #9ca3af; transition: color .3s; }
        .store-header .sh-nav-link { color: #4b5563; transition: all .2s; }
        .store-header .sh-nav-link:hover { color: #E85D85; background: #fdf2f8; }
        .store-header .sh-logo-box { background: linear-gradient(115deg,#FF7DA0,#FFC275); color: #fff; transition: all .3s; }
        .store-header .sh-logo-img { border: 1px solid rgba(232,93,133,.18); background: #fff; transition: border-color .3s; }
        .store-header .sh-back-btn { color: #E85D85; background: #fdf2f8; border: 1px solid #fce7f3; transition: all .3s; }
        .store-header .sh-back-btn:hover { background: #fce7f3; }
        .store-header .sh-mobile-btn { color: #6b7280; background: #fff; border: 1px solid #fce7f3; transition: all .3s; }
        .store-header .sh-mobile-btn:hover { color: #E85D85; border-color: #fbcfe8; }

        .store-header:not(.is-scrolled) .sh-store-name { color: #fff; }
        .store-header:not(.is-scrolled) .sh-store-tagline { color: rgba(255,255,255,.75); }
        .store-header:not(.is-scrolled) .sh-nav-link { color: rgba(255,255,255,.9); }
        .store-header:not(.is-scrolled) .sh-nav-link:hover { color: #fff; background: rgba(255,255,255,.15); }
        .store-header:not(.is-scrolled) .sh-logo-box { background: rgba(255,255,255,.18); color: #fff; backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,.3); }
        .store-header:not(.is-scrolled) .sh-logo-img { border-color: rgba(255,255,255,.45); }
        .store-header:not(.is-scrolled) .sh-back-btn { color: #fff; background: rgba(255,255,255,.15); border-color: rgba(255,255,255,.25); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); }
        .store-header:not(.is-scrolled) .sh-back-btn:hover { background: rgba(255,255,255,.25); color: #fff; }
        .store-header:not(.is-scrolled) .sh-mobile-btn { color: #fff; background: rgba(255,255,255,.15); border-color: rgba(255,255,255,.25); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); }
        .store-header:not(.is-scrolled) .sh-mobile-btn:hover { color: #fff; border-color: rgba(255,255,255,.4); }

        .pv-scroll-btn { background: rgba(255,255,255,.9); box-shadow: 0 2px 8px rgba(17,24,39,.12); border-radius: 9999px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; color: #374151; transition: background .2s; }
        .pv-scroll-btn:hover { background: #fff; }
        .pv-scroll-btn.hidden { display: none; }
    </style>
</head>
<body class="bg-[#FFF6F0] text-gray-800 antialiased">

<header id="storeHeader" class="fixed top-0 inset-x-0 z-40 store-header">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-[72px] gap-3">
            <div class="flex items-center gap-3 min-w-0">

                {{-- Logo: vendor profile picture, fallback to initials --}}
                @if($vLogo)
                    <img src="{{ $vLogo }}" alt="{{ $vName }}"
                         class="sh-logo-img w-10 h-10 md:w-11 md:h-11 rounded-xl object-cover shrink-0 shadow-card"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <span class="sh-logo-box w-10 h-10 md:w-11 md:h-11 rounded-xl font-bold text-sm items-center justify-center shrink-0 shadow-card" style="display:none;">{{ $vInitials }}</span>
                @else
                    <span class="sh-logo-box w-10 h-10 md:w-11 md:h-11 rounded-xl font-bold text-sm flex items-center justify-center shrink-0 shadow-card">{{ $vInitials }}</span>
                @endif

                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="sh-store-name font-bold text-sm md:text-base truncate">{{ $vName }}</span>
                        <i class="fas fa-circle-check text-[#E85D85] text-xs"></i>
                    </div>
                    <div class="sh-store-tagline text-[11px] truncate">{{ $vTagline }}</div>
                </div>
            </div>
            <nav class="hidden lg:flex items-center gap-1">
                <a href="#about" class="sh-nav-link px-3.5 py-2 rounded-full text-sm font-medium transition">About</a>
                <a href="#products" class="sh-nav-link px-3.5 py-2 rounded-full text-sm font-medium transition">Products</a>
                <a href="#reviews" class="sh-nav-link px-3.5 py-2 rounded-full text-sm font-medium transition">Reviews</a>
                <a href="#faqs" class="sh-nav-link px-3.5 py-2 rounded-full text-sm font-medium transition">FAQs</a>
            </nav>
            <div class="flex items-center gap-2">
                <a href="/" class="sh-back-btn hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold transition">
                    <i class="fas fa-arrow-left text-[10px]"></i> Back to MJ Cheezain
                </a>
                <button id="mobileMenuBtn" type="button" class="sh-mobile-btn lg:hidden w-10 h-10 rounded-xl flex items-center justify-center" aria-label="Open menu" aria-expanded="false">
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

<section class="relative overflow-hidden">
    <div class="relative min-h-[420px] md:min-h-[540px] flex items-end md:items-center">
        <div id="pvHeroBg" class="absolute inset-0 bg-gradient-to-br from-[#FF7DA0] via-[#FFC275] to-[#FF9F5A] {{ $heroImageUrl ? 'hidden' : '' }}"></div>
        <img id="pvHeroImage" src="{{ $heroImageUrl }}" alt="Hero" class="absolute inset-0 w-full h-full object-cover {{ $heroImageUrl ? '' : 'hidden' }}">
        <div class="absolute inset-0 hero-overlay"></div>
        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 md:pt-32 pb-12 md:pb-20">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-white text-[11px] font-semibold mb-4">
                    <i class="fas fa-store text-[10px]"></i> {{ $vCity ?: 'Pakistan' }} · Member since {{ $vMemberSince }}
                </span>
                <h1 id="pvHeroTitle" class="text-white text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight drop-shadow-lg">{{ $heroTitle }}</h1>
                <p id="pvHeroSubtitle" class="text-white/85 text-sm sm:text-base md:text-lg mt-3 md:mt-4 max-w-xl leading-relaxed">{{ $heroSubtitle }}</p>
                <div class="flex flex-wrap items-center gap-3 mt-6 md:mt-8">
                    <a href="#products" class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-white text-sm font-bold brand-gradient shadow-cardlg hover:scale-[1.02] active:scale-95 transition-all duration-300">
                        <i class="fas fa-bag-shopping text-xs"></i> Browse Products
                    </a>
                    <a href="#reviews" class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-white text-sm font-semibold bg-white/10 border border-white/25 backdrop-blur-sm hover:bg-white/20 transition">
                        <i class="fas fa-star text-xs text-amber-300"></i> Read Reviews
                    </a>
                </div>
                <div class="flex items-center gap-4 mt-6 md:mt-8 text-white/80 text-xs">
                    <span class="inline-flex items-center gap-1.5"><i class="fas fa-star text-amber-300"></i> {{ number_format($avgRating, 1) }} · {{ number_format($totalReviews) }} reviews</span>
                    <span class="w-1 h-1 rounded-full bg-white/40"></span>
                    <span class="inline-flex items-center gap-1.5"><i class="fas fa-box"></i> {{ $products->count() }} products</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" class="scroll-mt-24 py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-[1.4fr_1fr] gap-6 lg:gap-10 items-start">
            <div class="bg-white rounded-3xl border border-pink-100 p-6 md:p-8 shadow-card">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-8 h-8 rounded-xl brand-gradient text-white flex items-center justify-center text-xs"><i class="fas fa-quote-left"></i></span>
                    <h2 class="text-lg md:text-xl font-bold text-gray-900">About {{ $vName }}</h2>
                </div>
                <p id="pvAbout" class="text-sm md:text-[15px] text-gray-600 leading-relaxed whitespace-pre-line">{{ $aboutText }}</p>
                <div class="flex flex-wrap gap-2 mt-5">
                    @if($vCity)
                        <span class="px-3 py-1.5 rounded-full bg-pink-50 text-[#E85D85] text-[11px] font-semibold border border-pink-100"><i class="fas fa-location-dot mr-1"></i> {{ $vCity }}</span>
                    @endif
                    <span class="px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-[11px] font-semibold border border-green-100"><i class="fas fa-circle-check mr-1"></i> Verified Vendor</span>
                    <span class="px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-semibold border border-amber-100"><i class="fas fa-calendar mr-1"></i> Since {{ $vMemberSince }}</span>
                </div>
            </div>
            <div class="brand-gradient-soft rounded-3xl border border-pink-100 p-6 md:p-7 shadow-card">
                <div class="flex items-center gap-3 mb-5">

                    {{-- Store card logo --}}
                    @if($vLogo)
                        <img src="{{ $vLogo }}" alt="{{ $vName }}"
                             class="w-14 h-14 rounded-2xl object-cover border border-pink-100 bg-white shadow-card"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <span class="w-14 h-14 rounded-2xl brand-gradient text-white font-bold text-lg items-center justify-center shadow-card" style="display:none;">{{ $vInitials }}</span>
                    @else
                        <span class="w-14 h-14 rounded-2xl brand-gradient text-white font-bold text-lg flex items-center justify-center shadow-card">{{ $vInitials }}</span>
                    @endif

                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-gray-900 truncate">{{ $vName }}</span>
                            <i class="fas fa-circle-check text-[#E85D85] text-xs"></i>
                        </div>
                        <div class="text-xs text-gray-500">{{ $vTagline }}</div>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-white/80 rounded-2xl border border-pink-100 p-3 text-center">
                        <div class="text-lg font-extrabold text-[#E85D85]">{{ number_format($avgRating, 1) }}</div>
                        <div class="text-[10px] text-gray-500 font-medium">Store Rating</div>
                    </div>
                    <div class="bg-white/80 rounded-2xl border border-pink-100 p-3 text-center">
                        <div class="text-lg font-extrabold text-gray-900">{{ number_format($totalReviews) }}</div>
                        <div class="text-[10px] text-gray-500 font-medium">Reviews</div>
                    </div>
                    <div class="bg-white/80 rounded-2xl border border-pink-100 p-3 text-center">
                        <div class="text-lg font-extrabold text-gray-900">{{ $products->count() }}</div>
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

<section id="products" class="scroll-mt-24 pb-12 md:pb-16 relative">
    <div class="px-2 sm:px-6 lg:px-8 max-w-full mx-auto relative">
        <div class="mb-6 sm:mb-8 px-2 sm:px-0 flex items-end justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#E85D85] bg-pink-50 border border-pink-100 px-3 py-1 rounded-full">Store Products</span>
                <h2 class="text-xl md:text-2xl font-bold text-gray-900 mt-2">Shop from {{ $vName }}</h2>
                <p class="text-xs md:text-sm text-gray-500 mt-1">Swipe or scroll sideways — approved products appear automatically.</p>
            </div>
            <a href="/vendor-products/{{ $vendorBasicInfo->user_id ?? '' }}" class="hidden sm:inline-flex items-center gap-2 text-sm font-semibold text-[#E85D85] hover:underline shrink-0">
                View all products <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div id="pvProductsEmpty" class="hidden bg-white rounded-2xl border border-dashed border-pink-200 p-8 text-center">
            <div class="text-3xl text-pink-300 mb-2">📦</div>
            <div class="text-sm font-semibold text-gray-700">No approved products yet</div>
            <div class="text-xs text-gray-400 mt-1">Your products will appear here once approved.</div>
        </div>

        <div id="pvProductsSlider" class="relative {{ $products->isEmpty() ? 'hidden' : '' }}">
            <button id="pvScrollLeft" class="pv-scroll-btn absolute left-1 sm:left-2 top-1/2 -translate-y-1/2 z-10 hidden" aria-label="Scroll left">&#10094;</button>
            <button id="pvScrollRight" class="pv-scroll-btn absolute right-1 sm:right-2 top-1/2 -translate-y-1/2 z-10 hidden" aria-label="Scroll right">&#10095;</button>
            <div id="pvProductsWrapper" class="overflow-x-auto scroll-smooth no-scrollbar snap-x snap-mandatory pb-2">
                <div id="pvProductsRow" class="flex gap-2 sm:gap-6 w-max"></div>
            </div>
        </div>
    </div>
</section>

<section id="reviews" class="scroll-mt-24 pb-12 md:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#E85D85] bg-pink-50 border border-pink-100 px-3 py-1 rounded-full">Store Reviews</span>
            <h2 class="text-xl md:text-2xl font-bold text-gray-900 mt-2">What customers are saying</h2>
            <p class="text-xs md:text-sm text-gray-500 mt-1">Latest 5 reviews from verified orders — auto-managed.</p>
        </div>

        @if($reviews->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-pink-200 p-8 text-center">
                <div class="text-3xl text-pink-300 mb-2">⭐</div>
                <div class="text-sm font-semibold text-gray-700">No reviews yet</div>
                <div class="text-xs text-gray-400 mt-1">Customer reviews from delivered orders will appear here.</div>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.8fr] gap-6 items-start">
                <div class="bg-white rounded-3xl border border-pink-100 p-6 shadow-card lg:sticky lg:top-24">
                    <div class="text-center">
                        <div class="text-4xl font-extrabold text-gray-900">{{ number_format($avgRating, 1) }}</div>
                        <div class="flex items-center justify-center gap-1 mt-1.5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-sm {{ $i <= round($avgRating) ? 'text-amber-400' : 'text-gray-200' }}"></i>
                            @endfor
                        </div>
                        <div class="text-xs text-gray-500 mt-1.5">Based on {{ number_format($totalReviews) }} reviews</div>
                    </div>
                    <div class="mt-5 p-3 rounded-2xl bg-pink-50/60 border border-pink-100 text-[11px] text-gray-600 leading-relaxed">
                        <i class="fas fa-circle-info text-[#E85D85] mr-1"></i>
                        Reviews are collected automatically from delivered orders. The vendor cannot modify them.
                    </div>
                </div>
                <div class="space-y-3">
                    @foreach($reviews as $review)
                        <div class="bg-white rounded-2xl border border-pink-100 p-4 md:p-5 shadow-card">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-10 h-10 rounded-full brand-gradient-soft border border-pink-100 text-[#E85D85] font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($review->customer_name ?? 'U', 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-sm font-semibold text-gray-800 truncate">{{ $review->customer_name ?? 'Customer' }}</div>
                                        <div class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($review->created_at)->format('d M Y') }} · Verified order</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-0.5 shrink-0">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star text-[10px] {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <div class="mt-3 text-[13px] text-gray-600 leading-relaxed">{{ $review->comment }}</div>
                            <div class="mt-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-gray-50 border border-gray-100 text-[10px] font-semibold text-gray-500">
                                <i class="fas fa-box text-[9px]"></i> {{ $review->product_name }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<section id="faqs" class="scroll-mt-24 pb-12 md:pb-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-6">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#E85D85] bg-pink-50 border border-pink-100 px-3 py-1 rounded-full">FAQs</span>
            <h2 class="text-xl md:text-2xl font-bold text-gray-900 mt-2">Frequently asked questions</h2>
            <p class="text-xs md:text-sm text-gray-500 mt-1">Answers added by the store owner.</p>
        </div>
        <div id="pvFaqList" class="space-y-3"></div>
        <div id="pvFaqEmpty" class="hidden bg-white rounded-2xl border border-dashed border-pink-200 p-8 text-center">
            <div class="text-3xl text-pink-300 mb-2">💬</div>
            <div class="text-sm font-semibold text-gray-700">No FAQs added yet</div>
            <div class="text-xs text-gray-400 mt-1">Add FAQs from the Store Builder to show them here.</div>
        </div>
    </div>
</section>

<section class="pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl brand-gradient p-6 md:p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4 shadow-cardlg">
            <div class="text-white">
                <div class="text-[11px] font-bold uppercase tracking-wider text-white/80">Sell on MJ Cheezain</div>
                <h3 class="text-lg md:text-2xl font-extrabold mt-1">Want a store page like this?</h3>
                <p class="text-sm text-white/85 mt-1 max-w-xl">Join as a vendor, add your products, and get your own branded store page.</p>
            </div>
            <a href="#" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-white text-[#E85D85] text-sm font-bold hover:bg-pink-50 transition shrink-0">
                <i class="fas fa-store text-xs"></i> Open your store
            </a>
        </div>
    </div>
</section>

<footer class="bg-white border-t border-pink-100 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-sm font-extrabold text-gray-900">MJ Cheezain</div>
        <div class="text-[10px] text-gray-400 mt-1">© {{ date('Y') }} MJ Cheezain — Platform Footer (managed by platform)</div>
    </div>
</footer>

<script src="{{ asset('js/product-card.js') }}?v={{ @filemtime(public_path('js/product-card.js')) ?: 1 }}"></script>
<script>
    window.PV_IS_PREVIEW = @json($isPreview);
    window.PV_PRODUCTS = @json($productsJson);
    window.PV_INITIAL_FAQ = @json($faqs);
</script>
<script>
(function () {
    'use strict';
    var isPreview = !!window.PV_IS_PREVIEW;

    var storeHeader = document.getElementById('storeHeader');
    if (storeHeader) {
        var updateHeader = function () { storeHeader.classList.toggle('is-scrolled', window.scrollY > 40); };
        window.addEventListener('scroll', updateHeader, { passive: true });
        updateHeader();
    }

    var mobileMenuBtn = document.getElementById('mobileMenuBtn');
    var mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function () {
            var isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
        });
        document.querySelectorAll('#mobileMenu a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileMenu.classList.add('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
            });
        });
    }

    function renderProducts() {
        var row = document.getElementById('pvProductsRow');
        if (!row || typeof window.buildProductCard !== 'function') return;
        var products = window.PV_PRODUCTS || [];
        if (!products.length) return;
        row.innerHTML = '';
        products.forEach(function (p) {
            var prod = { id: p.id, name: p.name, selling_price: p.selling_price, mrp: p.mrp, category: p.category, rating: p.rating };
            var card = window.buildProductCard(prod, p.image_url, 'slider');
            row.appendChild(card);
        });
        updateScrollButtons();
    }

    var wrapper = document.getElementById('pvProductsWrapper');
    var leftBtn = document.getElementById('pvScrollLeft');
    var rightBtn = document.getElementById('pvScrollRight');
    function updateScrollButtons() {
        if (!wrapper || !leftBtn || !rightBtn) return;
        var maxScroll = wrapper.scrollWidth - wrapper.clientWidth;
        leftBtn.classList.toggle('hidden', wrapper.scrollLeft <= 0);
        rightBtn.classList.toggle('hidden', wrapper.scrollLeft >= maxScroll - 5);
    }
    if (wrapper && leftBtn && rightBtn) {
        leftBtn.addEventListener('click', function () { wrapper.scrollBy({ left: -wrapper.clientWidth, behavior: 'smooth' }); setTimeout(updateScrollButtons, 400); });
        rightBtn.addEventListener('click', function () { wrapper.scrollBy({ left: wrapper.clientWidth, behavior: 'smooth' }); setTimeout(updateScrollButtons, 400); });
        wrapper.addEventListener('scroll', updateScrollButtons);
        window.addEventListener('resize', updateScrollButtons);
    }

    document.addEventListener('click', function (e) {
        if (!isPreview) return;
        var link = e.target.closest('a[href]');
        if (!link) return;
        var href = link.getAttribute('href') || '';
        if (href.startsWith('/product/')) e.preventDefault();
    });

    function escapeHtml(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }

    function renderFaqs(faqs) {
        var list = document.getElementById('pvFaqList');
        var empty = document.getElementById('pvFaqEmpty');
        if (!list) return;
        list.innerHTML = '';
        var filtered = (faqs || []).filter(function (f) { return f && (f.q || f.a); }).slice(0, 5);
        if (!filtered.length) { if (empty) empty.classList.remove('hidden'); return; }
        if (empty) empty.classList.add('hidden');
        filtered.forEach(function (f) {
            var wrap = document.createElement('div');
            wrap.className = 'bg-white rounded-2xl border border-pink-100 shadow-card overflow-hidden';
            wrap.innerHTML =
                '<button type="button" class="pv-faq-toggle w-full flex items-center justify-between gap-4 px-5 py-4 text-left hover:bg-pink-50/50 transition" aria-expanded="false">' +
                    '<span class="text-sm font-semibold text-gray-800">' + escapeHtml(f.q || 'Question') + '</span>' +
                    '<span class="pv-faq-icon w-8 h-8 rounded-full bg-pink-50 text-[#E85D85] flex items-center justify-center shrink-0 transition-transform duration-200"><i class="fas fa-plus text-xs"></i></span>' +
                '</button>' +
                '<div class="pv-faq-answer hidden px-5 pb-4 -mt-1"><p class="text-[13px] text-gray-600 leading-relaxed border-t border-pink-50 pt-3">' + escapeHtml(f.a || '') + '</p></div>';
            list.appendChild(wrap);
            var btn = wrap.querySelector('.pv-faq-toggle');
            var ans = wrap.querySelector('.pv-faq-answer');
            var icon = wrap.querySelector('.pv-faq-icon');
            btn.addEventListener('click', function () {
                var hidden = ans.classList.toggle('hidden');
                icon.classList.toggle('rotate-45', !hidden);
                btn.setAttribute('aria-expanded', String(!hidden));
            });
        });
    }

    function applyData(data) {
        if (!data || typeof data !== 'object') return;
        var heroImg = document.getElementById('pvHeroImage');
        var heroBg = document.getElementById('pvHeroBg');
        if (heroImg && heroBg) {
            if (data.heroImage) { heroImg.src = data.heroImage; heroImg.classList.remove('hidden'); heroBg.classList.add('hidden'); }
            else { heroImg.src = ''; heroImg.classList.add('hidden'); heroBg.classList.remove('hidden'); }
        }
        var t = document.getElementById('pvHeroTitle'); if (t) t.textContent = data.heroTitle || 'Your Store Title';
        var s = document.getElementById('pvHeroSubtitle'); if (s) s.textContent = data.heroSubtitle || 'Short subtitle describing your store.';
        var about = document.getElementById('pvAbout'); if (about) about.textContent = data.about || 'About text appears here...';
        renderFaqs(Array.isArray(data.faqs) ? data.faqs : []);
    }

    window.addEventListener('message', function (ev) {
        if (!ev.data || typeof ev.data !== 'object') return;
        if (ev.data.type === 'store-preview-update' && ev.data.data) applyData(ev.data.data);
    });
    if (window.parent && window.parent !== window) {
        window.parent.postMessage({ type: 'store-preview-ready' }, '*');
    }

    function init() {
        renderProducts();
        renderFaqs(window.PV_INITIAL_FAQ || []);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
</script>
</body>
</html>