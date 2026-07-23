<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Login Form ပြရန်
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Login စစ်ဆေးရန်
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Role အလိုက် စာမျက်နှာ ခွဲလွှတ်မည်
            if (Auth::user()->role === 'admin') {
                return redirect()->route('products.index');
            } else {
                return redirect()->route('sales.create');
            }
        }

        return back()->with('error', 'အီးမေးလ် သို့မဟုတ် စကားဝှက် မှားယွင်းနေပါသည်။');
    }

    // Logout ထွက်ရန်
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
