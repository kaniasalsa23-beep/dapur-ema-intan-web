@extends('layouts.app')

@section('title', 'Beranda & E-Katalog 17 Produk — Dapur Ema Intan')

@section('content')
    {{-- Hero Pemandangan REALISTIS Gunung Ciremai & Terasering Sawah Kuningan --}}
    <section class="relative w-full min-h-[480px] sm:min-h-[540px] flex items-center overflow-hidden bg-padi">
        <img src="{{ asset('images/hero_ciremai.jpg') }}"
             alt="Pemandangan Gunung Ciremai dan sawah terasering Kuningan"
             class="absolute inset-0 w-full h-full object-cover object-center z-0">
        {{-- Overlay gelap lembut agar teks sangat jelas terbaca --}}
        <div class="absolute inset-0 bg-gradient-to-r from-[#102016]/85 via-[#1E3A2A]/62 to-[#102016]/35 z-0"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 py-14 sm:py-20 w-full">
            <div class="max-w-2xl rounded-3xl p-6 sm:p-9 bg-[#152A1E]/55 backdrop-blur-md border border-white/20 shadow-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emas text-padi text-[11px] sm:text-xs font-extrabold mb-4">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    UMKM Kuliner Tradisional &bull; Karangkancana, Kuningan
                </div>
                <h1 class="font-serif-brand text-3xl sm:text-5xl font-extrabold text-white leading-[1.12] drop-shadow-sm">
                    Warisan Rasa Sunda, dari Sawah Kuningan ke Meja Anda
                </h1>
                <p class="text-sm sm:text-base text-[#EEF2E6] mt-3 leading-relaxed">
                    Mengolah hasil panen {{ $totalSuppliers }} pemasok dan petani lokal Kuningan menjadi {{ $products->count() }} kuliner khas autentik dengan kuota Pre-Order otomatis dan pembayaran mudah.
                </p>

                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-[#4D5E52] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        <input id="dk-search" type="search" aria-label="Cari produk atau bahan"
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white border border-white/30 text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/70 shadow-sm"
                               placeholder="Cari Opak, Peuyeum Ketan, Nasi Liwet...">
                    </div>
                    <a href="{{ route('catalog.kuota_ai') }}" class="btn-gold px-5 py-3 rounded-xl text-sm inline-flex items-center justify-center gap-2 shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        Tanya Asisten AI
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-xs text-[#DCE6CF]">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#7EE081]"></span>
                        Sisa Catering ({{ $activeQuota['label'] }}): <strong>{{ $activeQuota['cateringLeft'] }}/{{ $activeQuota['cateringMax'] }} paket</strong>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emas"></span>
                        WA Resmi: <strong class="text-white">{{ $storeSetting->whatsapp_display }}</strong>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- E-Katalog 17 Produk dengan Foto Asli --}}
    <section id="katalog" class="bg-contour-sawah py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-sawah">E-Katalog Terpadu</p>
                    <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-padi mt-0.5">{{ $products->count() }} Kuliner Khas Dapur Ema Intan</h2>
                </div>
                <div class="flex items-center gap-2 text-xs text-[#4D5E52]">
                    <span class="badge-ready px-2.5 py-1 rounded-full font-bold">Ready Stock</span>
                    <span class="badge-po px-2.5 py-1 rounded-full font-bold">Pre-Order</span>
                </div>
            </div>

            {{-- Filter Tabs --}}
            <div class="flex gap-2 overflow-x-auto pb-2 mb-6 sm:mb-8" role="tablist" aria-label="Filter Kategori">
                <button type="button" data-cat="all" class="dk-tab shrink-0 px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-padi text-beras shadow-sm">
                    Semua ({{ $products->count() }})
                </button>
                @foreach($categories as $cat)
                    <button type="button" data-cat="{{ $cat->slug_key }}" class="dk-tab shrink-0 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-white text-padi border border-padi/15 hover:bg-beras-kartu">
                        {{ $cat->name }} ({{ $cat->products_count }})
                    </button>
                @endforeach
            </div>

            {{-- Product Grid (2 kolom mobile, 4 kolom desktop) --}}
            <div id="dk-grid" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                @foreach($products as $product)
                    @php
                        $isReady = $product->category?->order_method === 'ready_stock';
                        $meta = $product->meta;
                        $emblem = $meta['emblem'] ?? 'opak_asin';
                        $photoUrl = asset("images/{$emblem}.jpg");
                        $searchText = strtolower($product->name . ' ' . ($meta['ingredients'] ?? '') . ' ' . ($product->category?->name ?? ''));
                    @endphp
                    <article class="product-card warm-card rounded-2xl p-2.5 sm:p-3.5 flex flex-col justify-between group hover:shadow-xl transition-shadow"
                             data-cat="{{ $product->category_key }}"
                             data-search="{{ $searchText }}">
                        <div>
                            <div class="relative rounded-xl overflow-hidden mb-2.5 sm:mb-3 aspect-[4/3] bg-beras-kartu cursor-pointer btn-open-modal" data-id="{{ $product->id }}">
                                <img src="{{ $photoUrl }}"
                                     alt="Foto {{ $product->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                                <span class="absolute top-2 left-2 px-2 sm:px-2.5 py-0.5 rounded-full text-[9px] sm:text-[11px] font-bold bg-white/95 shadow-sm {{ $isReady ? 'badge-ready' : 'badge-po' }}">
                                    {{ $product->order_method_label }}
                                </span>
                                <span class="absolute bottom-1.5 right-1.5 sm:bottom-2 sm:right-2 px-1.5 sm:px-2 py-0.5 rounded-md text-[9px] sm:text-[10px] font-bold bg-padi/90 text-beras">
                                    {{ $product->shelf_label }}
                                </span>
                            </div>
                            <p class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sawah">
                                {{ $product->category?->name }}@if(!empty($meta['portions'])) &bull; {{ $meta['portions'] }}@endif
                            </p>
                            <h3 class="font-serif-brand text-sm sm:text-lg font-bold text-padi leading-snug mt-0.5">{{ $product->name }}</h3>
                            <p class="hidden sm:block text-xs text-[#4D5E52] mt-1.5 leading-relaxed">
                                <strong class="text-padi">Bahan:</strong> {{ $meta['ingredients'] ?? '' }}.
                            </p>
                        </div>
                        <div class="mt-3 sm:mt-4 pt-2.5 sm:pt-3 border-t border-padi/10 flex items-center justify-between gap-1.5">
                            <div>
                                <p class="text-xs sm:text-base font-extrabold text-padi tabular-nums">{{ \App\Support\ProductCatalogMeta::rupiah($product->price) }}</p>
                                <p class="text-[9px] sm:text-[10px] text-[#4D5E52]">per {{ $product->unit }}</p>
                            </div>
                            @if(auth()->check() && auth()->user()->isAdmin())
                                <button type="button"
                                        class="btn-admin-blocked px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl bg-slate-200 text-slate-600 text-[10px] sm:text-xs font-bold inline-flex items-center gap-1 cursor-not-allowed shrink-0"
                                        title="Mode Pratinjau Toko — Admin tidak dapat memesan">
                                    Mode Admin
                                </button>
                            @else
                                <button type="button"
                                        class="btn-open-modal px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl bg-padi hover:bg-padi-hutan text-beras text-[10px] sm:text-xs font-bold inline-flex items-center gap-1 transition-colors shrink-0"
                                        data-id="{{ $product->id }}">
                                    + Tambah PO
                                </button>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="dk-empty" class="hidden warm-card rounded-2xl p-8 text-center text-[#4D5E52] mt-4">
                Produk yang Anda cari belum ditemukan. Coba kata kunci lain seperti Opak, Peuyeum, atau Nasi Liwet.
            </div>
        </div>
    </section>

    {{-- Section Lokasi & Google Maps Alamat Penjualan Dapur Ema Intan --}}
    <section id="lokasi" class="bg-anyaman-bambu py-12 sm:py-16 border-t border-padi/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center">
                <div class="lg:col-span-5 warm-card rounded-3xl p-6 sm:p-8 space-y-5 relative">
                    @if(auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('admin.settings') }}"
                           class="absolute top-4 right-4 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#D99B26] hover:bg-[#C2861B] text-[#1E3A2A] text-[11px] font-extrabold shadow-sm transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Edit Lokasi &amp; Maps
                        </a>
                    @endif
                    <div class="{{ auth()->check() && auth()->user()->isAdmin() ? 'pr-28' : '' }}">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-aren">Lokasi Penjualan &amp; Dapur</p>
                        <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-padi mt-1">Kunjungi {{ $storeSetting->store_name }}</h2>
                        <p class="text-sm text-[#4D5E52] mt-2 leading-relaxed">
                            Pengambilan pesanan Pre-Order &amp; pembelian langsung oleh-oleh kering khas Kuningan dilayani di lokasi kami setiap hari.
                        </p>
                    </div>

                    <div class="space-y-3 text-sm">
                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-padi/10 text-padi flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <div>
                                <p class="font-bold text-padi">Alamat Lengkap</p>
                                <p class="text-[#4D5E52]">{{ $storeSetting->address }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-[#25D366]/15 text-[#128C7E] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </span>
                            <div>
                                <p class="font-bold text-padi">WhatsApp Resmi</p>
                                <p class="text-[#4D5E52] font-bold tabular-nums">{{ $storeSetting->whatsapp_display }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-emas/20 text-[#8A5A0A] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </span>
                            <div>
                                <p class="font-bold text-padi">Jam Operasional</p>
                                <p class="text-[#4D5E52]">{{ $storeSetting->operating_hours }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                        <a href="{{ $storeSetting->maps_open_url }}"
                           target="_blank" rel="noopener"
                           class="flex-1 btn-gold py-3 px-4 rounded-xl text-sm inline-flex items-center justify-center gap-2 font-extrabold">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                            Buka di Google Maps
                        </a>
                        <a href="https://wa.me/{{ $storeSetting->whatsapp_intl }}?text={{ urlencode('Halo ' . $storeSetting->store_name . ' (' . $storeSetting->whatsapp_display . '), saya ingin menanyakan lokasi & pesanan Pre-Order.') }}"
                           target="_blank" rel="noopener"
                           class="btn-forest py-3 px-4 rounded-xl text-sm inline-flex items-center justify-center gap-2">
                            Chat WA
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 warm-card rounded-3xl overflow-hidden h-[340px] sm:h-[420px]">
                    <iframe
                        title="Peta Lokasi {{ $storeSetting->store_name }}"
                        src="{{ $storeSetting->maps_embed_url }}"
                        class="w-full h-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>

    {{-- Popup / Bottom-Sheet Tambah Keranjang ala Shopee / TikTok Shop --}}
    <div id="mp-backdrop" class="hidden fixed inset-0 z-[80] bg-black/55 backdrop-blur-xs flex items-end sm:items-center justify-center p-0 sm:p-4 no-print">
        <div id="mp-sheet" class="w-full sm:max-w-lg bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
            {{-- Header Info Produk --}}
            <div class="p-4 sm:p-5 border-b border-padi/10 flex items-start gap-3.5 relative">
                <img id="mp-img" src="" alt="" class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl object-cover shrink-0 border border-padi/10 shadow-sm">
                <div class="min-w-0 flex-1 pr-7 space-y-1">
                    <span id="mp-badge" class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold"></span>
                    <h3 id="mp-name" class="font-serif-brand text-lg sm:text-xl font-bold text-padi leading-snug"></h3>
                    <p id="mp-price" class="text-xl font-extrabold text-aren tabular-nums"></p>
                    <p id="mp-quota" class="text-[11px] font-semibold text-sawah"></p>
                </div>
                <button type="button" id="mp-close" class="absolute top-3.5 right-3.5 p-2 rounded-full bg-beras-kartu hover:bg-padi/10 text-padi" aria-label="Tutup">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            {{-- Body Form Rincian Isi Paket, Pilihan Varian, Qty, Catatan --}}
            <div class="p-4 sm:p-5 overflow-y-auto slim-scroll space-y-4">
                {{-- Rincian Isi Paket / Deskripsi Produk --}}
                <div class="rounded-2xl bg-[#F0F7EE] border border-sawah/30 p-3.5 space-y-1.5">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#2B5924] flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="14" y2="17"/></svg>
                        Isi Paket / Deskripsi Produk
                    </p>
                    <p id="mp-details" class="text-xs text-[#243B28] leading-relaxed"></p>
                    <div id="mp-variant-box" class="bg-white/90 rounded-xl p-3 border border-sawah/25 space-y-1.5 hidden">
                        <p id="mp-variant-title" class="text-[11px] font-extrabold text-aren"></p>
                        <ul id="mp-variant-list" class="space-y-1 text-[11px] text-[#243B28]"></ul>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-padi mb-2">Pilih Varian / Kemasan</p>
                    <div id="mp-variants" class="flex flex-wrap gap-2"></div>
                </div>

                <div class="flex items-center justify-between gap-4 py-3 border-y border-padi/10">
                    <div>
                        <p class="text-xs font-bold text-padi">Jumlah Pesanan</p>
                        <p id="mp-unit-lbl" class="text-[11px] text-[#4D5E52]"></p>
                    </div>
                    <div class="inline-flex items-center rounded-xl border border-padi/20 bg-beras overflow-hidden">
                        <button type="button" id="mp-dec" class="w-9 h-9 font-extrabold text-lg text-padi hover:bg-beras-kartu">−</button>
                        <input id="mp-qty" type="number" min="1" max="500" value="1" class="w-12 text-center bg-transparent font-extrabold text-sm text-padi tabular-nums focus:outline-none">
                        <button type="button" id="mp-inc" class="w-9 h-9 font-extrabold text-lg text-padi hover:bg-beras-kartu">+</button>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="mp-po-date" class="text-xs font-bold uppercase tracking-wider text-padi">Pilih Tanggal Pre-Order (PO)</label>
                        <a href="{{ route('catalog.kuota_ai') }}" class="text-[11px] font-bold text-sawah hover:text-padi underline">Lihat Kalender Kuota</a>
                    </div>
                    <input id="mp-po-date" type="date" min="{{ \Carbon\Carbon::today()->toDateString() }}" value="{{ $defaultPoDate }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-xs sm:text-sm font-bold text-padi focus:outline-none focus:ring-2 focus:ring-emas/55">
                    <p id="mp-po-status" class="text-[11px] font-semibold mt-1.5 px-2.5 py-1.5 rounded-lg bg-[#F0F7EE] text-[#2B5924]"></p>
                </div>

                <div>
                    <label for="mp-note" class="text-xs font-bold uppercase tracking-wider text-padi block mb-1.5">Catatan untuk Dapur (Opsional)</label>
                    <textarea id="mp-note" rows="2" maxlength="255"
                              class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/15 text-xs sm:text-sm text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
                              placeholder="Contoh: tingkat kepedasan sedang, pisah sambal, dikirim pagi jam 08.00..."></textarea>
                </div>

                <div class="rounded-2xl bg-beras-kartu border border-padi/10 px-4 py-3 flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#4D5E52]">Subtotal Estimasi</span>
                    <span id="mp-subtotal" class="text-lg font-extrabold text-padi tabular-nums">Rp0</span>
                </div>
            </div>

            {{-- Footer Action Buttons (Shopee / TikTok Shop style) --}}
            <div class="p-4 sm:p-5 bg-white border-t border-padi/10">
                @if(auth()->check() && auth()->user()->isAdmin())
                    <div class="rounded-xl bg-[#FEF9EC] border border-emas/60 px-3.5 py-2.5 text-xs font-bold text-[#7A510A] text-center">
                        Anda sedang login sebagai Admin (Mode Pratinjau Toko). Keluar dari akun Admin terlebih dahulu untuk memesan sebagai pelanggan.
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" id="mp-add-cart" class="btn-forest py-3 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            Masukkan Keranjang
                        </button>
                        <button type="button" id="mp-buy-now" class="btn-gold py-3 rounded-xl text-xs sm:text-sm font-extrabold">
                            Beli Sekarang
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const CATALOG = @json($catalogJson);
        let activeCat = "all";
        let activeProduct = null;
        let selectedVariant = "";
        let selectedPrice = 0;
        let modalDateBlocked = false;
        const DEFAULT_PO_DATE = @json($defaultPoDate);
        const TODAY_STR = @json(\Carbon\Carbon::today()->toDateString());

        async function checkModalPoDate(dateStr) {
            const st = document.getElementById("mp-po-status");
            const bCart = document.getElementById("mp-add-cart");
            const bBuy = document.getElementById("mp-buy-now");
            if (!st) return;
            const info = await window.DEI_PO_DATE.check(dateStr);
            if (!info) return;

            if (info.isBlocked) {
                modalDateBlocked = true;
                st.className = "text-[11px] font-bold mt-1.5 px-2.5 py-1.5 rounded-lg bg-[#FEF2F2] text-[#B91C1C] border border-[#B91C1C]/30";
                st.textContent = info.isPast
                    ? `✕ ${info.label}: tanggal sudah lewat, silakan pilih tanggal lain.`
                    : `✕ ${info.label}: Slot penuh / ditutup. ${info.notes || 'Silakan pilih tanggal lain.'}`;
                if (bCart) { bCart.disabled = true; bCart.classList.add("opacity-50", "cursor-not-allowed"); }
                if (bBuy) { bBuy.disabled = true; bBuy.classList.add("opacity-50", "cursor-not-allowed"); }
            } else if (info.status === "limited") {
                modalDateBlocked = false;
                st.className = "text-[11px] font-semibold mt-1.5 px-2.5 py-1.5 rounded-lg bg-[#FEF9EC] text-[#7A510A] border border-emas/40";
                st.textContent = `⚠ ${info.label}: Hampir penuh (Sisa ${info.cateringLeft}/${info.cateringMax} catering, ${info.jajananLeft}/${info.jajananMax} jajanan).`;
                if (bCart) { bCart.disabled = false; bCart.classList.remove("opacity-50", "cursor-not-allowed"); }
                if (bBuy) { bBuy.disabled = false; bBuy.classList.remove("opacity-50", "cursor-not-allowed"); }
            } else {
                modalDateBlocked = false;
                st.className = "text-[11px] font-semibold mt-1.5 px-2.5 py-1.5 rounded-lg bg-[#F0F7EE] text-[#2B5924] border border-sawah/30";
                st.textContent = `✓ ${info.label}: Tersedia (Sisa ${info.cateringLeft}/${info.cateringMax} catering, ${info.jajananLeft}/${info.jajananMax} jajanan).`;
                if (bCart) { bCart.disabled = false; bCart.classList.remove("opacity-50", "cursor-not-allowed"); }
                if (bBuy) { bBuy.disabled = false; bBuy.classList.remove("opacity-50", "cursor-not-allowed"); }
            }
        }

        const searchInput = document.getElementById("dk-search");
        const cards = Array.from(document.querySelectorAll(".product-card"));
        const emptyBox = document.getElementById("dk-empty");

        function filterCards() {
            const q = (searchInput.value || "").trim().toLowerCase();
            let visible = 0;
            cards.forEach(card => {
                const okCat = activeCat === "all" || card.dataset.cat === activeCat;
                const okQ = !q || (card.dataset.search || "").includes(q);
                const show = okCat && okQ;
                card.classList.toggle("hidden", !show);
                if (show) visible++;
            });
            emptyBox.classList.toggle("hidden", visible > 0);
        }

        document.querySelectorAll(".dk-tab").forEach(tab => {
            tab.addEventListener("click", () => {
                activeCat = tab.dataset.cat;
                document.querySelectorAll(".dk-tab").forEach(t => {
                    t.className = "dk-tab shrink-0 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-white text-padi border border-padi/15 hover:bg-beras-kartu";
                });
                tab.className = "dk-tab shrink-0 px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-padi text-beras shadow-sm";
                filterCards();
            });
        });
        searchInput.addEventListener("input", filterCards);

        // Marketplace Popup Logic
        const backdrop = document.getElementById("mp-backdrop");
        const mpQty = document.getElementById("mp-qty");
        const mpNote = document.getElementById("mp-note");
        const mpSubtotal = document.getElementById("mp-subtotal");
        const mpVariants = document.getElementById("mp-variants");

        function refreshSubtotal() {
            if (!activeProduct) return;
            const q = Math.max(1, Number(mpQty.value) || 1);
            mpQty.value = String(q);
            document.getElementById("mp-price").textContent = `${window.formatRupiah(selectedPrice)} / ${activeProduct.unit}`;
            mpSubtotal.textContent = window.formatRupiah(selectedPrice * q);
        }

        function updateVariantNote(prod, variantName) {
            const box = document.getElementById("mp-variant-box");
            const title = document.getElementById("mp-variant-title");
            const list = document.getElementById("mp-variant-list");
            const benefitsMap = prod.variantBenefits || {};
            const points = benefitsMap[variantName] || [];
            const vp = Number((prod.variantPrices || {})[variantName] ?? prod.price);

            if (Array.isArray(points) && points.length > 0) {
                title.textContent = `Detail "${variantName}" (${window.formatRupiah(vp)}):`;
                list.innerHTML = "";
                points.forEach(pt => {
                    const li = document.createElement("li");
                    li.className = "flex items-start gap-1.5 leading-snug";
                    const tick = document.createElement("span");
                    tick.className = "text-sawah font-extrabold shrink-0";
                    tick.textContent = "✓";
                    const txt = document.createElement("span");
                    txt.textContent = pt;
                    li.append(tick, txt);
                    list.appendChild(li);
                });
                box.classList.remove("hidden");
            } else {
                box.classList.add("hidden");
            }
        }

        function openModal(productId) {
            // Wajib login sebelum memesan / membuka popup tambah keranjang
            if (!window.DEI_AUTH.requireLogin("Silakan login terlebih dahulu sebelum menambah produk ke keranjang.")) return;

            const prod = CATALOG.find(x => Number(x.id) === Number(productId));
            if (!prod) return;
            activeProduct = prod;
            const vPrices = prod.variantPrices || {};
            selectedVariant = (prod.variants && prod.variants[0]) ? prod.variants[0] : "Original";
            selectedPrice = Number(vPrices[selectedVariant] ?? prod.price);

            document.getElementById("mp-img").src = prod.image;
            document.getElementById("mp-img").alt = prod.name;
            document.getElementById("mp-name").textContent = prod.name;
            document.getElementById("mp-price").textContent = `${window.formatRupiah(selectedPrice)} / ${prod.unit}`;
            document.getElementById("mp-quota").textContent = prod.quotaInfo;
            document.getElementById("mp-unit-lbl").textContent = `Satuan per ${prod.unit} • Simpan: ${prod.shelfLife}`;
            document.getElementById("mp-details").textContent = prod.packageDetails || prod.ingredients || "Olahan khas tradisional Dapur Ema Intan Kuningan.";
            updateVariantNote(prod, selectedVariant);

            const badge = document.getElementById("mp-badge");
            badge.textContent = prod.orderMethod;
            badge.className = `inline-block px-2 py-0.5 rounded-full text-[10px] font-bold ${prod.orderMethod === 'Ready Stock' ? 'badge-ready' : 'badge-po'}`;

            mpVariants.innerHTML = "";
            (prod.variants || ["Original"]).forEach((v, idx) => {
                const vp = Number(vPrices[v] ?? prod.price);
                const chip = document.createElement("button");
                chip.type = "button";
                chip.innerHTML = `<span>${v}</span> <span class="opacity-85 tabular-nums">&bull; ${window.formatRupiah(vp)}</span>`;
                chip.className = idx === 0
                    ? "px-3 py-1.5 rounded-xl text-xs font-bold border-2 border-padi bg-padi text-beras transition-colors"
                    : "px-3 py-1.5 rounded-xl text-xs font-semibold border border-padi/20 bg-beras text-padi hover:bg-beras-kartu transition-colors";
                chip.addEventListener("click", () => {
                    selectedVariant = v;
                    selectedPrice = vp;
                    updateVariantNote(prod, v);
                    refreshSubtotal();
                    mpVariants.querySelectorAll("button").forEach(b => {
                        b.className = "px-3 py-1.5 rounded-xl text-xs font-semibold border border-padi/20 bg-beras text-padi hover:bg-beras-kartu transition-colors";
                    });
                    chip.className = "px-3 py-1.5 rounded-xl text-xs font-bold border-2 border-padi bg-padi text-beras transition-colors";
                });
                mpVariants.appendChild(chip);
            });

            mpQty.value = "1";
            mpNote.value = "";
            const mpDate = document.getElementById("mp-po-date");
            if (mpDate) {
                const chosen = window.DEI_PO_DATE.get() || DEFAULT_PO_DATE;
                mpDate.min = TODAY_STR;
                mpDate.value = chosen;
                checkModalPoDate(chosen);
            }
            refreshSubtotal();
            backdrop.classList.remove("hidden");
        }

        document.getElementById("mp-po-date")?.addEventListener("change", (e) => {
            const v = e.target.value;
            if (!v) return;
            window.DEI_PO_DATE.set(v);
            checkModalPoDate(v);
        });

        function closeModal() {
            backdrop.classList.add("hidden");
        }

        document.querySelectorAll(".btn-admin-blocked").forEach(btn => {
            btn.addEventListener("click", () => {
                window.showDeiToast(window.DEI_AUTH.adminPreviewMsg, true);
            });
        });

        document.querySelectorAll(".btn-open-modal").forEach(btn => {
            btn.addEventListener("click", () => openModal(btn.dataset.id));
        });
        document.getElementById("mp-close").addEventListener("click", closeModal);
        backdrop.addEventListener("click", (e) => { if (e.target === backdrop) closeModal(); });
        document.getElementById("mp-dec").addEventListener("click", () => { mpQty.value = String(Math.max(1, Number(mpQty.value) - 1)); refreshSubtotal(); });
        document.getElementById("mp-inc").addEventListener("click", () => { mpQty.value = String(Math.min(500, Number(mpQty.value) + 1)); refreshSubtotal(); });
        mpQty.addEventListener("input", refreshSubtotal);

        document.getElementById("mp-add-cart")?.addEventListener("click", () => {
            if (!activeProduct) return;
            if (modalDateBlocked) {
                window.showDeiToast("Tanggal PO yang dipilih sudah penuh atau sudah lewat. Silakan pilih tanggal lain.", true);
                return;
            }
            const chosenDate = document.getElementById("mp-po-date")?.value;
            if (chosenDate) window.DEI_PO_DATE.set(chosenDate);
            const ok = window.DEI_CART.addItemObj({ ...activeProduct, price: selectedPrice }, Number(mpQty.value), selectedVariant, mpNote.value);
            if (ok) {
                closeModal();
                window.showDeiToast(`${activeProduct.name} (${selectedVariant} · ${window.formatRupiah(selectedPrice)}) ×${mpQty.value} masuk ke Keranjang PO!`);
            }
        });

        document.getElementById("mp-buy-now")?.addEventListener("click", () => {
            if (!activeProduct) return;
            if (modalDateBlocked) {
                window.showDeiToast("Tanggal PO yang dipilih sudah penuh atau sudah lewat. Silakan pilih tanggal lain.", true);
                return;
            }
            const chosenDate = document.getElementById("mp-po-date")?.value;
            if (chosenDate) window.DEI_PO_DATE.set(chosenDate);
            const ok = window.DEI_CART.addItemObj({ ...activeProduct, price: selectedPrice }, Number(mpQty.value), selectedVariant, mpNote.value);
            if (ok) {
                closeModal();
                window.openDeiCart();
            }
        });

        @if($reorderProduct && !(auth()->check() && auth()->user()->isAdmin()))
            setTimeout(() => openModal({{ $reorderProduct->id }}), 300);
        @endif
    })();
</script>
@endpush
