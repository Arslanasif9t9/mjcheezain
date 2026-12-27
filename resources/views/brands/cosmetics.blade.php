@extends('layouts.structure')
@section('title', 'Cosmetics')

@section('style')
<style>
    .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
    .scrollbar-none::-webkit-scrollbar { display: none; }

    /* ===== Marquee: Free Home Delivery & MJ Strip (Website Theme) ===== */
    .mj-marquee-wrap {
        background: linear-gradient(115deg, #FF7DA0 0%, #FFC275 100%);
        overflow: hidden;
        position: relative;
        width: 100%;
    }
    .mj-marquee-track {
        display: flex;
        width: max-content;
        animation: mj-marquee 32s linear infinite;
        will-change: transform;
    }
    .mj-marquee-track.mj-marquee-fast {
        animation-duration: 24s;
    }
    @keyframes mj-marquee {
        from { transform: translateX(0); }
        to   { transform: translateX(-50%); }
    }
    .mj-marquee-wrap:hover .mj-marquee-track { animation-play-state: paused; }
    .mj-marquee-item {
        flex-shrink: 0;
        padding: 0.8rem 1.9rem;
        font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
        font-size: 0.78rem;
        letter-spacing: 0.16em;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
        text-shadow: 0 1px 3px rgba(232, 93, 133, 0.35);
    }
    .mj-marquee-item .mj-marquee-icon { font-size: 1.05em; line-height: 1; }
    .mj-marquee-item.mj-brand-only {
        padding: 0.65rem 2.4rem;
        font-size: 1rem;
        letter-spacing: 0.28em;
    }
    @media (min-width: 640px) {
        .mj-marquee-item { font-size: 0.9rem; padding: 1rem 2.4rem; }
        .mj-marquee-item.mj-brand-only { padding: 0.8rem 3rem; font-size: 1.15rem; }
    }

    /* ===== Scroll Reveal ===== */
    .promo-reveal {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.85s cubic-bezier(0.22, 0.61, 0.36, 1),
                    transform 0.85s cubic-bezier(0.22, 0.61, 0.36, 1);
    }
    .promo-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* ===== Two Alternating Promo Images ===== */
    .promo-section {
        width: 100%;
        overflow: hidden;
        box-sizing: border-box;
    }
    .promo-wrap {
        max-width: 1024px;
        margin: 0 auto;
        padding: 24px 16px 8px; /* Bottom padding reduced */
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        gap: 24px;
    }
    .promo-row {
        display: flex;
        align-items: center;
        width: 100%;
    }
    .promo-row-1 { justify-content: flex-start; }
    .promo-row-2 { justify-content: flex-end; }
    .promo-img-wrap {
        width: 86%;
        flex-shrink: 0;
        box-sizing: border-box;
    }
    .promo-empty-side { display: none; }

    .promo-img-card {
        position: relative;
        width: 100%;
        height: 0;
        padding-bottom: 64%;
        border-radius: 1.25rem;
        overflow: hidden;
        box-shadow: 0 16px 36px -12px rgba(232, 93, 133, 0.48),
                    0 0 0 1px rgba(255, 194, 117, 0.35) inset;
        transition: transform 0.55s cubic-bezier(0.22, 0.61, 0.36, 1),
                    box-shadow 0.55s ease;
    }
    .promo-img-card img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.7s cubic-bezier(0.22, 0.61, 0.36, 1);
    }
    .promo-tilt-left { transform: rotate(-2.5deg); }
    .promo-tilt-right { transform: rotate(2.5deg); }
    .promo-tilt-left:hover {
        transform: rotate(-2.5deg) scale(1.04);
        box-shadow: 0 22px 46px -12px rgba(232, 93, 133, 0.62),
                    0 0 0 1px rgba(255, 194, 117, 0.55) inset;
    }
    .promo-tilt-right:hover {
        transform: rotate(2.5deg) scale(1.04);
        box-shadow: 0 22px 46px -12px rgba(232, 93, 133, 0.62),
                    0 0 0 1px rgba(255, 194, 117, 0.55) inset;
    }
    .promo-img-card:hover img { transform: scale(1.08); }

    .promo-blob {
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 125, 160, 0.32) 0%, rgba(255, 194, 117, 0.16) 45%, transparent 72%);
        filter: blur(28px);
        animation: blobBreathe 4.5s ease-in-out infinite;
    }
    @keyframes blobBreathe {
        0%, 100% { transform: scale(1); opacity: 0.75; }
        50%      { transform: scale(1.12); opacity: 1; }
    }

    @media (min-width: 768px) {
        .promo-wrap { max-width: 1200px; padding: 36px 24px 12px; gap: 36px; }
        .promo-row {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 28px;
            align-items: center;
        }
        .promo-row-2 {
            grid-template-columns: 0.85fr 1.15fr;
        }
        .promo-row-1, .promo-row-2 { justify-content: initial; }
        .promo-img-wrap { width: 100%; }
        .promo-img-card { padding-bottom: 68%; }
        .promo-empty-side {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
        }
        .promo-tilt-left { transform: rotate(-3deg); }
        .promo-tilt-right { transform: rotate(3deg); }
        .promo-tilt-left:hover { transform: rotate(-3deg) scale(1.04); }
        .promo-tilt-right:hover { transform: rotate(3deg) scale(1.04); }
    }

    /* ===== Reviews Wheel ===== */
    .rw-fullbleed {
        width: 100vw;
        margin-left: calc(50% - 50vw);
        margin-right: calc(50% - 50vw);
        background: linear-gradient(180deg, #FFF5F8 0%, #FFEFE3 100%);
        overflow: hidden;
        box-sizing: border-box;
        padding: 18px 0 36px; /* Top padding reduced to sit closer to MJ strip */
    }
    .rw-inner {
        display: block;
        width: 100%;
        max-width: 1040px;
        margin: 0 auto;
        padding: 0 16px;
        box-sizing: border-box;
    }
    .rw-heading {
        font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(1.5rem, 6vw, 2.3rem);
        line-height: 1.15;
        color: #E85D85;
        text-align: center;
        margin: 0;
        padding: 0 0.8rem;
    }
    .rw-sub {
        color: #94A3B8;
        text-align: center;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        font-size: 0.85rem;
        padding: 0.35rem 0.8rem 0.8rem;
    }
    .rw-stage {
        position: relative;
        width: 100%;
        overflow: hidden;
        touch-action: pan-y;
        cursor: grab;
        user-select: none;
        -webkit-user-select: none;
        outline-offset: -4px;
    }
    .rw-stage:active { cursor: grabbing; }
    .rw-wheel, .rw-hub { position: absolute; border-radius: 50%; }
    .rw-wheel {
        background: repeating-conic-gradient(#FFC275 0 10deg, #FFE0B3 10deg 20deg);
        box-shadow: 0 0 0 9px #FFFFFF, 0 0 40px rgba(255, 194, 117, 0.55);
    }
    .rw-wheel i { position: absolute; inset: 0; }
    .rw-wheel i:after {
        content: "";
        position: absolute;
        top: 8px;
        left: calc(50% - 6px);
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #FFFFFF;
    }
    .rw-hub {
        background: #FFF8F0;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 9%;
        color: #E85D85;
        text-align: center;
        box-shadow: 0 8px 24px rgba(232, 93, 133, 0.25);
    }
    .rw-hub b {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 1.2rem;
        color: #E85D85;
    }
    .rw-hub span {
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        font-size: 0.75rem;
        opacity: 0.75;
        color: #E85D85;
    }
    .rw-card {
        position: absolute;
        top: 0;
        left: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.6em;
        padding: 1.1em;
        text-align: center;
        background: #ffffff;
        color: #2B2130;
        border-radius: 1.5em;
        box-shadow: 0 14px 28px rgba(232, 93, 133, 0.3);
        will-change: transform;
        font-family: 'Poppins', sans-serif;
        box-sizing: border-box;
    }
    .rw-avatar {
        width: 3.8em;
        height: 3.8em;
        flex: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 1em;
        border: 0.22em solid #ffffff;
        box-shadow: 0 0 0 0.15em #FFC275;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-color: #FF7DA0;
        overflow: hidden;
    }
    .rw-stars {
        color: #FFB800;
        font-size: 1.5em;
        letter-spacing: 0.06em;
        white-space: nowrap;
    }
    .rw-stars span { display: inline-block; }
    .rw-stars .off { color: #E5E7EB; }
    .rw-card p {
        font-size: 1em;
        line-height: 1.45;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 5;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .rw-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 1.1em;
    }
    .rw-city {
        font-size: 0.78em;
        color: #94A3B8;
        margin-top: -0.7em;
    }
    .rw-card.is-front .rw-stars span {
        animation: rwPop 0.45s backwards;
        animation-delay: calc(var(--i) * 70ms);
    }
    @keyframes rwPop {
        from { transform: scale(0) rotate(-90deg); }
        70%  { transform: scale(1.35); }
    }

    @media (min-width: 768px) {
        .rw-hub b { font-size: 1.55rem; }
        .rw-hub span { font-size: 0.95rem; }
        .rw-wheel i:after { top: 10px; left: calc(50% - 7px); width: 14px; height: 14px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .mj-marquee-track { animation: none; }
        .promo-reveal { opacity: 1; transform: none; transition: none; }
        .promo-blob { animation: none; }
        .rw-card.is-front .rw-stars span { animation: none; }
    }
</style>
@endsection

@section('body')
    <x-cosmetics.transparent-header :user="$user ?? null" :vendor="$vendor ?? null" :profile="$profile ?? null" :dashboardPage="$dashboardPage ?? null" :imgPath="$imgPath ?? null" />
    <main id="main">
        <x-cosmetics.hero-video />

        {{-- Marquee: Free Home Delivery --}}
        @php $marqueeRepeats = 12; @endphp
        <div class="mj-marquee-wrap" role="region" aria-label="Free home delivery">
            <div class="mj-marquee-track" aria-hidden="true">
                @for ($i = 0; $i < $marqueeRepeats * 2; $i++)
                    <span class="mj-marquee-item">
                        <span class="mj-marquee-icon" aria-hidden="true">🚚</span>
                        <span>Free Home Delivery</span>
                    </span>
                @endfor
            </div>
        </div>

        <x-cosmetics.subcetogries />

        {{-- Category filter chips (commented out as before) --}}
        @php $chipCategories = \App\Support\CategoryCatalog::forCosmetics(); @endphp

        {{-- Two Alternating Promo Images --}}
        <section class="promo-section" style="max-width: 100vw" aria-label="Featured cosmetics highlights">
            <div class="promo-wrap">
                <div class="promo-row promo-row-1">
                    <div class="promo-reveal promo-img-wrap">
                        <div class="promo-img-card promo-tilt-left">
                            <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=800&q=80"
                                 alt="Cosmetics collection" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="promo-empty-side">
                        <div class="promo-blob"></div>
                    </div>
                </div>

                <div class="promo-row promo-row-2">
                    <div class="promo-empty-side">
                        <div class="promo-blob"></div>
                    </div>
                    <div class="promo-reveal promo-img-wrap">
                        <div class="promo-img-card promo-tilt-right">
                            <img src="https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=800&q=90"
                                 alt="Skincare essentials" loading="lazy" decoding="async">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- NEW: MJ Brand Marquee Strip (Between Promo Images & Reviews) --}}
        <div class="mj-marquee-wrap" role="region" aria-label="MJ Brand Strip">
            <div class="mj-marquee-track mj-marquee-fast" aria-hidden="true">
                @for ($i = 0; $i < 40; $i++)
                    <span class="mj-marquee-item mj-brand-only">
                        <span>MJ</span>
                    </span>
                @endfor
            </div>
        </div>

        {{-- Customer Reviews Wheel --}}
        <section class="rw-fullbleed" style="max-width: 100vw" aria-label="Customer reviews">
            <div class="rw-inner">
                <h2 class="rw-heading">Customer Reviews</h2>
                <div class="rw-sub">Swipe or drag to explore</div>
                <div class="rw-stage" tabindex="0" aria-label="Review wheel — swipe, drag, or use arrow keys">
                    <div class="rw-wheel"></div>
                    <div class="rw-hub"><b>Happy Customers</b><span>Every turn, a new story</span></div>
                </div>
            </div>
        </section>
    </main>
    <x-footer />

    <script src="{{ asset('js/search.js') }}?v={{ @filemtime(public_path('js/search.js')) ?: 1 }}"></script>
    <script src="{{ asset('js/product-card.js') }}?v={{ @filemtime(public_path('js/product-card.js')) ?: 1 }}"></script>
    <script src="{{ asset('js/category_fetch.js') }}?v={{ @filemtime(public_path('js/category_fetch.js')) ?: 1 }}"></script>

    <script>
        // Scroll reveal for promo images
        (function () {
            const els = document.querySelectorAll('.promo-reveal');
            if (!els.length) return;
            if (!('IntersectionObserver' in window)) {
                els.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });
            els.forEach(el => io.observe(el));
        })();

        // Reviews Wheel
        (function () {
            const reviews = [
                { name: "Ayesha Khan", city: "Lahore", stars: 5, text: "Great service! Order arrived on time and the packing was amazing.", img: "https://randomuser.me/api/portraits/women/44.jpg" },
                { name: "Bilal Ahmed", city: "Karachi", stars: 5, text: "Quality was better than expected. Will definitely order again.", img: "https://randomuser.me/api/portraits/men/32.jpg" },
                { name: "Sana Malik", city: "Islamabad", stars: 5, text: "Loved the products! Everything looks and feels premium.", img: "https://randomuser.me/api/portraits/women/65.jpg" },
                { name: "Imran Ali", city: "Multan", stars: 4, text: "Delivery was slightly delayed but the item is fantastic.", img: "https://randomuser.me/api/portraits/men/45.jpg" },
                { name: "Hira Fatima", city: "Rawalpindi", stars: 5, text: "Excellent customer support. Replied to every question quickly.", img: "https://randomuser.me/api/portraits/women/68.jpg" },
                { name: "Usman Tariq", city: "Faisalabad", stars: 5, text: "Worth every rupee! Friends keep asking where I bought from.", img: "https://randomuser.me/api/portraits/men/22.jpg" }
            ];

            const $ = s => document.querySelector(s);
            const stage = $(".rw-stage"), wheel = $(".rw-wheel"), hub = $(".rw-hub");
            if (!stage) return;

            const N = reviews.length, SLOTS = 7;
            let STEP = 34 * Math.PI / 180;
            const mod = (a, b) => ((a % b) + b) % b;
            const calm = matchMedia("(prefers-reduced-motion: reduce)").matches;
            const colors = ["#FF7DA0", "#E85D85", "#FFC275", "#FF9DB8", "#F5A76C"];

            for (let i = 0; i < 24; i++) {
                const dot = document.createElement("i");
                dot.style.transform = `rotate(${i * 15}deg)`;
                wheel.append(dot);
            }

            const cards = Array.from({ length: SLOTS }, () => {
                const el = document.createElement("article");
                el.className = "rw-card";
                el.innerHTML = '<div class="rw-avatar"></div><div class="rw-stars"></div><p></p><div class="rw-name"></div><div class="rw-city"></div>';
                stage.append(el);
                return el;
            });

            function fill(el, k) {
                const r = reviews[mod(k, N)], q = s => el.querySelector(s);
                el.dataset.k = k;

                const av = q(".rw-avatar");
                if (r.img) {
                    av.textContent = "";
                    av.style.backgroundImage = `url("${r.img}")`;
                    av.style.backgroundColor = colors[mod(k, N) % colors.length];
                } else {
                    av.style.backgroundImage = "";
                    av.textContent = r.name.split(" ").map(w => w[0]).join("").slice(0, 2);
                    av.style.backgroundColor = colors[mod(k, N) % colors.length];
                }

                q(".rw-stars").innerHTML = [0,1,2,3,4].map(i => `<span class="${i < r.stars ? "" : "off"}" style="--i:${i}">★</span>`).join("");
                q(".rw-stars").setAttribute("aria-label", r.stars + " out of 5 stars");
                q("p").textContent = "\u201C" + r.text + "\u201D";
                q(".rw-name").textContent = r.name;
                q(".rw-city").textContent = r.city;
            }

            let W, cw, ch, R, rim, cx, cy, isDesktop;

            function layout() {
                W = stage.clientWidth;
                if (!W) return;
                isDesktop = W >= 640;

                if (isDesktop) {
                    cw = Math.min(W * 0.28, 270);
                    ch = cw * 1.4;
                    STEP = 22 * Math.PI / 180;
                    R = (cw * 0.72) / Math.sin(STEP);
                    rim = R - ch / 2 - 28;
                    cx = W / 2;
                    cy = 44 + ch / 2;
                    stage.style.height = (cy + R - 60) + "px";
                } else {
                    cw = Math.min(W * 0.58, 260);
                    ch = cw * 1.4;
                    STEP = 34 * Math.PI / 180;
                    R = (cw * 0.96) / Math.sin(STEP);
                    rim = R - ch / 2 - 22;
                    cx = W / 2;
                    cy = 28 + ch / 2;
                    stage.style.height = (cy + R - 50) + "px";
                }

                const wheelRadius = rim;
                const hubRadius = rim - (isDesktop ? 40 : 34);

                for (const [el, r] of [[wheel, wheelRadius], [hub, hubRadius]]) {
                    Object.assign(el.style, {
                        width: 2 * r + "px",
                        height: 2 * r + "px",
                        left: (cx - r) + "px",
                        top: (cy + R - r) + "px"
                    });
                }

                cards.forEach(c => Object.assign(c.style, {
                    width: cw + "px",
                    height: ch + "px",
                    fontSize: (isDesktop ? cw / 19 : cw / 17) + "px"
                }));
            }

            let pos = calm ? 0 : -3, target = 0, vel = 0, drag = null, shown = null;

            function draw() {
                const mid = Math.round(pos);
                for (let j = -3; j <= 3; j++) {
                    const k = mid + j, el = cards[mod(k, SLOTS)], d = k - pos, a = d * STEP;
                    if (el.dataset.k !== String(k)) fill(el, k);

                    const x = cx + R * Math.sin(a) - cw / 2;
                    const y = cy + R * (1 - Math.cos(a)) - ch / 2;
                    const near = Math.max(0, 1 - Math.abs(d));
                    const rotFactor = isDesktop ? 0.55 : 0.7;

                    el.style.transform = `translate(${x}px,${y}px) rotate(${a * rotFactor}rad) scale(${0.88 + 0.14 * near})`;
                    el.style.zIndex = 10 - Math.round(Math.abs(d) * 2);
                    el.style.opacity = Math.max(0, Math.min(1, 3 - Math.abs(d)));
                    el.setAttribute("aria-hidden", j !== 0);
                }

                wheel.style.transform = `rotate(${-pos * STEP}rad)`;

                if (shown !== target && Math.abs(target - pos) < 0.4 && !drag) {
                    shown = target;
                    cards.forEach(c => c.classList.remove("is-front"));
                    cards[mod(target, SLOTS)].classList.add("is-front");
                }
            }

            let last = performance.now();
            function tick(now) {
                const dt = Math.min((now - last) / 1000, 0.033);
                last = now;
                if (!drag) {
                    if (calm) pos = target;
                    else {
                        vel += ((target - pos) * 110 - vel * 15) * dt;
                        pos += vel * dt;
                    }
                }
                draw();
                requestAnimationFrame(tick);
            }

            stage.onkeydown = e => {
                if (e.key === "ArrowLeft") target -= 1;
                if (e.key === "ArrowRight") target += 1;
            };

            stage.onpointerdown = e => {
                drag = { x: e.clientX, start: pos, lastX: e.clientX, t: e.timeStamp, v: 0 };
                vel = 0;
                try { stage.setPointerCapture(e.pointerId); } catch (_) {}
            };
            stage.onpointermove = e => {
                if (!drag) return;
                const unit = R * Math.sin(STEP);
                pos = drag.start - (e.clientX - drag.x) / unit;
                drag.v = -(e.clientX - drag.lastX) / unit / Math.max(1, e.timeStamp - drag.t);
                drag.lastX = e.clientX;
                drag.t = e.timeStamp;
            };
            stage.onpointerup = stage.onpointercancel = e => {
                if (!drag) return;
                const fling = e.timeStamp - drag.t < 80 ? drag.v * 180 : 0;
                target = Math.round(pos + Math.max(-2, Math.min(2, fling)));
                shown = null;
                drag = null;
            };

            addEventListener("resize", layout);
            layout();
            requestAnimationFrame(tick);
        })();
    </script>
@endsection