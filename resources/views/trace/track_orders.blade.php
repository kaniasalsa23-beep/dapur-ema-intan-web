@extends('layouts.app')

@section('title', auth()->check() ? 'Pesanan Saya & Lacak QR — Dapur Ema Intan' : 'Lacak QR / Traceability Kemasan — Dapur Ema Intan')
@section('body_class', 'bg-contour-sawah text-[#1C2B21] min-h-screen flex flex-col')

@section('content')
    @auth
        {{-- TAMPILAN PELANGGAN YANG SUDAH LOGIN (Privasi Terjaga: Tanpa Pencarian Nama Publik) --}}
        <section class="relative bg-padi text-beras py-9 sm:py-11 no-print overflow-hidden">
            <img src="{{ asset('images/hero_ciremai.jpg') }}" alt="Gunung Ciremai Kuningan" class="absolute inset-0 w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-[#102016]/90 via-[#1E3A2A]/75 to-[#102016]/70"></div>

            <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sawah/30 border border-[#7EE081]/40 text-[#E6F7E2] text-[11px] font-bold">
                        <svg class="w-3.5 h-3.5 text-[#7EE081]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Privasi Akun Aktif &bull; Hanya Pesanan Milik Anda
                    </span>
                    <h1 class="font-serif-brand text-2xl sm:text-4xl font-bold">Pesanan Saya &mdash; {{ auth()->user()->name }}</h1>
                    <p class="text-xs sm:text-sm text-[#DCE6CF]">
                        Pantau progres pesanan Pre-Order Anda secara otomatis dari pembayaran hingga selesai.
                    </p>
                </div>
                <a href="{{ route('catalog.index') }}#katalog" class="btn-gold px-5 py-3 rounded-xl text-xs sm:text-sm font-extrabold shrink-0 text-center">
                    + Buat Pesanan Baru
                </a>
            </div>
        </section>

        <section class="max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-serif-brand text-xl sm:text-2xl font-bold text-padi">Daftar &amp; Status Pesanan Anda</h2>
                <span class="px-3 py-1 rounded-full bg-beras-kartu border border-padi/15 text-xs font-bold text-padi">{{ $orders->count() }} Pesanan</span>
            </div>

            @forelse($orders as $order)
                @php
                    $currentStep = $statusSteps[$order->status]['step'] ?? 1;
                    $isCancelled = $order->status === 'cancelled';
                    $waUrl = $order->buildWhatsappUrl('status');
                @endphp
                <article class="warm-card rounded-3xl p-5 sm:p-6 space-y-5">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-padi/10 pb-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-serif-brand text-xl font-bold text-padi">{{ $order->display_customer_name }}</h3>
                                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-beras-kartu text-padi border border-padi/12 tabular-nums">{{ $order->order_code }}</span>
                            </div>
                            <p class="text-xs text-[#4D5E52] mt-1">
                                Tgl Pesan: {{ \App\Support\ProductCatalogMeta::tanggalIndo($order->order_date) }} &bull;
                                Tgl Produksi PO: <strong class="text-padi">{{ \App\Support\ProductCatalogMeta::tanggalIndo($order->prod_date) }}</strong>
                            </p>
                        </div>
                        <div class="text-right space-y-1">
                            <p class="text-lg font-extrabold text-aren tabular-nums">{{ \App\Support\ProductCatalogMeta::rupiah($order->total_price) }}</p>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $order->payment_status === 'paid' ? 'bg-sawah/15 text-[#2B5924]' : ($order->payment_status === 'waiting_verification' ? 'bg-emas/25 text-[#7A510A]' : 'bg-[#FEF2F2] text-[#B91C1C]') }}">
                                Pembayaran: {{ $order->payment_status_label }}
                            </span>
                        </div>
                    </div>

                    {{-- Timeline Status Pemesanan 5 Tahap --}}
                    @if($isCancelled)
                        <div class="rounded-2xl bg-[#FEF2F2] border border-[#B91C1C]/35 text-[#B91C1C] px-4 py-3 text-sm font-bold">
                            Pesanan ini telah dibatalkan.
                        </div>
                    @else
                        <div class="overflow-x-auto pb-2">
                            <ol class="grid grid-cols-5 gap-2 min-w-[540px]">
                                @foreach($statusSteps as $key => $info)
                                    @php
                                        $done = $currentStep > $info['step'];
                                        $active = $currentStep === $info['step'];
                                    @endphp
                                    <li class="relative flex flex-col items-center text-center">
                                        <span class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-extrabold border-2 {{ $done ? 'bg-sawah border-sawah text-white' : ($active ? 'bg-emas border-padi text-padi shadow-md' : 'bg-beras border-padi/20 text-[#4D5E52]') }}">
                                            @if($done)
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                            @else
                                                {{ $info['step'] }}
                                            @endif
                                        </span>
                                        <span class="text-[11px] leading-tight mt-2 {{ $active ? 'font-extrabold text-padi' : ($done ? 'font-bold text-sawah' : 'text-[#4D5E52]') }}">
                                            {{ $info['label'] }}
                                        </span>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endif

                    {{-- Rincian Item --}}
                    <div class="rounded-2xl bg-beras p-4 border border-padi/10 space-y-1.5 text-xs sm:text-sm">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-sawah mb-1">Rincian Pesanan</p>
                        @foreach($order->items as $it)
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-bold text-padi">{{ $it->qty }}&times; {{ $it->product?->name }}</span>
                                    @if($it->variant) <span class="text-[10px] bg-white border border-padi/15 text-aren px-1.5 py-0.5 rounded ml-1">{{ $it->variant }}</span> @endif
                                    @if($it->note) <span class="block text-[11px] text-[#4D5E52]">Catatan: {{ $it->note }}</span> @endif
                                </div>
                                <span class="font-bold text-padi tabular-nums shrink-0">{{ \App\Support\ProductCatalogMeta::rupiah($it->subtotal) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex flex-wrap gap-2.5">
                        @if($order->payment_status !== 'paid' && !$isCancelled)
                            <a href="{{ route('payment.show', $order) }}" class="btn-gold px-4 py-2.5 rounded-xl text-xs font-extrabold">
                                {{ $order->payment_status === 'waiting_verification' ? 'Lihat Status / Bukti Bayar' : 'Bayar Sekarang' }}
                            </a>
                        @endif
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                           class="px-4 py-2.5 rounded-xl bg-[#25D366] hover:bg-[#1EB958] text-white text-xs font-bold inline-flex items-center gap-1.5">
                            Tanya Admin WA {{ $waDisplay }}
                        </a>
                    </div>
                </article>
            @empty
                <div class="warm-card rounded-3xl p-8 text-center space-y-3">
                    <p class="font-serif-brand text-xl font-bold text-padi">Akun Anda belum memiliki pesanan Pre-Order</p>
                    <p class="text-sm text-[#4D5E52]">Pilih menu khas Sunda Dapur Ema Intan untuk memulai pesanan pertama Anda.</p>
                    <a href="{{ route('catalog.index') }}#katalog" class="inline-flex btn-gold px-5 py-2.5 rounded-xl text-xs font-extrabold">Lihat Katalog Produk</a>
                </div>
            @endforelse

            {{-- Bagian Bawah: Lacak QR / Traceability Kemasan --}}
            <div class="pt-6 border-t border-padi/15 space-y-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-sawah">Traceability Kemasan</p>
                    <h3 class="font-serif-brand text-2xl font-bold text-padi">Lacak QR &amp; Asal Bahan Petani Lokal Kuningan</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                    @foreach($allBatches as $b)
                        <a href="{{ route('trace.show', ['batch_code' => $b->batch_code]) }}" class="warm-card rounded-2xl p-4 hover:border-emas transition-colors flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold text-padi tabular-nums">{{ $b->batch_code }}</p>
                                <p class="text-sm font-bold text-aren">{{ $b->product?->name }}</p>
                                <p class="text-[11px] text-[#4D5E52]">{{ $b->supplier?->name }} &bull; {{ \App\Support\ProductCatalogMeta::tanggalIndo($b->prod_date) }}</p>
                            </div>
                            <span class="px-3 py-1.5 rounded-xl bg-padi text-beras text-[11px] font-bold shrink-0">Detail QR &rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @else
        {{-- TAMPILAN TAMU / BELUM LOGIN (KHUSUS LACAK QR / TRACEABILITY KEMASAN SAJA) --}}
        <section class="relative bg-padi text-beras py-10 sm:py-12 no-print overflow-hidden">
            <img src="{{ asset('images/hero_ciremai.jpg') }}" alt="Gunung Ciremai Kuningan" class="absolute inset-0 w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-[#102016]/90 via-[#1E3A2A]/75 to-[#102016]/70"></div>

            <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-4">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-emas">Ketertelusuran Farm-to-Table</p>
                <h1 class="font-serif-brand text-2xl sm:text-4xl font-bold">Lacak QR &amp; Traceability Kemasan</h1>
                <p class="text-xs sm:text-sm text-[#DCE6CF] max-w-xl mx-auto">
                    Periksa asal bahan baku petani lokal Kuningan, kode batch, tanggal produksi, dan batas aman konsumsi produk Dapur Ema Intan.
                </p>

                <form action="{{ route('trace.index') }}" method="GET" class="max-w-lg mx-auto flex flex-col sm:flex-row gap-2.5 pt-1">
                    <input name="batch" type="search" value="{{ $batchQuery }}"
                           class="flex-1 px-4 py-3 rounded-xl bg-white text-padi text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-emas shadow-md"
                           placeholder="Cari kode batch kemasan (mis. PKT-260620-01)...">
                    <button type="submit" class="btn-gold px-5 py-3 rounded-xl text-sm font-extrabold shrink-0">
                        Cek Batch
                    </button>
                </form>
            </div>
        </section>

        <section class="max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-6">
            {{-- Ajakan Login untuk Melacak Status Pesanan Pribadi --}}
            <div class="warm-card rounded-3xl p-5 sm:p-6 border-l-4 border-l-emas flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <p class="text-xs font-bold uppercase tracking-wider text-aren">Privasi Pesanan Pelanggan</p>
                    <h2 class="font-serif-brand text-xl font-bold text-padi">Ingin melacak status pesanan Pre-Order Anda?</h2>
                    <p class="text-xs sm:text-sm text-[#4D5E52]">Demi menjaga privasi, daftar dan status pesanan hanya dapat dilihat setelah Anda masuk ke akun.</p>
                </div>
                <a href="{{ route('login') }}" class="btn-gold px-5 py-3 rounded-xl text-xs sm:text-sm font-extrabold shrink-0 text-center">
                    Masuk untuk melacak status pesanan Anda
                </a>
            </div>

            {{-- Daftar Batch QR / Asal Bahan Baku Petani Lokal --}}
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-serif-brand text-2xl font-bold text-padi">Batch Produksi &amp; Jejak Petani Lokal Kuningan</h2>
                    <span class="px-3 py-1 rounded-full bg-beras-kartu border border-padi/15 text-xs font-bold text-padi">{{ $allBatches->count() }} Batch Terverifikasi</span>
                </div>

                @forelse($allBatches as $b)
                    <article class="warm-card rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            @php $img = asset('images/' . ($b->product?->meta['emblem'] ?? 'opak_asin') . '.jpg'); @endphp
                            <img src="{{ $img }}" alt="{{ $b->product?->name }}" class="w-20 h-20 rounded-xl object-cover shrink-0 border border-padi/10">
                            <div class="space-y-1">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-sawah/15 text-[#2B5924] text-[10px] font-bold">
                                    Terverifikasi Asli &bull; {{ $b->batch_code }}
                                </span>
                                <h3 class="font-serif-brand text-lg font-bold text-padi">{{ $b->product?->name }}</h3>
                                <p class="text-xs text-[#4D5E52]">
                                    <strong class="text-padi">Petani / Pemasok:</strong> {{ $b->supplier?->name }} ({{ $b->supplier?->village }})
                                </p>
                                <p class="text-xs text-[#4D5E52]">
                                    Produksi: <strong>{{ \App\Support\ProductCatalogMeta::tanggalIndo($b->prod_date) }}</strong> &bull;
                                    Baik s.d.: <strong class="text-aren">{{ \App\Support\ProductCatalogMeta::tanggalIndo($b->exp_date) }}</strong>
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('trace.show', ['batch_code' => $b->batch_code]) }}" class="btn-forest px-5 py-2.5 rounded-xl text-xs font-bold text-center shrink-0">
                            Lihat Jejak QR &rarr;
                        </a>
                    </article>
                @empty
                    <div class="warm-card rounded-2xl p-6 text-center text-sm text-[#4D5E52]">
                        Kode batch <strong>{{ $batchQuery }}</strong> tidak ditemukan. Coba <code>PKT-260620-01</code> atau <code>OPK-260620-01</code>.
                    </div>
                @endforelse
            </div>
        </section>
    @endauth
@endsection
