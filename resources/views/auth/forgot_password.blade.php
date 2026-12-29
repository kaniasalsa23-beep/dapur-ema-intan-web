@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — Dapur Ema Intan')
@section('body_class', 'bg-contour-sawah text-[#1C2B21] min-h-screen flex flex-col')

@section('content')
    <section class="py-10 sm:py-16 px-4 sm:px-6">
        <div class="max-w-md mx-auto warm-card rounded-3xl overflow-hidden">
            <div class="bg-padi text-beras px-6 py-6 text-center space-y-2">
                <img src="{{ asset('assets/logo.svg') }}" alt="Logo Dapur Ema Intan" width="58" height="58" class="w-[58px] h-[58px] rounded-full mx-auto shadow-md">
                <h1 class="font-serif-brand text-2xl font-bold">Lupa Kata Sandi</h1>
                <p class="text-xs text-[#DCE6CF]">Masukkan email atau nomor HP terdaftar untuk membuat tautan reset kata sandi</p>
            </div>

            <div class="p-6 sm:p-7 space-y-4">
                @if(!empty($linkGenerated))
                    <div class="rounded-2xl bg-[#F0F7EE] border border-sawah/40 p-4 space-y-3 text-xs sm:text-sm">
                        <div class="flex items-start gap-2.5">
                            <span class="w-7 h-7 rounded-full bg-sawah text-white flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <div class="space-y-1">
                                <p class="font-bold text-[#2B5924]">Tautan Reset Kata Sandi Berhasil Dibuat!</p>
                                <p class="text-[#354639] text-xs">
                                    Akun ditemukan: <strong>{{ $targetEmail }}</strong>. Token berlaku selama {{ $expiresMinutes }} menit dan akan otomatis dihapus setelah dipakai.
                                </p>
                            </div>
                        </div>

                        @if(!empty($resetUrl))
                            <div class="rounded-xl bg-white border border-emas/60 p-3.5 space-y-2.5">
                                <p class="text-xs font-extrabold text-padi">Tautan Pemulihan Akun Siap Digunakan</p>
                                <p class="text-[11px] text-[#4D5E52]">Silakan klik tombol di bawah ini untuk mengatur ulang kata sandi akun Anda:</p>
                                <a href="{{ $resetUrl }}" class="block w-full text-center btn-gold py-2.5 px-4 rounded-xl text-xs sm:text-sm font-extrabold">
                                    Atur Ulang Kata Sandi Sekarang &rarr;
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="text-center pt-1">
                        <a href="{{ ($targetRole ?? '') === 'admin' ? route('admin.login') : route('login') }}" class="text-xs font-bold text-padi hover:text-sawah underline">
                            &larr; Kembali ke Halaman Login
                        </a>
                    </div>
                @else
                    <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="space-y-1.5">
                            <label for="identifier" class="text-xs font-bold text-padi uppercase tracking-wider">Email atau Nomor HP Terdaftar</label>
                            <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" required autofocus
                                   class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                                   placeholder="contoh@email.com atau 0812xxxxxxxx">
                            @error('identifier')
                                <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full btn-gold py-3 rounded-xl text-sm font-extrabold">
                            Kirim Tautan Reset Kata Sandi
                        </button>

                        <div class="pt-3 border-t border-padi/10 text-center text-xs text-[#4D5E52]">
                            <a href="{{ route('login') }}" class="font-bold text-padi hover:text-sawah underline">Kembali ke Halaman Masuk</a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </section>
@endsection
