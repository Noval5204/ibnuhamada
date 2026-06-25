<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * LOGIN MANUAL
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    /**
     * REDIRECT SOCIAL LOGIN
     */
    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * CALLBACK SOCIAL LOGIN (FIXED TOTAL)
     */
    public function handleProviderCallback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect('/login')
                ->withErrors(['email' => 'Login gagal menggunakan ' . $provider]);
        }

        // ⚠️ FIX: pastikan email tidak null
        if (!$socialUser->getEmail()) {
            return redirect('/login')
                ->withErrors(['email' => 'Email dari Google tidak ditemukan']);
        }

        // CREATE OR UPDATE USER
        // CREATE OR UPDATE USER
        $user = User::where('email', $socialUser->getEmail())->first();

        if (!$user) {
            // Jika user baru, buat dengan role 'user'
            $user = User::create([
                'name' => $socialUser->getName() ?? 'User',
                'email' => $socialUser->getEmail(),
                'provider_name' => $provider,
                'provider_id' => $socialUser->getId(),
                'avatar' => $socialUser->getAvatar(),
                'password' => bcrypt(Str::random(32)),
                'role' => 'user', // Default untuk user baru
            ]);
        } else {
            // Jika user sudah ada, JANGAN ubah role-nya
            $user->update([
                'name' => $socialUser->getName() ?? 'User',
                'avatar' => $socialUser->getAvatar(),
            ]);
        }

        // LOGIN SESSION
        Auth::login($user);

        // update avatar kalau berubah
        if ($user->avatar !== $socialUser->getAvatar()) {
            $user->update([
                'avatar' => $socialUser->getAvatar()
            ]);
        }

        // LOGIN SESSION (INI YANG WAJIB)
        Auth::login($user);

        return redirect()->route('home');
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Arahkan ke halaman utama atau login
        return redirect('/');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        Auth::login($user);

        return redirect('/');
    }
}
