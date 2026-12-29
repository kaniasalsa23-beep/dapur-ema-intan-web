@extends('layouts.app')

@section('title', 'Buat Kata Sandi Baru — Dapur Ema Intan')
@section('body_class', 'bg-contour-sawah text-[#1C2B21] min-h-screen flex flex-col')

@section('content')
    <section class="py-10 sm:py-16 px-4 sm:px-6">
        <div class="max-w-md mx-auto warm-card rounded-3xl overflow-hidden">
            <div class="bg-padi text-beras px-6 py-6 text-center space-y-2">
                <img src="{{ asset('assets/logo.svg') }}" alt="Logo Dapur Ema Intan" width="58" height="58" class="w-[58px] h-[58px] rounded-full mx-auto shadow-md">
                <h1 class="font-serif-brand text-2xl font-bold">Buat Kata Sandi Baru</h1>
                <p class="text-xs text-[#DCE6CF]">Gunakan kombinasi minimal 8 karakter huruf dan angka untuk keamanan akun Anda</p>
            </div>

            <form action="{{ route('password.update', ['token' => $token]) }}" method="POST" class="p-6 sm:p-7 space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="email" class="text-xs font-bold text-padi uppercase tracking-wider">Email Akun</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" readonly required
                           class="w-full px-4 py-3 rounded-xl bg-beras-kartu border border-padi/15 text-sm font-semibold text-padi">
                    @error('email')
                        <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="text-xs font-bold text-padi uppercase tracking-wider">Kata Sandi Baru</label>
                    <input id="password" name="password" type="password" required autofocus autocomplete="new-password"
                           class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                           placeholder="Minimal 8 karakter (huruf & angka)">
                    @error('password')
                        <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="text-xs font-bold text-padi uppercase tracking-wider">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                           placeholder="Ulangi kata sandi baru">
                </div>

                <button type="submit" class="w-full btn-gold py-3 rounded-xl text-sm font-extrabold">
                    Simpan Kata Sandi Baru
                </button>

                <div class="pt-2 text-center">
                    <a href="{{ route('login') }}" class="text-xs font-bold text-sawah hover:text-padi">&larr; Kembali ke Halaman Login</a>
                </div>
            </form>
        </div>
    </section>
@endsection
