@extends('layouts.app')

@section('title', 'Daftar Akun Pelanggan — Dapur Ema Intan')
@section('body_class', 'bg-contour-sawah text-[#1C2B21] min-h-screen flex flex-col')

@section('content')
    <section class="py-10 sm:py-14 px-4 sm:px-6">
        <div class="max-w-lg mx-auto warm-card rounded-3xl overflow-hidden">
            <div class="bg-padi text-beras px-6 py-6 text-center space-y-2">
                <img src="{{ asset('assets/logo.svg') }}" alt="Logo Dapur Ema Intan" width="56" height="56" class="w-14 h-14 rounded-full mx-auto shadow-md">
                <h1 class="font-serif-brand text-2xl font-bold">Daftar Pelanggan Baru</h1>
                <p class="text-xs text-[#DCE6CF]">Nikmati kemudahan Smart Pre-Order &amp; riwayat pesanan khas Kuningan</p>
            </div>

            <form action="{{ route('register.submit') }}" method="POST" class="p-6 sm:p-7 space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="name" class="text-xs font-bold text-padi uppercase tracking-wider">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                           class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                           placeholder="Nama lengkap Anda">
                    @error('name') <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="email" class="text-xs font-bold text-padi uppercase tracking-wider">Alamat Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                               placeholder="nama@email.com">
                        @error('email') <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label for="phone" class="text-xs font-bold text-padi uppercase tracking-wider">Nomor WhatsApp</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required
                               class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                               placeholder="0812-xxxx-xxxx">
                        @error('phone') <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="password" class="text-xs font-bold text-padi uppercase tracking-wider">Kata Sandi</label>
                        <input id="password" name="password" type="password" required
                               class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                               placeholder="Min. 8 huruf & angka">
                        @error('password') <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="text-xs font-bold text-padi uppercase tracking-wider">Konfirmasi Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                               placeholder="Ulangi kata sandi">
                    </div>
                </div>
                <p class="text-[11px] text-[#4D5E52]">Kata sandi minimal 8 karakter dengan kombinasi huruf dan angka.</p>

                @include('partials.captcha_field', ['context' => 'register', 'captchaSvg' => $captchaSvg])

                <button type="submit" class="w-full btn-gold py-3 rounded-xl text-sm font-extrabold">
                    Daftar &amp; Mulai Pre-Order
                </button>

                <div class="pt-3 border-t border-padi/10 text-center text-xs text-[#4D5E52]">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="font-bold text-padi hover:text-sawah underline">Masuk di sini</a>
                </div>
            </form>
        </div>
    </section>
@endsection
