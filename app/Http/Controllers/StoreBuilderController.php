<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StoreBuilderController extends Controller
{
    private function getVendor()
    {
        $user = Auth::user();
        if (!$user || $user->type !== 'vendor') {
            abort(403, 'Only vendors can access the store builder.');
        }
        return $user;
    }

    public function edit()
    {
        $vendor = $this->getVendor();
        $vendorId = $vendor->user_id;

        $page = DB::table('vendor_store_pages')->where('user_id', $vendorId)->first();
        $basic = DB::table('vendor_basic_info')->where('user_id', $vendorId)->first();

        $faqs = [];
        if ($page && $page->faqs) {
            $decoded = json_decode($page->faqs, true);
            if (is_array($decoded)) $faqs = $decoded;
        }

        $heroImageUrl = '';
        if ($page && $page->hero_image) {
            $heroImageUrl = asset('storage/' . $page->hero_image);
        }

        $initialState = [
            'heroImage' => $heroImageUrl,
            'heroImagePath' => $page->hero_image ?? '',
            'heroTitle' => $page->hero_title ?? '',
            'heroSubtitle' => $page->hero_subtitle ?? '',
            'about' => $page->about_text ?? '',
            'faqs' => $faqs,
            'status' => $page->status ?? 'draft',
        ];

        return view('vendor.store-builder', [
            'vendorBasicInfo' => $basic,
            'page' => $page,
            'initialState' => $initialState,
        ]);
    }

    public function save(Request $request)
    {
        $vendor = $this->getVendor();
        $vendorId = $vendor->user_id;

        $heroTitle = trim((string) $request->input('hero_title', ''));
        $heroSubtitle = trim((string) $request->input('hero_subtitle', ''));
        $aboutText = trim((string) $request->input('about_text', ''));

        // FAQs (JSON string from JS)
        $faqs = $request->input('faqs', '[]');
        if (is_string($faqs)) {
            $faqs = json_decode($faqs, true) ?: [];
        }
        if (!is_array($faqs)) $faqs = [];
        $faqs = array_slice(array_values(array_filter($faqs, function ($f) {
            return is_array($f) && (trim((string)($f['q'] ?? '')) !== '' || trim((string)($f['a'] ?? '')) !== '');
        })), 0, 5);

        if ($request->hasFile('hero_image')) {
            $request->validate([
                'hero_image' => 'image|max:5120',
            ]);
        }

        $existing = DB::table('vendor_store_pages')->where('user_id', $vendorId)->first();
        $oldImagePath = $existing ? $existing->hero_image : null;
        $newImagePath = $oldImagePath;

        $removeFlag = $request->input('remove_hero_image') === '1';

        if ($removeFlag) {
            $newImagePath = null;
            if ($oldImagePath) {
                $oldFile = 'public/' . $oldImagePath;
                if (Storage::exists($oldFile)) {
                    try { Storage::delete($oldFile); } catch (\Throwable $e) { /* ignore */ }
                }
            }
        } elseif ($request->hasFile('hero_image')) {
            $file = $request->file('hero_image');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) $ext = 'jpg';
            $filename = 'hero_' . $vendorId . '_' . time() . '.' . $ext;
            $file->storeAs('public/vendor/store/hero', $filename);
            $newImagePath = 'vendor/store/hero/' . $filename;

            if ($oldImagePath) {
                $oldFile = 'public/' . $oldImagePath;
                if (Storage::exists($oldFile)) {
                    try { Storage::delete($oldFile); } catch (\Throwable $e) { /* ignore */ }
                }
            }
        }

        $data = [
            'hero_image' => $newImagePath,
            'hero_title' => $heroTitle !== '' ? $heroTitle : null,
            'hero_subtitle' => $heroSubtitle !== '' ? $heroSubtitle : null,
            'about_text' => $aboutText !== '' ? $aboutText : null,
            'faqs' => !empty($faqs) ? json_encode($faqs, JSON_UNESCAPED_UNICODE) : null,
            'updated_at' => now(),
        ];

        if ($existing) {
            DB::table('vendor_store_pages')->where('user_id', $vendorId)->update($data);
        } else {
            $data['user_id'] = $vendorId;
            $data['status'] = 'draft';
            $data['created_at'] = now();
            DB::table('vendor_store_pages')->insert($data);
        }

        return response()->json([
            'success' => true,
            'message' => 'Draft saved successfully.',
            'hero_image_path' => $newImagePath,
            'hero_image_url' => $newImagePath ? asset('storage/' . $newImagePath) : '',
        ]);
    }

    public function publish(Request $request)
    {
        $vendor = $this->getVendor();
        $vendorId = $vendor->user_id;

        $saveResp = $this->save($request);
        $saveData = json_decode($saveResp->getContent(), true);
        if (empty($saveData['success'])) {
            return $saveResp;
        }

        DB::table('vendor_store_pages')->where('user_id', $vendorId)->update([
            'status' => 'published',
            'published_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Store published successfully!',
            'status' => 'published',
            'hero_image_path' => $saveData['hero_image_path'] ?? null,
            'hero_image_url' => $saveData['hero_image_url'] ?? '',
        ]);
    }

    public function preview()
    {
        $user = Auth::user();
        if (!$user || $user->type !== 'vendor') {
            abort(403);
        }
        $vendorId = $user->user_id;

        $page = DB::table('vendor_store_pages')->where('user_id', $vendorId)->first();
        $basic = DB::table('vendor_basic_info')->where('user_id', $vendorId)->first();

        // Real products — approved only
        $products = DB::table('vendor_products')
            ->where('user_id', $vendorId)
            ->where('position', 'approved')
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get();

        // Primary images for products
        $productIds = $products->pluck('id')->toArray();
        $productImages = [];
        if (!empty($productIds)) {
            $productImages = DB::table('vendor_product_images')
                ->whereIn('product_id', $productIds)
                ->where('is_primary', 1)
                ->pluck('image_path', 'product_id')
                ->toArray();
        }

        // Latest 5 reviews
        $reviews = DB::table('product_ratings as r')
            ->join('vendor_products as p', 'r.product_id', '=', 'p.id')
            ->join('users as u', 'r.customer_id', '=', 'u.user_id')
            ->where('p.user_id', $vendorId)
            ->where('r.is_replacement', 0)
            ->orderByDesc('r.created_at')
            ->limit(5)
            ->select('r.rating', 'r.comment', 'r.created_at', 'u.full_name as customer_name', 'p.name as product_name')
            ->get();

        // Average rating + total count
        $avgData = DB::table('product_ratings as r')
            ->join('vendor_products as p', 'r.product_id', '=', 'p.id')
            ->where('p.user_id', $vendorId)
            ->where('r.is_replacement', 0)
            ->selectRaw('AVG(r.rating) as avg_rating, COUNT(*) as total')
            ->first();

        $avgRating = $avgData && $avgData->avg_rating ? (float) $avgData->avg_rating : 0;
        $totalReviews = $avgData ? (int) $avgData->total : 0;

        return view('vendor-store.preview', [
            'vendorBasicInfo' => $basic,
            'page' => $page,
            'products' => $products,
            'productImages' => $productImages,
            'reviews' => $reviews,
            'avgRating' => $avgRating,
            'totalReviews' => $totalReviews,
        ]);
    }
}