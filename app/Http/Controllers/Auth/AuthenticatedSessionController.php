<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response|RedirectResponse
    {
        // Eğer kullanıcı zaten giriş yapmışsa yönlendir
        if (Auth::check()) {
            $user = Auth::user();
            
            // Admin rolüne sahipse admin paneline yönlendir
            if ($user->role === 'admin') {
                return redirect('/admin');
            }

            if ($user->isSchoolAdmin()) {
                return redirect('/panel');
            }
            
            // Öğrenci ise dashboard'a yönlendir
            return redirect()->route('dashboard');
        }

        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Driving school managers work in their own panel, not the student area.
        if ($request->user()->isSchoolAdmin()) {
            return redirect()->intended('/panel');
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
