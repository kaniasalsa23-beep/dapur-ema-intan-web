<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SvgCaptchaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 60;

    public function showLogin(Request $request, SvgCaptchaService $captcha): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard.alias');
        }

        $svg = $captcha->generate($request, 'admin_login')['svg'];

        // UI/UX identik dengan login Pelanggan, tanpa tautan Daftar Akun
        return view('auth.login', [
            'captchaSvg' => $svg,
            'captchaContext' => 'admin_login',
            'formAction' => route('admin.login.submit'),
            'isAdminPortal' => true,
        ]);
    }

    public function login(Request $request, SvgCaptchaService $captcha): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'string', 'max:10'],
        ], [
            'email.required' => 'Email atau nomor HP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'Kode CAPTCHA wajib diisi.',
        ]);

        $rawIdentifier = trim($validated['email']);
        $lowerEmail = strtolower($rawIdentifier);
        $digits = preg_replace('/\D/', '', $rawIdentifier);
        $throttleKey = $this->throttleKey($lowerEmail, $request);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => "Terlalu banyak percobaan gagal. Silakan tunggu {$seconds} detik."])
                ->with('lockout_seconds', $seconds);
        }

        if (! $captcha->verifyAndConsume($request, $validated['captcha'], 'admin_login')) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);
            Log::warning('Gagal login admin: CAPTCHA tidak valid', [
                'identifier' => $lowerEmail,
                'ip' => $request->ip(),
            ]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['captcha' => 'Kode CAPTCHA tidak cocok atau sudah kedaluwarsa. Silakan coba lagi.']);
        }

        $user = User::where('email', $lowerEmail)
            ->when($digits !== '' && strlen($digits) >= 8, function ($q) use ($digits) {
                $altPhone = str_starts_with($digits, '62') ? '0' . substr($digits, 2) : $digits;
                $q->orWhere('phone', $digits)
                    ->orWhere('phone', $altPhone)
                    ->orWhereRaw("REPLACE(REPLACE(REPLACE(phone, '-', ''), ' ', ''), '+', '') IN (?, ?)", [$digits, $altPhone]);
            })
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);
            $attempts = RateLimiter::attempts($throttleKey);
            $left = max(0, self::MAX_ATTEMPTS - $attempts);

            Log::warning('Gagal login admin: kredensial tidak valid', [
                'identifier' => $lowerEmail,
                'ip' => $request->ip(),
                'attempt' => $attempts,
            ]);

            $msg = $left > 0
                ? "Email/nomor HP atau kata sandi tidak sesuai. Sisa percobaan: {$left} kali."
                : 'Terlalu banyak percobaan gagal. Silakan tunggu 60 detik.';

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $msg])
                ->with('lockout_seconds', RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS) ? RateLimiter::availableIn($throttleKey) : null);
        }

        // Tolak tegas akun pelanggan pada form login admin
        if ($user->role !== 'admin') {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);
            Log::warning('Gagal login admin: upaya masuk dari akun pelanggan', [
                'email' => $user->email,
                'ip' => $request->ip(),
            ]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Mohon maaf, halaman ini khusus untuk akun pengelola. Silakan masuk melalui halaman login pelanggan (/login).']);
        }

        RateLimiter::clear($throttleKey);

        // Bersihkan sesi pelanggan/sebelumnya agar sesi admin benar-benar terisolasi
        if (Auth::check()) {
            Auth::logout();
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        Log::info('Login admin berhasil', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip(),
        ]);

        return redirect()->route('admin.dashboard.alias')
            ->with('success', "Selamat datang di Dashboard Admin Dapur Ema Intan, {$user->name}.");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Anda telah keluar dari akun Admin dengan aman.');
    }

    private function throttleKey(string $identifier, Request $request): string
    {
        return 'admin-login:' . Str::transliterate(Str::lower(trim($identifier)) . '|' . $request->ip());
    }
}
