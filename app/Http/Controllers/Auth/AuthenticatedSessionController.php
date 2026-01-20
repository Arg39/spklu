<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Force 'remember me' so user doesn't need to click the checkbox
        $request->merge(['remember' => true]);

        // Lakukan proses autentikasi sesuai LoginRequest
        $request->authenticate();

        // Regenerasi session untuk keamanan
        $request->session()->regenerate();

        // Redirect ke dashboard (atau intended url bila ada)
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        // Pastikan session benar-benar bersih (hindari token lama nyangkut)
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Arahkan ke halaman login (bukan "/" yang kamu redirect lagi ke login)
        return redirect()->route('login');
    }
}
