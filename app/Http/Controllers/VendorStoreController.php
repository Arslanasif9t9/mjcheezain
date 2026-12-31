<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class VendorStoreController extends Controller
{
    public function show($id)
    {
        $vendor = DB::table('users')->where('user_id', $id)->where('type', 'vendor')->first();
        if (!$vendor) abort(404);

        $basic = DB::table('vendor_basic_info')->where('user_id', $id)->first();

        // Public page — ONLY published content (from snapshot).
        // Draft changes are NOT visible until the vendor clicks Publish.
        $page = null;
        $row = DB::table('vendor_store_pages')
            ->where('user_id', $id)
            ->where('status', 'published')
            ->first();

        if ($row && $row->published_snapshot) {
            $snap = json_decode($row->published_snapshot, true);
            if (is_array($snap)) {
                $faqs = $snap['faqs'] ?? null;
                // Backfill rows (created via JSON_OBJECT SQL) may have faqs as string — decode
                if (is_string($faqs)) {
                    $decoded = json_decode($faqs, true);
                    $faqs = is_array($decoded) ? $decoded : null;
                }

                $page = (object) [
                    'hero_image' => $snap['hero_image'] ?? null,
                    'hero_title' => $snap['hero_title'] ?? null,
                    'hero_subtitle' => $snap['hero_subtitle'] ?? null,
                    'about_text' => $snap['about_text'] ?? null,
                    'faqs' => $faqs ? json_encode($faqs, JSON_UNESCAPED_UNICODE) : null,
                ];
            }
        }

        $products = DB::table('vendor_products')
            ->where('user_id', $id)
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
            ->where('p.user_id', $id)
            ->where('r.is_replacement', 0)
            ->orderByDesc('r.created_at')
            ->limit(5)
            ->select('r.rating', 'r.comment', 'r.created_at', 'u.full_name as customer_name', 'p.name as product_name')
            ->get();

        $avg = DB::table('product_ratings as r')
            ->join('vendor_products as p', 'r.product_id', '=', 'p.id')
            ->where('p.user_id', $id)
            ->where('r.is_replacement', 0)
            ->selectRaw('AVG(r.rating) as avg_rating, COUNT(*) as total')
            ->first();

        return view('vendor-store.preview', [
            'vendorBasicInfo' => $basic,
            'page' => $page,
            'products' => $products,
            'productImages' => $productImages,
            'reviews' => $reviews,
            'avgRating' => $avg->avg_rating ?? 0,
            'totalReviews' => $avg->total ?? 0,
            'isPreview' => false,
        ]);
    }
}