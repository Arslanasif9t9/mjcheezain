<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Support\AccessControl;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function indexPage() {
        // return 'nihi';
        $user = null;
        $profile = null;
        $dashboardPage = null;
        $imgPath = 'img/default_profile.webp';
        
        if (Auth::check()) {
            $user = Auth::user();
            
            if ($user->type == 'vendor') {
                $profile = $user->vendorProfile;
                $imgPath = $profile && $profile->profile_picture 
                ? "vendor/profile/{$profile->profile_picture}" 
                : "img/default_profile.webp";
                $dashboardPage = route('vendor.dashboard');
            } else {
                $profile = $user->customerProfile;
                $imgPath = $profile && $profile->profile_image 
                ? "customer/profile/{$profile->profile_image}" 
                : "img/default_profile.webp";
                // dd($profile->profile_image);  
                $dashboardPage = route('customer.dashboard');
            }
        }
        return view('cart', compact(
            'user', 'profile', 'dashboardPage', 'imgPath'
        ));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity' => 'required',
        ]);
        
        
        $product = Product::findOrFail($request->product_id);
        
        // Get or create session ID for guest users
        $sessionId = session()->getId();
        $userId = Auth::check() ? Auth::id() : null;
        
        // Check if product already exists in cart
        // $existingCart = Cart::where('product_id', $request->product_id)
        //     ->when($userId, function($query) use ($userId) {
        //         return $query->where('user_id', $userId);
        //     }, function($query) use ($sessionId) {
        //         return $query->where('session_id', $sessionId)->whereNull('user_id');
        //     })
        //     ->first();

        // if ($existingCart) {
        //     // If product already in cart, just update quantity to 1 (as per requirement)
        //     $existingCart->update([
        //         'quantity' => 1,
        //         'price' => $product->mrp ?: $product->selling_price
        //     ]);
        // } else {
            // Add new product to cart with quantity 1
            Cart::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'price' => $product->selling_price
            ]);
        // }
            
        // Get updated cart count and total
        $cartData = $this->getCartData($userId, $sessionId);
        
        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully!',
            'cart_count' => $cartData['count'],
            'cart_total' => $cartData['total']
        ]);
        // return response()->json([ 'success' => $cartData ]);
    }

    public function buy($product_id, $quantity)
    {
        // WhatsApp-only ordering: the product page's Buy Now already opens
        // WhatsApp, so this URL should never lead to a checkout form. Bounce
        // back to the product (no cart row is created).
        if (SiteSettings::get('whatsapp_buy_now_enabled', '0') === '1') {
            return redirect('/product/' . $product_id);
        }

        $product = Product::findOrFail($product_id);
        
        // Get or create session ID for guest users
        $sessionId = session()->getId();
        $userId = Auth::check() ? Auth::id() : null;

        // Only clear THIS user's / this guest-session's previous buy-now row —
        // never touch other shoppers' pending single-buy carts.
        Cart::where('single_buy', true)
            ->whereNull('order_id')
            ->where(function ($q) use ($userId, $sessionId) {
                if ($userId) {
                    $q->where('user_id', $userId);
                } else {
                    $q->where('session_id', $sessionId)->whereNull('user_id');
                }
            })
            ->delete();

        $temp = Cart::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'product_id' => $product_id,
            'quantity' => $quantity,
            // Same pricing rule as addToCart() so checkout math is consistent
            'price' => $product->selling_price,
            'single_buy' => true
        ]);
        // dd($temp);
        
        $user = null;
        $profile = null;
        $dashboardPage = null;
        $imgPath = 'img/default_profile.webp';
        
        if (Auth::check()) {
            $user = Auth::user();
            
            if ($user->type == 'vendor') {
                $profile = $user->vendorProfile;
                $imgPath = $profile && $profile->profile_picture 
                ? "vendor/profile/{$profile->profile_picture}" 
                : "img/default_profile.webp";
                $dashboardPage = route('vendor.dashboard');
            } else {
                $profile = $user->customerProfile;
                $imgPath = $profile && $profile->profile_image 
                ? "customer/profile/{$profile->profile_image}" 
                : "img/default_profile.webp";
                // dd($profile->profile_image);  
                $dashboardPage = route('customer.dashboard');
            }
        }
        $userId = $user->user_id ?? null;
        $sessionId = session()->getId();
        // dd($user);

        // Get user addresses
        $addresses = DB::table('customer_addresses')
            ->where('user_id', $userId)
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

            // dd($userId);
        // Get cart items with product details
        $cartItems = DB::table('carts as c')
            ->join('vendor_products as vp', 'c.product_id', '=', 'vp.id')
            ->leftJoin('vendor_product_images as vpi', function($join) {
                $join->on('vp.id', '=', 'vpi.product_id')
                    ->where('vpi.is_primary', 1);
            })
            ->where(function($query) use ($userId, $sessionId) {
                $query->where('c.user_id', $userId)
                    ->orWhere('c.session_id', $sessionId);
            })
            ->whereNull('order_id')
            ->where('single_buy', true)
            ->orderBy('c.created_at', 'desc')
            ->select(
                'c.id as cart_id',
                'c.product_id',
                'c.quantity as cq',
                'c.price',
                'c.created_at as cart_created_at',
                'vp.*',
                'vpi.image_path as primary_image'
            )
            ->get();
            // dd($cartItems);

        // Calculate totals
        $subtotal = $cartItems->sum(function($item) {
            return $item->cq * $item->price;
        });

        // Same flat-per-order shipping rule as CheckoutController::checkout():
        // Rs 300 unless every item is vendor-marked free_delivery (Buy Now is
        // almost always a single item, but keep the same "any paid item ->
        // full flat fee" rule for consistency if that ever changes).
        $shipping = $cartItems->isEmpty()
            ? 0
            : ($cartItems->contains(fn($item) => !$item->free_delivery) ? 300 : 0);

        // GST is disabled for now (future reserved). $tax is kept defined at 0
        // so the checkout view never receives an undefined variable.
        // Re-enable by un-commenting the calculation below when GST returns:
        // $tax = round($subtotal * config('shop.gst_rate'), 2);
        $tax = 0;

        $total = $subtotal + $shipping + $tax;

        // COD admin fee is applied in CheckoutController::checkout(); this
        // controller only prepares the base total for the view. The view
        // adds the fee dynamically when COD is selected.
        $codAdminFee = 100.00;

        if(!$user) {
            // Guest "Buy Now" — send to login, then return to this buy URL.
            // With customer sign-in switched off there is no login page; the
            // cart carries the WhatsApp order button instead.
            if (!AccessControl::loginAllowed('customer')) {
                return redirect('/cart');
            }
            return redirect('/login-user?type=customer-login&page=' . urlencode("/product/{$product_id}/buy/{$quantity}"));
        }
        return view('checkout', compact(
            'user', 'profile', 'dashboardPage', 'imgPath',
            'addresses',
            'cartItems',
            'subtotal',
            'shipping',
            'tax',
            'total',
            'codAdminFee'
        ));
    }

    public function getCartData($userId = null, $sessionId = null)
    {
        $cartItems = Cart::with('product')
            ->when($userId, function($query) use ($userId) {
                return $query->where('user_id', $userId);
            }, function($query) use ($sessionId) {
                return $query->where('session_id', $sessionId)->whereNull('user_id');
            })
            ->whereNull('order_id')
            ->get();

        $count = $cartItems->count(); // Count distinct products
        $total = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });

        return [
            'count' => $count,
            'total' => $total,
            'items' => $cartItems
        ];
    }

    public function getCartSummary()
    {
        $sessionId = session()->getId();
        $userId = Auth::check() ? Auth::id() : null;

        $cartData = $this->getCartData($userId, $sessionId);

        return response()->json([
            'cart_count' => $cartData['count'],
            'cart_total' => $cartData['total']
        ]);
    }



    public function getCartItems()
    {
        $sessionId = session()->getId();
        $userId = Auth::check() ? Auth::id() : null;

        $cartItems = DB::table('carts')
        ->leftJoin('vendor_products', 'carts.product_id', '=', 'vendor_products.id')
        ->leftJoin('vendor_product_images', function($join) {
            $join->on('vendor_products.id', '=', 'vendor_product_images.product_id')
                ->where('vendor_product_images.is_primary', '=', 1);
        })
        ->when($userId, function($query) use ($userId) {
            return $query->where('carts.user_id', $userId);
        }, function($query) use ($sessionId) {
            return $query->where('carts.session_id', $sessionId)
                        ->whereNull('carts.user_id');
        })
        ->select(
            'carts.*',
            'vendor_products.name as product_name',
            'vendor_products.selling_price',
            'vendor_products.mrp',
            'vendor_products.free_delivery',
            'vendor_product_images.image_path'
        )
        ->whereNull('order_id')
        ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => true,
                'items' => [],
                'totals' => [
                    'subtotal' => 0,
                    'gst' => 0,
                    'shipping_fee' => 0,
                    'total' => 0
                ]
            ]);
        }

        $subtotal = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });

        // Flat Rs 300 shipping per order — Rs 0 only if every item in the cart
        // is vendor-marked free_delivery (see CheckoutController::checkout()
        // for the same rule applied at the checkout page/order placement).
        $allFreeDelivery = $cartItems->every(function ($item) {
            return (bool) $item->free_delivery;
        });
        $shippingFee = $allFreeDelivery ? 0 : 300;

        // GST is disabled for now (future reserved). Response still includes a
        // 'gst' key (hardcoded 0) so the frontend contract stays stable — any
        // JS reading totals.gst keeps working with 0 until GST is re-enabled.
        // Re-enable by un-commenting the calculation below when GST returns:
        // $gst = round($subtotal * config('shop.gst_rate'), 2);
        $gst = 0;

        $total = $subtotal + $gst + $shippingFee;

        return response()->json([
            'success' => true,
            'items' => $cartItems,
            'totals' => [
                'subtotal' => $subtotal,
                'gst' => $gst,
                'shipping_fee' => $shippingFee,
                'free_delivery' => $allFreeDelivery,
                'total' => $total
            ]
        ]);
    }

    public function removeFromCart($id)
    {
        $sessionId = session()->getId();
        $userId = Auth::check() ? Auth::id() : null;

        $cartItem = Cart::where('id', $id)
            ->when($userId, function($query) use ($userId) {
                return $query->where('user_id', $userId);
            }, function($query) use ($sessionId) {
                return $query->where('session_id', $sessionId)->whereNull('user_id');
            })
            ->first();

        if ($cartItem) {
            $cartItem->delete();
            return response()->json(['success' => true, 'message' => 'Item removed from cart']);
        }

        return response()->json(['success' => false, 'message' => 'Item not found'], 404);
    }

    public function updateQuantity(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $sessionId = session()->getId();
        $userId = Auth::check() ? Auth::id() : null;

        $cartItem = Cart::where('id', $id)
            ->when($userId, function($query) use ($userId) {
                return $query->where('user_id', $userId);
            }, function($query) use ($sessionId) {
                return $query->where('session_id', $sessionId)->whereNull('user_id');
            })
            ->first();

        if ($cartItem) {
            $cartItem->update(['quantity' => $request->quantity]);
            return response()->json(['success' => true, 'message' => 'Quantity updated']);
        }

        return response()->json(['success' => false, 'message' => 'Item not found'], 404);
    }

    public function clearCart()
    {
        $sessionId = session()->getId();
        $userId = Auth::check() ? Auth::id() : null;

        Cart::when($userId, function($query) use ($userId) {
            return $query->where('user_id', $userId);
        }, function($query) use ($sessionId) {
            return $query->where('session_id', $sessionId)->whereNull('user_id');
        })->delete();

        return response()->json(['success' => true, 'message' => 'Cart cleared']);
    }
}