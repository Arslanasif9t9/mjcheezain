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

        $role  = Session::get('google_auth_role', 'customer');
        Session::forget('google_auth_role');

        $email     = $googleUser->getEmail();
        $name      = $googleUser->getName() ?: 'Google User';
        $googleId  = $googleUser->getId();
        $avatar    = $googleUser->getAvatar();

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

        Auth::loginUsingId($user->user_id, true);
        Session::regenerate();

        return redirect($user->type === 'vendor' ? '/vendor/dashboard' : '/customer/dashboard');
    }
}