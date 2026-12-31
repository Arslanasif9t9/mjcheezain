@extends('layouts.structure')

@section('title', 'Store Builder')

@section('style')
<style>
    .brand-gradient { background: linear-gradient(115deg, #FF7DA0 0%, #FFC275 100%); }
    .sb-card { background:#fff; border:1px solid rgba(232,93,133,.10); border-radius:1.25rem; box-shadow:0 2px 12px rgba(232,93,133,.06); }
    .sb-input, .sb-textarea { width:100%; border:1px solid rgba(232,93,133,.20); border-radius:.75rem; padding:10px 14px; font-size:14px; color:#1f2937; background:#fff; transition:border-color .2s, box-shadow .2s; }
    .sb-input:focus, .sb-textarea:focus { outline:none; border-color:#F9A8C5; box-shadow:0 0 0 3px rgba(232,93,133,.12); }
    .sb-textarea { resize:vertical; min-height:84px; }
    .sb-label { display:block; font-size:11px; font-weight:600; color:#6b7280; margin-bottom:6px; text-transform:uppercase; letter-spacing:.03em; }
    .sb-upload-drop { border:1.5px dashed rgba(232,93,133,.35); border-radius:1rem; background:linear-gradient(115deg, rgba(255,125,160,.05), rgba(255,194,117,.05)); padding:18px; text-align:center; cursor:pointer; transition:all .2s; }
    .sb-upload-drop:hover { border-color:#FF7DA0; background:linear-gradient(115deg, rgba(255,125,160,.10), rgba(255,194,117,.10)); }

    /* ===== Layout: mobile = block, desktop = sticky preview ===== */
    .sb-grid { display:block; }

    @media (min-width: 1024px) {
        .sb-grid {
            display: grid;
            grid-template-columns: minmax(0, 440px) minmax(0, 1fr);
            gap: 1.25rem;
            align-items: start;
        }
        .sb-preview-col {
            position: sticky;
            top: 1rem;
            height: calc(100vh - 2rem);
            max-height: calc(100vh - 2rem);
            display: flex;
            flex-direction: column;
        }
        .sb-preview-box {
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .sb-preview-head {
            flex-shrink: 0;
        }
        .sb-phone-wrap {
            flex: 1;
            min-height: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 0 0.75rem 0.75rem;
        }
        .sb-phone-frame {
            width: 375px;
            max-width: 100%;
            height: 100%;
            min-height: 0;
            background: #1f2937;
            border-radius: 2rem;
            padding: 10px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .sb-phone-frame iframe {
            flex: 1;
            min-height: 0;
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 1.5rem;
            background: #fff;
        }
    }

    /* Small desktop / short laptop screens — keep phone usable */
    @media (min-width: 1024px) and (max-height: 700px) {
        .sb-phone-wrap { padding: 0 0.5rem 0.5rem; }
        .sb-phone-frame { border-radius: 1.25rem; padding: 6px; }
        .sb-phone-frame iframe { border-radius: 1rem; }
    }

    /* Mobile preview overlay */
    .sb-preview-overlay { position:fixed; inset:0; z-index:10050; background:rgba(0,0,0,.65); backdrop-filter:blur(4px); display:none; align-items:flex-end; justify-content:center; }
    .sb-preview-overlay.is-open { display:flex; }
    .sb-preview-sheet { background:#fff; width:100%; max-width:480px; height:100vh; border-radius:1.5rem 1.5rem 0 0; display:flex; flex-direction:column; overflow:hidden; animation:sbSheetUp .25s ease-out; }
    @keyframes sbSheetUp { from { transform:translateY(100%); } to { transform:translateY(0); } }
    .sb-preview-sheet iframe { flex:1; width:100%; border:0; }
</style>
@endsection

@section('body')
<body class="bg-gray-50 font-sans">
<div class="flex min-h-screen">
    <x-vendor.sidebar
        :profilePicture="$vendorBasicInfo->profile_picture ?? 'default_profile.webp'"
        :fullName="optional($vendorBasicInfo)->full_name ?? (auth()->user()->full_name ?? 'Vendor')"
        :profile_visibility="$vendorBasicInfo->profile_visibility ?? 1"
        :user="auth()->user()"
        page='Store Builder'
    />

    <main class="flex-1 min-w-0 bg-[#FFF6F0]">
        <x-vendor.app-header title="Store Builder" subtitle="Design your own store page" />

        <div class="p-4 md:p-6 pb-28 md:pb-8 page-enter">
            <div class="sb-grid">

                <!-- ============================================================ -->
                <!-- LEFT COLUMN: top bar + form                                  -->
                <!-- ============================================================ -->
                <div class="space-y-5">

                    <!-- Top bar (title + buttons) — LEFT ONLY -->
                    <div class="sb-card p-4 md:p-5 flex flex-col gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-11 h-11 rounded-2xl flex items-center justify-center text-white brand-gradient shadow shrink-0">
                                <i class="fas fa-palette"></i>
                            </span>
                            <div class="min-w-0">
                                <h1 class="text-lg md:text-xl font-extrabold text-gray-900">Store Builder</h1>
                                <p class="text-xs text-gray-500">Customize your public store page — changes preview live.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <span id="draftBadge"
                                  class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border text-[11px] font-bold
                                  {{ ($initialState['status'] ?? 'draft') === 'published'
                                        ? 'bg-green-50 border-green-100 text-green-700'
                                        : 'bg-amber-50 border-amber-100 text-amber-700' }}">
                                @if(($initialState['status'] ?? 'draft') === 'published')
                                    <i class="fas fa-circle-check text-[10px]"></i> Published
                                @else
                                    <i class="fas fa-pen text-[10px]"></i> Draft
                                @endif
                            </span>

                            <button type="button" id="mobilePreviewBtn"
                                    class="lg:hidden inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold text-white brand-gradient shadow">
                                <i class="fas fa-eye text-[11px]"></i> Preview
                            </button>

                            <button type="button" id="saveDraftBtn"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold text-[#E85D85] bg-pink-50 border border-pink-100 hover:bg-pink-100 transition">
                                <i class="fas fa-save text-[11px]"></i> Save Draft
                            </button>

                            <button type="button" id="publishBtn"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold text-white brand-gradient shadow hover:opacity-95 transition">
                                <i class="fas fa-rocket text-[11px]"></i> Publish
                            </button>
                        </div>
                    </div>

                    <!-- Hero Section -->
                    <section class="sb-card p-5">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="w-8 h-8 rounded-xl brand-gradient text-white flex items-center justify-center text-xs shrink-0">
                                <i class="fas fa-image"></i>
                            </span>
                            <div>
                                <h2 class="text-sm font-bold text-gray-900">Hero Section</h2>
                                <p class="text-[11px] text-gray-500">Main banner at the top of your store page</p>
                            </div>
                        </div>

                        <label class="sb-label">Hero Image</label>
                        <div id="heroUploadDrop" class="sb-upload-drop">
                            <input type="file" id="heroImageInput" accept="image/*" class="hidden">
                            <div id="heroUploadEmpty">
                                <i class="fas fa-cloud-arrow-up text-2xl text-[#E85D85]"></i>
                                <div class="mt-2 text-sm font-semibold text-gray-700">Click to upload hero image</div>
                                <div class="text-[11px] text-gray-400 mt-0.5">JPG, PNG or WebP · recommended 1600×720px</div>
                            </div>
                            <div id="heroUploadPreview" class="hidden relative">
                                <img id="heroImagePreviewImg" src="" alt="Hero preview" class="w-full h-32 object-cover rounded-xl">
                                <button type="button" id="heroImageRemove"
                                        class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white/95 text-red-500 shadow flex items-center justify-center hover:bg-red-50"
                                        aria-label="Remove image">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="sb-label" for="heroTitleInput">Hero Title</label>
                            <input type="text" id="heroTitleInput" class="sb-input" maxlength="80" placeholder="e.g. Timeless elegance, stitched for you">
                            <div class="text-[10px] text-gray-400 mt-1 text-right"><span id="heroTitleCount">0</span>/80</div>
                        </div>

                        <div class="mt-3">
                            <label class="sb-label" for="heroSubtitleInput">Hero Subtitle</label>
                            <textarea id="heroSubtitleInput" class="sb-textarea" maxlength="200" rows="2" placeholder="Short line describing your store."></textarea>
                            <div class="text-[10px] text-gray-400 mt-1 text-right"><span id="heroSubtitleCount">0</span>/200</div>
                        </div>
                    </section>

                    <!-- About Store -->
                    <section class="sb-card p-5">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="w-8 h-8 rounded-xl brand-gradient text-white flex items-center justify-center text-xs shrink-0">
                                <i class="fas fa-quote-left"></i>
                            </span>
                            <div>
                                <h2 class="text-sm font-bold text-gray-900">About Store</h2>
                                <p class="text-[11px] text-gray-500">Tell customers about your story</p>
                            </div>
                        </div>

                        <label class="sb-label" for="aboutInput">About Text</label>
                        <textarea id="aboutInput" class="sb-textarea" rows="5" maxlength="1200" placeholder="Describe your store — how it started, what you sell, and what makes you different."></textarea>
                        <div class="text-[10px] text-gray-400 mt-1 text-right"><span id="aboutCount">0</span>/1200</div>
                    </section>

                    <!-- FAQs -->
                    <section class="sb-card p-5">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-xl brand-gradient text-white flex items-center justify-center text-xs shrink-0">
                                    <i class="fas fa-circle-question"></i>
                                </span>
                                <div>
                                    <h2 class="text-sm font-bold text-gray-900">FAQs</h2>
                                    <p class="text-[11px] text-gray-500">Answer common customer questions</p>
                                </div>
                            </div>
                            <span id="faqCounter" class="px-2.5 py-1 rounded-full bg-pink-50 border border-pink-100 text-[10px] font-bold text-[#E85D85] shrink-0">0 / 5</span>
                        </div>

                        <div id="faqList" class="space-y-3"></div>

                        <button type="button" id="addFaqBtn"
                                class="mt-3 w-full py-2.5 rounded-xl border-2 border-dashed border-pink-200 text-sm font-semibold text-[#E85D85] hover:bg-pink-50 transition flex items-center justify-center gap-2">
                            <i class="fas fa-plus text-xs"></i> Add FAQ
                        </button>
                        <div id="faqMaxNote" class="hidden mt-2 text-[11px] text-gray-400 text-center">
                            Maximum 5 FAQs reached — remove one to add another.
                        </div>
                    </section>

                    <!-- Auto sections info -->
                    <section class="sb-card p-5" style="background: linear-gradient(135deg, rgba(255,125,160,0.05), rgba(255,194,117,0.05));">
                        <div class="flex items-center gap-2.5 mb-3">
                            <span class="w-8 h-8 rounded-xl bg-white text-[#E85D85] border border-pink-100 flex items-center justify-center text-xs shrink-0">
                                <i class="fas fa-wand-magic-sparkles"></i>
                            </span>
                            <h2 class="text-sm font-bold text-gray-900">Auto-Managed Sections</h2>
                        </div>
                        <div class="space-y-2.5 text-xs text-gray-600">
                            <div class="flex items-start gap-2">
                                <i class="fas fa-check-circle text-green-500 mt-0.5"></i>
                                <span><strong class="text-gray-800">Products</strong> — your approved products appear automatically.</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <i class="fas fa-check-circle text-green-500 mt-0.5"></i>
                                <span><strong class="text-gray-800">Reviews</strong> — last 5 reviews from verified orders. You cannot edit them.</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <i class="fas fa-check-circle text-green-500 mt-0.5"></i>
                                <span><strong class="text-gray-800">Footer</strong> — platform footer is fixed.</span>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- ============================================================ -->
                <!-- RIGHT COLUMN: sticky phone preview                           -->
                <!-- ============================================================ -->
                <div class="sb-preview-col hidden lg:flex">
                    <div class="sb-card sb-preview-box">

                        <!-- Preview head -->
                        <div class="sb-preview-head flex items-center justify-between gap-2 px-4 py-3 border-b border-pink-50">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-eye text-[#E85D85]"></i>
                                <span class="text-sm font-bold text-gray-900">Live Preview</span>
                                <span class="px-2 py-0.5 rounded-full bg-green-50 border border-green-100 text-[10px] font-bold text-green-600">Live</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-[10px] text-gray-400 hidden xl:inline">Mobile</span>
                                <a href="{{ route('vendor.store.preview') }}" target="_blank" rel="noopener"
                                   class="w-9 h-9 rounded-full bg-pink-50 border border-pink-100 text-[#E85D85] flex items-center justify-center hover:bg-pink-100 transition"
                                   title="Open desktop preview in a new tab">
                                    <i class="fas fa-up-right-from-square text-[11px]"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Phone frame — fills remaining height -->
                        <div class="sb-phone-wrap">
                            <div class="sb-phone-frame">
                                <iframe id="previewIframe"
                                        src="{{ route('vendor.store.preview') }}"
                                        title="Store preview"></iframe>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
</div>

<!-- Mobile preview overlay -->
<div id="mobilePreviewOverlay" class="sb-preview-overlay" role="dialog" aria-modal="true" aria-label="Store preview">
    <div class="sb-preview-sheet">
        <div class="flex items-center justify-between px-4 py-3 border-b border-pink-100 bg-white shrink-0">
            <div class="flex items-center gap-2">
                <i class="fas fa-eye text-[#E85D85]"></i>
                <span class="text-sm font-bold text-gray-900">Store Preview</span>
            </div>
            <button type="button" id="closeMobilePreview"
                    class="w-9 h-9 rounded-full bg-pink-50 text-[#E85D85] flex items-center justify-center hover:bg-pink-100">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>
        <iframe id="mobilePreviewIframe"
                src="{{ route('vendor.store.preview') }}"
                title="Store preview mobile"></iframe>
    </div>
</div>

<x-logout-modal />
</body>
@endsection

@section('script')
<script>
    window.SB_INITIAL_STATE = @json($initialState);
    window.SB_CSRF = '{{ csrf_token() }}';
    window.SB_ROUTES = {
        save: '{{ route('vendor.store.builder.save') }}',
        publish: '{{ route('vendor.store.builder.publish') }}',
        preview: '{{ route('vendor.store.preview') }}',
    };
    console.log('[SB] initial state:', window.SB_INITIAL_STATE);
</script>
<script src="{{ asset('js/vendor_navbar.js') }}"></script>
<script src="{{ asset('js/vendor_store_builder.js') }}?v={{ time() }}"></script>
@endsection