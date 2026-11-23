/**
 * Shared infinite scroll for the "All Products" section.
 * Used by:
 *   - Home page (via <x-infinite-products-section />)
 *   - Product listing page (product-list.blade.php)
 *
 * Algorithm:
 *   - Server returns approved products in shuffled batches of 12
 *   - Client appends them as user scrolls
 *   - When cycle completes (all products shown once), server sends
 *     a new next_seed → client resets offset=0 → fresh shuffle
 *   - Infinite loop, no repeat within a cycle, new order per cycle
 */
(function () {
    'use strict';

    function init(opts) {
        const containerId = opts.containerId;
        const sentinelId  = opts.sentinelId;
        const loaderId    = opts.loaderId;
        const apiUrl      = opts.apiUrl || '/api/products/scroll';
        const category    = opts.category || '';
        const batchSize   = parseInt(opts.batchSize, 10) || 12;

        const container = document.getElementById(containerId);
        const sentinel  = document.getElementById(sentinelId);
        const loader    = document.getElementById(loaderId);
        if (!container || !sentinel) return;

        const state = {
            loading:       false,
            offset:        0,
            seed:          0,
            total:         0,
            rendered:      0,
            exhausted:     false,
        };

        function buildCard(product, images) {
            const productImages = images[product.id];
            const hasImage = productImages && productImages.length > 0 && productImages[0].image_path;
            const imgUrl = hasImage
                ? '/storage/vendor/products/images/' + productImages[0].image_path
                : '/img/default_img.png';
            return window.buildProductCard(product, imgUrl, 'grid');
        }

        function appendBatch(products, images) {
            if (!products.length) return;
            const fragment = document.createDocumentFragment();
            products.forEach(function (p) {
                fragment.appendChild(buildCard(p, images));
            });
            container.appendChild(fragment);
            state.rendered += products.length;
        }

        async function fetchBatch() {
            if (state.loading || state.exhausted) return;
            state.loading = true;
            if (loader) loader.classList.remove('hidden');

            try {
                const params = new URLSearchParams({
                    seed:   String(state.seed || 0),
                    offset: String(state.offset),
                    limit:  String(batchSize),
                });
                if (category) params.set('category', category);

                const res = await fetch(apiUrl + '?' + params.toString(), {
                    headers: { 'Accept': 'application/json' },
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);

                const json = await res.json();

                // First batch → clear skeletons
                if (state.rendered === 0 && state.offset === 0) {
                    container.innerHTML = '';
                }

                appendBatch(json.data || [], json.images || {});

                state.total      = json.total || 0;
                state.seed       = json.next_seed || 0;
                state.offset     = json.next_offset || 0;

                // If server says no more products exist (empty category)
                if (state.rendered === 0 && (!json.data || json.data.length === 0)) {
                    state.exhausted = true;
                }
            } catch (err) {
                console.error('[infinite-scroll] fetch failed', err);
                if (state.rendered === 0) {
                    container.innerHTML =
                        '<div class="col-span-full text-center py-8 text-gray-400">' +
                        'Failed to load products. Scroll to retry.</div>';
                }
            } finally {
                state.loading = false;
                if (loader) loader.classList.add('hidden');
            }
        }

        // First batch
        fetchBatch();

        // IntersectionObserver — 300px pre-load
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) fetchBatch();
                });
            }, { rootMargin: '300px 0px' });
            observer.observe(sentinel);
        } else {
            // Fallback for ancient browsers
            let ticking = false;
            window.addEventListener('scroll', function () {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(function () {
                    if (sentinel.getBoundingClientRect().top < window.innerHeight + 300) {
                        fetchBatch();
                    }
                    ticking = false;
                });
            }, { passive: true });
        }
    }

    window.initInfiniteScroll = init;
})();