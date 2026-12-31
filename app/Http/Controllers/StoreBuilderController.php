<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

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

    /**
     * Resolve a stored hero_image path into a full public URL.
     * New paths (uploads/...) → asset() directly (no symlink needed).
     * Old paths (vendor/store/hero/...) → asset('storage/' + path) for BC.
     */
    private function resolveHeroUrl($path)
    {
        if (!$path) return '';
        if (str_starts_with($path, 'uploads/')) return asset($path);
        return asset('storage/' . $path);
    }

    private function loadCurrentRow($vendorId)
    {
        return DB::table('vendor_store_pages')->where('user_id', $vendorId)->first();
    }

    public function edit()
    {
        $vendor = $this->getVendor();
        $vendorId = $vendor->user_id;

        $page = $this->loadCurrentRow($vendorId);
        $basic = DB::table('vendor_basic_info')->where('user_id', $vendorId)->first();

        $faqs = [];
        if ($page && $page->faqs) {
            $decoded = json_decode($page->faqs, true);
            if (is_array($decoded)) $faqs = $decoded;
        }

        $initialState = [
            'heroImage' => $page ? $this->resolveHeroUrl($page->hero_image) : '',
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

        $existing = $this->loadCurrentRow($vendorId);
        $oldImagePath = $existing ? $existing->hero_image : null;
        $newImagePath = $oldImagePath;

        $removeFlag = $request->input('remove_hero_image') === '1';

        if ($removeFlag) {
            // Clear from DB. Actual file cleanup on publish.
            $newImagePath = null;
        } elseif ($request->hasFile('hero_image')) {
            $file = $request->file('hero_image');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) $ext = 'jpg';
            $filename = 'hero_' . $vendorId . '_' . time() . '.' . $ext;

            // Store directly under public/uploads/ — no storage symlink needed.
            $destDir = public_path('uploads/vendor/store/hero');
            if (!File::exists($destDir)) {
                File::makeDirectory($destDir, 0755, true);
            }
            $file->move($destDir, $filename);
            $newImagePath = 'uploads/vendor/store/hero/' . $filename;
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
            // Save Draft: update content ONLY.
            // status and published_snapshot are NOT touched — public page
            // keeps showing the last published snapshot until vendor hits Publish.
            DB::table('vendor_store_pages')->where('user_id', $vendorId)->update($data);
        } else {
            $data['user_id'] = $vendorId;
            $data['status'] = 'draft';
            $data['created_at'] = now();
            DB::table('vendor_store_pages')->insert($data);
        }

        return response()->json([
            'success' => true,
            'message' => 'Changes saved successfully.',
            'hero_image_path' => $newImagePath,
            'hero_image_url' => $this->resolveHeroUrl($newImagePath),
        ]);
    }

    public function publish(Request $request)
    {
        $vendor = $this->getVendor();
        $vendorId = $vendor->user_id;

        // Save current content first
        $saveResp = $this->save($request);
        $saveData = json_decode($saveResp->getContent(), true);
        if (!is_array($saveData) || empty($saveData['success'])) {
            return $saveResp;
        }

        // Re-read row and build snapshot from current (just-saved) content
        $row = $this->loadCurrentRow($vendorId);
        if (!$row) {
            return response()->json(['success' => false, 'message' => 'Publish failed.'], 500);
        }

        $faqs = [];
        if ($row->faqs) {
            $decoded = json_decode($row->faqs, true);
            if (is_array($decoded)) $faqs = $decoded;
        }

        $snapshot = [
            'hero_image' => $row->hero_image,
            'hero_title' => $row->hero_title,
            'hero_subtitle' => $row->hero_subtitle,
            'about_text' => $row->about_text,
            'faqs' => $faqs,
        ];

        DB::table('vendor_store_pages')->where('user_id', $vendorId)->update([
            'status' => 'published',
            'published_snapshot' => json_encode($snapshot, JSON_UNESCAPED_UNICODE),
            'published_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Store published! Your changes are now live.',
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

        // Preview shows CURRENT (draft) content — not the published snapshot.
        $page = $this->loadCurrentRow($vendorId);
        $basic = DB::table('vendor_basic_info')->where('user_id', $vendorId)->first();

        $products = DB::table('vendor_products')
            ->where('user_id', $vendorId)
            ->where('position', 'approved')
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get();

        $productIds = $products->pluck('id')->toArray();
        $productImages = [];
        if (!empty($productIds)) {
            $productImages = DB::table('vendor_product_images')
                ->whereIn('product_id', $productIds)
                ->where('is_primary', 1)
                ->pluck('image_path', 'product_id')
                ->toArray();
        }

        $reviews = DB::table('product_ratings as r')
            ->join('vendor_products as p', 'r.product_id', '=', 'p.id')
            ->join('users as u', 'r.customer_id', '=', 'u.user_id')
            ->where('p.user_id', $vendorId)
            ->where('r.is_replacement', 0)
            ->orderByDesc('r.created_at')
            ->limit(5)
            ->select('r.rating', 'r.comment', 'r.created_at', 'u.full_name as customer_name', 'p.name as product_name')
            ->get();

        $avgData = DB::table('product_ratings as r')
            ->join('vendor_products as p', 'r.product_id', '=', 'p.id')
            ->where('p.user_id', $vendorId)
            ->where('r.is_replacement', 0)
            ->selectRaw('AVG(r.rating) as avg_rating, COUNT(*) as total')
            ->first();

        return view('vendor-store.preview', [
            'vendorBasicInfo' => $basic,
            'page' => $page,
            'products' => $products,
            'productImages' => $productImages,
            'reviews' => $reviews,
            'avgRating' => $avgData->avg_rating ?? 0,
            'totalReviews' => $avgData->total ?? 0,
            'isPreview' => true,
        ]);
    }
}