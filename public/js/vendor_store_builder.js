(function () {
    'use strict';

    // Default state — dummy content so preview shows something immediately
    const DEFAULT_STATE = {
        heroImage: 'https://picsum.photos/seed/sbhero/1600/720',
        heroTitle: 'Timeless elegance, stitched for you',
        heroSubtitle: 'Discover our latest pret collection — premium fabrics, hand-finished details, and delivery across Pakistan.',
        about: "Started in 2024 with a simple idea: every customer deserves a wardrobe that feels personal. What began as a small home studio in Lahore is now a trusted name for hand-finished products, thoughtful detailing, and reliable delivery across Pakistan.",
        faqs: [
            { q: 'How long does delivery take?', a: 'Orders are dispatched within 2–3 working days. Delivery across Pakistan usually takes 3–5 working days after dispatch.' },
            { q: 'Do you accept returns or exchanges?', a: 'Yes — unworn items with original packaging can be returned within 7 days of delivery. Please see the platform return policy for details.' },
            { q: 'Which payment methods are available?', a: 'You can pay online via card or choose Cash on Delivery. COD orders include a Rs. 100 admin fee.' },
        ],
    };

    const MAX_FAQS = 5;
    const state = JSON.parse(JSON.stringify(DEFAULT_STATE));

    // Elements
    const heroImageInput = document.getElementById('heroImageInput');
    const heroUploadDrop = document.getElementById('heroUploadDrop');
    const heroUploadEmpty = document.getElementById('heroUploadEmpty');
    const heroUploadPreview = document.getElementById('heroUploadPreview');
    const heroImagePreviewImg = document.getElementById('heroImagePreviewImg');
    const heroImageRemove = document.getElementById('heroImageRemove');
    const heroTitleInput = document.getElementById('heroTitleInput');
    const heroSubtitleInput = document.getElementById('heroSubtitleInput');
    const heroTitleCount = document.getElementById('heroTitleCount');
    const heroSubtitleCount = document.getElementById('heroSubtitleCount');
    const aboutInput = document.getElementById('aboutInput');
    const aboutCount = document.getElementById('aboutCount');
    const faqList = document.getElementById('faqList');
    const faqCounter = document.getElementById('faqCounter');
    const addFaqBtn = document.getElementById('addFaqBtn');
    const faqMaxNote = document.getElementById('faqMaxNote');

    const previewIframe = document.getElementById('previewIframe');
    const mobilePreviewIframe = document.getElementById('mobilePreviewIframe');
    const previewDevice = document.getElementById('previewDevice');
    const deviceBtns = document.querySelectorAll('.sb-dev-toggle button');
    const mobilePreviewBtn = document.getElementById('mobilePreviewBtn');
    const mobilePreviewOverlay = document.getElementById('mobilePreviewOverlay');
    const closeMobilePreview = document.getElementById('closeMobilePreview');

    const saveDraftBtn = document.getElementById('saveDraftBtn');
    const publishBtn = document.getElementById('publishBtn');
    const draftBadge = document.getElementById('draftBadge');

    // ---------- Helpers ----------
    function escapeHtml(s) {
        return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }
    function escapeAttr(s) {
        return escapeHtml(s).replace(/"/g, '&quot;');
    }

    function updateCounts() {
        heroTitleCount.textContent = (heroTitleInput.value || '').length;
        heroSubtitleCount.textContent = (heroSubtitleInput.value || '').length;
        aboutCount.textContent = (aboutInput.value || '').length;
    }

    function renderHeroPreview() {
        if (state.heroImage) {
            heroUploadEmpty.classList.add('hidden');
            heroUploadPreview.classList.remove('hidden');
            heroImagePreviewImg.src = state.heroImage;
        } else {
            heroUploadEmpty.classList.remove('hidden');
            heroUploadPreview.classList.add('hidden');
            heroImagePreviewImg.src = '';
        }
    }

    function renderFaqs() {
        faqList.innerHTML = '';

        state.faqs.forEach(function (faq, idx) {
            const item = document.createElement('div');
            item.className = 'sb-faq-item sb-card p-3 space-y-2';
            item.innerHTML =
                '<div class="flex items-center justify-between gap-2">' +
                    '<span class="text-[10px] font-bold text-[#E85D85] uppercase tracking-wide">FAQ ' + (idx + 1) + '</span>' +
                    '<button type="button" class="faq-remove w-7 h-7 rounded-full bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-100" data-idx="' + idx + '" aria-label="Remove FAQ">' +
                        '<i class="fas fa-trash text-[10px]"></i>' +
                    '</button>' +
                '</div>' +
                '<div>' +
                    '<label class="sb-label">Question</label>' +
                    '<input type="text" class="sb-input faq-q" data-idx="' + idx + '" maxlength="120" placeholder="e.g. How long does delivery take?" value="' + escapeAttr(faq.q) + '">' +
                '</div>' +
                '<div>' +
                    '<label class="sb-label">Answer</label>' +
                    '<textarea class="sb-textarea faq-a" data-idx="' + idx + '" rows="2" maxlength="400" placeholder="Short, helpful answer.">' + escapeHtml(faq.a) + '</textarea>' +
                '</div>';
            faqList.appendChild(item);
        });

        // Bind events
        faqList.querySelectorAll('.faq-q').forEach(function (inp) {
            inp.addEventListener('input', function (e) {
                const i = parseInt(e.target.dataset.idx, 10);
                state.faqs[i].q = e.target.value;
                scheduleUpdate();
            });
        });
        faqList.querySelectorAll('.faq-a').forEach(function (inp) {
            inp.addEventListener('input', function (e) {
                const i = parseInt(e.target.dataset.idx, 10);
                state.faqs[i].a = e.target.value;
                scheduleUpdate();
            });
        });
        faqList.querySelectorAll('.faq-remove').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                const i = parseInt(e.currentTarget.dataset.idx, 10);
                state.faqs.splice(i, 1);
                renderFaqs();
                scheduleUpdate();
            });
        });

        // Counter + max state
        faqCounter.textContent = state.faqs.length + ' / ' + MAX_FAQS;
        if (state.faqs.length >= MAX_FAQS) {
            addFaqBtn.classList.add('opacity-40', 'pointer-events-none');
            addFaqBtn.disabled = true;
            faqMaxNote.classList.remove('hidden');
        } else {
            addFaqBtn.classList.remove('opacity-40', 'pointer-events-none');
            addFaqBtn.disabled = false;
            faqMaxNote.classList.add('hidden');
        }
    }

    function populateFormFromState() {
        heroTitleInput.value = state.heroTitle || '';
        heroSubtitleInput.value = state.heroSubtitle || '';
        aboutInput.value = state.about || '';
        updateCounts();
        renderHeroPreview();
        renderFaqs();
    }

    // ---------- Preview sync ----------
    let updateTimer = null;
    function scheduleUpdate() {
        if (updateTimer) clearTimeout(updateTimer);
        updateTimer = setTimeout(sendToPreview, 120);
    }

    function sendToPreview() {
        const payload = {
            heroImage: state.heroImage || '',
            heroTitle: state.heroTitle || '',
            heroSubtitle: state.heroSubtitle || '',
            about: state.about || '',
            faqs: state.faqs.slice(),
        };
        [previewIframe, mobilePreviewIframe].forEach(function (iframe) {
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({ type: 'store-preview-update', data: payload }, '*');
            }
        });
    }

    window.addEventListener('message', function (ev) {
        if (!ev.data || typeof ev.data !== 'object') return;
        if (ev.data.type === 'store-preview-ready') {
            const payload = {
                heroImage: state.heroImage || '',
                heroTitle: state.heroTitle || '',
                heroSubtitle: state.heroSubtitle || '',
                about: state.about || '',
                faqs: state.faqs.slice(),
            };
            if (ev.source) {
                ev.source.postMessage({ type: 'store-preview-update', data: payload }, '*');
            }
        }
    });

    // ---------- Form bindings ----------
    heroTitleInput.addEventListener('input', function () {
        state.heroTitle = heroTitleInput.value;
        updateCounts();
        scheduleUpdate();
    });
    heroSubtitleInput.addEventListener('input', function () {
        state.heroSubtitle = heroSubtitleInput.value;
        updateCounts();
        scheduleUpdate();
    });
    aboutInput.addEventListener('input', function () {
        state.about = aboutInput.value;
        updateCounts();
        scheduleUpdate();
    });

    // Hero image upload
    heroUploadDrop.addEventListener('click', function (e) {
        if (e.target === heroImageInput) return;
        if (e.target.closest('#heroImageRemove')) return;
        heroImageInput.click();
    });

    heroImageInput.addEventListener('change', function (e) {
        const file = e.target.files && e.target.files[0];
        if (!file) return;
        if (!file.type.startsWith('image/')) {
            showToast('Please select an image file.', false);
            return;
        }
        const reader = new FileReader();
        reader.onload = function (ev) {
            state.heroImage = ev.target.result;
            renderHeroPreview();
            scheduleUpdate();
        };
        reader.readAsDataURL(file);
    });

    heroImageRemove.addEventListener('click', function (e) {
        e.stopPropagation();
        state.heroImage = '';
        heroImageInput.value = '';
        renderHeroPreview();
        scheduleUpdate();
    });

    // Add FAQ
    addFaqBtn.addEventListener('click', function () {
        if (state.faqs.length >= MAX_FAQS) return;
        state.faqs.push({ q: '', a: '' });
        renderFaqs();
        scheduleUpdate();
        const inputs = faqList.querySelectorAll('.faq-q');
        if (inputs.length) inputs[inputs.length - 1].focus();
    });

    // Device toggle
    deviceBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const device = btn.dataset.device;
            deviceBtns.forEach(function (b) { b.classList.toggle('active', b === btn); });
            previewDevice.classList.toggle('is-desktop', device === 'desktop');
            previewDevice.classList.toggle('is-mobile', device === 'mobile');
        });
    });

    // Mobile preview modal
    mobilePreviewBtn.addEventListener('click', function () {
        mobilePreviewOverlay.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        setTimeout(sendToPreview, 200);
    });
    closeMobilePreview.addEventListener('click', function () {
        mobilePreviewOverlay.classList.remove('is-open');
        document.body.style.overflow = '';
    });
    mobilePreviewOverlay.addEventListener('click', function (e) {
        if (e.target === mobilePreviewOverlay) {
            mobilePreviewOverlay.classList.remove('is-open');
            document.body.style.overflow = '';
        }
    });

    // Save / Publish (dummy — no backend yet)
    saveDraftBtn.addEventListener('click', function () {
        showToast('Draft saved (frontend demo).', true);
    });
    publishBtn.addEventListener('click', function () {
        draftBadge.innerHTML = '<i class="fas fa-circle-check text-[10px]"></i> Published';
        draftBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-50 border border-green-100 text-[11px] font-bold text-green-700';
        showToast('Published! (frontend demo)', true);
    });

    function showToast(message, ok) {
        const t = document.createElement('div');
        t.className = 'fixed bottom-6 right-6 z-[10050] px-4 py-2.5 rounded-xl shadow-lg text-white text-sm font-medium flex items-center gap-2';
        t.style.background = ok ? 'linear-gradient(115deg,#FF7DA0,#FFC275)' : '#EF4444';
        t.innerHTML = '<i class="fas ' + (ok ? 'fa-check-circle' : 'fa-exclamation-circle') + '"></i><span></span>';
        t.querySelector('span').textContent = message;
        document.body.appendChild(t);
        setTimeout(function () {
            t.style.transition = 'opacity .3s';
            t.style.opacity = '0';
            setTimeout(function () { t.remove(); }, 350);
        }, 2000);
    }

    // ---------- Init ----------
    function init() {
        populateFormFromState();

        [previewIframe, mobilePreviewIframe].forEach(function (iframe) {
            if (!iframe) return;
            iframe.addEventListener('load', function () {
                setTimeout(sendToPreview, 300);
            });
        });

        // Fallback — in case iframe already loaded before listener attached
        setTimeout(sendToPreview, 800);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();