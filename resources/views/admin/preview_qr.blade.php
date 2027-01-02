@extends('layouts.admin')

@section('title', 'Pratinjau Lacak QR — Admin Dapur Ema Intan')

@section('topbar')
    <header class="no-print bg-white/85 backdrop-blur-md border-b border-padi/10 px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30">
        <div>
            <h1 class="font-serif-brand text-2xl font-bold text-padi">Pratinjau Lacak QR</h1>
            <p class="text-xs text-[#4D5E52]">Periksa tampilan traceability Farm-to-Table &amp; stiker QR sebelum ditempel pada kemasan</p>
        </div>
        @if($batch)
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('trace.verify', ['batch_code' => $batch->batch_code]) }}" target="_blank" class="btn-forest px-4 py-2 rounded-xl text-xs font-extrabold">
                    Hasil Scan QR &rarr;
                </a>
                <a href="{{ $traceUrl }}" target="_blank" class="btn-gold px-4 py-2 rounded-xl text-xs font-extrabold">
                    Buka Halaman Publik &rarr;
                </a>
            </div>
        @endif
    </header>
@endsection

@section('content')
    <div class="p-4 sm:p-6 max-w-6xl mx-auto space-y-6">
        {{-- Batch Selector Terorganisir (Filter Kategori, Tanggal, Search & Dropdown) --}}
        <section class="no-print warm-card rounded-2xl p-4 sm:p-5 space-y-3" aria-label="Pilih Batch QR">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-sawah">Pilih Batch QR</p>
                    <p class="text-[11px] text-[#4D5E52]">Saring berdasarkan kategori, tanggal produksi, atau cari nama produk &amp; kode batch</p>
                </div>
                <span id="qr-match-count" class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-beras-kartu text-padi border border-padi/10">
                    {{ $allBatches->count() }} Batch Tersedia
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-end">
                <div class="lg:col-span-3">
                    <label for="qr-filter-cat" class="block text-[11px] font-bold text-padi mb-1">Kategori</label>
                    <select id="qr-filter-cat" class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/15 text-xs font-semibold text-padi">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $catName)
                            <option value="{{ $catName }}">{{ $catName }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="qr-filter-date" class="block text-[11px] font-bold text-padi mb-1">Tanggal Produksi</label>
                    <select id="qr-filter-date" class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/15 text-xs font-semibold text-padi">
                        <option value="">Semua Tanggal</option>
                        @foreach($batchDates as $bDate)
                            <option value="{{ $bDate }}">{{ \App\Support\ProductCatalogMeta::tanggalIndo($bDate) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="qr-filter-search" class="block text-[11px] font-bold text-padi mb-1">Cari Produk / Kode Batch</label>
                    <input id="qr-filter-search" type="text" placeholder="Ketik nama produk atau kode..."
                           class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/15 text-xs text-padi placeholder:text-[#4D5E52]/70">
                </div>

                <div class="lg:col-span-3">
                    <label for="qr-batch-select" class="block text-[11px] font-bold text-padi mb-1">Pilih Batch</label>
                    <select id="qr-batch-select" class="w-full px-3 py-2 rounded-xl bg-[#FAF6EE] border border-padi/25 text-xs font-bold text-padi">
                        @foreach($allBatches as $item)
                            <option value="{{ $item->batch_code }}"
                                    data-cat="{{ $item->product?->category?->name ?? '' }}"
                                    data-date="{{ $item->prod_date?->toDateString() ?? '' }}"
                                    data-search="{{ strtolower(($item->batch_code ?? '') . ' ' . ($item->product?->name ?? '') . ' ' . ($item->supplier?->name ?? '')) }}"
                                    data-url="{{ route('admin.preview_qr', ['batch' => $item->batch_code]) }}"
                                    {{ ($batch && $batch->id === $item->id) ? 'selected' : '' }}>
                                {{ $item->batch_code }} &mdash; {{ $item->product?->name }} ({{ $item->prod_date?->format('d/m/Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        @if($batch)
            {{-- Kartu Ringkasan Batch Aktif --}}
            <section class="no-print warm-card rounded-2xl p-4 sm:p-5 border-l-4 border-l-emas flex flex-col lg:flex-row lg:items-center justify-between gap-4" aria-label="Ringkasan Batch Aktif">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 flex-1 text-xs">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#4D5E52]">Kode Batch</p>
                        <p class="font-extrabold text-padi tabular-nums mt-0.5">{{ $batch->batch_code }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#4D5E52]">Nama Produk</p>
                        <p class="font-bold text-padi mt-0.5">{{ $batch->product?->name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#4D5E52]">Kategori</p>
                        <p class="font-semibold text-sawah mt-0.5">{{ $batch->product?->category?->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#4D5E52]">Pemasok Utama</p>
                        <p class="font-semibold text-padi mt-0.5">{{ $batch->supplier?->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#4D5E52]">Tgl Produksi</p>
                        <p class="font-semibold text-padi mt-0.5">{{ \App\Support\ProductCatalogMeta::tanggalIndo($batch->prod_date) }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#8A5A0A]">Kedaluwarsa</p>
                        <p class="font-bold text-[#6F4B0C] mt-0.5">{{ \App\Support\ProductCatalogMeta::tanggalIndo($batch->exp_date) }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="window.print()" class="btn-gold px-4 py-2.5 rounded-xl text-xs font-extrabold whitespace-nowrap">
                        Cetak / Unduh Stiker QR
                    </button>
                </div>
            </section>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <section class="lg:col-span-5 warm-card rounded-2xl p-5 sm:p-6 space-y-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sawah/15 text-[#2B5924] text-xs font-bold mb-2">
                            Terverifikasi Asli &bull; Dapur Ema Intan
                        </span>
                        <h2 class="font-serif-brand text-2xl font-bold text-padi">{{ $batch->product?->name }}</h2>
                        <p class="text-xs text-sawah font-semibold mt-0.5">{{ $batch->product?->category?->name }} &bull; {{ $batch->product?->shelf_label }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="rounded-xl bg-beras p-3 border border-padi/10">
                            <p class="text-[#4D5E52]">Kode Batch</p>
                            <p class="font-extrabold text-padi tabular-nums mt-0.5">{{ $batch->batch_code }}</p>
                        </div>
                        <div class="rounded-xl bg-beras p-3 border border-padi/10">
                            <p class="text-[#4D5E52]">Pemasok Utama</p>
                            <p class="font-bold text-padi mt-0.5">{{ $batch->supplier?->name }}</p>
                        </div>
                        <div class="rounded-xl bg-beras p-3 border border-padi/10">
                            <p class="text-[#4D5E52]">Tgl Produksi</p>
                            <p class="font-bold text-padi mt-0.5">{{ \App\Support\ProductCatalogMeta::tanggalIndo($batch->prod_date) }}</p>
                        </div>
                        <div class="rounded-xl bg-[#FEF9EC] p-3 border border-emas/45">
                            <p class="text-[#8A5A0A]">Baik Sebelum</p>
                            <p class="font-bold text-[#6F4B0C] mt-0.5">{{ \App\Support\ProductCatalogMeta::tanggalIndo($batch->exp_date) }}</p>
                        </div>
                    </div>

                    <div class="print-only-sticker qr-sticker-frame rounded-2xl p-4 flex items-center gap-4">
                        <div class="p-1.5 bg-white rounded-xl border border-padi/15 shrink-0">{!! $qrSvg !!}</div>
                        <div class="text-xs space-y-1 min-w-0">
                            <p class="font-serif-brand font-bold text-padi text-base">Dapur Ema Intan</p>
                            <p class="font-bold text-aren leading-snug">{{ $batch->product?->name }}</p>
                            <p class="text-[#4D5E52] tabular-nums">Batch: <strong class="text-padi">{{ $batch->batch_code }}</strong></p>
                            <p class="text-[11px] font-bold text-sawah">Baik s.d.: {{ \App\Support\ProductCatalogMeta::tanggalIndo($batch->exp_date) }}</p>
                        </div>
                    </div>

                    <div class="no-print flex gap-2.5">
                        <button type="button" onclick="window.print()" class="flex-1 btn-forest py-2.5 rounded-xl text-xs font-bold">Cetak Label QR</button>
                        <a href="{{ route('admin.suppliers_qr') }}" class="flex-1 text-center py-2.5 rounded-xl bg-beras-kartu border border-padi/15 text-padi text-xs font-bold hover:bg-emas/20">Kelola Batch</a>
                    </div>
                </section>

                <section class="lg:col-span-7 warm-card rounded-2xl p-6 sm:p-7">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-sawah">Pratinjau Timeline Publik</p>
                    <h2 class="font-serif-brand text-2xl font-bold text-padi mt-0.5 mb-6">Jejak dari Sawah ke Meja Anda</h2>
                    <ol class="relative border-l-2 border-sawah/35 ml-3 pl-7 space-y-6">
                        @foreach($timeline as $step)
                            <li class="relative">
                                <span class="absolute -left-[41px] top-0 w-7 h-7 rounded-full {{ $loop->last ? 'bg-emas border-padi text-padi' : 'bg-padi border-beras text-beras' }} border-2 flex items-center justify-center text-xs font-extrabold shadow-sm">
                                    {{ $step['step'] }}
                                </span>
                                <h3 class="text-base font-bold text-padi">{{ $step['title'] }}</h3>
                                <p class="text-xs font-semibold text-sawah mt-0.5">{{ $step['meta'] }}</p>
                                <p class="text-sm text-[#4D5E52] leading-relaxed mt-1">{{ $step['desc'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </section>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const catEl = document.getElementById('qr-filter-cat');
        const dateEl = document.getElementById('qr-filter-date');
        const searchEl = document.getElementById('qr-filter-search');
        const selectEl = document.getElementById('qr-batch-select');
        const countEl = document.getElementById('qr-match-count');
        if (!catEl || !dateEl || !searchEl || !selectEl) return;

        const allOptions = Array.from(selectEl.options).map(opt => ({
            value: opt.value,
            text: opt.text,
            cat: opt.dataset.cat || '',
            date: opt.dataset.date || '',
            search: opt.dataset.search || '',
            url: opt.dataset.url || '',
            selected: opt.selected
        }));

        function applyFilters() {
            const cat = catEl.value;
            const date = dateEl.value;
            const q = searchEl.value.trim().toLowerCase();
            const currentVal = selectEl.value;

            const matched = allOptions.filter(item => {
                if (cat && item.cat !== cat) return false;
                if (date && item.date !== date) return false;
                if (q && !item.search.includes(q)) return false;
                return true;
            });

            selectEl.innerHTML = '';
            if (matched.length === 0) {
                const emptyOpt = document.createElement('option');
                emptyOpt.value = '';
                emptyOpt.textContent = 'Tidak ada batch yang cocok';
                emptyOpt.disabled = true;
                emptyOpt.selected = true;
                selectEl.appendChild(emptyOpt);
            } else {
                let hasCurrent = false;
                matched.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item.value;
                    opt.textContent = item.text;
                    opt.dataset.url = item.url;
                    if (item.value === currentVal) {
                        opt.selected = true;
                        hasCurrent = true;
                    }
                    selectEl.appendChild(opt);
                });
                if (!hasCurrent) {
                    selectEl.selectedIndex = 0;
                }
            }

            if (countEl) {
                countEl.textContent = `${matched.length} Batch Cocok`;
            }
        }

        catEl.addEventListener('change', applyFilters);
        dateEl.addEventListener('change', applyFilters);
        searchEl.addEventListener('input', applyFilters);

        selectEl.addEventListener('change', function () {
            const opt = selectEl.options[selectEl.selectedIndex];
            if (opt && opt.dataset.url) {
                window.location.href = opt.dataset.url;
            }
        });
    })();
</script>
@endpush
