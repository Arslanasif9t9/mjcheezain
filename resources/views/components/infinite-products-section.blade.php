@props([
    'title'     => 'Keep Exploring — All Products',
    'category'  => '',
    'apiUrl'    => '/api/products/scroll',
    'batchSize' => 12,
])

<section
    id="infinite-products-section"
    class="py-5 sm:py-8 px-2 sm:px-6 lg:px-8 mx-auto bg-white rounded-2xl shadow-sm relative overflow-hidden my-6"
    data-api-url="{{ $apiUrl }}"
    data-category="{{ $category }}"
    data-batch-size="{{ $batchSize }}"
>
    <div class="absolute top-0 left-0 w-full h-[3px]" style="background: linear-gradient(to right, #FF7DA0, #FFC275);"></div>

    <div class="text-center mb-4 sm:mb-6 px-2">
        <span class="section-kicker justify-center">MJ Cheezain</span>
        <h2 class="font-serif text-2xl sm:text-4xl font-extrabold text-gray-900 mb-2">{{ $title }}</h2>
        <div class="brand-divider"></div>
    </div>

    <div id="infinite-products-grid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
        <div class="skeleton-shimmer rounded-2xl h-64"></div>
        <div class="skeleton-shimmer rounded-2xl h-64"></div>
        <div class="skeleton-shimmer rounded-2xl h-64 hidden sm:block"></div>
        <div class="skeleton-shimmer rounded-2xl h-64 hidden lg:block"></div>
    </div>

    <div id="infinite-products-loader" class="hidden flex justify-center py-6">
        <div class="w-8 h-8 border-4 border-pink-200 border-t-pink-500 rounded-full animate-spin"></div>
    </div>

    <!-- Shown when infinite scroll is paused (near footer) so user can explicitly load more -->
    <div id="infinite-products-paused" class="hidden text-center py-4">
        <button id="infinite-load-more-btn" class="px-6 py-2.5 rounded-full text-white font-semibold text-sm transition duration-300 hover:opacity-90"
                style="background: linear-gradient(115deg, #FF7DA0 0%, #FFC275 100%); box-shadow: 0 4px 14px rgba(255,125,160,0.35);">
            Load More Products
        </button>
    </div>

    <div id="infinite-products-sentinel" class="h-2"></div>
</section>

@once
    <script src="{{ asset('js/infinite-scroll.js') }}?v={{ @filemtime(public_path('js/infinite-scroll.js')) ?: 1 }}"></script>
    <script>
        (function () {
            function init() {
                const section = document.getElementById('infinite-products-section');
                if (!section || !window.initInfiniteScroll) return;
                window.initInfiniteScroll({
                    containerId:       'infinite-products-grid',
                    sentinelId:        'infinite-products-sentinel',
                    loaderId:          'infinite-products-loader',
                    pausedContainerId: 'infinite-products-paused',
                    loadMoreBtnId:     'infinite-load-more-btn',
                    apiUrl:            section.dataset.apiUrl,
                    category:          section.dataset.category,
                    batchSize:         parseInt(section.dataset.batchSize, 10) || 12,
                });
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
        })();
    </script>
@endonce