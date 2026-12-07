<!DOCTYPE html>
<html lang="en">
<head>
    <script src="{{ asset('js/img-fallback.js') }}"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Addresses | MJ Cheezain</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-customer.theme />
    <style>
        .address-card { transition: all 0.3s ease; }
        .address-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(232, 93, 133, 0.12);
        }
        .default-address { border-left: 4px solid #10b981; }

        .address-form {
            transition: all 0.3s ease;
            max-height: 0;
            overflow: hidden;
            display: none;
        }
        .address-form.open { display: block; max-height: 3000px; }

        @keyframes slideIn {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }
        .notification { animation: slideIn 0.3s ease-out; }

        #location-dropdown { animation: dropIn 0.15s ease-out; }
        @keyframes dropIn {
            from { opacity: 0; transform: translateY(-4px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .location-item { transition: background-color 0.1s ease; cursor: pointer; }
        .location-item:hover { background-color: #fdf2f8; }
        .loc-breadcrumb-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 10px;
            font-size: 12px;
            background-color: #fdf2f8;
            color: #db2777;
            border-radius: 9999px;
        }
        #location-list {
            max-height: 280px;
            overflow-y: auto;
            scrollbar-width: thin;
        }
        #location-list::-webkit-scrollbar { width: 6px; }
        #location-list::-webkit-scrollbar-thumb { background: #f3c3d2; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="flex min-h-screen">
        <x-customer.sidebar :basic_info="$basic_info"/>

        <div class="flex flex-col flex-1 min-w-0">
            <x-customer.header title="My Addresses" subtitle="Manage shipping addresses for faster checkout" :basic_info="$basic_info" />

            <main class="flex-1 p-4 md:p-6 lg:p-8 pb-28 md:pb-8 page-enter">
                <div class="flex justify-end mb-4 -mt-2 md:mt-0 relative z-10">
                    <button id="add-address-btn" class="w-full md:w-auto px-5 py-3 brand-gradient brand-shadow text-white rounded-2xl md:rounded-full text-sm font-semibold hover:-translate-y-0.5 transition-transform flex items-center justify-center">
                        <i class="fas fa-plus mr-2"></i>Add New Address
                    </button>
                </div>

                <div id="address-form" class="address-form app-card p-5 md:p-6 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900" id="form-title">Add New Address</h3>
                        <button id="close-form-btn" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <form id="new-address-form" action="" method="POST">
                        <input type="hidden" id="address_id" name="address_id" value="">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="address_type" class="block text-sm font-medium text-gray-700 mb-1">Address Type</label>
                                <input type="text" id="address_type" name="address_type" class="w-full px-4 py-2 border border-pink-100 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300" placeholder="Home, Work, etc.">
                            </div>

                            <div>
                                <label for="full-name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <input type="text" id="full-name" name="full-name" class="w-full px-4 py-2 border border-pink-100 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300">
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="w-full px-4 py-2 border border-pink-100 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300">
                            </div>

                            <div>
                                <label for="address-line1" class="block text-sm font-medium text-gray-700 mb-1">Address Line 1</label>
                                <input type="text" id="address-line1" name="address-line1" class="w-full px-4 py-2 border border-pink-100 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300">
                            </div>

                            <div>
                                <label for="address-line2" class="block text-sm font-medium text-gray-700 mb-1">Address Line 2 (Optional)</label>
                                <input type="text" id="address-line2" name="address-line2" class="w-full px-4 py-2 border border-pink-100 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300">
                            </div>

                            <div class="relative" id="location-selector">
                                <label for="location-display" class="block text-sm font-medium text-gray-700 mb-1">Province, District, City / Area</label>
                                <div class="relative">
                                    <input type="text" id="location-display" readonly placeholder="Click to select location" class="w-full px-4 py-2 pr-10 border border-pink-100 rounded-xl bg-white cursor-pointer focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </span>
                                </div>

                                <input type="hidden" id="province_id" name="province_id" value="">
                                <input type="hidden" id="district_id" name="district_id" value="">
                                <input type="hidden" id="city_id" name="city_id" value="">

                                <div id="location-dropdown" class="hidden absolute left-0 right-0 mt-2 z-30 bg-white border border-pink-100 rounded-xl shadow-xl overflow-hidden">
                                    <div id="location-breadcrumb" class="px-3 pt-3 pb-2 border-b border-gray-100 flex flex-wrap gap-1.5 items-center"></div>
                                    <div class="px-3 py-2 border-b border-gray-100">
                                        <div class="relative">
                                            <input type="text" id="location-search" placeholder="Search..." class="w-full pl-9 pr-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                                <i class="fas fa-search text-xs"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div id="location-list" class="py-1"></div>
                                    <div class="px-3 py-2 bg-gray-50 border-t border-gray-100 text-[11px] text-gray-500 flex items-center justify-between">
                                        <span><i class="fas fa-info-circle mr-1"></i>Select step by step</span>
                                        <button type="button" id="location-close-btn" class="text-pink-500 hover:underline">Close</button>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="zip-code" class="block text-sm font-medium text-gray-700 mb-1">ZIP / Postal Code</label>
                                <input type="text" id="zip-code" name="zip-code" class="w-full px-4 py-2 border border-pink-100 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                                <input type="text" value="Pakistan" disabled class="w-full px-4 py-2 border border-pink-100 rounded-xl bg-gray-100 text-gray-500 cursor-not-allowed">
                                <input type="hidden" id="country" name="country" value="Pakistan">
                            </div>
                        </div>

                        <div class="mt-6 flex items-center">
                            <input type="checkbox" id="default-address" name="default-address" class="h-4 w-4 text-pink-500 focus:ring-pink-300 border-pink-200 rounded">
                            <label for="default-address" class="ml-2 block text-sm text-gray-700">Set as default shipping address</label>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button" id="cancel-form-btn" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none">
                                Cancel
                            </button>
                            <button type="submit" name="add_address" id="submit-btn" class="px-5 py-2.5 brand-gradient brand-shadow text-white rounded-full text-sm font-semibold hover:opacity-90 focus:outline-none">
                                Save Address
                            </button>
                        </div>
                    </form>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="address-con">
                    @if(count($addresses) == 0)
                        <div class="col-span-full text-center py-12">
                            <i class="fas fa-map-marker-alt text-gray-300 text-5xl mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-1">No saved addresses</h3>
                            <p class="text-gray-500 mb-6">Add your addresses for faster checkout</p>
                            <button id="show-empty-add-btn" class="px-6 py-3 brand-gradient brand-shadow text-white rounded-full font-semibold hover:opacity-90 focus:outline-none">
                                <i class="fas fa-plus mr-2"></i>Add Address
                            </button>
                        </div>
                    @else
                        @foreach ($addresses as $address)
                            @php
                                // Defensive: works with old schema (state/city) AND new (location_display)
                                $locationText = '';
                                if (!empty($address->location_display ?? null)) {
                                    $locationText = $address->location_display;
                                } else {
                                    $oldParts = [];
                                    if (!empty($address->city  ?? null)) $oldParts[] = $address->city;
                                    if (!empty($address->state ?? null)) $oldParts[] = $address->state;
                                    $locationText = implode(', ', $oldParts);
                                }
                                $zipText   = $address->zip_code ?? '';
                                $countryTx = $address->country ?? 'Pakistan';
                                $phoneTx   = $address->phone   ?? '';
                                $line2Tx   = $address->address_line2 ?? '';
                                $addrType  = $address->address_type ?? 'Address';
                                $fullName  = $address->full_name ?? '';
                                $line1Tx   = $address->address_line1 ?? '';
                                $isDefault = !empty($address->is_default);
                            @endphp
                            <div class="address-card app-card {{ $isDefault ? 'default-address' : '' }}" data-address-id="{{ $address->id ?? '' }}">
                                <div class="p-6">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            @if ($isDefault)
                                                <div class="flex items-center mb-2">
                                                    <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full mr-2">Default</span>
                                                    <h3 class="text-lg font-medium text-gray-900">{{ $addrType }}</h3>
                                                </div>
                                            @else
                                                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ $addrType }}</h3>
                                            @endif
                                            <p class="text-gray-700">{{ $fullName }}</p>
                                            <p class="text-gray-700">{{ $line1Tx }}</p>
                                            @if ($line2Tx !== '')
                                                <p class="text-gray-700">{{ $line2Tx }}</p>
                                            @endif
                                            @if ($locationText !== '')
                                                <p class="text-gray-700">{{ $locationText }}</p>
                                            @endif
                                            @if ($zipText !== '')
                                                <p class="text-gray-700">Postal Code: {{ $zipText }}</p>
                                            @endif
                                            <p class="text-gray-700">{{ $countryTx }}</p>
                                            @if ($phoneTx !== '')
                                                <p class="text-gray-700 mt-2">Phone: {{ $phoneTx }}</p>
                                            @endif
                                        </div>
                                        <div class="flex space-x-2">
                                            @if (!$isDefault)
                                                <button onclick="setDefaultAddress({{ $address->id }})" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">
                                                    Set Default
                                                </button>
                                            @endif
                                            <button onclick="openEditForm({{ $address->id }})" class="p-2 text-brand hover:opacity-70 focus:outline-none">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button onclick="deleteAddress({{ $address->id }})" class="p-2 text-red-500 hover:text-red-700 focus:outline-none">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </main>
            <x-customer.mobile-nav />
        </div>
    </div>

    <div id="delete-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-exclamation text-red-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Delete Address</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">Are you sure you want to delete this address? This action cannot be undone.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" onclick="deleteAddress()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Delete</button>
                    <button type="button" onclick="closeDeleteModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            initializeAddressForm();
            initializeLocationSelector();
            activateCurrentSidebarLink();
        });

        function activateCurrentSidebarLink() {
            const currentPath = window.location.pathname;
            document.querySelectorAll('.sidebar-item').forEach(item => {
                if (item.getAttribute('href') === currentPath) item.classList.add('active');
            });
        }

        const LocationState = {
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

        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Safe fetch helper - never throws, always returns JSON or null
        async function safeFetchJSON(url, options = {}) {
            try {
                const res = await fetch(url, options);
                const ct  = res.headers.get('content-type') || '';
                if (!ct.includes('application/json')) return null;
                return await res.json();
            } catch (err) {
                console.warn('safeFetchJSON failed:', url, err);
                return null;
            }
        }

        function initializeLocationSelector() {
            const trigger   = document.getElementById('location-display');
            const dropdown  = document.getElementById('location-dropdown');
            const searchInput = document.getElementById('location-search');
            const closeBtn  = document.getElementById('location-close-btn');
            if (!trigger || !dropdown) return;

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                if (LocationState.isOpen) closeLocationDropdown();
                else openLocationDropdown();
            });
            dropdown.addEventListener('click', function (e) { e.stopPropagation(); });
            searchInput.addEventListener('input', function () {
                LocationState.search = this.value.toLowerCase().trim();
                renderLocationList();
            });
            closeBtn.addEventListener('click', closeLocationDropdown);
            document.addEventListener('click', function () {
                if (LocationState.isOpen) closeLocationDropdown();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && LocationState.isOpen) closeLocationDropdown();
            });
        }

        function openLocationDropdown() {
            const dropdown = document.getElementById('location-dropdown');
            LocationState.isOpen = true;
            dropdown.classList.remove('hidden');
            document.getElementById('location-search').value = '';
            LocationState.search = '';

            if (!LocationState.province) {
                LocationState.level = 'province';
                loadProvinces();
            } else if (!LocationState.district) {
                LocationState.level = 'district';
                loadDistricts(LocationState.province.id);
            } else if (!LocationState.city) {
                LocationState.level = 'city';
                loadCities(LocationState.district.id);
            } else {
                LocationState.level = 'city';
                renderBreadcrumb();
                renderLocationList();
            }
            setTimeout(() => document.getElementById('location-search').focus(), 50);
        }

        function closeLocationDropdown() {
            LocationState.isOpen = false;
            document.getElementById('location-dropdown').classList.add('hidden');
        }

        async function loadProvinces() {
            LocationState.isLoading = true;
            renderLocationList(true);
            const data = await safeFetchJSON('/customer/address/provinces');
            LocationState.provinces = (data && data.provinces) || [];
            LocationState.isLoading = false;
            renderBreadcrumb();
            renderLocationList();
        }

        async function loadDistricts(provinceId) {
            LocationState.isLoading = true;
            LocationState.districts = [];
            renderLocationList(true);
            const data = await safeFetchJSON(`/customer/address/districts/${provinceId}`);
            LocationState.districts = (data && data.districts) || [];
            LocationState.isLoading = false;
            renderBreadcrumb();
            renderLocationList();
        }

        async function loadCities(districtId) {
            LocationState.isLoading = true;
            LocationState.cities = [];
            renderLocationList(true);
            const data = await safeFetchJSON(`/customer/address/cities/${districtId}`);
            LocationState.cities = (data && data.cities) || [];
            LocationState.isLoading = false;
            renderBreadcrumb();
            renderLocationList();
        }

        function renderBreadcrumb() {
            const bc = document.getElementById('location-breadcrumb');
            bc.innerHTML = '';
            if (!LocationState.province) {
                bc.innerHTML = '<span class="text-xs text-gray-400">Pakistan</span>';
                return;
            }

            const pk = document.createElement('span');
            pk.className = 'loc-breadcrumb-chip';
            pk.innerHTML = '<i class="fas fa-flag text-[10px]"></i> Pakistan';
            bc.appendChild(pk);

            const provChip = document.createElement('button');
            provChip.type = 'button';
            provChip.className = 'loc-breadcrumb-chip hover:bg-pink-100';
            provChip.innerHTML = `${LocationState.province.name} <i class="fas fa-times text-[9px] opacity-60"></i>`;
            provChip.onclick = () => {
                LocationState.province = null;
                LocationState.district = null;
                LocationState.city = null;
                LocationState.level = 'province';
                updateHiddenFields();
                updateDisplayText();
                loadProvinces();
            };
            bc.appendChild(provChip);

            if (LocationState.district) {
                const distChip = document.createElement('button');
                distChip.type = 'button';
                distChip.className = 'loc-breadcrumb-chip hover:bg-pink-100';
                distChip.innerHTML = `${LocationState.district.name} <i class="fas fa-times text-[9px] opacity-60"></i>`;
                distChip.onclick = () => {
                    LocationState.district = null;
                    LocationState.city = null;
                    LocationState.level = 'district';
                    updateHiddenFields();
                    updateDisplayText();
                    loadDistricts(LocationState.province.id);
                };
                bc.appendChild(distChip);
            }

            if (LocationState.city) {
                const cityChip = document.createElement('span');
                cityChip.className = 'loc-breadcrumb-chip';
                cityChip.textContent = LocationState.city.name;
                bc.appendChild(cityChip);
            }
        }

        function renderLocationList(loading = false) {
            const list = document.getElementById('location-list');
            list.innerHTML = '';

            if (loading) {
                list.innerHTML = `<div class="px-4 py-6 text-center text-sm text-gray-400"><i class="fas fa-spinner fa-spin mr-2"></i> Loading...</div>`;
                return;
            }

            let items = [];
            if (LocationState.level === 'province')      items = LocationState.provinces;
            else if (LocationState.level === 'district') items = LocationState.districts;
            else                                          items = LocationState.cities;

            const q = LocationState.search;
            if (q) items = items.filter(i => (i.name || '').toLowerCase().includes(q));

            if (items.length === 0) {
                list.innerHTML = `<div class="px-4 py-6 text-center text-sm text-gray-400"><i class="fas fa-search mr-2"></i> No results found</div>`;
                return;
            }

            items.forEach(item => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'location-item w-full text-left px-4 py-2.5 text-sm text-gray-700 flex items-center justify-between';
                btn.innerHTML = `<span>${item.name}</span><i class="fas fa-chevron-right text-[10px] text-gray-300"></i>`;
                btn.onclick = () => handleLocationSelect(item);
                list.appendChild(btn);
            });
        }

        function handleLocationSelect(item) {
            if (LocationState.level === 'province') {
                LocationState.province = item;
                LocationState.district = null;
                LocationState.city = null;
                LocationState.level = 'district';
                updateHiddenFields();
                updateDisplayText();
                document.getElementById('location-search').value = '';
                LocationState.search = '';
                loadDistricts(item.id);
            } else if (LocationState.level === 'district') {
                LocationState.district = item;
                LocationState.city = null;
                LocationState.level = 'city';
                updateHiddenFields();
                updateDisplayText();
                document.getElementById('location-search').value = '';
                LocationState.search = '';
                loadCities(item.id);
            } else if (LocationState.level === 'city') {
                LocationState.city = item;
                updateHiddenFields();
                updateDisplayText();
                closeLocationDropdown();
            }
        }

        function updateHiddenFields() {
            document.getElementById('province_id').value = LocationState.province ? LocationState.province.id : '';
            document.getElementById('district_id').value = LocationState.district ? LocationState.district.id : '';
            document.getElementById('city_id').value     = LocationState.city ? LocationState.city.id : '';
        }

        function updateDisplayText() {
            const parts = [];
            if (LocationState.city)     parts.push(LocationState.city.name);
            if (LocationState.district) parts.push(LocationState.district.name);
            if (LocationState.province) parts.push(LocationState.province.name);
            parts.push('Pakistan');
            document.getElementById('location-display').value = parts.join(', ');
        }

        function resetLocationSelector() {
            LocationState.level = 'province';
            LocationState.province = null;
            LocationState.district = null;
            LocationState.city = null;
            LocationState.provinces = [];
            LocationState.districts = [];
            LocationState.cities = [];
            LocationState.search = '';
            document.getElementById('location-display').value = '';
            document.getElementById('location-search').value = '';
            document.getElementById('location-list').innerHTML = '';
            document.getElementById('location-breadcrumb').innerHTML = '';
            updateHiddenFields();
            closeLocationDropdown();
        }

        function setLocationFromSaved(data) {
            if (!data) return;
            LocationState.province = data.province_id ? { id: data.province_id, name: data.province_name || '' } : null;
            LocationState.district = data.district_id ? { id: data.district_id, name: data.district_name || '' } : null;
            LocationState.city     = data.city_id     ? { id: data.city_id,     name: data.city_name     || '' } : null;
            LocationState.level = LocationState.city ? 'city' : (LocationState.district ? 'district' : 'province');
            updateHiddenFields();
            document.getElementById('location-display').value = data.location_display || '';
        }

        function initializeAddressForm() {
            const addBtn = document.getElementById('add-address-btn');
            const addressForm = document.getElementById('address-form');
            const closeFormBtn = document.getElementById('close-form-btn');
            const cancelFormBtn = document.getElementById('cancel-form-btn');
            const showEmptyAddBtn = document.getElementById('show-empty-add-btn');

            if (addBtn) addBtn.addEventListener('click', function () {
                resetForm();
                addressForm.classList.add('open');
                addressForm.scrollIntoView({ behavior: 'smooth' });
            });
            if (showEmptyAddBtn) showEmptyAddBtn.addEventListener('click', function () {
                resetForm();
                addressForm.classList.add('open');
            });
            if (closeFormBtn)  closeFormBtn.addEventListener('click',  () => addressForm.classList.remove('open'));
            if (cancelFormBtn) cancelFormBtn.addEventListener('click', () => addressForm.classList.remove('open'));

            const formEl = document.getElementById('new-address-form');
            if (formEl) formEl.addEventListener('submit', function (e) { e.preventDefault(); saveAddress(); });
        }

        function resetForm() {
            document.getElementById('form-title').textContent = 'Add New Address';
            document.getElementById('new-address-form').reset();
            document.getElementById('address_id').value = '';
            document.getElementById('submit-btn').textContent = 'Save Address';
            resetLocationSelector();
        }

        async function saveAddress() {
            const formData = {
                _token: CSRF_TOKEN,
                address_id: document.getElementById('address_id').value,
                address_type: document.getElementById('address_type').value,
                full_name: document.getElementById('full-name').value,
                phone: document.getElementById('phone').value,
                address_line1: document.getElementById('address-line1').value,
                address_line2: document.getElementById('address-line2').value,
                province_id: document.getElementById('province_id').value,
                district_id: document.getElementById('district_id').value,
                city_id: document.getElementById('city_id').value,
                location_display: document.getElementById('location-display').value,
                zip_code: document.getElementById('zip-code').value,
                country: document.getElementById('country').value,
                default_address: document.getElementById('default-address').checked ? 1 : 0,
            };

            if (!formData.address_type)    return showNotification('Please enter address type', 'error');
            if (!formData.full_name)       return showNotification('Please enter full name', 'error');
            if (!formData.phone)           return showNotification('Please enter phone number', 'error');
            if (!formData.address_line1)   return showNotification('Please enter address line 1', 'error');
            if (!formData.province_id || !formData.district_id || !formData.city_id) {
                return showNotification('Please select Province, District and City/Area', 'error');
            }

            const submitBtn = document.getElementById('submit-btn');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Saving...';
            submitBtn.disabled = true;

            try {
                const data = await safeFetchJSON('/customer/address/save', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify(formData),
                });

                if (data && data.success) {
                    showNotification(data.message || 'Address saved', 'success');
                    document.getElementById('address-form').classList.remove('open');
                    if (formData.address_id) updateAddressInList(data.address_id, formData);
                    else                     addNewAddressToList(data.address_id, formData);
                } else {
                    showNotification((data && data.message) || 'Server did not save address', 'error');
                }
            } catch (error) {
                console.error('Save error:', error);
                showNotification('Error saving address', 'error');
            } finally {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        }

        function addNewAddressToList(addressId, addressData) {
            const container = document.querySelector('#address-con');
            if (!container) return;
            const emptyState = container.querySelector('.col-span-full.text-center');
            if (emptyState) emptyState.remove();
            container.appendChild(createAddressCard(addressId, addressData));
        }

        function updateAddressInList(addressId, addressData) {
            const existingCard = document.querySelector(`[data-address-id="${addressId}"]`);
            if (!existingCard) return;
            existingCard.replaceWith(createAddressCard(addressId, addressData));
        }

        function createAddressCard(addressId, addressData) {
            const isDefault = addressData.default_address == 1;
            const card = document.createElement('div');
            card.className = `address-card app-card ${isDefault ? 'default-address' : ''}`;
            card.setAttribute('data-address-id', addressId);

            // Fallback for location text
            const locationText = addressData.location_display
                || [addressData.city, addressData.state].filter(Boolean).join(', ')
                || '';

            card.innerHTML = `
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            ${isDefault ? `
                                <div class="flex items-center mb-2">
                                    <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full mr-2">Default</span>
                                    <h3 class="text-lg font-medium text-gray-900">${addressData.address_type || ''}</h3>
                                </div>
                            ` : `<h3 class="text-lg font-medium text-gray-900 mb-2">${addressData.address_type || ''}</h3>`}
                            <p class="text-gray-700">${addressData.full_name || ''}</p>
                            <p class="text-gray-700">${addressData.address_line1 || ''}</p>
                            ${addressData.address_line2 ? `<p class="text-gray-700">${addressData.address_line2}</p>` : ''}
                            ${locationText ? `<p class="text-gray-700">${locationText}</p>` : ''}
                            ${addressData.zip_code ? `<p class="text-gray-700">Postal Code: ${addressData.zip_code}</p>` : ''}
                            <p class="text-gray-700">${addressData.country || 'Pakistan'}</p>
                            ${addressData.phone ? `<p class="text-gray-700 mt-2">Phone: ${addressData.phone}</p>` : ''}
                        </div>
                        <div class="flex space-x-2">
                            ${!isDefault ? `<button onclick="setDefaultAddress(${addressId})" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">Set Default</button>` : ''}
                            <button onclick="openEditForm(${addressId})" class="p-2 text-brand hover:opacity-70 focus:outline-none"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteAddress(${addressId})" class="p-2 text-red-500 hover:text-red-700 focus:outline-none"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>
            `;
            return card;
        }

        async function openEditForm(addressId) {
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.textContent = 'Loading...';
            submitBtn.disabled = true;

            try {
                const data = await safeFetchJSON(`/customer/address/get/${addressId}`);
                if (data && data.success && data.address) {
                    const a = data.address;

                    document.getElementById('form-title').textContent = 'Edit Address';
                    document.getElementById('address_id').value = a.id || '';
                    document.getElementById('address_type').value = a.address_type || '';
                    document.getElementById('full-name').value = a.full_name || '';
                    document.getElementById('phone').value = a.phone || '';
                    document.getElementById('address-line1').value = a.address_line1 || '';
                    document.getElementById('address-line2').value = a.address_line2 || '';
                    document.getElementById('zip-code').value = a.zip_code || '';
                    document.getElementById('country').value = a.country || 'Pakistan';
                    document.getElementById('default-address').checked = a.is_default == 1;

                    // Old schema fallback for display
                    const fallbackDisplay = [a.city, a.state].filter(Boolean).join(', ');
                    setLocationFromSaved({
                        province_id: a.province_id || null,
                        province_name: a.province_name || '',
                        district_id: a.district_id || null,
                        district_name: a.district_name || '',
                        city_id: a.city_id || null,
                        city_name: a.city_name || '',
                        location_display: a.location_display || (fallbackDisplay ? fallbackDisplay + ', Pakistan' : ''),
                    });

                    submitBtn.textContent = 'Update Address';
                    document.getElementById('address-form').classList.add('open');
                    document.getElementById('address-form').scrollIntoView({ behavior: 'smooth' });
                } else {
                    showNotification((data && data.message) || 'Could not load address', 'error');
                }
            } catch (error) {
                console.error('Edit load error:', error);
                showNotification('Error loading address', 'error');
            } finally {
                submitBtn.textContent = 'Update Address';
                submitBtn.disabled = false;
            }
        }

        async function deleteAddress(addressId) {
            if (!addressId || !confirm('Are you sure you want to delete this address?')) return;
            try {
                const data = await safeFetchJSON(`/customer/address/delete/${addressId}`, {
                    method: 'GET',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                });
                if (data && data.success) {
                    showNotification(data.message || 'Deleted', 'success');
                    const card = document.querySelector(`[data-address-id="${addressId}"]`);
                    if (card) card.remove();
                    const container = document.querySelector('#address-con');
                    if (container && container.children.length === 0) showEmptyState();
                } else {
                    showNotification((data && data.message) || 'Delete failed', 'error');
                }
            } catch (error) {
                console.error('Delete error:', error);
                showNotification('Error deleting address', 'error');
            }
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }

        function showEmptyState() {
            const container = document.querySelector('#address-con');
            if (!container) return;
            container.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-map-marker-alt text-gray-300 text-5xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">No saved addresses</h3>
                    <p class="text-gray-500 mb-6">Add your addresses for faster checkout</p>
                    <button id="show-empty-add-btn" class="px-6 py-3 brand-gradient brand-shadow text-white rounded-full font-semibold hover:opacity-90 focus:outline-none">
                        <i class="fas fa-plus mr-2"></i>Add Address
                    </button>
                </div>
            `;
            const btn = document.getElementById('show-empty-add-btn');
            if (btn) btn.addEventListener('click', function () {
                resetForm();
                document.getElementById('address-form').classList.add('open');
            });
        }

        async function setDefaultAddress(addressId) {
            try {
                const data = await safeFetchJSON(`/customer/address/set-default/${addressId}`, {
                    method: 'GET',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                });
                if (data && data.success) {
                    showNotification(data.message || 'Default updated', 'success');
                    document.querySelectorAll('.default-address').forEach(c => c.classList.remove('default-address'));
                    const selectedCard = document.querySelector(`[data-address-id="${addressId}"]`);
                    if (selectedCard) {
                        selectedCard.classList.add('default-address');
                        updateDefaultButtonStates(addressId);
                    }
                } else {
                    showNotification((data && data.message) || 'Failed to set default', 'error');
                }
            } catch (error) {
                console.error('Set default error:', error);
                showNotification('Error setting default address', 'error');
            }
        }

        function updateDefaultButtonStates(defaultAddressId) {
            document.querySelectorAll('[data-address-id]').forEach(card => {
                const addressId = card.getAttribute('data-address-id');
                const isDefault = addressId == defaultAddressId;

                if (isDefault) card.classList.add('default-address');
                else           card.classList.remove('default-address');

                const title = card.querySelector('h3.text-lg');
                const buttonContainer = card.querySelector('.flex.space-x-2');

                if (title) {
                    const titleContainer = title.parentElement;
                    if (isDefault) {
                        if (!titleContainer.classList.contains('flex') || !titleContainer.classList.contains('items-center')) {
                            const wrapperDiv = document.createElement('div');
                            wrapperDiv.className = 'flex items-center mb-2';
                            const badge = document.createElement('span');
                            badge.className = 'text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full mr-2';
                            badge.textContent = 'Default';
                            wrapperDiv.appendChild(badge);
                            wrapperDiv.appendChild(title.cloneNode(true));
                            titleContainer.replaceChild(wrapperDiv, title);
                        } else {
                            if (!titleContainer.querySelector('span.text-green-600')) {
                                const badge = document.createElement('span');
                                badge.className = 'text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full mr-2';
                                badge.textContent = 'Default';
                                titleContainer.insertBefore(badge, titleContainer.firstChild);
                            }
                        }
                    } else {
                        if (titleContainer.classList.contains('flex') && titleContainer.classList.contains('items-center')) {
                            const badge = titleContainer.querySelector('span.text-green-600');
                            if (badge) {
                                const titleInWrapper = titleContainer.querySelector('h3.text-lg');
                                if (titleInWrapper) titleContainer.parentElement.replaceChild(titleInWrapper, titleContainer);
                            }
                        }
                    }
                }

                if (buttonContainer) {
                    const existingSetDefaultBtn = buttonContainer.querySelector('button.text-xs.bg-gray-100');
                    if (isDefault) {
                        if (existingSetDefaultBtn) existingSetDefaultBtn.remove();
                    } else if (!existingSetDefaultBtn) {
                        const setDefaultBtn = document.createElement('button');
                        setDefaultBtn.className = 'text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200';
                        setDefaultBtn.textContent = 'Set Default';
                        setDefaultBtn.onclick = function () { setDefaultAddress(addressId); };
                        const editBtn = buttonContainer.querySelector('button:has(.fa-edit)');
                        if (editBtn) buttonContainer.insertBefore(setDefaultBtn, editBtn);
                        else         buttonContainer.prepend(setDefaultBtn);
                    }
                }
            });
        }

        function showNotification(message, type = 'info') {
            document.querySelectorAll('.notification').forEach(n => n.remove());
            const notification = document.createElement('div');
            notification.className = `notification fixed top-4 right-4 p-4 rounded-lg shadow-lg bg-white border-l-4 ${
                type === 'success' ? 'border-green-500' :
                type === 'error'   ? 'border-red-500'   : 'border-[#FF7DA0]'
            } z-50`;
            notification.innerHTML = `
                <div class="flex items-start">
                    <div class="flex-shrink-0"><i class="fas ${
                        type === 'success' ? 'fa-check-circle text-green-500' :
                        type === 'error'   ? 'fa-exclamation-circle text-red-500' : 'fa-info-circle text-[#FF7DA0]'
                    }"></i></div>
                    <div class="ml-3"><p class="text-sm font-medium text-gray-900">${message}</p></div>
                    <div class="ml-4 pl-3 flex-shrink-0 flex">
                        <button class="text-gray-400 hover:text-gray-500 focus:outline-none"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            `;
            notification.querySelector('button').addEventListener('click', () => notification.remove());
            document.body.appendChild(notification);
            setTimeout(() => { if (notification.parentElement) notification.remove(); }, 5000);
        }
    </script>
</body>
</html>