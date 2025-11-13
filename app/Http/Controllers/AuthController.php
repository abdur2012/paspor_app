<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nik' => ['required','string'],
            'password' => ['required','string'],
        ]);

        // coba cari user berdasarkan nik
        $user = User::where('nik', $credentials['nik'])->first();
        if ($user) {
            $inputPassword = $credentials['password'];

            // jika password di DB tampak ter-hash (bcrypt dimulai dengan $), gunakan Hash::check
            if (is_string($user->password) && str_starts_with($user->password, '$')) {
                $ok = Hash::check($inputPassword, $user->password);
            } else {
                // bandingkan langsung (plain text) — ini memudahkan testing, namun TIDAK direkomendasikan untuk produksi
                $ok = hash_equals((string) $user->password, (string) $inputPassword);
            }

            if ($ok) {
                Auth::login($user);
                $request->session()->regenerate();
                return redirect()->intended(route('dashboard'));
            }
        }

        return back()->withErrors([
            'nik' => 'NIK atau password salah.',
        ])->onlyInput('nik');
    }

    public function dashboard()
    {
        $totalPemohon = \App\Models\Pemohon::count();
        $recentPemohon = \App\Models\Pemohon::orderBy('created_at','desc')->take(5)->get();
        return view('dashboard', compact('totalPemohon','recentPemohon'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
