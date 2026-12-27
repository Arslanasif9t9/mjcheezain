<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirectToGoogle(Request $request)
    {
        $role = $request->query('role', 'customer');
        if (!in_array($role, ['customer', 'vendor'])) $role = 'customer';
        Session::put('google_auth_role', $role);

        // Naya: page param session mein save karo (agar diya gaya ho)
        $page = $request->query('page');
        if ($page) {
            Session::put('google_auth_page', $page);
        } else {
            Session::forget('google_auth_page');
        }

        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect('/login?type=signin')->with('error', 'Google login failed.');
        }

        $role     = Session::get('google_auth_role', 'customer');
        $page     = Session::get('google_auth_page');
        Session::forget('google_auth_role');
        Session::forget('google_auth_page');

        $email    = $googleUser->getEmail();
        $name     = $googleUser->getName() ?: 'Google User';
        $googleId = $googleUser->getId();
        $avatar   = $googleUser->getAvatar();

        // 1) Google ID se dhoondo
        $user = DB::table('users')->where('google_id', $googleId)->first();

        // 2) Email se dhoondo (linking)
        if (!$user && $email) {
            $user = DB::table('users')->where('email', $email)->first();
            if ($user) {
                DB::table('users')->where('user_id', $user->user_id)->update([
                    'google_id' => $googleId,
                    'provider'  => 'google',
                    'avatar'    => $avatar ?? $user->avatar,
                ]);
            }
        }

        // 3) Naya user banao
        if (!$user) {
            $base = Str::slug(explode('@', $email)[0] ?? 'googleuser', '');
            if (empty($base)) $base = 'googleuser';
            $username = $base;
            $i = 1;
            while (DB::table('users')->where('username', $username)->exists()) {
                $username = $base . $i++;
            }

            $newId = DB::table('users')->insertGetId([
                'username'  => $username,
                'type'      => $role,
                'full_name' => $name,
                'email'     => $email,
                'password'  => Hash::make(Str::random(32)),
                'google_id' => $googleId,
                'provider'  => 'google',
                'avatar'    => $avatar,
                'status'    => 'active',
                'verified'  => 1,
            ]);

            $user = DB::table('users')->where('user_id', $newId)->first();
        }

        // 4) Profile rows ensure karo
        if ($user) {
            $nameParts = explode(' ', $name, 2);
            $firstName = $nameParts[0] ?? $name;
            $lastName  = $nameParts[1] ?? 'Not Specified';
            $effectiveRole = $user->type ?? $role;

            if ($effectiveRole === 'customer') {
                if (!DB::table('customer_profile')->where('user_id', $user->user_id)->exists()) {
                    DB::table('customer_profile')->insert([
                        'user_id'       => $user->user_id,
                        'first_name'    => $firstName,
                        'last_name'     => $lastName,
                        'email'         => $email,
                        'phone'         => 'Not Specified',
                        'birthday'      => '2000-01-01',
                        'bio'           => 'Not Specified',
                        'profile_image' => 'default_profile.webp',
                    ]);
                }
            } else {
                if (!DB::table('vendor_basic_info')->where('user_id', $user->user_id)->exists()) {
                    DB::table('vendor_basic_info')->insert([
                        'user_id'            => $user->user_id,
                        'profile_picture'    => 'default_profile.webp',
                        'full_name'          => $name,
                        'store_name'         => $name,
                        'email'              => $email,
                        'phone'              => 'Not Specified',
                        'profile_visibility' => 1,
                        'rating'             => null,
                        'varified'           => 0,
                    ]);
                }
                if (!DB::table('vendor_address')->where('user_id', $user->user_id)->exists()) {
                    DB::table('vendor_address')->insert([
                        'user_id'        => $user->user_id,
                        'pickup_address' => 'Not specified',
                        'city'           => null,
                        'area'           => null,
                        'country'        => 'Pakistan',
                        'postal_code'    => null,
                        'map_location'   => null,
                    ]);
                }
                if (!DB::table('vendor_balances')->where('vendor_id', $user->user_id)->exists()) {
                    DB::table('vendor_balances')->insert([
                        'vendor_id'         => $user->user_id,
                        'available_balance' => 0,
                        'pending_balance'   => 0,
                        'total_balance'     => 0,
                    ]);
                }
            }
        }

        Auth::loginUsingId($user->user_id, true);
        Session::regenerate();

        // Naya: page param valid ho to wapas wahan, warna dashboard
        // Login page JS jaisa same validation:
        // - start with single "/" (not "//" — protects from //evil.com)
        if ($page) {
            $target = $page;
            if (preg_match('/^\/[^\/]/', $target)) {
                return redirect($target);
            }
        }

        return redirect($user->type === 'vendor' ? '/vendor/dashboard' : '/customer/dashboard');
    }
}