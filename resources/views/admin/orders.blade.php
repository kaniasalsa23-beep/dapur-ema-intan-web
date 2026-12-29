@extends('layouts.admin')

@section('title', 'Pesanan PO — Admin Dapur Ema Intan')

@section('topbar')
    <header class="bg-white/85 backdrop-blur-md border-b border-padi/10 px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30">
        <div>
            <h1 class="font-serif-brand text-2xl font-bold text-padi">Pesanan PO</h1>
            <p class="text-xs text-[#4D5E52]">Kelola daftar pesanan masuk, verifikasi bukti pembayaran, &amp; perbarui status produksi</p>
        </div>
        <a href="{{ route('admin.po_quotas') }}" class="btn-forest px-4 py-2 rounded-xl text-xs">Atur Kalender Kuota &rarr;</a>
    </header>
@endsection

@section('content')
    <div class="p-4 sm:p-6 max-w-6xl mx-auto space-y-5">
        {{-- Filter Status Chips --}}
        <div class="flex flex-wrap gap-2">
            @foreach([
                'all' => "Semua ({$counts['all']})",
                'pending' => "Menunggu Bayar ({$counts['pending']})",
                'in_production' => "Diproduksi ({$counts['in_production']})",
                'ready' => "Siap Diambil/Dikirim ({$counts['ready']})",
                'completed' => "Selesai ({$counts['completed']})",
            ] as $key => $label)
                @php
                    $tabParams = array_filter([
                        'status' => $key === 'all' ? null : $key,
                        'date' => $dateFilter !== '' ? $dateFilter : null,
                        'q' => $searchQuery !== '' ? $searchQuery : null,
                    ]);
                @endphp
                <a href="{{ route('admin.orders', $tabParams) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold border transition-colors {{ $statusFilter === $key ? 'bg-padi text-beras border-padi shadow-sm' : 'bg-white text-padi border-padi/15 hover:bg-beras-kartu' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Bar Filter Tanggal PO & Pencarian Cepat --}}
        <form method="GET" action="{{ route('admin.orders') }}" class="warm-card rounded-2xl p-4 flex flex-col md:flex-row md:items-end gap-3">
            @if($statusFilter !== 'all')
                <input type="hidden" name="status" value="{{ $statusFilter }}">
            @endif
            <div class="w-full md:w-64">
                <label for="order-date-filter" class="block text-[11px] font-bold uppercase tracking-wider text-padi mb-1">Filter Tanggal PO</label>
                <select id="order-date-filter" name="date" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/15 text-xs font-bold text-padi">
                    <option value="">Semua Tanggal PO</option>
                    @foreach($availableOrderDates as $opt)
                        <option value="{{ $opt['date'] }}" {{ $dateFilter === $opt['date'] ? 'selected' : '' }}>
                            {{ $opt['label'] }} ({{ $opt['count'] }} PO)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <label for="order-search-input" class="block text-[11px] font-bold uppercase tracking-wider text-padi mb-1">Pencarian Cepat</label>
                <input id="order-search-input" type="text" name="q" value="{{ $searchQuery }}"
                       placeholder="Cari Kode PO (mis. PO-260620-01), Nama Pelanggan, No. HP, atau Nama Produk..."
                       class="w-full px-3.5 py-2 rounded-xl bg-beras border border-padi/15 text-xs text-padi placeholder:text-[#4D5E52]/70">
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="submit" class="btn-forest px-4 py-2 rounded-xl text-xs font-bold">Cari</button>
                @if($hasActiveFilter)
                    <a href="{{ route('admin.orders') }}" class="px-3.5 py-2 rounded-xl bg-beras-kartu border border-padi/15 text-xs font-bold text-padi hover:bg-emas/20 transition-colors">
                        Reset Filter
                    </a>
                @endif
            </div>
        </form>

        {{-- Banner Info Ringkas Saat Filter Aktif --}}
        @if($hasActiveFilter)
            <div class="rounded-2xl bg-[#F0F7EE] border border-sawah/35 px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs text-[#2B5924]">
                <p class="font-semibold">
                    Menampilkan <strong class="font-extrabold">{{ $orders->count() }} pesanan</strong>
                    @if($dateFilterLabel)
                        untuk Tanggal PO: <strong class="font-extrabold">{{ $dateFilterLabel }}</strong>
                    @endif
                    @if($searchQuery !== '')
                        dengan kata kunci "<strong class="font-extrabold">{{ $searchQuery }}</strong>"
                    @endif
                    &mdash; Total <strong class="font-extrabold tabular-nums">{{ \App\Support\ProductCatalogMeta::rupiah($filteredTotal) }}</strong>
                </p>
                <a href="{{ route('admin.orders') }}" class="font-bold underline hover:text-padi">Tampilkan Semua</a>
            </div>
        @endif

        <section class="warm-card rounded-2xl p-5 sm:p-6" aria-label="Daftar Pesanan Pre-Order">
            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse min-w-[780px]">
                    <thead>
                        <tr class="bg-padi text-beras text-xs uppercase tracking-wider">
                            <th class="py-2.5 px-3 text-left rounded-tl-xl">Kode PO &amp; Pembayaran</th>
                            <th class="py-2.5 px-3 text-left">Pelanggan</th>
                            <th class="py-2.5 px-3 text-left">Tanggal PO</th>
                            <th class="py-2.5 px-3 text-left">Rincian Item</th>
                            <th class="py-2.5 px-3 text-right">Total</th>
                            <th class="py-2.5 px-3 text-center">Status &amp; Verifikasi</th>
                            <th class="py-2.5 px-3 text-center rounded-tr-xl">WhatsApp</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-padi/10 tabular-nums">
                        @forelse($orders as $ord)
                            @php $waUrl = $ord->buildWhatsappUrl('admin_update', $ord->display_customer_phone ?: $storeSetting->whatsapp_intl); @endphp
                            <tr class="hover:bg-beras/60 align-top">
                                <td class="py-3 px-3 font-extrabold text-padi text-xs whitespace-nowrap">
                                    {{ $ord->order_code }}
                                    <div class="mt-1">
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $ord->payment_status === 'paid' ? 'bg-sawah/15 text-[#2B5924]' : ($ord->payment_status === 'waiting_verification' ? 'bg-emas/25 text-[#7A510A]' : 'bg-[#FEF2F2] text-[#B91C1C]') }}">
                                            {{ $ord->payment_status_label }}
                                        </span>
                                    </div>
                                    @if($ord->payment_method)
                                        <p class="text-[10px] font-semibold text-[#4D5E52] mt-0.5">{{ $ord->payment_method_label }}</p>
                                    @endif
                                    @if($ord->payment_proof)
                                        <a href="{{ asset('storage/' . $ord->payment_proof) }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-bold text-aren underline mt-1">
                                            Lihat Bukti Bayar &rarr;
                                        </a>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-xs">
                                    <p class="font-bold text-padi">{{ $ord->display_customer_name }}</p>
                                    <p class="text-[#4D5E52]">{{ $ord->display_customer_phone }}</p>
                                </td>
                                <td class="py-3 px-3 text-xs whitespace-nowrap font-semibold text-padi">
                                    {{ \App\Support\ProductCatalogMeta::tanggalIndo($ord->prod_date) }}
                                </td>
                                <td class="py-3 px-3 text-xs text-[#4D5E52]">
                                    <div class="space-y-1">
                                        @foreach($ord->items as $it)
                                            <div>
                                                <span class="inline-flex items-center gap-1 bg-beras-kartu border border-padi/10 px-2 py-0.5 rounded-md text-padi font-semibold" title="{{ $it->product?->code }} — {{ $it->product?->name }}">
                                                    <span class="font-extrabold text-aren">{{ $it->qty }}&times;</span>
                                                    <span>{{ $it->product?->name ?? $it->product?->code }}</span>@if($it->variant) <span class="text-[#4D5E52] font-normal">({{ $it->variant }})</span>@endif
                                                </span>
                                                @if($it->note)
                                                    <span class="block text-[10px] text-aren italic mt-0.5">Catatan: {{ $it->note }}</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-right font-bold text-padi whitespace-nowrap">{{ \App\Support\ProductCatalogMeta::rupiah($ord->total_price) }}</td>
                                <td class="py-3 px-3 text-center space-y-1.5">
                                    <form action="{{ route('admin.orders.status', $ord) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="px-2 py-1 rounded-lg text-[11px] font-bold border border-padi/20 bg-white text-padi w-full">
                                            @foreach(['pending' => 'Menunggu Bayar', 'confirmed' => 'Dikonfirmasi', 'in_production' => 'Diproduksi', 'ready' => 'Siap Diambil/Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $lbl)
                                                <option value="{{ $val }}" {{ $ord->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                    <form action="{{ route('admin.orders.payment', $ord) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="payment_status" onchange="this.form.submit()" class="px-2 py-1 rounded-lg text-[10px] font-bold border border-emas/40 bg-[#FEF9EC] text-[#6F4B0C] w-full">
                                            <option value="unpaid" {{ $ord->payment_status === 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                                            <option value="waiting_verification" {{ $ord->payment_status === 'waiting_verification' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                            <option value="paid" {{ $ord->payment_status === 'paid' ? 'selected' : '' }}>Lunas</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-[#25D366] hover:bg-[#1EB958] text-white text-[11px] font-bold">
                                        WA
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-[#4D5E52] text-sm">Belum ada pesanan pada filter status ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
