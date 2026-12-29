<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Preview</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { brand: '#E85D85' },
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
        .hero-overlay {
            background: linear-gradient(105deg, rgba(17,24,39,0.78) 0%, rgba(17,24,39,0.45) 45%, rgba(17,24,39,0.10) 100%);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#FFF6F0] text-gray-800 antialiased">

{{-- Header --}}
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-pink-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-14 md:h-16 gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-9 h-9 md:w-10 md:h-10 rounded-xl brand-gradient text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-card">SB</span>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="font-bold text-gray-900 text-sm truncate">Your Store Name</span>
                        <i class="fas fa-circle-check text-[#E85D85] text-[10px]"></i>
                    </div>
                    <div class="text-[10px] text-gray-400 truncate">Store tagline appears here</div>
                </div>
            </div>
            <nav class="hidden lg:flex items-center gap-1">
                <a href="#about" class="px-3 py-1.5 rounded-full text-xs font-medium text-gray-600 hover:text-[#E85D85] hover:bg-pink-50 transition">About</a>
                <a href="#products" class="px-3 py-1.5 rounded-full text-xs font-medium text-gray-600 hover:text-[#E85D85] hover:bg-pink-50 transition">Products</a>
                <a href="#reviews" class="px-3 py-1.5 rounded-full text-xs font-medium text-gray-600 hover:text-[#E85D85] hover:bg-pink-50 transition">Reviews</a>
                <a href="#faqs" class="px-3 py-1.5 rounded-full text-xs font-medium text-gray-600 hover:text-[#E85D85] hover:bg-pink-50 transition">FAQs</a>
            </nav>
            <a href="#" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-semibold text-[#E85D85] bg-pink-50 border border-pink-100">
                <i class="fas fa-arrow-left text-[10px]"></i> Back to MJ Cheezain
            </a>
        </div>
    </div>
</header>

{{-- Hero --}}
<section class="relative overflow-hidden">
    <div class="relative min-h-[320px] md:min-h-[420px] flex items-end md:items-center">
        <img id="pvHeroImage" src="" alt="Hero" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 hero-overlay"></div>
        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-white text-[10px] font-semibold mb-3">
                    <i class="fas fa-store text-[9px]"></i>
                    Lahore · Member since 2024
                </span>
                <h1 id="pvHeroTitle" class="text-white text-2xl sm:text-3xl md:text-4xl font-extrabold leading-tight drop-shadow-lg"></h1>
                <p id="pvHeroSubtitle" class="text-white/85 text-sm md:text-base mt-3 max-w-xl leading-relaxed"></p>
                <div class="flex flex-wrap gap-2 mt-5">
                    <a href="#products" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-white text-xs font-bold brand-gradient shadow-cardlg">
                        <i class="fas fa-bag-shopping text-[10px]"></i> Browse Products
                    </a>
                    <a href="#reviews" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-white text-xs font-semibold bg-white/10 border border-white/25 backdrop-blur-sm">
                        <i class="fas fa-star text-[10px] text-amber-300"></i> Read Reviews
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- About --}}
<section id="about" class="py-10 md:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
            <div class="lg:col-span-2 bg-white rounded-2xl border border-pink-100 p-5 md:p-6 shadow-card">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-7 h-7 rounded-lg brand-gradient text-white flex items-center justify-center text-[10px]">
                        <i class="fas fa-quote-left"></i>
                    </span>
                    <h2 class="text-base md:text-lg font-bold text-gray-900">About Store</h2>
                </div>
                <p id="pvAbout" class="text-sm text-gray-600 leading-relaxed whitespace-pre-line"></p>
                <div class="flex flex-wrap gap-2 mt-4">
                    <span class="px-2.5 py-1 rounded-full bg-pink-50 text-[#E85D85] text-[10px] font-semibold border border-pink-100">
                        <i class="fas fa-location-dot mr-1"></i> Lahore
                    </span>
                    <span class="px-2.5 py-1 rounded-full bg-green-50 text-green-700 text-[10px] font-semibold border border-green-100">
                        <i class="fas fa-circle-check mr-1"></i> Verified Vendor
                    </span>
                </div>
            </div>
            <div class="brand-gradient-soft rounded-2xl border border-pink-100 p-5 shadow-card">
                <div class="grid grid-cols-3 gap-2">
                    <div class="bg-white/80 rounded-xl border border-pink-100 p-2.5 text-center">
                        <div class="text-base font-extrabold text-[#E85D85]">4.7</div>
                        <div class="text-[9px] text-gray-500 font-medium">Rating</div>
                    </div>
                    <div class="bg-white/80 rounded-xl border border-pink-100 p-2.5 text-center">
                        <div class="text-base font-extrabold text-gray-900">128</div>
                        <div class="text-[9px] text-gray-500 font-medium">Reviews</div>
                    </div>
                    <div class="bg-white/80 rounded-xl border border-pink-100 p-2.5 text-center">
                        <div class="text-base font-extrabold text-gray-900">24</div>
                        <div class="text-[9px] text-gray-500 font-medium">Products</div>
                    </div>
                </div>
                <div class="mt-3 text-[10px] text-gray-500 flex items-start gap-1.5">
                    <i class="fas fa-shield-halved text-[#E85D85] mt-0.5"></i>
                    Reviews are collected from verified orders.
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Products: horizontal scroll row --}}
<section id="products" class="pb-10 md:pb-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-3 mb-4">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#E85D85] bg-pink-50 border border-pink-100 px-2.5 py-0.5 rounded-full">Store Products</span>
                <h2 class="text-lg md:text-xl font-bold text-gray-900 mt-1.5">Shop from Your Store</h2>
            </div>
            <a href="#" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-[#E85D85]">
                View all products <i class="fas fa-arrow-right text-[9px]"></i>
            </a>
        </div>

        <div class="relative">
            <div class="flex gap-3 overflow-x-auto snap-x snap-mandatory pb-2 no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
                @for($i = 1; $i <= 8; $i++)
                    <div class="snap-start flex-shrink-0 w-[62%] sm:w-[42%] md:w-[30%] lg:w-[19%] bg-white rounded-2xl border border-pink-100 overflow-hidden shadow-card">
                        <div class="aspect-square bg-gray-100 overflow-hidden">
                            <img src="https://picsum.photos/seed/pvprod{{ $i }}/600/600" alt="Product {{ $i }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-2.5">
                            <div class="text-xs font-semibold text-gray-800 truncate">Sample Product {{ $i }}</div>
                            <div class="flex items-center gap-1 mt-1">
                                <i class="fas fa-star text-amber-400 text-[9px]"></i>
                                <span class="text-[10px] font-semibold text-gray-600">4.{{ 5 + ($i % 5) }}</span>
                            </div>
                            <div class="mt-1.5 text-sm font-extrabold text-gray-900">Rs. {{ number_format(999 + ($i * 250)) }}</div>
                        </div>
                    </div>
                @endfor
            </div>
            <div class="pointer-events-none absolute top-0 right-0 bottom-2 w-10 bg-gradient-to-l from-[#FFF6F0] to-transparent hidden lg:block"></div>
        </div>
    </div>
</section>

{{-- Reviews: last 5 --}}
<section id="reviews" class="pb-10 md:pb-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-4">
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#E85D85] bg-pink-50 border border-pink-100 px-2.5 py-0.5 rounded-full">Store Reviews</span>
            <h2 class="text-lg md:text-xl font-bold text-gray-900 mt-1.5">What customers are saying</h2>
            <p class="text-[11px] text-gray-500 mt-0.5">Last 5 reviews from verified orders — auto-managed.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
            <div class="bg-white rounded-2xl border border-pink-100 p-5 shadow-card lg:sticky lg:top-20">
                <div class="text-center">
                    <div class="text-3xl font-extrabold text-gray-900">4.7</div>
                    <div class="flex items-center justify-center gap-0.5 mt-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-xs text-amber-400"></i>
                        @endfor
                    </div>
                    <div class="text-[11px] text-gray-500 mt-1">Based on 128 reviews</div>
                </div>
                <div class="mt-4 space-y-1.5">
                    @foreach([5=>70,4=>20,3=>6,2=>3,1=>1] as $star=>$pct)
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-semibold text-gray-600 w-2">{{ $star }}</span>
                            <i class="fas fa-star text-amber-400 text-[8px]"></i>
                            <div class="flex-1 h-1.5 rounded-full bg-gray-100 overflow-hidden">
                                <div class="h-full rounded-full brand-gradient" style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="text-[9px] text-gray-400 w-7 text-right">{{ $pct }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2 space-y-3">
                @php
                    $pvReviews = [
                        ['name'=>'Ayesha K.','rating'=>5,'date'=>'12 Dec 2026','product'=>'Embroidered Lawn Suit','comment'=>'Fabric quality is excellent and the embroidery is even better than the pictures. Delivery was quick too.'],
                        ['name'=>'Fatima R.','rating'=>5,'date'=>'28 Nov 2026','product'=>'Luxury Formal Kaftan','comment'=>'Ordered for a wedding and received so many compliments. The finishing is beautiful and true to size.'],
                        ['name'=>'Zainab M.','rating'=>4,'date'=>'15 Nov 2026','product'=>'Printed Chiffon Dupatta','comment'=>'Lovely print and very lightweight. The colour is slightly deeper than the photo but I still liked it.'],
                        ['name'=>'Hira S.','rating'=>5,'date'=>'03 Nov 2026','product'=>'Handmade Khussa','comment'=>'So comfortable and the stitching is neat. Will definitely order another pair.'],
                        ['name'=>'Mariam A.','rating'=>5,'date'=>'22 Oct 2026','product'=>'Velvet Shawl','comment'=>'The velvet is soft and the border work is stunning. Packaging was also very nice.'],
                    ];
                @endphp
                @foreach($pvReviews as $r)
                    <div class="bg-white rounded-2xl border border-pink-100 p-3.5 md:p-4 shadow-card">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-9 h-9 rounded-full brand-gradient-soft border border-pink-100 text-[#E85D85] font-bold text-[10px] flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($r['name'], 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <div class="text-xs font-semibold text-gray-800 truncate">{{ $r['name'] }}</div>
                                    <div class="text-[9px] text-gray-400">{{ $r['date'] }} · Verified order</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-0.5 shrink-0">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-[9px] {{ $i <= $r['rating'] ? 'text-amber-400' : 'text-gray-200' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <div class="mt-2 text-xs text-gray-600 leading-relaxed">{{ $r['comment'] }}</div>
                        <div class="mt-2 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-gray-50 border border-gray-100 text-[9px] font-semibold text-gray-500">
                            <i class="fas fa-box text-[8px]"></i> {{ $r['product'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- FAQs: dynamic --}}
<section id="faqs" class="pb-10 md:pb-14">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-4">
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#E85D85] bg-pink-50 border border-pink-100 px-2.5 py-0.5 rounded-full">FAQs</span>
            <h2 class="text-lg md:text-xl font-bold text-gray-900 mt-1.5">Frequently asked questions</h2>
            <p class="text-[11px] text-gray-500 mt-0.5">Answers added by the store owner.</p>
        </div>

        <div id="pvFaqList" class="space-y-2.5"></div>
        <div id="pvFaqEmpty" class="hidden bg-white rounded-2xl border border-dashed border-pink-200 p-6 text-center">
            <div class="text-2xl text-pink-300 mb-1">💬</div>
            <div class="text-sm font-semibold text-gray-700">No FAQs added yet</div>
            <div class="text-xs text-gray-400 mt-1">Add FAQs from the Store Builder to show them here.</div>
        </div>
    </div>
</section>

{{-- Platform CTA --}}
<section class="pb-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl brand-gradient p-5 md:p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-3 shadow-cardlg">
            <div class="text-white">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/80">Sell on MJ Cheezain</div>
                <h3 class="text-base md:text-lg font-extrabold mt-0.5">Want a store page like this?</h3>
                <p class="text-xs text-white/85 mt-0.5 max-w-xl">Join as a vendor, add your products, and get your own branded store page.</p>
            </div>
            <a href="#" class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-full bg-white text-[#E85D85] text-xs font-bold shrink-0">
                <i class="fas fa-store text-[10px]"></i> Open your store
            </a>
        </div>
    </div>
</section>

{{-- Minimal platform footer for preview --}}
<footer class="bg-white border-t border-pink-100 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-sm font-extrabold text-gray-900">MJ Cheezain</div>
        <div class="text-[10px] text-gray-400 mt-1">© {{ date('Y') }} MJ Cheezain — Platform Footer (managed by platform)</div>
    </div>
</footer>

<script>
(function () {
    'use strict';

    function applyData(data) {
        if (!data || typeof data !== 'object') return;

        var heroImg = document.getElementById('pvHeroImage');
        if (heroImg) heroImg.src = data.heroImage || 'https://picsum.photos/seed/pvhero/1600/720';

        var t = document.getElementById('pvHeroTitle');
        if (t) t.textContent = data.heroTitle || 'Your Store Title';
        var s = document.getElementById('pvHeroSubtitle');
        if (s) s.textContent = data.heroSubtitle || 'Short subtitle describing your store.';

        var about = document.getElementById('pvAbout');
        if (about) about.textContent = data.about || 'About text appears here...';

        renderFaqs(Array.isArray(data.faqs) ? data.faqs : []);
    }

    function renderFaqs(faqs) {
        var list = document.getElementById('pvFaqList');
        var empty = document.getElementById('pvFaqEmpty');
        if (!list) return;
        list.innerHTML = '';

        var filtered = faqs.filter(function (f) { return f && (f.q || f.a); }).slice(0, 5);

        if (filtered.length === 0) {
            if (empty) empty.classList.remove('hidden');
            return;
        }
        if (empty) empty.classList.add('hidden');

        filtered.forEach(function (f) {
            var wrap = document.createElement('div');
            wrap.className = 'bg-white rounded-2xl border border-pink-100 shadow-card overflow-hidden';
            wrap.innerHTML =
                '<button type="button" class="pv-faq-toggle w-full flex items-center justify-between gap-3 px-4 py-3 text-left hover:bg-pink-50/50 transition" aria-expanded="false">' +
                    '<span class="text-xs font-semibold text-gray-800">' + escapeHtml(f.q || 'Question') + '</span>' +
                    '<span class="pv-faq-icon w-7 h-7 rounded-full bg-pink-50 text-[#E85D85] flex items-center justify-center shrink-0 transition-transform duration-200">' +
                        '<i class="fas fa-plus text-[10px]"></i>' +
                    '</span>' +
                '</button>' +
                '<div class="pv-faq-answer hidden px-4 pb-3 -mt-0.5">' +
                    '<p class="text-xs text-gray-600 leading-relaxed border-t border-pink-50 pt-2.5">' + escapeHtml(f.a || '') + '</p>' +
                '</div>';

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

    function escapeHtml(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    window.addEventListener('message', function (ev) {
        if (!ev.data || typeof ev.data !== 'object') return;
        if (ev.data.type === 'store-preview-update' && ev.data.data) {
            applyData(ev.data.data);
        }
    });

    if (window.parent && window.parent !== window) {
        window.parent.postMessage({ type: 'store-preview-ready' }, '*');
    }
})();
</script>
</body>
</html>