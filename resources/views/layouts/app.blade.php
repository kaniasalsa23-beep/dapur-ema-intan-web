<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dapur Ema Intan — Kuliner Khas Sunda Kuningan')</title>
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
<body class="@yield('body_class', 'bg-beras text-[#1C2B21] min-h-screen flex flex-col')">

    {{-- Banner Tipis Mode Pratinjau Toko untuk Admin yang sedang login --}}
    @if(auth()->check() && auth()->user()->role === 'admin')
        <div class="bg-[#D99B26] text-[#1E3A2A] border-b border-[#1E3A2A]/15 no-print">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2 flex flex-wrap items-center justify-between gap-2 text-xs font-bold">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#1E3A2A]"></span>
                    <span>Anda sedang login sebagai Admin (Mode Pratinjau Toko) &mdash; pemesanan dinonaktifkan.</span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.dashboard.alias') }}" class="px-3 py-1 rounded-lg bg-[#1E3A2A] hover:bg-[#2D4F38] text-[#FAF6EE] font-extrabold transition-colors">
                        &larr; Kembali ke Dashboard Admin
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1 rounded-lg bg-white/85 hover:bg-white text-[#1E3A2A] font-bold transition-colors">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Desktop & Tablet Navbar (#1E3A2A) --}}
    <header class="sticky top-0 z-40 bg-[#1E3A2A] border-b border-white/10 shadow-sm no-print">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 h-[74px] flex items-center justify-between gap-4" aria-label="Navigasi Utama">
            <a href="{{ route('catalog.index') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('assets/logo.svg') }}" alt="Logo Dapur Ema Intan" width="46" height="46" class="w-[42px] h-[42px] sm:w-[46px] sm:h-[46px] block rounded-full">
                <div>
                    <span class="font-serif-brand text-lg sm:text-xl font-bold text-[#FAF6EE] block leading-tight">Dapur Ema Intan</span>
                    <span class="text-[9px] sm:text-[10px] text-[#DCE6CF] tracking-[0.14em] uppercase block leading-none mt-0.5">Kuliner Sunda &bull; Kuningan</span>
                </div>
            </a>

            <ul class="hidden md:flex items-center gap-7 text-sm">
                <li>
                    <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.index') ? 'text-[#D99B26] font-bold border-b-2 border-[#D99B26] pb-1' : 'text-[#EEF2E6] hover:text-[#D99B26] font-medium pb-1 transition-colors' }}">
                        Beranda &amp; Katalog
                    </a>
                </li>
                <li>
                    <a href="{{ route('catalog.kuota_ai') }}" class="{{ request()->routeIs('catalog.kuota_ai') ? 'text-[#D99B26] font-bold border-b-2 border-[#D99B26] pb-1' : 'text-[#EEF2E6] hover:text-[#D99B26] font-medium pb-1 transition-colors' }}">
                        Kuota PO &amp; Asisten AI
                    </a>
                </li>
                <li>
                    <a href="{{ route('trace.index') }}" class="{{ request()->routeIs('trace.*') || request()->routeIs('order.track') ? 'text-[#D99B26] font-bold border-b-2 border-[#D99B26] pb-1' : 'text-[#EEF2E6] hover:text-[#D99B26] font-medium pb-1 transition-colors' }}">
                        Lacak Pesanan
                    </a>
                </li>
            </ul>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @if(!(auth()->check() && auth()->user()->isAdmin()))
                    <button type="button" data-open-cart class="inline-flex items-center gap-2 px-3 sm:px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-[#FAF6EE] text-xs sm:text-sm font-semibold transition-colors" aria-label="Keranjang PO">
                        <svg class="w-4 h-4 text-[#D99B26]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        <span class="hidden sm:inline">Keranjang PO</span>
                        <span data-cart-badge class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-[#D99B26] text-[#1E3A2A] text-xs font-extrabold tabular-nums">0</span>
                    </button>
                @endif

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard.alias') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#FAF6EE] hover:bg-[#F3ECDE] text-[#1E3A2A] text-xs sm:text-sm font-bold shadow-sm transition-colors">
                            <svg class="w-4 h-4 text-[#8C4A27]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                            <span class="hidden sm:inline">Dashboard Admin</span>
                        </a>
                        <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-[#FAF6EE] text-xs sm:text-sm font-bold transition-colors">
                                Keluar
                            </button>
                        </form>
                    @else
                        <span class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 text-[#EEF2E6] text-xs font-semibold">
                            <span class="w-2 h-2 rounded-full bg-[#7EE081]"></span>
                            {{ \Illuminate\Support\Str::limit(auth()->user()->name, 16) }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-xl bg-[#FAF6EE] hover:bg-[#F3ECDE] text-[#1E3A2A] text-xs sm:text-sm font-bold shadow-sm transition-colors">
                                Keluar
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-xl bg-[#FAF6EE] hover:bg-[#F3ECDE] text-[#1E3A2A] text-xs sm:text-sm font-bold shadow-sm transition-colors">
                        <svg class="w-4 h-4 text-[#8C4A27]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        <span>Masuk</span>
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    {{-- Flash Notification Banner --}}
    @if(session('success') || session('error') || session('warning'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 pt-4 no-print">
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

    <main class="flex-1 pb-20 md:pb-0">
        @yield('content')
    </main>

    {{-- Footer Desktop --}}
    <footer class="bg-[#1E3A2A] text-[#E6ECE0] py-8 mt-auto mb-16 md:mb-0 no-print">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/logo.svg') }}" alt="Logo Dapur Ema Intan" width="40" height="40" class="w-10 h-10 rounded-full block">
                <div>
                    <p class="font-serif-brand text-lg font-bold text-[#FAF6EE] leading-tight">{{ $storeSetting->store_name }}</p>
                    <p class="text-[11px] text-[#C7D6BE]">{{ $storeSetting->footer_address }} &bull; WA: {{ $storeSetting->whatsapp_display }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-5 text-xs font-semibold">
                <a href="{{ route('catalog.index') }}" class="hover:text-[#D99B26]">E-Katalog 17 Produk</a>
                <a href="{{ route('catalog.kuota_ai') }}" class="hover:text-[#D99B26]">Kuota &amp; Asisten AI</a>
                <a href="{{ route('trace.index') }}" class="hover:text-[#D99B26]">Lacak Pesanan</a>
                <a href="https://wa.me/{{ $storeSetting->whatsapp_intl }}" target="_blank" rel="noopener" class="text-[#7EE081] hover:underline">WA {{ $storeSetting->whatsapp_display }}</a>
            </div>
        </div>
    </footer>

    {{-- Mobile Bottom Navigation Bar (5 Tabs) --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-[#1E3A2A] border-t border-white/15 px-1.5 py-2 grid grid-cols-5 gap-1 no-print" aria-label="Navigasi Bawah Mobile">
        @php
            $mTabs = [
                ['route' => route('catalog.index'), 'active' => request()->routeIs('catalog.index'), 'label' => 'Beranda', 'icon' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>'],
                ['route' => route('catalog.index') . '#katalog', 'active' => false, 'label' => 'Katalog', 'icon' => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>'],
                ['route' => route('catalog.kuota_ai') . '#kalender-kuota', 'active' => request()->routeIs('catalog.kuota_ai'), 'label' => 'Kuota PO', 'icon' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>'],
                ['route' => route('catalog.kuota_ai') . '#asisten-ai', 'active' => false, 'label' => 'AI Chat', 'icon' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M9 10h6M9 14h4"/>'],
                ['route' => route('trace.index'), 'active' => request()->routeIs('trace.*') || request()->routeIs('order.track'), 'label' => 'Lacak', 'icon' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>'],
            ];
        @endphp
        @foreach($mTabs as $t)
            <a href="{{ $t['route'] }}" class="flex flex-col items-center justify-center gap-1 py-1 rounded-xl {{ $t['active'] ? 'bg-white/10 text-[#D99B26] font-bold' : 'text-[#DCE6CF] hover:text-white font-medium' }} transition-colors">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $t['active'] ? '2.3' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round">{!! $t['icon'] !!}</svg>
                <span class="text-[10px] leading-none">{{ $t['label'] }}</span>
            </a>
        @endforeach
    </nav>

    {{-- Interactive Persistent Cart Drawer --}}
    <aside id="dei-cart-drawer" class="hidden fixed inset-y-0 right-0 z-[70] w-full sm:w-[430px] bg-[#FAF6EE] shadow-2xl border-l border-[#1E3A2A]/15 flex flex-col no-print">
        <div class="bg-[#1E3A2A] text-[#FAF6EE] px-5 py-4 flex items-center justify-between">
            <div>
                <h2 class="font-serif-brand text-lg font-bold">Keranjang Pre-Order</h2>
                <p class="text-[11px] text-[#DCE6CF]">Lanjut ke pembayaran setelah konfirmasi pesanan</p>
            </div>
            <button type="button" id="dei-close-cart" class="p-2 rounded-lg hover:bg-white/15" aria-label="Tutup Keranjang">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div id="dei-cart-list" class="flex-1 overflow-y-auto slim-scroll p-4 space-y-2.5"></div>
        <div class="p-4 bg-white border-t border-[#1E3A2A]/12 space-y-3">
            <div class="flex items-center justify-between text-sm">
                <span class="text-[#4D5E52] font-medium">Total Estimasi PO</span>
                <span id="dei-cart-total" class="text-lg font-extrabold text-[#1E3A2A] tabular-nums">Rp0</span>
            </div>
            <div>
                <label for="dei-cart-name" class="block text-[11px] font-bold text-padi mb-1">Nama Pemesan (untuk pelacakan)</label>
                <input id="dei-cart-name" type="text" class="w-full px-3 py-2 rounded-xl bg-[#FAF6EE] border border-[#1E3A2A]/15 text-sm" value="{{ auth()->user()->name ?? '' }}" placeholder="Nama lengkap pemesan">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label for="dei-cart-date" class="block text-[11px] font-bold text-padi mb-1">Tanggal PO</label>
                    <input id="dei-cart-date" type="date" min="{{ \Carbon\Carbon::today()->toDateString() }}" value="{{ \Carbon\Carbon::today()->toDateString() }}" class="w-full px-2.5 py-2 rounded-xl bg-[#FAF6EE] border border-[#1E3A2A]/15 text-xs sm:text-sm">
                </div>
                <div>
                    <label for="dei-cart-wa" class="block text-[11px] font-bold text-padi mb-1">No. WhatsApp</label>
                    <input id="dei-cart-wa" type="tel" class="w-full px-2.5 py-2 rounded-xl bg-[#FAF6EE] border border-[#1E3A2A]/15 text-xs sm:text-sm" value="{{ auth()->user()->phone ?? '' }}" placeholder="0812xxxxxxxx">
                </div>
            </div>
            <p id="dei-cart-date-status" class="text-[11px] font-semibold px-3 py-1.5 rounded-xl bg-[#F0F7EE] text-[#2B5924] hidden"></p>
            <button id="dei-cart-submit" type="button" class="w-full btn-gold py-3 rounded-xl text-sm font-extrabold">
                Pesan &amp; Lanjut ke Pembayaran &rarr;
            </button>
        </div>
    </aside>

    {{-- Toast Notification --}}
    <div id="dei-toast" class="hidden fixed bottom-20 left-1/2 -translate-x-1/2 z-[95] max-w-md w-[90%] sm:w-auto px-4 py-3 rounded-2xl text-sm font-semibold shadow-xl text-center"></div>

    <script>
        (function () {
            const CART_KEY = "dei_cart_v3";
            const PO_DATE_KEY = "dei_po_date_v1";
            const TODAY_STR = @json(\Carbon\Carbon::today()->toDateString());
            const PO_DATE_API = @json(route('api.po_date'));
            const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || "";
            const CHECKOUT_URL = @json(route('orders.checkout'));

            let cartDateBlocked = false;

            window.DEI_PO_DATE = {
                get() {
                    try {
                        const saved = localStorage.getItem(PO_DATE_KEY);
                        if (saved && /^\d{4}-\d{2}-\d{2}$/.test(saved) && saved >= TODAY_STR) {
                            return saved;
                        }
                    } catch (e) {}
                    return TODAY_STR;
                },
                set(dateStr) {
                    if (!dateStr || !/^\d{4}-\d{2}-\d{2}$/.test(dateStr)) return;
                    try { localStorage.setItem(PO_DATE_KEY, dateStr); } catch (e) {}
                    window.DEI_PO_DATE.syncInputs();
                },
                async check(dateStr) {
                    try {
                        const res = await fetch(`${PO_DATE_API}?date=${encodeURIComponent(dateStr)}`, {
                            headers: { "Accept": "application/json" }
                        });
                        if (!res.ok) return null;
                        const data = await res.json();
                        return data.info || null;
                    } catch (e) {
                        return null;
                    }
                },
                async syncCartStatus() {
                    const inp = document.getElementById("dei-cart-date");
                    const st = document.getElementById("dei-cart-date-status");
                    const sub = document.getElementById("dei-cart-submit");
                    if (!inp || !st || !sub) return;
                    const info = await window.DEI_PO_DATE.check(inp.value);
                    if (!info) return;

                    st.classList.remove("hidden");
                    if (info.isBlocked) {
                        cartDateBlocked = true;
                        st.className = "text-[11px] font-bold px-3 py-1.5 rounded-xl bg-[#FEF2F2] text-[#B91C1C] border border-[#B91C1C]/30";
                        st.textContent = info.isPast
                            ? `✕ ${info.label}: tanggal sudah lewat. Pilih tanggal lain.`
                            : `✕ ${info.label}: Slot penuh / ditutup. ${info.notes || 'Pilih tanggal lain.'}`;
                        sub.disabled = true;
                        sub.classList.add("opacity-50", "cursor-not-allowed");
                    } else if (info.status === "limited") {
                        cartDateBlocked = false;
                        st.className = "text-[11px] font-semibold px-3 py-1.5 rounded-xl bg-[#FEF9EC] text-[#7A510A] border border-emas/40";
                        st.textContent = `⚠ ${info.label}: Hampir penuh (Sisa ${info.cateringLeft}/${info.cateringMax} catering, ${info.jajananLeft}/${info.jajananMax} jajanan).`;
                        sub.disabled = false;
                        sub.classList.remove("opacity-50", "cursor-not-allowed");
                    } else {
                        cartDateBlocked = false;
                        st.className = "text-[11px] font-semibold px-3 py-1.5 rounded-xl bg-[#F0F7EE] text-[#2B5924] border border-sawah/30";
                        st.textContent = `✓ ${info.label}: Tersedia (Sisa ${info.cateringLeft}/${info.cateringMax} catering, ${info.jajananLeft}/${info.jajananMax} jajanan).`;
                        sub.disabled = false;
                        sub.classList.remove("opacity-50", "cursor-not-allowed");
                    }
                },
                syncInputs() {
                    const val = window.DEI_PO_DATE.get();
                    document.querySelectorAll("#dei-cart-date, #mp-po-date").forEach(el => {
                        el.min = TODAY_STR;
                        el.value = val;
                    });
                }
            };

            window.DEI_AUTH = {
                isLoggedIn: @json(auth()->check()),
                isAdmin: @json(auth()->check() && auth()->user()->role === 'admin'),
                loginUrl: @json(route('login')),
                adminPreviewMsg: "Anda sedang login sebagai Admin (Mode Pratinjau Toko). Keluar dari akun Admin terlebih dahulu untuk memesan sebagai pelanggan.",
                requireLogin(customMsg) {
                    if (!window.DEI_AUTH.isLoggedIn) {
                        window.showDeiToast(customMsg || "Silakan login terlebih dahulu sebelum memesan produk.", true);
                        setTimeout(() => { window.location.href = window.DEI_AUTH.loginUrl; }, 950);
                        return false;
                    }
                    if (window.DEI_AUTH.isAdmin) {
                        window.showDeiToast(window.DEI_AUTH.adminPreviewMsg, true);
                        return false;
                    }
                    return true;
                }
            };

            window.formatRupiah = function (num) {
                const n = Math.round(Number(num) || 0);
                return "Rp" + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            };

            let toastTimer = null;
            window.showDeiToast = function (msg, isError) {
                const el = document.getElementById("dei-toast");
                el.className = `fixed bottom-20 left-1/2 -translate-x-1/2 z-[95] max-w-md w-[90%] sm:w-auto px-4 py-3 rounded-2xl text-sm font-semibold shadow-xl flex items-center justify-center text-center gap-2 ${
                    isError ? "bg-[#B91C1C] text-white border border-white/25" : "bg-[#1E3A2A] text-[#FAF6EE] border border-[#D99B26]/50"
                }`;
                el.textContent = msg;
                el.classList.remove("hidden");
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => el.classList.add("hidden"), 3800);
            };

            window.DEI_CART = {
                getAll() {
                    try {
                        const raw = localStorage.getItem(CART_KEY);
                        return raw ? JSON.parse(raw) : [];
                    } catch (e) { return []; }
                },
                save(items) {
                    try { localStorage.setItem(CART_KEY, JSON.stringify(items)); } catch (e) {}
                    window.DEI_PO_DATE.syncInputs();
            window.DEI_CART.updateBadges();
                },
                addItemObj(item, qty, variant, note) {
                    if (!window.DEI_AUTH.requireLogin("Silakan login terlebih dahulu untuk menambahkan produk ke keranjang.")) return false;
                    const items = window.DEI_CART.getAll();
                    const vKey = (variant || item.variant || "Original").trim();
                    const nKey = (note || item.note || "").trim();
                    const hit = items.find(x => Number(x.id) === Number(item.id) && (x.variant || "Original") === vKey && (x.note || "") === nKey);
                    const addQty = Math.max(1, Number(qty) || 1);
                    if (hit) {
                        hit.qty += addQty;
                    } else {
                        items.push({
                            id: Number(item.id),
                            name: String(item.name),
                            price: Number(item.price),
                            unit: String(item.unit || 'pack'),
                            image: String(item.image || ''),
                            variant: vKey,
                            note: nKey,
                            qty: addQty
                        });
                    }
                    window.DEI_CART.save(items);
                    return true;
                },
                incIdx(idx) {
                    const items = window.DEI_CART.getAll();
                    if (items[idx]) items[idx].qty += 1;
                    window.DEI_CART.save(items);
                },
                decIdx(idx) {
                    const items = window.DEI_CART.getAll();
                    if (items[idx]) {
                        items[idx].qty -= 1;
                        if (items[idx].qty <= 0) items.splice(idx, 1);
                    }
                    window.DEI_CART.save(items);
                },
                clear() {
                    window.DEI_CART.save([]);
                },
                totalQty() {
                    return window.DEI_CART.getAll().reduce((s, x) => s + Number(x.qty), 0);
                },
                totalAmount() {
                    return window.DEI_CART.getAll().reduce((s, x) => s + Number(x.price) * Number(x.qty), 0);
                },
                updateBadges() {
                    const count = window.DEI_CART.totalQty();
                    document.querySelectorAll("[data-cart-badge]").forEach(el => {
                        el.textContent = String(count);
                    });
                }
            };

            const aside = document.getElementById("dei-cart-drawer");

            function paintCart() {
                const items = window.DEI_CART.getAll();
                const list = document.getElementById("dei-cart-list");
                list.innerHTML = "";

                if (!items.length) {
                    const empty = document.createElement("div");
                    empty.className = "rounded-2xl bg-white border border-[#1E3A2A]/10 p-6 text-center text-sm text-[#4D5E52]";
                    empty.textContent = "Keranjang PO masih kosong. Pilih produk dari katalog atau rekomendasi Asisten Ema AI.";
                    list.appendChild(empty);
                    document.getElementById("dei-cart-total").textContent = "Rp0";
                    return;
                }

                items.forEach((it, idx) => {
                    const row = document.createElement("div");
                    row.className = "rounded-xl bg-white border border-[#1E3A2A]/10 p-2.5 flex items-center gap-3";

                    if (it.image) {
                        const img = document.createElement("img");
                        img.src = it.image;
                        img.alt = it.name;
                        img.className = "w-14 h-14 rounded-lg object-cover shrink-0 border border-padi/10";
                        row.appendChild(img);
                    }

                    const info = document.createElement("div");
                    info.className = "min-w-0 flex-1";
                    const title = document.createElement("p");
                    title.className = "text-xs sm:text-sm font-bold text-[#1E3A2A] truncate";
                    title.textContent = it.name;
                    info.appendChild(title);

                    if (it.variant) {
                        const v = document.createElement("p");
                        v.className = "text-[10px] font-semibold text-aren bg-beras-kartu inline-block px-1.5 py-0.5 rounded mt-0.5";
                        v.textContent = it.variant;
                        info.appendChild(v);
                    }
                    if (it.note) {
                        const n = document.createElement("p");
                        n.className = "text-[10px] text-[#4D5E52] truncate mt-0.5";
                        n.textContent = `Catatan: ${it.note}`;
                        info.appendChild(n);
                    }

                    const price = document.createElement("p");
                    price.className = "text-xs font-bold text-sawah tabular-nums mt-0.5";
                    price.textContent = `${window.formatRupiah(it.price)} / ${it.unit}`;
                    info.appendChild(price);

                    const ctrl = document.createElement("div");
                    ctrl.className = "flex items-center gap-1 shrink-0";
                    const bDec = document.createElement("button");
                    bDec.type = "button";
                    bDec.className = "w-7 h-7 rounded-lg bg-[#F3ECDE] text-[#1E3A2A] font-bold";
                    bDec.textContent = "−";
                    bDec.addEventListener("click", () => { window.DEI_CART.decIdx(idx); paintCart(); });

                    const qSpan = document.createElement("span");
                    qSpan.className = "w-6 text-center text-xs sm:text-sm font-bold tabular-nums";
                    qSpan.textContent = String(it.qty);

                    const bInc = document.createElement("button");
                    bInc.type = "button";
                    bInc.className = "w-7 h-7 rounded-lg bg-[#F3ECDE] text-[#1E3A2A] font-bold";
                    bInc.textContent = "+";
                    bInc.addEventListener("click", () => { window.DEI_CART.incIdx(idx); paintCart(); });

                    ctrl.append(bDec, qSpan, bInc);
                    row.append(info, ctrl);
                    list.appendChild(row);
                });

                document.getElementById("dei-cart-total").textContent = window.formatRupiah(window.DEI_CART.totalAmount());
            }

            window.openDeiCart = function () {
                if (!window.DEI_AUTH.requireLogin("Silakan login terlebih dahulu untuk membuka Keranjang Pre-Order.")) return;
                window.DEI_PO_DATE.syncInputs();
                paintCart();
                window.DEI_PO_DATE.syncCartStatus();
                aside.classList.remove("hidden");
            };

            document.getElementById("dei-cart-date")?.addEventListener("change", (e) => {
                const v = e.target.value;
                if (v && v >= TODAY_STR) {
                    window.DEI_PO_DATE.set(v);
                }
                window.DEI_PO_DATE.syncCartStatus();
            });

            document.getElementById("dei-close-cart").addEventListener("click", () => aside.classList.add("hidden"));
            document.addEventListener("click", (e) => {
                if (e.target.closest("[data-open-cart]")) window.openDeiCart();
            });

            document.getElementById("dei-cart-submit").addEventListener("click", async () => {
                if (!window.DEI_AUTH.requireLogin("Silakan login terlebih dahulu untuk menyelesaikan pemesanan.")) return;
                const items = window.DEI_CART.getAll();
                if (!items.length) {
                    window.showDeiToast("Tambahkan minimal 1 produk terlebih dahulu.", true);
                    return;
                }
                if (cartDateBlocked) {
                    window.showDeiToast("Tanggal PO yang dipilih sudah penuh atau sudah lewat. Silakan pilih tanggal lain.", true);
                    return;
                }
                const prodDate = document.getElementById("dei-cart-date").value;
                const custName = document.getElementById("dei-cart-name").value.trim();
                const phone = document.getElementById("dei-cart-wa").value.trim();
                if (!phone) {
                    window.showDeiToast("Nomor WhatsApp pemesan wajib diisi.", true);
                    return;
                }

                const btn = document.getElementById("dei-cart-submit");
                btn.disabled = true;
                btn.textContent = "Membuat Pesanan...";

                try {
                    const res = await fetch(CHECKOUT_URL, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": CSRF
                        },
                        body: JSON.stringify({
                            prod_date: prodDate,
                            customer_name: custName,
                            customer_phone: phone,
                            items: items.map(x => ({
                                id: x.id,
                                qty: x.qty,
                                variant: x.variant || null,
                                note: x.note || null
                            }))
                        })
                    });
                    const data = await res.json();
                    if (res.status === 401) {
                        window.showDeiToast(data.message || "Silakan login terlebih dahulu.", true);
                        setTimeout(() => { window.location.href = data.redirect_url || window.DEI_AUTH.loginUrl; }, 900);
                        return;
                    }
                    if (!res.ok) {
                        window.showDeiToast(data.message || "Pesanan gagal disimpan.", true);
                        return;
                    }
                    window.DEI_CART.clear();
                    window.showDeiToast(data.message);
                    if (data.redirect_url) {
                        setTimeout(() => { window.location.href = data.redirect_url; }, 600);
                    }
                } catch (err) {
                    window.showDeiToast("Terjadi kesalahan koneksi saat menyimpan PO.", true);
                } finally {
                    btn.disabled = false;
                    btn.textContent = "Pesan & Lanjut ke Pembayaran →";
                }
            });

            window.DEI_PO_DATE.syncInputs();
            window.DEI_CART.updateBadges();
        })();
    </script>
    @stack('scripts')
</body>
</html>
