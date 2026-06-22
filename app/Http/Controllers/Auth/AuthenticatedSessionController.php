<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse  // GUNAKAN LoginRequest
    {
        $request->authenticate();  // Panggil LoginRequest::authenticate()

        $request->session()->regenerate();

        $user = Auth::user();
        return match ($user->role) {
            'admin' => redirect()->route('dashboard'),
            'karyawan' => redirect()->route('dashboard'),
            'pimpinan' => redirect()->route('dashboard'),
            default => redirect()->route('dashboard'),
        };
    }

        public function destroy(Request $request): RedirectResponse
        {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/');
        }
    }