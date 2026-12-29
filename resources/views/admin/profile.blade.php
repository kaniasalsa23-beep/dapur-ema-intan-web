@extends('layouts.admin')

@section('title', 'Profil Admin — Dapur Ema Intan')

@section('topbar')
    <header class="bg-white/85 backdrop-blur-md border-b border-padi/10 px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30">
        <div>
            <h1 class="font-serif-brand text-2xl font-bold text-padi">Profil Admin</h1>
            <p class="text-xs text-[#4D5E52]">Kelola informasi akun, nomor WhatsApp resmi, foto profil, &amp; kata sandi administrator</p>
        </div>
        <a href="{{ route('admin.dashboard.alias') }}" class="px-4 py-2 rounded-xl bg-beras-kartu border border-padi/15 text-padi text-xs font-bold hover:bg-emas/20">&larr; Kembali ke KPI &amp; BOM</a>
    </header>
@endsection

@section('content')
    <div class="p-4 sm:p-6 max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Form Informasi Akun & Foto Profil --}}
        <section class="lg:col-span-7 warm-card rounded-2xl p-5 sm:p-6 space-y-5">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-sawah">Informasi Akun</p>
                <h2 class="font-serif-brand text-2xl font-bold text-padi">Data Profil Administrator</h2>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="flex flex-wrap items-center gap-4 p-4 rounded-2xl bg-beras border border-padi/10">
                    @if($admin->avatar)
                        <img src="{{ asset('storage/' . $admin->avatar) }}" alt="Foto Profil Admin" class="w-16 h-16 rounded-full object-cover border-2 border-emas shrink-0 shadow-sm">
                    @else
                        <div class="w-16 h-16 rounded-full bg-padi text-emas font-extrabold text-xl flex items-center justify-center shrink-0 shadow-sm">
                            {{ strtoupper(substr($admin->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="flex-1 min-w-[200px] space-y-1">
                        <label for="avatar" class="text-xs font-bold text-padi block">Foto Profil (Opsional)</label>
                        <input id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp"
                               class="w-full text-xs text-[#4D5E52] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-padi file:text-beras hover:file:bg-padi-hutan">
                        <p class="text-[11px] text-[#4D5E52]">JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</p>
                        @error('avatar') <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="name" class="text-xs font-bold text-padi uppercase tracking-wider">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $admin->name) }}" required
                           class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55">
                    @error('name') <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="email" class="text-xs font-bold text-padi uppercase tracking-wider">Email Admin</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $admin->email) }}" required
                               class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55">
                        @error('email') <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label for="phone" class="text-xs font-bold text-padi uppercase tracking-wider">Nomor WhatsApp Admin</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone', $admin->phone) }}" required
                               class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi tabular-nums focus:outline-none focus:ring-2 focus:ring-emas/55"
                               placeholder="081224831377">
                        @error('phone') <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" class="btn-gold px-6 py-3 rounded-xl text-sm font-extrabold">
                    Simpan Perubahan Profil
                </button>
            </form>
        </section>

        {{-- Form Ubah Kata Sandi --}}
        <section class="lg:col-span-5 warm-card rounded-2xl p-5 sm:p-6 space-y-5">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-aren">Keamanan Akun</p>
                <h2 class="font-serif-brand text-2xl font-bold text-padi">Ubah Kata Sandi</h2>
                <p class="text-xs text-[#4D5E52] mt-0.5">Gunakan minimal 8 karakter kombinasi huruf dan angka.</p>
            </div>

            <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="space-y-1.5">
                    <label for="current_password" class="text-xs font-bold text-padi uppercase tracking-wider">Kata Sandi Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                           class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                           placeholder="Masukkan kata sandi saat ini">
                    @error('current_password') <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="new_password" class="text-xs font-bold text-padi uppercase tracking-wider">Kata Sandi Baru</label>
                    <input id="new_password" name="password" type="password" required autocomplete="new-password"
                           class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                           placeholder="Minimal 8 karakter (huruf & angka)">
                    @error('password') <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="text-xs font-bold text-padi uppercase tracking-wider">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="w-full px-4 py-3 rounded-xl bg-beras border border-padi/20 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                           placeholder="Ulangi kata sandi baru">
                </div>

                <button type="submit" class="w-full btn-forest py-3 rounded-xl text-sm font-bold">
                    Perbarui Kata Sandi
                </button>
            </form>
        </section>
    </div>
@endsection
