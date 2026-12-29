<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    private const TOKEN_EXPIRE_MINUTES = 60;

    public function showForgotForm(): View
    {
        return view('auth.forgot_password');
    }

    public function sendResetLink(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:120'],
        ], [
            'identifier.required' => 'Masukkan email atau nomor HP yang terdaftar.',
        ]);

        $throttleKey = 'password-reset:' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()
                ->withInput()
                ->withErrors(['identifier' => "Terlalu banyak permintaan reset. Coba lagi dalam {$seconds} detik."]);
        }

        RateLimiter::hit($throttleKey, 60);

        $raw = trim($validated['identifier']);
        $lowerEmail = strtolower($raw);
        $digits = preg_replace('/\D/', '', $raw);

        $user = User::where('email', $lowerEmail)
            ->when($digits !== '' && strlen($digits) >= 8, function ($q) use ($digits) {
                $altPhone = str_starts_with($digits, '62') ? '0' . substr($digits, 2) : $digits;
                $q->orWhere('phone', $digits)
                    ->orWhere('phone', $altPhone)
                    ->orWhereRaw("REPLACE(REPLACE(REPLACE(phone, '-', ''), ' ', ''), '+', '') IN (?, ?)", [$digits, $altPhone]);
            })
            ->first();

        if (! $user) {
            return back()
                ->withInput()
                ->withErrors(['identifier' => 'Akun dengan email atau nomor HP tersebut tidak terdaftar di Dapur Ema Intan.']);
        }

        $plainToken = Str::random(64);
        $hashedToken = hash('sha256', $plainToken);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => $hashedToken,
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $plainToken]) . '?email=' . urlencode($user->email);

        Log::info('Permintaan pemulihan kata sandi dibuat', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role,
            'ip' => $request->ip(),
        ]);

        return view('auth.forgot_password', [
            'linkGenerated' => true,
            'targetEmail' => $user->email,
            'targetRole' => $user->role,
            'resetUrl' => $resetUrl,
            'expiresMinutes' => self::TOKEN_EXPIRE_MINUTES,
        ]);
    }

    public function showResetForm(Request $request, string $token): View|RedirectResponse
    {
        $email = strtolower(trim((string) $request->query('email', '')));
        if ($email === '') {
            return redirect()->route('password.request')
                ->with('error', 'Tautan reset tidak lengkap. Silakan ajukan permintaan reset kata sandi ulang.');
        }

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        if (! $this->isValidTokenRecord($record, $token)) {
            return redirect()->route('password.request')
                ->with('error', 'Tautan atau token reset kata sandi tidak valid atau sudah kedaluwarsa. Silakan buat permintaan baru.');
        }

        return view('auth.reset_password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function resetPassword(Request $request, string $token): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:120'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.letters' => 'Kata sandi baru harus mengandung huruf.',
            'password.numbers' => 'Kata sandi baru harus mengandung angka.',
        ]);

        $email = strtolower(trim($validated['email']));
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $this->isValidTokenRecord($record, $token)) {
            return redirect()->route('password.request')
                ->with('error', 'Tautan atau token reset kata sandi tidak valid atau sudah kedaluwarsa.');
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            return redirect()->route('password.request')
                ->with('error', 'Akun pengguna tidak ditemukan.');
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        Log::info('Kata sandi pengguna berhasil diperbarui via reset token', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role,
            'ip' => $request->ip(),
        ]);

        $redirectRoute = $user->isAdmin() ? 'admin.login' : 'login';

        return redirect()->route($redirectRoute)
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.');
    }

    private function isValidTokenRecord(?object $record, string $plainToken): bool
    {
        if (! $record || empty($record->token) || empty($record->created_at)) {
            return false;
        }

        if (Carbon::parse($record->created_at)->addMinutes(self::TOKEN_EXPIRE_MINUTES)->isPast()) {
            return false;
        }

        return hash_equals((string) $record->token, hash('sha256', $plainToken));
    }
}
