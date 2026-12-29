<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin — Dapur Ema Intan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        padi: { DEFAULT: '#1E3A2A', hutan: '#2D4F38' },
                        sawah: { DEFAULT: '#5E8C54', muda: '#7DA86B' },
                        emas: { DEFAULT: '#D99B26', hover: '#C2861B' },
                        beras: { DEFAULT: '#FAF6EE', kartu: '#F3ECDE' },
                        aren: { DEFAULT: '#8C4A27' }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif']
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    @stack('head')
</head>
<body class="bg-beras text-[#1C2B21]">

<div class="min-h-screen flex flex-col lg:block">
    {{-- Sidebar Admin Tetap (Fixed) Hijau Padi Tua (#1E3A2A) --}}
    <aside class="no-print w-full lg:w-[268px] lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 bg-[#1E3A2A] text-[#FAF6EE] flex flex-col justify-between overflow-y-auto slim-scroll">
        <div class="p-5 space-y-6">
            <a href="{{ route('admin.dashboard.alias') }}" class="flex items-center gap-3">
                <img src="{{ asset('assets/logo.svg') }}" alt="Logo Dapur Ema Intan" width="46" height="46" class="w-[46px] h-[46px] rounded-full block">
                <div>
                    <span class="font-serif-brand text-lg font-bold leading-tight block">Dapur Ema Intan</span>
                    <span class="text-[10px] text-[#C7D6BE] tracking-wider uppercase block">Panel Admin Dapur</span>
                </div>
            </a>

            @php
                $navCls = fn (bool $active) => $active
                    ? 'flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#D99B26] text-[#1E3A2A] font-extrabold shadow-sm'
                    : 'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[#DCE6CF] hover:bg-white/10 font-medium transition-colors';
            @endphp

            <nav class="space-y-1.5 text-sm" aria-label="Menu Admin">
                <a href="{{ route('admin.dashboard.alias') }}" class="{{ $navCls(request()->routeIs('admin.dashboard', 'admin.dashboard.alias', 'admin.kpi')) }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
                    <span>KPI, BOM &amp; HPP</span>
                </a>
                <a href="{{ route('admin.margin_alerts') }}" class="{{ $navCls(request()->routeIs('admin.margin_alerts*')) }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <span>AI Peringatan Margin</span>
                </a>
                <a href="{{ route('admin.orders') }}" class="{{ $navCls(request()->routeIs('admin.orders*')) }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span>Pesanan PO</span>
                </a>
                <a href="{{ route('admin.po_quotas') }}" class="{{ $navCls(request()->routeIs('admin.po_quotas*')) }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span>Kelola Kalender &amp; Kuota PO</span>
                </a>
                <a href="{{ route('admin.suppliers_qr') }}" class="{{ $navCls(request()->routeIs('admin.suppliers_qr', 'admin.suppliers.*', 'admin.batches.*')) }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM20 14v3h-1M14 20h7"/></svg>
                    <span>Master Pemasok &amp; QR</span>
                </a>
                <a href="{{ route('admin.preview_qr') }}" class="{{ $navCls(request()->routeIs('admin.preview_qr')) }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>Pratinjau Lacak QR</span>
                </a>
                <a href="{{ route('admin.settings') }}" class="{{ $navCls(request()->routeIs('admin.settings*')) }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>Pengaturan Toko &amp; Maps</span>
                </a>
                <a href="{{ route('admin.profile') }}" class="{{ $navCls(request()->routeIs('admin.profile*')) }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span>Profil Admin</span>
                </a>
            </nav>

            <div class="pt-3 border-t border-white/12 space-y-2">
                <a href="{{ route('catalog.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/12 hover:bg-white/20 text-[#FAF6EE] text-xs font-bold transition-colors">
                    <svg class="w-4 h-4 text-[#D99B26]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    <span>Lihat Toko</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-[#B91C1C]/25 hover:bg-[#B91C1C]/40 border border-white/15 text-[#FEE2E2] text-xs font-bold transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        <span>Keluar Admin</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- Rice Terrace Silhouette + Admin Profile --}}
        <div>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 268 88" class="w-full h-20 block" aria-hidden="true">
                <path d="M0 58 L62 34 L120 14 C132 10 144 10 156 16 L208 44 L268 28 L268 88 L0 88 Z" fill="#2D4F38" opacity="0.78"/>
                <path d="M0 64 Q72 44 148 64 T 268 54 L268 88 L0 88 Z" fill="#3C6B46" opacity="0.55"/>
                <circle cx="222" cy="18" r="8" fill="#D99B26" opacity="0.45"/>
            </svg>
            <div class="bg-[#152A1E] px-5 py-3.5 flex items-center gap-3 border-t border-white/10">
                @if(auth()->user()?->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Foto Profil" class="w-9 h-9 rounded-full object-cover shrink-0 border border-emas/60">
                @else
                    <div class="w-9 h-9 rounded-full bg-[#D99B26] text-[#1E3A2A] font-extrabold text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'DE', 0, 2)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="text-sm font-bold text-[#FAF6EE] leading-tight truncate">{{ \Illuminate\Support\Str::limit(auth()->user()->name ?? 'Admin', 18) }}</p>
                    <p class="text-[10px] text-[#B8CBB0] truncate">Administrator</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- Dynamic Right Content Area --}}
    <main class="flex-1 lg:pl-[268px] min-h-screen bg-contour-sawah min-w-0">
        @yield('topbar')

        @if(session('success') || session('error') || session('warning'))
            <div class="px-4 sm:px-6 pt-5 max-w-6xl mx-auto no-print space-y-2">
                @if(session('success'))
                    <div class="rounded-2xl bg-[#F0F7EE] border border-sawah/40 text-[#2B5924] px-4 py-3 text-sm font-semibold shadow-sm">{{ session('success') }}</div>
                @endif
                @if(session('warning'))
                    <div class="rounded-2xl bg-[#FEF9EC] border border-emas/60 text-[#7A510A] px-4 py-3 text-sm font-semibold shadow-sm">{{ session('warning') }}</div>
                @endif
                @if(session('error'))
                    <div class="rounded-2xl bg-[#FEF2F2] border border-[#B91C1C]/35 text-[#B91C1C] px-4 py-3 text-sm font-semibold shadow-sm">{{ session('error') }}</div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
