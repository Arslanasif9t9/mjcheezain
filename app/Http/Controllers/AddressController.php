<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class AddressController extends Controller
{
    public function saveAddress(Request $request)
    {
        try {
            $user_id = Auth::id();

            // Detect: naya flow (province/district/city IDs) ya purana (city/state text)
            $isNewFlow = $request->filled('province_id')
                      && $request->filled('district_id')
                      && $request->filled('city_id');

            // Base rules
            $rules = [
                'full_name'      => 'required|string|max:255',
                'phone'          => 'required|string|max:20',
                'address_line1'  => 'required|string|max:255',
                'address_line2'  => 'nullable|string|max:255',
                'address_type'   => 'required|string|max:255',
                'country'        => 'required|string|in:Pakistan',
                'zip_code'       => 'nullable|string|max:20',
                'address_id'     => 'nullable|integer',
                'default_address'=> 'nullable',
            ];

            if ($isNewFlow) {
                $rules['province_id']      = 'required|integer';
                $rules['district_id']      = 'required|integer';
                $rules['city_id']          = 'required|integer';
                $rules['location_display'] = 'required|string|max:500';
            } else {
                $rules['city']  = 'required|string|max:255';
                $rules['state'] = 'required|string|max:255';
            }

            $request->validate($rules);

            // ---- Derive city + state for OLD columns (backward compatibility) ----
            $cityName  = $request->city ?? '';
            $stateName = $request->state ?? '';

            if ($isNewFlow && $request->filled('location_display')) {
                // Format: "City, District, Province, Pakistan" (any level may be missing)
                $parts = array_map('trim', explode(',', $request->location_display));
                $parts = array_values(array_filter($parts, function ($p) {
                    return $p !== '' && strtolower($p) !== 'pakistan';
                }));
                if (!empty($parts)) {
                    $cityName  = $parts[0];         // most specific
                    $stateName = end($parts);       // last one = province
                }
            }

            // ---- Build payload ----
            $addressData = [
                'user_id'       => $user_id,
                'address_type'  => $request->address_type,
                'full_name'     => $request->full_name,
                'phone'         => $request->phone,
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2 ?? '',
                'city'          => $cityName,
                'state'         => $stateName,
                'zip_code'      => $request->zip_code ?? '',
                'country'       => $request->country,
                'is_default'    => $request->default_address ? 1 : 0,
                'updated_at'    => now(),
            ];

            // ---- New columns: only add if migration has run ----
            if (Schema::hasColumn('customer_addresses', 'province_id')) {
                $addressData['province_id']      = $request->province_id ?? null;
                $addressData['district_id']      = $request->district_id ?? null;
                $addressData['city_id']          = $request->city_id ?? null;
                $addressData['location_display'] = $request->location_display ?? null;
            }

            // ---- INSERT (new) ----
            if (empty($request->address_id)) {
                $addressData['created_at'] = now();

                if ($request->default_address) {
                    DB::table('customer_addresses')
                        ->where('user_id', $user_id)
                        ->update(['is_default' => 0]);
                }

                $addressId = DB::table('customer_addresses')->insertGetId($addressData);

                return response()->json([
                    'success'    => true,
                    'message'    => 'Address added successfully',
                    'address_id' => $addressId,
                ]);
            }

            // ---- UPDATE (existing) ----
            $exists = DB::table('customer_addresses')
                ->where('id', $request->address_id)
                ->where('user_id', $user_id)
                ->exists();

            if (!$exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Address not found',
                ], 404);
            }

            if ($request->default_address) {
                DB::table('customer_addresses')
                    ->where('user_id', $user_id)
                    ->where('id', '!=', $request->address_id)
                    ->update(['is_default' => 0]);
            }

            DB::table('customer_addresses')
                ->where('id', $request->address_id)
                ->where('user_id', $user_id)
                ->update($addressData);

            return response()->json([
                'success'    => true,
                'message'    => 'Address updated successfully',
                'address_id' => $request->address_id,
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => \App\Support\ErrorReason::friendly($e, 'Error saving address'),
            ], 500);
        }
    }

    public function getAddress($id)
    {
        try {
            $user_id = Auth::id();

            $address = DB::table('customer_addresses')
                ->where('id', $id)
                ->where('user_id', $user_id)
                ->first();

            if (!$address) {
                return response()->json([
                    'success' => false,
                    'message' => 'Address not found',
                ], 404);
            }

            // Enrich with names (if migration done + tables exist)
            $address->province_name = '';
            $address->district_name = '';
            $address->city_name     = '';

            if (!empty($address->province_id) && Schema::hasTable('provinces')) {
                $address->province_name = DB::table('provinces')
                    ->where('id', $address->province_id)->value('name') ?? '';
            }
            if (!empty($address->district_id) && Schema::hasTable('districts')) {
                $address->district_name = DB::table('districts')
                    ->where('id', $address->district_id)->value('name') ?? '';
            }
            if (!empty($address->city_id) && Schema::hasTable('cities')) {
                $address->city_name = DB::table('cities')
                    ->where('id', $address->city_id)->value('name') ?? '';
            }

            return response()->json([
                'success' => true,
                'address' => $address,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching address',
            ], 500);
        }
    }

    public function setDefault($id)
    {
        try {
            $user_id = Auth::id();

            $exists = DB::table('customer_addresses')
                ->where('id', $id)
                ->where('user_id', $user_id)
                ->exists();

            if (!$exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Address not found',
                ], 404);
            }

            DB::table('customer_addresses')
                ->where('user_id', $user_id)
                ->update(['is_default' => 0]);

            DB::table('customer_addresses')
                ->where('id', $id)
                ->where('user_id', $user_id)
                ->update(['is_default' => 1]);

            return response()->json([
                'success' => true,
                'message' => 'Default address updated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error setting default address',
            ], 500);
        }
    }

    public function delete($id)
    {
        try {
            $user_id = Auth::id();

            $deleted = DB::table('customer_addresses')
                ->where('id', $id)
                ->where('user_id', $user_id)
                ->delete();

            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Address deleted successfully',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Address not found',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting address',
            ], 500);
        }
    }

    /* ================================================================
       LOCATION ENDPOINTS (Province → District → City/Area)
       ================================================================ */

    public function getProvinces()
    {
        try {
            if (!Schema::hasTable('provinces')) {
                // Migration not run yet — return empty, no crash
                return response()->json(['success' => true, 'provinces' => []]);
            }

            $provinces = DB::table('provinces')
                ->orderBy('name')
                ->get(['id', 'name']);

            return response()->json([
                'success'   => true,
                'provinces' => $provinces,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success'   => false,
                'message'   => 'Error loading provinces',
                'provinces' => [],
            ], 500);
        }
    }

    public function getDistricts($provinceId)
    {
        try {
            if (!Schema::hasTable('districts')) {
                return response()->json(['success' => true, 'districts' => []]);
            }

            $districts = DB::table('districts')
                ->where('province_id', $provinceId)
                ->orderBy('name')
                ->get(['id', 'name']);

            return response()->json([
                'success'   => true,
                'districts' => $districts,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success'   => false,
                'message'   => 'Error loading districts',
                'districts' => [],
            ], 500);
        }
    }

    public function getCities($districtId)
    {
        try {
            if (!Schema::hasTable('cities')) {
                return response()->json(['success' => true, 'cities' => []]);
            }

            $cities = DB::table('cities')
                ->where('district_id', $districtId)
                ->orderBy('name')
                ->get(['id', 'name']);

            return response()->json([
                'success' => true,
                'cities'  => $cities,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading cities',
                'cities'  => [],
            ], 500);
        }
    }
}