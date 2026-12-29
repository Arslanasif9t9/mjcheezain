<!DOCTYPE html>
<html lang="en">
<head>
    <script src="{{ asset('js/img-fallback.js') }}"></script>
    <script src="{{ asset('js/page-loader.js') }}?v={{ @filemtime(public_path('js/page-loader.js')) ?: 1 }}"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | MJ Cheezain</title>
    <link rel="stylesheet" href="{{ asset('css/tailwind.css') }}?v={{ @filemtime(public_path('css/tailwind.css')) ?: 1 }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; }

        /* Location selector styles */
        #checkout-location-dropdown { animation: ckDropIn 0.15s ease-out; }
        @keyframes ckDropIn {
            from { opacity: 0; transform: translateY(-4px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .ck-location-item { transition: background-color 0.1s ease; cursor: pointer; }
        .ck-location-item:hover { background-color: #fdf2f8; }
        .ck-breadcrumb-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 10px;
            font-size: 12px;
            background-color: #fdf2f8;
            color: #db2777;
            border-radius: 9999px;
        }
        #checkout-location-list {
            max-height: 240px;
            overflow-y: auto;
            scrollbar-width: thin;
        }
        #checkout-location-list::-webkit-scrollbar { width: 6px; }
        #checkout-location-list::-webkit-scrollbar-thumb { background: #f3c3d2; border-radius: 10px; }

        /* ===== COD Upsell — Floating Animated Scene ===== */
        .cod-upsell-overlay {
            background-color: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .cod-upsell-canvas {
            transform: scale(0.86) translateY(24px);
            opacity: 0;
            transition: transform 0.48s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s ease;
        }
        .cod-upsell-overlay.is-open .cod-upsell-canvas {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        /* Aura glow behind content */
        .upsell-aura {
            background: radial-gradient(closest-side,
                rgba(255, 125, 160, 0.55) 0%,
                rgba(255, 194, 117, 0.30) 45%,
                rgba(255, 125, 160, 0) 78%);
            filter: blur(18px);
            animation: auraBreathe 3.6s ease-in-out infinite;
        }
        @keyframes auraBreathe {
            0%, 100% { transform: scale(1); opacity: 0.75; }
            50%      { transform: scale(1.08); opacity: 0.95; }
        }

        /* Floating glass chip base */
        .glass-chip {
            background: rgba(255,255,255,0.92);
            box-shadow: 0 6px 20px rgba(0,0,0,0.18), 0 0 0 1px rgba(255,255,255,0.6) inset;
            backdrop-filter: blur(8px);
        }
        .glass-chip-soft {
            background: rgba(255,255,255,0.78);
            box-shadow: 0 4px 14px rgba(0,0,0,0.14), 0 0 0 1px rgba(255,255,255,0.5) inset;
            backdrop-filter: blur(6px);
        }

        /* Scene elements */
        .truck-drive {
            animation: truckDriveIn 0.85s cubic-bezier(0.22,1,0.36,1) forwards,
                       truckBob 2.4s ease-in-out 0.85s infinite;
            filter: drop-shadow(0 8px 10px rgba(0,0,0,0.35));
        }
        @keyframes truckDriveIn {
            from { transform: translateX(-180%) }
            to   { transform: translateX(0) }
        }
        @keyframes truckBob {
            0%,100% { transform: translateX(0) translateY(0) }
            50%     { transform: translateX(0) translateY(-5px) }
        }

        .parcel-float {
            animation: parcelFloat 3.2s ease-in-out infinite;
            filter: drop-shadow(0 6px 8px rgba(0,0,0,0.3));
        }
        @keyframes parcelFloat {
            0%,100% { transform: translateY(0) rotate(-6deg) }
            50%     { transform: translateY(-8px) rotate(6deg) }
        }

        .card-tilt {
            animation: cardTilt 3.6s ease-in-out infinite;
            filter: drop-shadow(0 6px 8px rgba(0,0,0,0.3));
        }
        @keyframes cardTilt {
            0%,100% { transform: rotate(-12deg) translateY(0) }
            50%     { transform: rotate(8deg) translateY(-6px) }
        }

        .coin-pop {
            animation: coinPop 2.8s ease-in-out infinite;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.35));
        }
        @keyframes coinPop {
            0%,100% { transform: scale(1) translateY(0) rotate(0) }
            25%     { transform: scale(1.15) translateY(-6px) rotate(-12deg) }
            75%     { transform: scale(0.95) translateY(3px) rotate(10deg) }
        }

        .sparkle {
            animation: sparkleTwinkle 2.2s ease-in-out infinite;
        }
        @keyframes sparkleTwinkle {
            0%,100% { opacity: 0.4; transform: scale(0.85) }
            50%     { opacity: 1;   transform: scale(1.15) }
        }

        .cod-shake {
            animation: codShake 3s ease-in-out infinite;
        }
        @keyframes codShake {
            0%, 86%, 100% { transform: translateX(0) }
            88%           { transform: translateX(-3px) }
            90%           { transform: translateX(3px) }
            92%           { transform: translateX(-2px) }
            94%           { transform: translateX(2px) }
            96%           { transform: translateX(0) }
        }

        .check-bounce {
            display: inline-block;
            animation: checkBounce 2s ease-in-out infinite;
        }
        @keyframes checkBounce {
            0%,100% { transform: scale(1) }
            50%     { transform: scale(1.25) }
        }

        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 8px 22px rgba(255, 125, 160, 0.45), 0 0 0 0 rgba(255, 125, 160, 0.45); }
            50%      { box-shadow: 0 10px 26px rgba(255, 125, 160, 0.55), 0 0 0 8px rgba(255, 125, 160, 0); }
        }
        .btn-pulse-glow { animation: pulseGlow 2s ease-in-out infinite; }

        @media (prefers-reduced-motion: reduce) {
            .truck-drive, .parcel-float, .card-tilt, .coin-pop, .sparkle,
            .cod-shake, .check-bounce, .btn-pulse-glow, .upsell-aura { animation: none !important; }
            .cod-upsell-canvas { transition: none !important; transform: none; opacity: 1; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <x-cosmetics.header :user="$user ?? null" :vendor="$vendor ?? null" :profile="$profile ?? null" :dashboardPage="$dashboardPage ?? null" :imgPath="$imgPath ?? null" />

    <section id="main" class="py-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-8">
                <div class="lg:w-2/3">
                    <form id="checkout-form" action="{{ route('checkout.process') }}" method="POST" class="bg-white rounded-2xl p-4 sm:p-6 relative overflow-hidden" style="box-shadow: 0 6px 20px rgba(17, 24, 39, 0.06);">
                        @csrf
                        <div class="absolute top-0 left-0 w-full h-[3px]" style="background: linear-gradient(to right, #FF7DA0, #FFC275);"></div>
                        <h1 class="text-lg sm:text-2xl font-bold text-gray-800 mb-4 sm:mb-5">Checkout</h1>

                        <!-- Saved Addresses -->
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-3">
                                <h2 class="text-sm sm:text-base font-bold text-gray-800 flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full text-white text-[11px] font-bold flex items-center justify-center" style="background: linear-gradient(115deg, #FF7DA0, #FFC275);">1</span>
                                    Delivery Address
                                </h2>
                                <a href="/customer/addresses" class="text-primary hover:text-pink-600 text-xs sm:text-sm font-semibold">
                                    Manage
                                </a>
                            </div>

                            <div class="space-y-2">
                                @if($addresses->count() > 0)
                                    @foreach($addresses as $index => $address)
                                        @php
                                            $locText = $address->location_display ?? '';
                                            if (!$locText) {
                                                $parts = [];
                                                if (!empty($address->city))  $parts[] = $address->city;
                                                if (!empty($address->state)) $parts[] = $address->state;
                                                $locText = implode(', ', $parts);
                                            }

                                            $addrParts = [];
                                            if (!empty($address->address_line1)) $addrParts[] = $address->address_line1;
                                            if (!empty($address->address_line2)) $addrParts[] = $address->address_line2;
                                            if (!empty($locText))                $addrParts[] = $locText;
                                            if (!empty($address->zip_code))      $addrParts[] = $address->zip_code;
                                            if (!empty($address->country))       $addrParts[] = $address->country;
                                            $fullAddressText = implode(', ', $addrParts);
                                        @endphp
                                        <label class="flex items-start p-3 border border-pink-100 rounded-xl cursor-pointer hover:border-primary has-[:checked]:border-primary has-[:checked]:bg-pink-50/40 transition-colors duration-200">
                                            <input type="radio" name="address_id" value="{{ $address->id }}" class="text-primary focus:ring-primary mt-0.5" {{ $address->is_default ? 'checked' : ($index == 0 ? 'checked' : '') }}>
                                            <div class="ml-2.5 flex-1 min-w-0">
                                                <div class="flex items-center justify-between gap-2">
                                                    <div class="flex items-center gap-1.5 min-w-0">
                                                        <span class="font-semibold text-gray-800 text-sm truncate">{{ $address->full_name }}</span>
                                                        <span class="px-1.5 py-0.5 bg-pink-100 text-primary text-[10px] font-bold rounded flex-shrink-0">{{ $address->address_type }}</span>
                                                        @if($address->is_default)
                                                            <i class="fas fa-star text-primary text-[10px] flex-shrink-0" title="Default"></i>
                                                        @endif
                                                    </div>
                                                    <span class="text-xs text-gray-400 flex-shrink-0">{{ $address->phone }}</span>
                                                </div>
                                                <p class="text-xs text-gray-500 mt-0.5 line-clamp-2 m-0">{{ $fullAddressText }}</p>
                                            </div>
                                        </label>
                                    @endforeach
                                @else
                                    <div class="p-4 border border-dashed border-pink-200 rounded-xl text-center">
                                        <p class="text-gray-500 text-sm mb-3">No addresses found. Please add a delivery address.</p>
                                        <a href="/customer/addresses" class="inline-flex items-center px-4 py-2 text-white text-sm font-semibold rounded-full hover:opacity-90" style="background: linear-gradient(115deg, #FF7DA0, #FFC275);">
                                            <i class="fas fa-plus mr-2"></i> Add New Address
                                        </a>
                                    </div>
                                @endif

                                <!-- New Address Form -->
                                <div id="new-address-section" class="hidden">
                                    <div class="p-4 border border-dashed border-pink-200 rounded-xl bg-pink-50/40">
                                        <h3 class="font-semibold text-gray-800 mb-3">Add New Address</h3>
                                        <div class="space-y-3">
                                            <div class="grid grid-cols-2 gap-3">
                                                <select name="address_type" class="border border-pink-100 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                                                    <option value="Home">Home</option>
                                                    <option value="Work">Work</option>
                                                    <option value="Family">Family</option>
                                                    <option value="Apartment">Apartment</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                                <input type="text" name="full_name" placeholder="Full Name" class="border border-pink-100 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                                            </div>
                                            <input type="tel" name="phone" placeholder="Phone Number" class="w-full border border-pink-100 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                                            <textarea name="address_line1" placeholder="Address Line 1" rows="2" class="w-full border border-pink-100 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300"></textarea>
                                            <input type="text" name="address_line2" placeholder="Address Line 2 (Optional)" class="w-full border border-pink-100 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">

                                            <!-- ========== LOCATION SELECTOR ========== -->
                                            <div class="relative" id="checkout-location-selector">
                                                <label class="block text-xs font-semibold text-gray-500 mb-1">Province, District, City / Area *</label>

                                                <div class="relative">
                                                    <input type="text" id="checkout-location-display" readonly placeholder="Click to select location"
                                                        class="w-full border border-pink-100 rounded-xl px-3 py-2 pr-10 text-sm cursor-pointer focus:outline-none focus:ring-2 focus:ring-pink-300 bg-white">
                                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                    </span>
                                                </div>

                                                <input type="hidden" id="checkout_province_id" name="province_id" value="">
                                                <input type="hidden" id="checkout_district_id" name="district_id" value="">
                                                <input type="hidden" id="checkout_city_id" name="city_id" value="">
                                                <input type="hidden" id="checkout_location_display_hidden" name="location_display" value="">
                                                <input type="hidden" name="country" value="Pakistan">

                                                <div id="checkout-location-dropdown" class="hidden absolute left-0 right-0 mt-2 z-40 bg-white border border-pink-100 rounded-xl shadow-xl overflow-hidden">
                                                    <div id="checkout-location-breadcrumb" class="px-3 pt-3 pb-2 border-b border-gray-100 flex flex-wrap gap-1.5 items-center"></div>
                                                    <div class="px-3 py-2 border-b border-gray-100">
                                                        <div class="relative">
                                                            <input type="text" id="checkout-location-search" placeholder="Search..."
                                                                class="w-full pl-9 pr-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300">
                                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                                                <i class="fas fa-search text-xs"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div id="checkout-location-list" class="py-1"></div>
                                                    <div class="px-3 py-2 bg-gray-50 border-t border-gray-100 text-[11px] text-gray-500 flex items-center justify-between">
                                                        <span><i class="fas fa-info-circle mr-1"></i>Select step by step</span>
                                                        <button type="button" id="checkout-location-close-btn" class="text-pink-500 hover:underline">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- ========== /LOCATION SELECTOR ========== -->

                                            <div class="grid grid-cols-2 gap-3">
                                                <input type="text" name="zip_code" placeholder="Zip Code" class="border border-pink-100 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                                                <input type="text" value="Pakistan" disabled class="border border-pink-100 rounded-xl px-3 py-2 text-sm bg-gray-100 text-gray-500">
                                            </div>
                                            <div class="flex justify-end space-x-2">
                                                <button type="button" onclick="cancelNewAddress()" class="px-4 py-2 text-sm border border-gray-300 rounded hover:bg-gray-50">Cancel</button>
                                                <button type="button" id="save-new-address" class="px-4 py-2 text-sm bg-primary text-white rounded hover:opacity-90">Save Address</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <label class="flex items-center p-3 border border-dashed border-pink-200 rounded-xl cursor-pointer hover:border-primary transition-colors duration-200" onclick="showNewAddressSection()">
                                    <input type="radio" name="address_id" value="new" class="text-primary focus:ring-primary">
                                    <div class="ml-2.5 flex-1">
                                        <span class="font-semibold text-gray-800 text-sm"><i class="fas fa-plus text-primary text-xs mr-1"></i> Use a different address</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-6">
                            <h2 class="text-sm sm:text-base font-bold text-gray-800 mb-3 flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full text-white text-[11px] font-bold flex items-center justify-center" style="background: linear-gradient(115deg, #FF7DA0, #FFC275);">2</span>
                                Payment Method
                            </h2>
                            <div class="space-y-2">

                                <!-- CREDIT / DEBIT CARD (DEFAULT SELECTED) -->
                                <label id="credit-payment-label" class="flex items-center p-3 border border-pink-100 rounded-xl cursor-pointer hover:border-primary has-[:checked]:border-primary has-[:checked]:bg-pink-50/40 transition-colors duration-200" onclick="showCreditCardForm()">
                                    <input type="radio" name="payment_method" value="credit_card" class="text-primary focus:ring-primary" checked>
                                    <div class="ml-2.5 flex items-center gap-2.5 flex-1 min-w-0">
                                        <div class="w-8 h-8 bg-green-100 rounded-lg items-center justify-center flex-shrink-0 flex">
                                            <i class="fas fa-credit-card text-green-600 text-sm"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="font-semibold text-gray-800 text-sm">Credit/Debit Card</span>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-700">0% Fee · Save Rs. 100</span>
                                            </div>
                                            <p class="text-xs text-gray-400 m-0 truncate">Visa, MasterCard, Amex — No extra charges</p>
                                        </div>
                                    </div>
                                </label>

                                <div id="credit-card-form" class="p-4 border border-pink-100 rounded-xl bg-pink-50/30">
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Card Number *</label>
                                            <div class="relative">
                                                <input type="text" name="card_number" id="cardNumber" maxlength="19" placeholder="1234 5678 9012 3456" class="w-full border border-pink-100 rounded-xl px-3.5 py-2.5 text-sm pl-12 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300 transition-colors duration-300">
                                                <div class="absolute left-3 top-3 flex space-x-2">
                                                    <div class="w-8 h-5 bg-red-600 rounded-sm"></div>
                                                    <div class="w-8 h-5 bg-[#E85D85] rounded-sm"></div>
                                                    <div class="w-8 h-5 bg-yellow-600 rounded-sm"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Expiry Date *</label>
                                                <input type="text" name="card_expiry" id="expiryDate" maxlength="5" placeholder="MM/YY" class="w-full border border-pink-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300 transition-colors duration-300">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">CVV *</label>
                                                <div class="relative">
                                                    <input type="password" name="card_cvv" id="cvv" maxlength="4" placeholder="123" class="w-full border border-pink-100 rounded-xl px-3.5 py-2.5 text-sm pr-12 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300 transition-colors duration-300">
                                                    <button type="button" onclick="toggleCVV()" class="absolute right-3 top-3 text-gray-500 hover:text-gray-700">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Cardholder Name *</label>
                                            <input type="text" name="card_holder" id="cardholderName" placeholder="As shown on card" class="w-full border border-pink-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300 transition-colors duration-300">
                                        </div>
                                        <div class="flex items-center">
                                            <input type="checkbox" name="save_card" id="saveCard" class="text-primary focus:ring-primary">
                                            <label for="saveCard" class="ml-2 text-sm text-gray-600">Save this card for future purchases</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- CASH ON DELIVERY -->
                                <label id="cod-payment-label" class="flex items-center p-3 border border-pink-100 rounded-xl cursor-pointer hover:border-primary has-[:checked]:border-primary has-[:checked]:bg-pink-50/40 transition-colors duration-200" onclick="handleCodIntent(event)">
                                    <input type="radio" name="payment_method" value="cod" class="text-primary focus:ring-primary" onclick="handleCodIntent(event)">
                                    <div class="ml-2.5 flex items-center gap-2.5 flex-1 min-w-0">
                                        <div class="w-8 h-8 bg-amber-100 rounded-lg items-center justify-center flex-shrink-0 flex">
                                            <i class="fas fa-money-bill text-amber-600 text-sm"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="font-semibold text-gray-800 text-sm">Cash on Delivery</span>
                                                <span id="codFeeBadge" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-600 transition-transform">+Rs. 100 Admin Fee</span>
                                            </div>
                                            <p class="text-xs text-gray-400 m-0 truncate">Pay when you receive — Rs. 100 extra fee</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="mb-6">
                            <h2 class="text-sm sm:text-base font-bold text-gray-800 mb-3 flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full text-white text-[11px] font-bold flex items-center justify-center" style="background: linear-gradient(115deg, #FF7DA0, #FFC275);">3</span>
                                Contact Information
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Email Address *</label>
                                    <input type="email" name="email" id="email" required value="{{ Auth::user()->email }}" class="w-full border border-pink-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Phone Number *</label>
                                    @php
                                        $defaultAddress = $addresses->count() > 0 ? ($addresses->where('is_default', 1)->first() ?? $addresses->first()) : null;
                                    @endphp
                                    <input type="tel" name="phone" id="phone" required value="{{ $defaultAddress->phone ?? '' }}" class="w-full border border-pink-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300 transition-colors">
                                </div>
                            </div>

                            <div class="flex items-center mt-3">
                                <input type="checkbox" id="sameAsShipping" class="text-primary focus:ring-primary rounded" checked>
                                <label for="sameAsShipping" class="ml-2 text-xs text-gray-500">
                                    Billing address is same as shipping address
                                </label>
                            </div>
                            <div id="billing-address-section" class="hidden"></div>

                            <textarea name="order_notes" id="orderNotes" rows="2" class="w-full border border-pink-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300 transition-colors mt-3" placeholder="Order notes (optional) — any special instructions..."></textarea>
                        </div>

                        <!-- Terms -->
                        <div class="mb-5">
                            <div class="flex items-start">
                                <input type="checkbox" id="terms" name="terms" required class="text-primary focus:ring-primary mt-0.5 rounded">
                                <label for="terms" class="ml-2 text-xs text-gray-500 leading-relaxed">
                                    I agree to the <a href="/legal-policies" target="_blank" class="text-primary hover:underline font-semibold">Terms &amp; Conditions</a> and <a href="/privacy-policy" target="_blank" class="text-primary hover:underline font-semibold">Privacy Policy</a>.
                                </label>
                            </div>
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row justify-between items-center gap-3 pt-4 border-t border-pink-50">
                            <a href="/cart" class="text-primary hover:text-pink-600 text-sm font-semibold transition-colors duration-300 flex items-center justify-center sm:justify-start gap-2 w-full sm:w-auto py-2">
                                <i class="fas fa-arrow-left text-xs"></i>
                                <span>Return to Cart</span>
                            </a>
                            <button type="submit" class="text-white px-8 py-3 rounded-full font-bold text-sm sm:text-base transition-all duration-300 hover:shadow-xl hover:-translate-y-0.5 flex items-center justify-center gap-2 w-full sm:w-auto" style="background: linear-gradient(115deg, #FF7DA0 0%, #FFC275 100%); box-shadow: 0 6px 18px rgba(255, 125, 160, 0.35);">
                                <i class="fas fa-lock text-xs"></i>
                                <span id="payBtnAmount">Pay Rs. {{ number_format($total, 2) }}</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-2xl p-4 sm:p-5 lg:sticky lg:top-24 relative overflow-hidden" style="box-shadow: 0 6px 20px rgba(17, 24, 39, 0.06);">
                        <div class="absolute top-0 left-0 w-full h-[3px]" style="background: linear-gradient(to right, #FF7DA0, #FFC275);"></div>
                        <h2 class="text-base sm:text-lg font-bold text-gray-800 mb-3">Order Summary</h2>

                        <div class="space-y-2.5 mb-4 max-h-64 overflow-y-auto pr-1">
                            @if($cartItems->count() > 0)
                                @foreach($cartItems as $item)
                                    <div class="flex items-center gap-2.5 p-2 rounded-xl border border-pink-50 bg-pink-50/30">
                                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden relative">
                                            @if($item->primary_image)
                                                <img src="{{ asset('storage/vendor/products/images/' . $item->primary_image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-xl">📦</span>
                                            @endif
                                            <span class="absolute -top-1 -right-1 w-4.5 h-4.5 min-w-[18px] px-0.5 text-white text-[10px] font-bold rounded-full flex items-center justify-center" style="background: linear-gradient(115deg, #FF7DA0, #E85D85);">{{ $item->cq }}</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-semibold text-gray-800 text-xs sm:text-sm truncate m-0">{{ $item->name }}</h3>
                                            <p class="text-gray-400 text-[11px] m-0 truncate">{{ $item->brand ?? 'N/A' }} · Qty {{ $item->cq }}</p>
                                        </div>
                                        <span class="font-bold text-gray-800 text-xs sm:text-sm whitespace-nowrap">Rs. {{ number_format($item->selling_price * $item->cq, 0) }}</span>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center py-4">
                                    <p class="text-gray-500 text-sm">Your cart is empty</p>
                                    <a href="/" class="text-primary hover:underline text-sm font-semibold">Continue Shopping</a>
                                </div>
                            @endif
                        </div>

                        <div class="space-y-2 mb-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Subtotal</span>
                                <span class="text-gray-800 font-medium">Rs. {{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Shipping</span>
                                @if($shipping == 0)
                                    <span class="text-green-600 font-semibold">Free Delivery</span>
                                @else
                                    <span class="text-gray-800 font-medium">Rs. {{ number_format($shipping, 2) }}</span>
                                @endif
                            </div>
                            <!-- COD Admin Fee — hidden by default; JS shows it when COD is selected -->
                            <div class="flex justify-between hidden" id="codFeeSummaryLine">
                                <span class="text-gray-500">COD Admin Fee</span>
                                <span class="text-red-500 font-medium">+Rs. {{ number_format($codAdminFee, 2) }}</span>
                            </div>
                            <!-- GST line — disabled for now (future reserved). Re-enable when GST returns.
                            <div class="flex justify-between">
                                <span class="text-gray-500">GST (17%)</span>
                                <span class="text-gray-800 font-medium">Rs. {{ number_format($tax, 2) }}</span>
                            </div>
                            -->
                            <div class="border-t border-pink-50 pt-2.5">
                                <div class="flex justify-between text-base font-bold">
                                    <span class="text-gray-800">Total</span>
                                    <span class="text-primary" id="orderSummaryTotal">Rs. {{ number_format($total, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-center gap-3 text-gray-400 text-[11px] pt-2 border-t border-pink-50 flex-wrap">
                            <span><i class="fas fa-lock mr-1"></i>SSL Secure</span>
                            <span><i class="fas fa-undo mr-1"></i>Easy Returns</span>
                            <span><i class="fas fa-headset mr-1"></i>24/7 Support</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-footer />

    <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6 text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-green-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">Order Placed Successfully!</h3>
            <p class="text-gray-600 mb-4">Thank you for your purchase. Your order has been confirmed.</p>
            <div class="bg-gray-50 rounded-lg p-4 mb-4 text-left">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm text-gray-600">Order Number:</span>
                    <span class="font-semibold text-gray-800" id="successOrderNumber">—</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Estimated Delivery:</span>
                    <span class="font-semibold text-gray-800">{{ date('M d, Y', strtotime('+3 days')) }}</span>
                </div>
            </div>
            <div class="flex space-x-3">
                <button onclick="closeSuccessModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-300">
                    Continue Shopping
                </button>
                <a href="/customer/orders" class="flex-1 px-4 py-2 bg-primary text-white rounded-lg hover:opacity-90 transition-colors duration-300 text-center">
                    Track Order
                </a>
            </div>
        </div>
    </div>

    <!-- ================= COD UPSELL — FLOATING ANIMATED SCENE ================= -->
    <div id="codUpsellOverlay" role="dialog" aria-modal="true" aria-label="Payment tip"
         style="z-index: 9999;"
         class="fixed inset-0 hidden items-center justify-center p-3 sm:p-4 cod-upsell-overlay">
        <div class="absolute inset-0" onclick="closeCodUpsell(false)"></div>

        <div class="relative z-10 w-full max-w-md mx-auto cod-upsell-canvas">

            <!-- Floating decorative scene (behind content, no box) -->
            <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                <div class="upsell-aura absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[150%] h-[150%] rounded-full"></div>

                <!-- Delivery truck driving in from left -->
                <div class="truck-drive absolute -top-10 left-0 text-5xl select-none">🚚</div>
                <!-- Parcel floating top right -->
                <div class="parcel-float absolute -top-8 right-2 text-4xl select-none">📦</div>
                <!-- Card tilting -->
                <div class="card-tilt absolute top-32 -left-4 text-3xl select-none">💳</div>
                <!-- Coins popping -->
                <div class="coin-pop absolute top-48 -right-4 text-3xl select-none" style="animation-delay:.2s">💰</div>
                <div class="coin-pop absolute top-72 -left-3 text-2xl select-none" style="animation-delay:.6s">🪙</div>
                <!-- Sparkles -->
                <div class="sparkle absolute top-6 left-1/2 text-xl select-none" style="animation-delay:.1s">✨</div>
                <div class="sparkle absolute top-24 right-1/4 text-base select-none" style="animation-delay:.5s">✨</div>
                <div class="sparkle absolute bottom-24 left-1/4 text-base select-none" style="animation-delay:.9s">✨</div>
            </div>

            <!-- Floating content (no outer card background) -->
            <div class="relative flex flex-col items-center text-center px-2 sm:px-1 py-3 sm:py-1">

                <button type="button" onclick="closeCodUpsell(false)"
                        class="absolute -top-10 right-0 w-9 h-9 rounded-full bg-white/90 text-gray-600 hover:text-pink-600 hover:bg-white flex items-center justify-center shadow-lg transition"
                        aria-label="Close">
                    <i class="fas fa-times text-sm"></i>
                </button>

                <!-- Badge -->
                <span class="inline-flex items-center gap-1.5 px-4 py-2 sm:px-3.5 sm:py-1.5 rounded-full text-xs font-bold text-white mb-4 sm:mb-3"
                      style="background: linear-gradient(115deg, #FF7DA0, #FFC275); box-shadow: 0 6px 18px rgba(255,125,160,.45);">
                    <span>🎉</span> Payment Tip
                </span>

                <!-- Heading -->
                <h3 class="text-3xl sm:text-3xl font-extrabold text-white leading-tight drop-shadow-lg mb-2.5 sm:mb-1.5">
                    Pay Online &amp; Save
                    <span class="bg-clip-text text-transparent whitespace-nowrap"
                          style="background-image: linear-gradient(115deg,#FFE0A3,#FFB067);">Rs. 100</span>
                </h3>
                <p class="text-sm sm:text-sm text-white/85 mb-5 sm:mb-4 max-w-xs">
                    Cash on Delivery par Rs. 100 extra fee lagti hai.<br>Online payment bilkul free hai.
                </p>

                <!-- Comparison chips -->
                <div class="flex items-stretch gap-3 sm:gap-2 w-full mb-4 sm:mb-3">
                    <div class="glass-chip flex-1 rounded-2xl px-3.5 py-3.5 sm:px-3 sm:py-2.5 text-left border border-green-200">
                        <div class="flex items-center gap-1.5 text-xs sm:text-[11px] font-bold text-green-700 uppercase tracking-wide">
                            <span class="check-bounce">✅</span> Online
                        </div>
                        <div class="mt-1 sm:mt-0.5 text-xl sm:text-lg font-extrabold text-green-600 leading-none">Rs. 0</div>
                        <div class="text-[11px] sm:text-[10px] text-green-700/80 mt-0.5">No extra fee · 😄</div>
                    </div>
                    <div class="glass-chip cod-shake flex-1 rounded-2xl px-3.5 py-3.5 sm:px-3 sm:py-2.5 text-left border border-amber-200">
                        <div class="flex items-center gap-1.5 text-xs sm:text-[11px] font-bold text-amber-800 uppercase tracking-wide">
                            <span>❌</span> COD
                        </div>
                        <div class="mt-1 sm:mt-0.5 text-xl sm:text-lg font-extrabold text-red-500 leading-none">Rs. 100</div>
                        <div class="text-[11px] sm:text-[10px] text-amber-800/80 mt-0.5">Extra fee · 😟</div>
                    </div>
                </div>

                <!-- Benefits — compact row -->
                <div class="flex gap-2 sm:gap-1.5 w-full mb-5 sm:mb-4 text-[11px] sm:text-[11px] font-semibold text-gray-700">
                    <div class="glass-chip-soft flex-1 rounded-full px-2.5 py-2.5 sm:px-2 sm:py-1.5 whitespace-nowrap">💸 Rs. 100 bachao</div>
                    <div class="glass-chip-soft flex-1 rounded-full px-2.5 py-2.5 sm:px-2 sm:py-1.5 whitespace-nowrap">⚡ Fast processing</div>
                    <div class="glass-chip-soft flex-1 rounded-full px-2.5 py-2.5 sm:px-2 sm:py-1.5 whitespace-nowrap">🎁 Extra deals</div>
                </div>

                <!-- Primary button -->
                <button type="button" onclick="selectCreditFromUpsell()"
                    class="btn-pulse-glow w-full py-4 sm:py-3.5 px-5 rounded-full text-white font-bold text-base sm:text-sm transition-all duration-300 hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2 mb-3 sm:mb-2"
                    style="background: linear-gradient(115deg, #FF7DA0 0%, #FFC275 100%);">
                    <i class="fas fa-credit-card"></i>
                    <span>Pay Online — Save Rs. 100</span>
                </button>

                <!-- Secondary -->
                <button type="button" onclick="selectCodFromUpsell()"
                    class="w-full py-3 sm:py-2 px-4 rounded-full text-sm sm:text-sm font-semibold text-white/85 hover:text-white hover:bg-white/10 transition-colors">
                    No thanks, COD (+Rs. 100)
                </button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/search.js') }}?v={{ @filemtime(public_path('js/search.js')) ?: 1 }}"></script>
    <script>
        const CK_CSRF = '{{ csrf_token() }}';

        /* ============================================================
           TOTALS — COD ADMIN FEE SUPPORT
           ============================================================ */
        const CK_BASE_TOTAL = {{ (float) $total }};
        const CK_COD_FEE    = {{ (float) $codAdminFee }};

        function ckFormatRs(n) {
            return Number(n).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        function ckUpdateTotalsForPayment(isCod) {
            const grandTotal = CK_BASE_TOTAL + (isCod ? CK_COD_FEE : 0);
            const formatted  = 'Rs. ' + ckFormatRs(grandTotal);

            // Pay button label
            const payBtn = document.getElementById('payBtnAmount');
            if (payBtn) payBtn.textContent = 'Pay ' + formatted;

            // Order Summary total
            const sumTotal = document.getElementById('orderSummaryTotal');
            if (sumTotal) sumTotal.textContent = formatted;

            // COD fee line (only visible on COD)
            const codLine = document.getElementById('codFeeSummaryLine');
            if (codLine) codLine.classList.toggle('hidden', !isCod);
        }

        /* ============================================================
           LOCATION SELECTOR
           ============================================================ */
        const CKLocationState = {
            level: 'province',
            province: null,
            district: null,
            city: null,
            provinces: [],
            districts: [],
            cities: [],
            search: '',
            isOpen: false,
            isLoading: false,
        };

        async function ckSafeFetch(url, options = {}) {
            try {
                const res = await fetch(url, options);
                const ct = res.headers.get('content-type') || '';
                if (!ct.includes('application/json')) return null;
                return await res.json();
            } catch (err) {
                console.warn('ckSafeFetch failed:', url, err);
                return null;
            }
        }

        function initCheckoutLocationSelector() {
            const trigger = document.getElementById('checkout-location-display');
            const dropdown = document.getElementById('checkout-location-dropdown');
            const searchInput = document.getElementById('checkout-location-search');
            const closeBtn = document.getElementById('checkout-location-close-btn');
            if (!trigger || !dropdown) return;

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                if (CKLocationState.isOpen) ckCloseLocationDropdown();
                else ckOpenLocationDropdown();
            });
            dropdown.addEventListener('click', function (e) { e.stopPropagation(); });
            searchInput.addEventListener('input', function () {
                CKLocationState.search = this.value.toLowerCase().trim();
                ckRenderLocationList();
            });
            closeBtn.addEventListener('click', ckCloseLocationDropdown);
            document.addEventListener('click', function () {
                if (CKLocationState.isOpen) ckCloseLocationDropdown();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && CKLocationState.isOpen) ckCloseLocationDropdown();
            });
        }

        function ckOpenLocationDropdown() {
            const dropdown = document.getElementById('checkout-location-dropdown');
            CKLocationState.isOpen = true;
            dropdown.classList.remove('hidden');
            document.getElementById('checkout-location-search').value = '';
            CKLocationState.search = '';

            if (!CKLocationState.province) {
                CKLocationState.level = 'province';
                ckLoadProvinces();
            } else if (!CKLocationState.district) {
                CKLocationState.level = 'district';
                ckLoadDistricts(CKLocationState.province.id);
            } else if (!CKLocationState.city) {
                CKLocationState.level = 'city';
                ckLoadCities(CKLocationState.district.id);
            } else {
                CKLocationState.level = 'city';
                ckRenderBreadcrumb();
                ckRenderLocationList();
            }
            setTimeout(() => document.getElementById('checkout-location-search').focus(), 50);
        }

        function ckCloseLocationDropdown() {
            CKLocationState.isOpen = false;
            document.getElementById('checkout-location-dropdown').classList.add('hidden');
        }

        async function ckLoadProvinces() {
            CKLocationState.isLoading = true;
            ckRenderLocationList(true);
            const data = await ckSafeFetch('/customer/address/provinces');
            CKLocationState.provinces = (data && data.provinces) || [];
            CKLocationState.isLoading = false;
            ckRenderBreadcrumb();
            ckRenderLocationList();
        }

        async function ckLoadDistricts(provinceId) {
            CKLocationState.isLoading = true;
            CKLocationState.districts = [];
            ckRenderLocationList(true);
            const data = await ckSafeFetch(`/customer/address/districts/${provinceId}`);
            CKLocationState.districts = (data && data.districts) || [];
            CKLocationState.isLoading = false;
            ckRenderBreadcrumb();
            ckRenderLocationList();
        }

        async function ckLoadCities(districtId) {
            CKLocationState.isLoading = true;
            CKLocationState.cities = [];
            ckRenderLocationList(true);
            const data = await ckSafeFetch(`/customer/address/cities/${districtId}`);
            CKLocationState.cities = (data && data.cities) || [];
            CKLocationState.isLoading = false;
            ckRenderBreadcrumb();
            ckRenderLocationList();
        }

        function ckRenderBreadcrumb() {
            const bc = document.getElementById('checkout-location-breadcrumb');
            bc.innerHTML = '';
            if (!CKLocationState.province) {
                bc.innerHTML = '<span class="text-xs text-gray-400">Pakistan</span>';
                return;
            }
            const pk = document.createElement('span');
            pk.className = 'ck-breadcrumb-chip';
            pk.innerHTML = '<i class="fas fa-flag text-[10px]"></i> Pakistan';
            bc.appendChild(pk);

            const provChip = document.createElement('button');
            provChip.type = 'button';
            provChip.className = 'ck-breadcrumb-chip hover:bg-pink-100';
            provChip.innerHTML = `${CKLocationState.province.name} <i class="fas fa-times text-[9px] opacity-60"></i>`;
            provChip.onclick = () => {
                CKLocationState.province = null;
                CKLocationState.district = null;
                CKLocationState.city = null;
                CKLocationState.level = 'province';
                ckUpdateHiddenFields();
                ckUpdateDisplayText();
                ckLoadProvinces();
            };
            bc.appendChild(provChip);

            if (CKLocationState.district) {
                const distChip = document.createElement('button');
                distChip.type = 'button';
                distChip.className = 'ck-breadcrumb-chip hover:bg-pink-100';
                distChip.innerHTML = `${CKLocationState.district.name} <i class="fas fa-times text-[9px] opacity-60"></i>`;
                distChip.onclick = () => {
                    CKLocationState.district = null;
                    CKLocationState.city = null;
                    CKLocationState.level = 'district';
                    ckUpdateHiddenFields();
                    ckUpdateDisplayText();
                    ckLoadDistricts(CKLocationState.province.id);
                };
                bc.appendChild(distChip);
            }

            if (CKLocationState.city) {
                const cityChip = document.createElement('span');
                cityChip.className = 'ck-breadcrumb-chip';
                cityChip.textContent = CKLocationState.city.name;
                bc.appendChild(cityChip);
            }
        }

        function ckRenderLocationList(loading = false) {
            const list = document.getElementById('checkout-location-list');
            list.innerHTML = '';

            if (loading) {
                list.innerHTML = `<div class="px-4 py-6 text-center text-sm text-gray-400"><i class="fas fa-spinner fa-spin mr-2"></i> Loading...</div>`;
                return;
            }

            let items = [];
            if (CKLocationState.level === 'province') items = CKLocationState.provinces;
            else if (CKLocationState.level === 'district') items = CKLocationState.districts;
            else items = CKLocationState.cities;

            const q = CKLocationState.search;
            if (q) items = items.filter(i => (i.name || '').toLowerCase().includes(q));

            if (items.length === 0) {
                list.innerHTML = `<div class="px-4 py-6 text-center text-sm text-gray-400"><i class="fas fa-search mr-2"></i> No results found</div>`;
                return;
            }

            items.forEach(item => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ck-location-item w-full text-left px-4 py-2.5 text-sm text-gray-700 flex items-center justify-between';
                btn.innerHTML = `<span>${item.name}</span><i class="fas fa-chevron-right text-[10px] text-gray-300"></i>`;
                btn.onclick = () => ckHandleLocationSelect(item);
                list.appendChild(btn);
            });
        }

        function ckHandleLocationSelect(item) {
            if (CKLocationState.level === 'province') {
                CKLocationState.province = item;
                CKLocationState.district = null;
                CKLocationState.city = null;
                CKLocationState.level = 'district';
                ckUpdateHiddenFields();
                ckUpdateDisplayText();
                document.getElementById('checkout-location-search').value = '';
                CKLocationState.search = '';
                ckLoadDistricts(item.id);
            } else if (CKLocationState.level === 'district') {
                CKLocationState.district = item;
                CKLocationState.city = null;
                CKLocationState.level = 'city';
                ckUpdateHiddenFields();
                ckUpdateDisplayText();
                document.getElementById('checkout-location-search').value = '';
                CKLocationState.search = '';
                ckLoadCities(item.id);
            } else if (CKLocationState.level === 'city') {
                CKLocationState.city = item;
                ckUpdateHiddenFields();
                ckUpdateDisplayText();
                ckCloseLocationDropdown();
            }
        }

        function ckUpdateHiddenFields() {
            document.getElementById('checkout_province_id').value = CKLocationState.province ? CKLocationState.province.id : '';
            document.getElementById('checkout_district_id').value = CKLocationState.district ? CKLocationState.district.id : '';
            document.getElementById('checkout_city_id').value     = CKLocationState.city ? CKLocationState.city.id : '';
            document.getElementById('checkout_location_display_hidden').value = document.getElementById('checkout-location-display').value || '';
        }

        function ckUpdateDisplayText() {
            const parts = [];
            if (CKLocationState.city) parts.push(CKLocationState.city.name);
            if (CKLocationState.district) parts.push(CKLocationState.district.name);
            if (CKLocationState.province) parts.push(CKLocationState.province.name);
            parts.push('Pakistan');
            const text = parts.join(', ');
            document.getElementById('checkout-location-display').value = text;
            document.getElementById('checkout_location_display_hidden').value = text;
        }

        function ckResetLocationSelector() {
            CKLocationState.level = 'province';
            CKLocationState.province = null;
            CKLocationState.district = null;
            CKLocationState.city = null;
            CKLocationState.provinces = [];
            CKLocationState.districts = [];
            CKLocationState.cities = [];
            CKLocationState.search = '';
            document.getElementById('checkout-location-display').value = '';
            document.getElementById('checkout-location-search').value = '';
            document.getElementById('checkout-location-list').innerHTML = '';
            document.getElementById('checkout-location-breadcrumb').innerHTML = '';
            ckUpdateHiddenFields();
            ckCloseLocationDropdown();
        }

        /* ============================================================
           PAYMENT METHOD & COD UPSELL
           ============================================================ */
        const creditRadio = document.querySelector('input[name="payment_method"][value="credit_card"]');
        const codRadio = document.querySelector('input[name="payment_method"][value="cod"]');
        const creditCardForm = document.getElementById('credit-card-form');
        const codUpsellOverlay = document.getElementById('codUpsellOverlay');
        const codFeeBadge = document.getElementById('codFeeBadge');
        let codConfirmed = false;

        function syncPaymentUI() {
            const isCod = codRadio && codRadio.checked;
            if (creditCardForm) {
                creditCardForm.classList.toggle('hidden', !!isCod);
            }
            if (codFeeBadge) {
                codFeeBadge.classList.toggle('ring-2', !!isCod);
                codFeeBadge.classList.toggle('ring-red-300', !!isCod);
            }
            ckUpdateTotalsForPayment(!!isCod);
        }

        function handleCodIntent(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            openCodUpsell();
            return false;
        }

        function openCodUpsell() {
            if (!codUpsellOverlay) return;
            codUpsellOverlay.classList.remove('hidden');
            codUpsellOverlay.classList.add('flex');
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(() => codUpsellOverlay.classList.add('is-open'));
        }

        function closeCodUpsell(selectCod = false) {
            if (!codUpsellOverlay) return;
            codUpsellOverlay.classList.remove('is-open');
            setTimeout(() => {
                codUpsellOverlay.classList.add('hidden');
                codUpsellOverlay.classList.remove('flex');
                document.body.style.overflow = '';
            }, 260);

            if (selectCod) {
                codConfirmed = true;
                if (codRadio) codRadio.checked = true;
                setTimeout(() => { codConfirmed = false; }, 400);
            } else {
                if (creditRadio) creditRadio.checked = true;
            }
            syncPaymentUI();
        }

        function selectCreditFromUpsell() {
            closeCodUpsell(false);
        }

        function selectCodFromUpsell() {
            closeCodUpsell(true);
        }

        if (creditRadio) {
            creditRadio.addEventListener('change', function () {
                if (this.checked) syncPaymentUI();
            });
        }
        if (codRadio) {
            codRadio.addEventListener('change', function () {
                if (this.checked && !codConfirmed) {
                    this.checked = false;
                    if (creditRadio) creditRadio.checked = true;
                    syncPaymentUI();
                    openCodUpsell();
                } else if (this.checked) {
                    syncPaymentUI();
                }
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && codUpsellOverlay && !codUpsellOverlay.classList.contains('hidden')) {
                closeCodUpsell(false);
            }
        });

        /* ============================================================
           EXISTING CHECKOUT JS
           ============================================================ */
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const requiredFields = ['email', 'phone'];
            let isValid = true;

            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('border-red-500');
                    input.addEventListener('input', function() { this.classList.remove('border-red-500'); });
                }
            });

            if (!document.getElementById('terms').checked) {
                isValid = false;
                showMessage('Please agree to the Terms & Conditions', 'error');
                return;
            }

            const checkedPayment = document.querySelector('input[name="payment_method"]:checked');
            const paymentMethod = checkedPayment ? checkedPayment.value : 'credit_card';
            if (paymentMethod === 'credit_card') {
                const cardNumber = document.getElementById('cardNumber').value;
                const expiryDate = document.getElementById('expiryDate').value;
                const cvv = document.getElementById('cvv').value;
                const cardholderName = document.getElementById('cardholderName').value;

                if (!cardNumber || !expiryDate || !cvv || !cardholderName) {
                    showMessage('Please fill in all credit card details', 'error');
                    return;
                }
                const cleanedCardNumber = cardNumber.replace(/\s/g, '');
                if (!/^\d{16}$/.test(cleanedCardNumber)) {
                    showMessage('Please enter a valid 16-digit card number', 'error');
                    return;
                }
                const expiryRegex = /^(0[1-9]|1[0-2])\/\d{2}$/;
                if (!expiryRegex.test(expiryDate)) {
                    showMessage('Please enter a valid expiry date (MM/YY)', 'error');
                    return;
                }
                if (!/^\d{3,4}$/.test(cvv)) {
                    showMessage('Please enter a valid CVV (3 or 4 digits)', 'error');
                    return;
                }
            }

            if (!isValid) {
                showMessage('Please fill in all required fields', 'error');
                return;
            }

            const email = document.getElementById('email').value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showMessage('Please enter a valid email address', 'error');
                return;
            }

            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Processing Payment...</span>';
            submitButton.disabled = true;

            const formData = new FormData(this);
            if (location.href.toLowerCase().includes('buy')) {
                formData.append('single_buy', 1);
            }
            fetch(this.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CK_CSRF, 'Accept': 'application/json' },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.login_required && data.redirect) { window.location.href = data.redirect; return; }
                if (data.whatsapp_mode && data.whatsapp_url) {
                    showMessage(data.message || 'Please complete your order on WhatsApp.', 'error');
                    window.open(data.whatsapp_url, '_blank');
                    submitButton.innerHTML = originalText;
                    submitButton.disabled = false;
                    return;
                }
                if (data.success) {
                    if (data.order_id) {
                        const el = document.getElementById('successOrderNumber');
                        if (el) el.textContent = 'ORD-' + String(data.order_id).padStart(6, '0');
                    }
                    document.getElementById('successModal').classList.remove('hidden');
                } else {
                    showMessage(data.message || 'Something went wrong', 'error');
                    submitButton.innerHTML = originalText;
                    submitButton.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Something went wrong. Please try again.', 'error');
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            });
        });

        // Save new address
        document.getElementById('save-new-address').addEventListener('click', function() {
            const formData = new FormData();
            const addressSection = document.getElementById('new-address-section');
            const inputs = addressSection.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                if (input.name) formData.append(input.name, input.value);
            });
            formData.append('user_id', '{{ Auth::id() }}');

            formData.set('location_display', document.getElementById('checkout-location-display').value || '');

            const button = this;
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            button.disabled = true;

            fetch('/customer/address/save', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CK_CSRF, 'Accept': 'application/json' },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    showMessage(data.message || 'Failed to save address', 'error');
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Something went wrong', 'error');
                button.innerHTML = originalText;
                button.disabled = false;
            });
        });

        function closeSuccessModal() {
            document.getElementById('successModal').classList.add('hidden');
            window.location.href = '{{ route("home") }}';
        }

        function showMessage(message, type) {
            const messageEl = document.createElement('div');
            messageEl.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 transform transition-transform duration-300 ${
                type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
            }`;
            messageEl.innerHTML = `<div class="flex items-center space-x-2"><i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'}"></i><span>${message}</span></div>`;
            document.body.appendChild(messageEl);
            setTimeout(() => {
                messageEl.style.transform = 'translateX(100%)';
                setTimeout(() => { document.body.removeChild(messageEl); }, 300);
            }, 3000);
        }

        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('92')) {
                value = '+' + value.substring(0, 12);
                if (value.length > 3) value = value.substring(0, 3) + ' ' + value.substring(3);
                if (value.length > 7) value = value.substring(0, 7) + ' ' + value.substring(7);
            } else {
                value = value.substring(0, 11);
                if (value.length > 4) value = value.substring(0, 4) + ' ' + value.substring(4);
            }
            e.target.value = value;
        });

        document.getElementById('cardNumber').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '').substring(0, 16);
            let formatted = '';
            for (let i = 0; i < value.length; i += 4) formatted += value.substring(i, i + 4) + ' ';
            e.target.value = formatted.trim();
        });

        document.getElementById('expiryDate').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '').substring(0, 4);
            e.target.value = value.length >= 2 ? value.substring(0, 2) + '/' + value.substring(2) : value;
        });

        function toggleCVV() {
            const cvvInput = document.getElementById('cvv');
            const toggleButton = cvvInput.nextElementSibling;
            if (cvvInput.type === 'password') {
                cvvInput.type = 'text';
                toggleButton.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                cvvInput.type = 'password';
                toggleButton.innerHTML = '<i class="fas fa-eye"></i>';
            }
        }

        function showCreditCardForm() {
            if (creditCardForm) creditCardForm.classList.remove('hidden');
        }
        function hideCreditCardForm() {
            if (creditCardForm) creditCardForm.classList.add('hidden');
        }

        function showNewAddressSection() {
            document.getElementById('new-address-section').classList.remove('hidden');
            document.querySelectorAll('input[name="address_id"]').forEach(radio => {
                if (radio.value !== 'new') radio.checked = false;
            });
        }

        function cancelNewAddress() {
            document.getElementById('new-address-section').classList.add('hidden');
            ckResetLocationSelector();
            const firstAddress = document.querySelector('input[name="address_id"]:not([value="new"])');
            if (firstAddress) firstAddress.checked = true;
        }

        document.getElementById('sameAsShipping').addEventListener('change', function() {
            const billingSection = document.getElementById('billing-address-section');
            if (!this.checked) billingSection.classList.remove('hidden');
            else billingSection.classList.add('hidden');
        });

        window.addEventListener('pageshow', function (e) { if (e.persisted) location.reload(); });

        // Init
        document.addEventListener('DOMContentLoaded', function () {
            initCheckoutLocationSelector();
            syncPaymentUI();
        });
    </script>
</body>
</html>