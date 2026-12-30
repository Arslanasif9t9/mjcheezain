(function () {
    'use strict';

    const MAX_FAQS = 5;
    const INITIAL = window.SB_INITIAL_STATE || {};
    const ROUTES = window.SB_ROUTES || {};
    const CSRF = window.SB_CSRF || '';

    // State — carries form values + File object (if newly selected) + preview URL
    const state = {
        heroImage: INITIAL.heroImage || '',
        heroImagePath: INITIAL.heroImagePath || '',
        heroImageFile: null,
        heroTitle: INITIAL.heroTitle || '',
        heroSubtitle: INITIAL.heroSubtitle || '',
        about: INITIAL.about || '',
        faqs: Array.isArray(INITIAL.faqs) ? INITIAL.faqs.slice() : [],
    };

    // Element references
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

    // Helpers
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

    // Preview sync (debounced)
    let updateTimer = null;
    function scheduleUpdate() {
        if (updateTimer) clearTimeout(updateTimer);
        updateTimer = setTimeout(sendToPreview, 120);
    }

    function buildPreviewPayload() {
        return {
            heroImage: state.heroImage || '',
            heroTitle: state.heroTitle || '',
            heroSubtitle: state.heroSubtitle || '',
            about: state.about || '',
            faqs: state.faqs.slice(),
        };
    }

    function sendToPreview() {
        const payload = buildPreviewPayload();
        [previewIframe, mobilePreviewIframe].forEach(function (iframe) {
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({ type: 'store-preview-update', data: payload }, '*');
            }
        });
    }

    window.addEventListener('message', function (ev) {
        if (!ev.data || typeof ev.data !== 'object') return;
        if (ev.data.type === 'store-preview-ready') {
            if (ev.source) {
                ev.source.postMessage({ type: 'store-preview-update', data: buildPreviewPayload() }, '*');
            }
        }
    });

    // Form bindings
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
            state.heroImage = ev.target.result;   // data URL for preview
            state.heroImageFile = file;           // File object for upload on save
            state.heroImagePath = '';             // will be set from server response
            renderHeroPreview();
            scheduleUpdate();
        };
        reader.readAsDataURL(file);
    });

    heroImageRemove.addEventListener('click', function (e) {
        e.stopPropagation();
        state.heroImage = '';
        state.heroImageFile = null;
        state.heroImagePath = '';
        heroImageInput.value = '';
        renderHeroPreview();
        scheduleUpdate();
    });

    // FAQ add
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

    // Save / Publish
    function buildFormData() {
        const fd = new FormData();
        fd.append('hero_title', state.heroTitle || '');
        fd.append('hero_subtitle', state.heroSubtitle || '');
        fd.append('about_text', state.about || '');
        fd.append('faqs', JSON.stringify(state.faqs || []));

        if (state.heroImageFile) {
            fd.append('hero_image', state.heroImageFile);
            fd.append('remove_hero_image', '0');
        } else if (state.heroImagePath) {
            fd.append('remove_hero_image', '0');
        } else {
            fd.append('remove_hero_image', '1');
        }

        return fd;
    }

    async function submitSave(url) {
        if (!url) {
            showToast('Route not configured.', false);
            return null;
        }
        const fd = buildFormData();
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
                body: fd,
            });
            return await res.json();
        } catch (err) {
            console.error(err);
            return { success: false, message: 'Network error — please retry.' };
        }
    }

    saveDraftBtn.addEventListener('click', async function () {
        const btn = this;
        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin text-[11px]"></i> Saving...';

        const result = await submitSave(ROUTES.save);

        btn.disabled = false;
        btn.innerHTML = original;

        if (result && result.success) {
            // Sync updated path back to state
            if (result.hero_image_path !== undefined) {
                state.heroImagePath = result.hero_image_path || '';
                if (result.hero_image_url) {
                    state.heroImage = result.hero_image_url;
                    renderHeroPreview();
                }
            }
            state.heroImageFile = null; // file is now on server
            showToast(result.message || 'Draft saved.', true);
        } else {
            showToast((result && result.message) || 'Save failed.', false);
        }
    });

    publishBtn.addEventListener('click', async function () {
        const btn = this;
        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin text-[11px]"></i> Publishing...';

        const result = await submitSave(ROUTES.publish);

        btn.disabled = false;
        btn.innerHTML = original;

        if (result && result.success) {
            if (result.hero_image_path !== undefined) {
                state.heroImagePath = result.hero_image_path || '';
                if (result.hero_image_url) {
                    state.heroImage = result.hero_image_url;
                    renderHeroPreview();
                }
            }
            state.heroImageFile = null;

            draftBadge.innerHTML = '<i class="fas fa-circle-check text-[10px]"></i> Published';
            draftBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-50 border border-green-100 text-[11px] font-bold text-green-700';
            showToast(result.message || 'Published!', true);
        } else {
            showToast((result && result.message) || 'Publish failed.', false);
        }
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
        }, 2400);
    }

    // Init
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