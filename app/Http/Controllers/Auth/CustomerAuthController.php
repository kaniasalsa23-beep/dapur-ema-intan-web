<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SvgCaptchaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 60;

    public function showLogin(Request $request, SvgCaptchaService $captcha): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard.alias')
                : redirect()->route('catalog.index');
        }

        $svg = $captcha->generate($request, 'login')['svg'];

        return view('auth.login', [
            'captchaSvg' => $svg,
            'captchaContext' => 'login',
            'formAction' => route('login.submit'),
            'isAdminPortal' => false,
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
                ->withErrors(['email' => "Terlalu banyak percobaan gagal. Akun dikunci sementara selama {$seconds} detik."])
                ->with('lockout_seconds', $seconds);
        }

        if (! $captcha->verifyAndConsume($request, $validated['captcha'], 'login')) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);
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

            $msg = $left > 0
                ? "Email/nomor HP atau kata sandi tidak sesuai. Sisa percobaan: {$left} kali."
                : 'Terlalu banyak percobaan gagal. Silakan tunggu 60 detik.';

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $msg])
                ->with('lockout_seconds', RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS) ? RateLimiter::availableIn($throttleKey) : null);
        }

        // Tolak tegas akun admin pada form login pelanggan
        if ($user->role !== 'pelanggan') {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun ini merupakan akun pengelola. Silakan masuk melalui halaman login yang sesuai (/admin/login).']);
        }

        RateLimiter::clear($throttleKey);

        $intended = (string) $request->session()->pull('url.intended', route('catalog.index'));
        if ($intended === '' || str_contains($intended, '/admin')) {
            $intended = route('catalog.index');
        }

        // Pastikan tidak ada sisa sesi atau flag admin dari sesi sebelumnya
        if (Auth::check()) {
            Auth::logout();
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->to($intended)
            ->with('success', "Wilujeng sumping, {$user->name}!");
    }

    public function showRegister(Request $request, SvgCaptchaService $captcha): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard.alias')
                : redirect()->route('catalog.index');
        }

        $svg = $captcha->generate($request, 'register')['svg'];

        return view('auth.register', [
            'captchaSvg' => $svg,
        ]);
    }

    public function register(Request $request, SvgCaptchaService $captcha): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['required', 'string', 'min:9', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'captcha' => ['required', 'string', 'max:10'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar. Silakan masuk.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, + atau -.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.letters' => 'Kata sandi harus mengandung huruf.',
            'password.numbers' => 'Kata sandi harus mengandung angka.',
            'captcha.required' => 'Kode CAPTCHA wajib diisi.',
        ]);

        if (! $captcha->verifyAndConsume($request, $validated['captcha'], 'register')) {
            return back()
                ->withInput($request->only('name', 'email', 'phone'))
                ->withErrors(['captcha' => 'Kode CAPTCHA tidak cocok atau sudah kedaluwarsa.']);
        }

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => trim($validated['phone']),
            'password' => Hash::make($validated['password']),
            'role' => 'pelanggan',
        ]);

        if (Auth::check()) {
            Auth::logout();
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('catalog.index')
            ->with('success', "Pendaftaran berhasil! Wilujeng sumping di Dapur Ema Intan, {$user->name}.");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalog.index')
            ->with('success', 'Anda telah keluar dengan aman.');
    }

    private function throttleKey(string $identifier, Request $request): string
    {
        return 'customer-login:' . Str::transliterate(Str::lower(trim($identifier)) . '|' . $request->ip());
    }
}
