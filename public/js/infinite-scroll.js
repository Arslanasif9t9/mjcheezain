/**
 * Infinite scroll — approved products, infinite cycle with fresh shuffle.
 *
 * Added: pause/resume near footer so users can actually reach the footer.
 * - Pauses automatically when footer is within ~300px below viewport
 * - Resumes automatically when user scrolls back up (footer > 800px away)
 * - Scroll-to-bottom button pauses + smooth-scrolls to footer
 * - "Load More Products" button appears while paused
 */
(function () {
    'use strict';

    function init(opts) {
        const containerId        = opts.containerId;
        const sentinelId         = opts.sentinelId;
        const loaderId           = opts.loaderId;
        const pausedContainerId  = opts.pausedContainerId;
        const loadMoreBtnId      = opts.loadMoreBtnId;
        const apiUrl             = opts.apiUrl || '/api/products/scroll';
        const category           = opts.category || '';
        const batchSize          = parseInt(opts.batchSize, 10) || 12;

        const container        = document.getElementById(containerId);
        const sentinel         = document.getElementById(sentinelId);
        const loader           = document.getElementById(loaderId);
        const pausedContainer  = pausedContainerId ? document.getElementById(pausedContainerId) : null;
        const loadMoreBtn      = loadMoreBtnId ? document.getElementById(loadMoreBtnId) : null;

        if (!container || !sentinel) {
            console.warn('[infinite] missing container/sentinel', containerId, sentinelId);
            return;
        }

        const state = {
            loading:  false,
            offset:   0,
            seed:     0,
            total:    0,
            rendered: 0,
            cycle:    0,
            stopped:  false,
        };

        let paused = false;
        let chainGuard = 0;
        let suppressAutoChain = false;
        let programmaticScroll = false;
        let programmaticScrollTimer = null;

        /* ---------- helpers ---------- */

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

        /* ---------- pause / resume ---------- */

        function pause(reason) {
            if (paused) return;
            paused = true;
            if (loader) loader.classList.add('hidden');
            if (pausedContainer) pausedContainer.classList.remove('hidden');
            console.log('[infinite] paused:', reason);
        }

        function resume(reason) {
            if (!paused) return;
            paused = false;
            if (pausedContainer) pausedContainer.classList.add('hidden');
            console.log('[infinite] resumed:', reason);
            if (sentinelVisible() && !state.loading && !state.stopped) {
                fetchBatch();
            }
        }

        function isPaused() {
            return paused;
        }

        function scrollToBottomWithPause() {
            programmaticScroll = true;
            pause('button');
            window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'smooth' });
            // safety: clear programmatic flag after 2s in case scroll events stop early
            clearTimeout(programmaticScrollTimer);
            programmaticScrollTimer = setTimeout(function () {
                programmaticScroll = false;
            }, 2000);
        }

        /* ---------- footer proximity check ---------- */

        function checkFooterProximity() {
            const footer = document.querySelector('footer');
            if (!footer) return;
            const rect = footer.getBoundingClientRect();
            const vh = window.innerHeight || document.documentElement.clientHeight;

            const near = rect.top <= vh + 300;
            const far  = rect.top >  vh + 800;

            if (near && !paused) {
                pause('footer-near');
            } else if (far && paused && !programmaticScroll) {
                resume('footer-far');
            }
        }

        /* ---------- fetch batch ---------- */

        async function fetchBatch() {
            if (state.loading || state.stopped || paused) return;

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

                if (state.rendered === 0 && state.offset === 0) {
                    container.innerHTML = '';
                }

                appendBatch(json.data || [], json.images || {});

                state.total  = json.total || 0;
                state.seed   = json.next_seed || 0;
                state.offset = json.next_offset || 0;

                if (json.cycle_complete) {
                    state.cycle += 1;
                }

                if (state.rendered === 0 && dataLen === 0) {
                    state.stopped = true;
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

                if (!suppressAutoChain && !paused && !state.stopped && sentinelVisible()) {
                    chainGuard += 1;
                    if (chainGuard <= 50) {
                        setTimeout(fetchBatch, 120);
                    } else {
                        chainGuard = 0;
                    }
                } else {
                    chainGuard = 0;
                }
            }
        }

        function loadMoreManually() {
            if (state.loading || state.stopped) return;
            const wasPaused = paused;
            paused = false;
            suppressAutoChain = true;
            if (pausedContainer) pausedContainer.classList.add('hidden');

            fetchBatch().then(function () {
                suppressAutoChain = false;
                if (wasPaused) {
                    pause('manual-after-load');
                }
            });
        }

        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', loadMoreManually);
        }

        /* ---------- listeners ---------- */

        // Scroll: reset chain guard, handle programmatic flag, check footer, trigger fetch
        let ticking = false;
        window.addEventListener('scroll', function () {
            chainGuard = 0;

            if (programmaticScroll) {
                clearTimeout(programmaticScrollTimer);
                programmaticScrollTimer = setTimeout(function () {
                    programmaticScroll = false;
                }, 150);
            }

            checkFooterProximity();

            if (ticking || state.loading || state.stopped || paused) return;
            ticking = true;
            requestAnimationFrame(function () {
                if (!paused && sentinelVisible()) fetchBatch();
                ticking = false;
            });
        }, { passive: true });

        // IntersectionObserver
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting && !paused) fetchBatch();
                });
            }, { rootMargin: '300px 0px' });
            observer.observe(sentinel);
        }

        // Expose controller for layout buttons
        window.infiniteScrollController = {
            pause: pause,
            resume: resume,
            isPaused: isPaused,
            loadMore: loadMoreManually,
            scrollToBottomWithPause: scrollToBottomWithPause,
        };

        /* ---------- initial load ---------- */
        fetchBatch();
        // Also check footer proximity on first paint (delayed so layout settles)
        setTimeout(checkFooterProximity, 400);
    }

    window.initInfiniteScroll = init;
})();