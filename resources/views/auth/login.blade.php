@extends('layouts.app')

@section('title', 'Masuk — Dapur Ema Intan')
@section('body_class', 'bg-contour-sawah text-[#1C2B21] min-h-screen flex flex-col')

@section('content')
    <section class="py-10 sm:py-16 px-4 sm:px-6">
        <div class="max-w-md mx-auto warm-card rounded-3xl overflow-hidden">
            <div class="bg-padi text-beras px-6 py-6 text-center space-y-2 relative">
                <img src="{{ asset('assets/logo.svg') }}" alt="Logo Dapur Ema Intan" width="60" height="60" class="w-[60px] h-[60px] rounded-full mx-auto shadow-md">
                <h1 class="font-serif-brand text-2xl font-bold">Masuk ke Akun Anda</h1>
                <p class="text-xs text-[#DCE6CF]">Akses layanan Pre-Order dan kelola akun Dapur Ema Intan</p>
            </div>

            <form action="{{ $formAction ?? route('login.submit') }}" method="POST" class="p-6 sm:p-7 space-y-4">
                @csrf

                @if(session('lockout_seconds'))
                    <div class="rounded-xl bg-[#FEF2F2] border border-[#B91C1C]/40 text-[#B91C1C] px-4 py-3 text-xs font-bold">
                        Percobaan masuk dikunci sementara. Tunggu <span id="lockout-timer" class="tabular-nums">{{ session('lockout_seconds') }}</span> detik.
                    </div>
                @endif

                <div class="space-y-1.5">
                    <label for="email" class="text-xs font-bold text-padi uppercase tracking-wider">Email / Nomor HP</label>
                    <input id="email" name="email" type="text" value="{{ old('email') }}" required autocomplete="username" autofocus
                           class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                           placeholder="Masukkan email atau nomor HP">
                    @error('email')
                        <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="password" class="text-xs font-bold text-padi uppercase tracking-wider">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-sawah hover:text-padi underline">Lupa Kata Sandi?</a>
                    </div>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                           placeholder="Masukkan kata sandi">
                    @error('password')
                        <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p>
                    @enderror
                </div>

                @include('partials.captcha_field', ['context' => $captchaContext ?? 'login', 'captchaSvg' => $captchaSvg])

                <label class="inline-flex items-center gap-2 text-xs text-[#4D5E52] cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-padi/30 text-padi focus:ring-emas">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" class="w-full btn-gold py-3 rounded-xl text-sm font-extrabold">
                    Masuk
                </button>

                @if(empty($isAdminPortal))
                    <div class="pt-3 border-t border-padi/10 text-center text-xs text-[#4D5E52]">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-bold text-padi hover:text-sawah underline">Daftar Akun</a>
                    </div>
                @endif
            </form>
        </div>
    </section>
@endsection

@push('scripts')
@if(session('lockout_seconds'))
<script>
    (function () {
        let s = {{ (int) session('lockout_seconds') }};
        const el = document.getElementById("lockout-timer");
        const iv = setInterval(() => {
            s--;
            if (s <= 0) { clearInterval(iv); if (el) el.textContent = "0"; return; }
            if (el) el.textContent = String(s);
        }, 1000);
    })();
</script>
@endif
@endpush
