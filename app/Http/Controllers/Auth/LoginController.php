<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman masuk Notaris CRM.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            $currentUser = Auth::user();
            if ($currentUser && method_exists($currentUser, 'isOpsRole') && $currentUser->isOpsRole() && \Illuminate\Support\Facades\Route::has('crm.ops.travel-orders.index')) {
                return redirect()->route('crm.ops.travel-orders.index');
            }

            return redirect()->route('crm.dashboard');
        }

        $needsInitialAdmin = User::query()->count() === 0;

        return view('auth.login', compact('needsInitialAdmin'));
    }

    /**
     * Proses autentikasi pengguna dengan pembatasan percobaan dan regenerasi sesi.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $throttleKey = Str::transliterate(Str::lower(trim($credentials['email'])) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $remember = $request->boolean('remember');
        $emailInput = trim($credentials['email']);
        $matchedUser = User::where('email', $emailInput)->first()
            ?? User::whereRaw('LOWER(email) = ?', [Str::lower($emailInput)])->first();
        $attemptEmail = $matchedUser ? $matchedUser->email : Str::lower($emailInput);

        if (!Auth::attempt([
            'email' => $attemptEmail,
            'password' => $credentials['password'],
        ], $remember)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
            ]);
        }

        $user = Auth::user();

        if ($user && !$user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi administrator kantor.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        if ($user && method_exists($user, 'isOpsRole') && $user->isOpsRole() && \Illuminate\Support\Facades\Route::has('crm.ops.travel-orders.index')) {
            return redirect()->route('crm.ops.travel-orders.index');
        }

        return redirect()->intended(route('crm.dashboard'));
    }

    /**
     * Buat akun administrator pertama saat tabel users masih kosong.
     */
    public function setupInitialAdmin(Request $request): RedirectResponse
    {
        if (User::query()->count() > 0) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun administrator sudah tersedia. Silakan masuk menggunakan akun terdaftar.',
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = DB::transaction(function () use ($validated): ?User {
            if (User::query()->lockForUpdate()->count() > 0) {
                return null;
            }

            $payload = [
                'name' => trim($validated['name']),
                'email' => Str::lower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
            ];

            if (Schema::hasColumn('users', 'role')) {
                $payload['role'] = trim((string) ($validated['role'] ?? 'Administrator CRM')) ?: 'Administrator CRM';
            }

            if (Schema::hasColumn('users', 'is_active')) {
                $payload['is_active'] = true;
            }

            return User::create($payload);
        });

        if (!$user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun administrator sudah tersedia. Silakan masuk.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('crm.dashboard')->with('success', 'Akun administrator pertama berhasil diaktifkan.');
    }

    /**
     * Keluar dari sesi aplikasi dan bersihkan token CSRF.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar dari sistem Notaris CRM.');
    }
}
