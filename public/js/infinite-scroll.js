/**
 * Infinite scroll — approved products, infinite cycle with fresh shuffle.
 * - Batched load (12 per fetch)
 * - Cycle restart (naya seed → naya shuffle → dobara shuru, kabhi khatam nahi)
 * - Auto-chain: agar sentinel visible reh jaye (jaise last batch ke baad),
 *   agla fetch khud trigger hota hai — scrolling kabhi rukti nahi
 * - Scroll listener belt-and-suspenders (sab browsers ke liye, sirf purane ke liye nahi)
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

        if (!container || !sentinel) {
            console.warn('[infinite] missing container/sentinel', containerId, sentinelId);
            return;
        }

        console.log('[infinite] init', { apiUrl, category, batchSize });

        const state = {
            loading:  false,
            offset:   0,
            seed:     0,
            total:    0,
            rendered: 0,
            cycle:    0,
            stopped:  false,   // only true on hard failure with zero products
        };

        // Guard against runaway auto-chain loops (safety net)
        let chainGuard = 0;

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

        function sentinelVisible() {
            const rect = sentinel.getBoundingClientRect();
            return rect.top < (window.innerHeight + 300) && rect.bottom > 0;
        }

        async function fetchBatch() {
            if (state.loading || state.stopped) return;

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
                const dataLen = (json.data || []).length;

                console.log('[infinite] batch', {
                    offset_before: state.offset,
                    seed_before:   state.seed,
                    items:         dataLen,
                    total:         json.total,
                    next_offset:   json.next_offset,
                    next_seed:     json.next_seed,
                    cycle_complete: json.cycle_complete,
                });

                if (state.rendered === 0 && state.offset === 0) {
                    container.innerHTML = '';
                }

                appendBatch(json.data || [], json.images || {});

                state.total  = json.total || 0;
                state.seed   = json.next_seed || 0;
                state.offset = json.next_offset || 0;

                if (json.cycle_complete) {
                    state.cycle += 1;
                    console.log('[infinite] ✓ cycle ' + state.cycle + ' complete — new seed ' + state.seed);
                }

                // Only stop if server literally has zero products
                if (state.rendered === 0 && dataLen === 0) {
                    state.stopped = true;
                    console.warn('[infinite] no products — stopped');
                }
            } catch (err) {
                console.error('[infinite] fetch failed', err);
                if (state.rendered === 0) {
                    container.innerHTML =
                        '<div class="col-span-full text-center py-8 text-gray-400">' +
                        'Failed to load products. Scroll to retry.</div>';
                }
            } finally {
                state.loading = false;
                if (loader) loader.classList.add('hidden');

                // ────────────────────────────────────────────────────
                // THE FIX: auto-chain if sentinel is STILL visible.
                // This is what makes the cycle loop actually restart:
                // after the last batch of a cycle, sentinel stays in
                // view, IntersectionObserver doesn't re-fire, so we
                // trigger the next fetch ourselves.
                // ────────────────────────────────────────────────────
                if (!state.stopped && sentinelVisible()) {
                    chainGuard += 1;
                    if (chainGuard <= 50) {   // safety: max 50 chained fetches
                        setTimeout(fetchBatch, 120);
                    } else {
                        console.warn('[infinite] chain guard tripped — pausing until user scrolls');
                    }
                } else {
                    chainGuard = 0;
                }
            }
        }

        // Reset chain guard on genuine user scroll (they're back in control)
        window.addEventListener('scroll', function () {
            chainGuard = 0;
        }, { passive: true });

        // ── 1. First batch — auto load immediately ─────────────────
        fetchBatch();

        // ── 2. IntersectionObserver — primary trigger ─────────────
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) fetchBatch();
                });
            }, { rootMargin: '300px 0px' });
            observer.observe(sentinel);
            console.log('[infinite] observer attached');
        }

        // ── 3. Scroll listener — fallback for EVERY browser ───────
        // (previously this only ran when IntersectionObserver was
        // missing; now it runs always as belt-and-suspenders)
        let ticking = false;
        window.addEventListener('scroll', function () {
            if (ticking || state.loading || state.stopped) return;
            ticking = true;
            requestAnimationFrame(function () {
                if (sentinelVisible()) fetchBatch();
                ticking = false;
            });
        }, { passive: true });
    }

    window.initInfiniteScroll = init;
})();