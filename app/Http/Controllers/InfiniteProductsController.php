<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\VendorProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class InfiniteProductsController extends Controller
{
    const DEFAULT_LIMIT     = 12;
    const MAX_LIMIT         = 48;
    const IDS_CACHE_TTL     = 300;   // 5 min — approved product IDs
    const SHUFFLE_CACHE_TTL = 1800;  // 30 min — seeded shuffle result

    /**
     * Infinite scroll endpoint.
     *
     * GET /api/products/scroll?seed=123&offset=0&limit=12&category=Fitness
     *
     * Returns one batch of shuffled approved products. When a cycle
     * completes (offset + limit >= total), returns cycle_complete=true
     * + a new next_seed. Client resets offset=0 and uses the new seed
     * for a fresh shuffle — infinite loop, no repeats within a cycle.
     *
     * Response shape matches /products/all (data + images) plus
     * pagination/cycle fields.
     */
    public function scroll(Request $request)
    {
        $limit = (int) $request->query('limit', self::DEFAULT_LIMIT);
        $limit = max(1, min($limit, self::MAX_LIMIT));

        $offset   = max(0, (int) $request->query('offset', 0));
        $seed     = (int) $request->query('seed', 0);
        $category = trim((string) $request->query('category', ''));

        $categoryKey = $category !== '' ? md5($category) : 'all';

        // ── 1. Approved product IDs (cached, 5 min) ─────────────────────
        $idsCacheKey = 'ip:ids:' . $categoryKey;

        $allIds = Cache::remember($idsCacheKey, self::IDS_CACHE_TTL, function () use ($category) {
            $q = DB::table('vendor_products')
                ->where('position', 'approved')
                ->select('id');
            if ($category !== '') {
                $q->where('category', $category);
            }
            return $q->pluck('id')->all();
        });

        $total = count($allIds);

        // ── 2. Empty state ──────────────────────────────────────────────
        if ($total === 0) {
            return response()->json([
                'data'           => [],
                'images'         => (object) [],
                'total'          => 0,
                'next_offset'    => 0,
                'cycle_complete' => false,
                'next_seed'      => null,
                'has_more'       => false,
            ]);
        }

        // ── 3. Fresh seed if client didn't send one ─────────────────────
        if ($seed <= 0) {
            $seed = random_int(1, PHP_INT_MAX);
        }

        // Defensive: if offset somehow >= total, wrap to start
        if ($offset >= $total) {
            $offset = 0;
        }

        // ── 4. Cached deterministic shuffle for (seed + total + category) ─
        $shuffleKey = 'ip:shuffle:' . md5($seed . '|' . $total . '|' . $categoryKey);

        $shuffledIds = Cache::remember($shuffleKey, self::SHUFFLE_CACHE_TTL, function () use ($allIds, $seed) {
            $copy = $allIds;
            // Deterministic shuffle: same seed = same order.
            // mt_srand affects only this request; we return JSON right away.
            mt_srand($seed);
            shuffle($copy);
            return $copy;
        });

        // ── 5. Slice current batch ─────────────────────────────────────
        $batchIds = array_slice($shuffledIds, $offset, $limit);

        // ── 6. Cycle bookkeeping ───────────────────────────────────────
        $cycleComplete = ($offset + $limit) >= $total;
        $nextSeed      = $cycleComplete ? random_int(1, PHP_INT_MAX) : $seed;
        $nextOffset    = $cycleComplete ? 0 : ($offset + $limit);

        // ── 7. Fetch products — preserve shuffle order ─────────────────
        $products = collect();
        if (!empty($batchIds)) {
            $rows = Product::whereIn('id', $batchIds)->get()->keyBy('id');
            $products = collect($batchIds)
                ->map(fn ($id) => $rows->get($id))
                ->filter()
                ->values();
        }

        // ── 8. Primary images for these products (1 query) ─────────────
        $productIds = $products->pluck('id')->all();
        $imagesByProduct = collect();
        if (!empty($productIds)) {
            $imagesByProduct = VendorProductImage::whereIn('product_id', $productIds)
                ->where('is_primary', 1)
                ->get()
                ->groupBy('product_id');
        }

        return response()->json([
            'data'           => $products,
            'images'         => $imagesByProduct,
            'total'          => $total,
            'next_offset'    => $nextOffset,
            'cycle_complete' => $cycleComplete,
            'next_seed'      => $nextSeed,
            'has_more'       => !empty($batchIds),
        ]);
    }
}