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
        // return view('auth.login');
        return view('dashboard.auth-signin');
    }


// public function create()
// {
//     if (Auth::check()) {
//         $user = Auth::user();

//         if ($user->role_id != 1 && $user->status == true) {
//             return redirect()->route('dashboard.admin');
//         }

//         return redirect()->route('dashboard.admin');
//     }

//     return view('dashboard.auth-signin');
// }


    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = \Illuminate\Support\Facades\Auth::user();

        // dd($user->employee->division_id ?? '-');
        if ($user->role_id != 1 && $user->status == true) {
            return redirect()->route('dashboard.admin');
        } else {
            return redirect()->route('dashboard');
        }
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
