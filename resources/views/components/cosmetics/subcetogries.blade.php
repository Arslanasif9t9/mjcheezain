@php
    // Beauty categories jo admin ne cosmetics ke liye flag ki hain aur jin mein products bhi hain
    $cosmeticCategories = \App\Support\CategoryCatalog::forCosmeticsStocked();
    $beautyCatNames = $cosmeticCategories->pluck('name')->values()->all();
@endphp

<section id="cosmetics-category-section" class="py-12 px-4 sm:px-6 lg:px-8 mx-auto" style="max-width: 100vw">
    <div class="mx-auto text-center">

        <!-- Heading -->
        <h2 class="font-serif text-3xl md:text-5xl font-extrabold text-gray-900 mb-2">
            Shop by Beauty Category
        </h2>

        <!-- Subtitle -->
        <p class="text-sm sm:text-lg text-gray-600 mb-8 sm:mb-12">
            MJ Whitening Cream — soft, smooth, and naturally bright skin
        </p>

        <style>
            .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
            .scrollbar-none::-webkit-scrollbar { display: none; }
        </style>

        <div id="cosmetics-products-section" class="relative">

            <!-- Scroll Buttons -->
            <button id="cosmetics-scroll-left"
                    class="absolute left-1 sm:left-2 top-1/2 transform -translate-y-1/2 bg-white/90 hover:bg-white shadow-md rounded-full p-2 z-10 hidden" aria-label="Scroll left">
                &#10094;
            </button>
            <button id="cosmetics-scroll-right"
                    class="absolute right-1 sm:right-2 top-1/2 transform -translate-y-1/2 bg-white/90 hover:bg-white shadow-md rounded-full p-2 z-10 hidden" aria-label="Scroll right">
                &#10095;
            </button>

            <!-- Products Slider -->
            <div id="cosmetics-scroll-wrapper" class="overflow-x-auto scroll-smooth scrollbar-none snap-x snap-mandatory pb-2">
                <div id="cosmetics-product-grid" class="flex gap-2 sm:gap-6 w-max">
                    <!-- Skeleton placeholders -->
                    <div class="skeleton-shimmer rounded-xl h-56 sm:h-72 w-[47vw] sm:w-56 md:w-64 flex-shrink-0"></div>
                    <div class="skeleton-shimmer rounded-xl h-56 sm:h-72 w-[47vw] sm:w-56 md:w-64 flex-shrink-0"></div>
                    <div class="skeleton-shimmer rounded-xl h-56 sm:h-72 w-[47vw] sm:w-56 md:w-64 flex-shrink-0 hidden sm:block"></div>
                    <div class="skeleton-shimmer rounded-xl h-56 sm:h-72 w-[47vw] sm:w-56 md:w-64 flex-shrink-0 hidden lg:block"></div>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const beautyCategories = @json($beautyCatNames);
    const section = document.getElementById('cosmetics-category-section');
    const wrapper = document.getElementById('cosmetics-scroll-wrapper');
    const grid = document.getElementById('cosmetics-product-grid');
    const leftBtn = document.getElementById('cosmetics-scroll-left');
    const rightBtn = document.getElementById('cosmetics-scroll-right');

    if (!grid || !wrapper) return;

    async function fetchCategory(name) {
        try {
            const res = await fetch(`/products/category?name=${encodeURIComponent(name)}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return { data: [], images: {} };
            return await res.json();
        } catch (e) {
            return { data: [], images: {} };
        }
    }

    function updateButtons() {
        if (!wrapper) return;
        const maxScroll = wrapper.scrollWidth - wrapper.clientWidth;
        leftBtn.classList.toggle('hidden', wrapper.scrollLeft <= 0);
        rightBtn.classList.toggle('hidden', wrapper.scrollLeft >= maxScroll - 5);
    }

    if (leftBtn && rightBtn) {
        leftBtn.addEventListener('click', () => {
            wrapper.scrollBy({ left: -wrapper.clientWidth, behavior: 'smooth' });
            setTimeout(updateButtons, 400);
        });
        rightBtn.addEventListener('click', () => {
            wrapper.scrollBy({ left: wrapper.clientWidth, behavior: 'smooth' });
            setTimeout(updateButtons, 400);
        });
        wrapper.addEventListener('scroll', updateButtons);
        window.addEventListener('resize', updateButtons);
    }

    (async function loadAll() {
        if (!beautyCategories.length) {
            if (section) section.classList.add('hidden');
            return;
        }

        const results = await Promise.all(beautyCategories.map(fetchCategory));

        let products = [];
        let images = {};
        const seen = new Set();

        results.forEach(r => {
            (r.data || []).forEach(p => {
                if (!seen.has(p.id)) {
                    seen.add(p.id);
                    products.push(p);
                }
            });
            if (r.images) Object.assign(images, r.images);
        });

        if (!products.length) {
            if (section) section.classList.add('hidden');
            return;
        }

        const maxProducts = 12;
        const fragment = document.createDocumentFragment();

        products.slice(0, maxProducts).forEach(product => {
            const productImages = images[product.id];
            const hasImage = productImages && productImages.length > 0 && productImages[0].image_path;
            const imgUrl = hasImage
                ? `/storage/vendor/products/images/${productImages[0].image_path}`
                : (product.mock_image_url || `/img/default_img.png`);

            if (typeof window.buildProductCard === 'function') {
                const card = window.buildProductCard(product, imgUrl, 'slider');
                fragment.appendChild(card);
            }
        });

        grid.innerHTML = '';
        grid.appendChild(fragment);

        updateButtons();
        const observer = new MutationObserver(updateButtons);
        observer.observe(grid, { childList: true, subtree: true });
    })();
});
</script>