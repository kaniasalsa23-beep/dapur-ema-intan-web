@extends('layouts.app')

@section('title', $batch ? "Lacak QR {$batch->batch_code} — Dapur Ema Intan" : 'Lacak QR Code Farm-to-Table — Dapur Ema Intan')
@section('body_class', 'bg-contour-sawah text-[#1C2B21] min-h-screen flex flex-col')

@section('content')
    {{-- Banner Gunung Ciremai Realistis + Form Pencarian Kode Batch --}}
    <section class="relative bg-padi text-beras py-8 sm:py-10 no-print overflow-hidden">
        <img src="{{ asset('images/hero_ciremai.jpg') }}" alt="Gunung Ciremai Kuningan" class="absolute inset-0 w-full h-full object-cover opacity-45 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-r from-[#102016]/88 via-[#1E3A2A]/72 to-[#102016]/60 pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 flex flex-col lg:flex-row lg:items-end justify-between gap-5">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#F6E5C1]">Ketertelusuran Farm-to-Table</p>
                <h1 class="font-serif-brand text-2xl sm:text-4xl font-bold mt-1">Lacak Asal Bahan &amp; Mutu Batch QR</h1>
                <p class="text-xs sm:text-sm text-[#DCE6CF] mt-1.5">Masukkan kode batch yang tertera pada kemasan produk Dapur Ema Intan.</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <form action="{{ route('trace.index') }}" method="GET" class="flex gap-2">
                    <input name="batch" type="text" value="{{ $searchedCode ?: ($batch->batch_code ?? 'PKT-260620-01') }}"
                           class="px-4 py-2.5 rounded-xl bg-white text-padi text-sm font-bold flex-1 sm:w-52 tabular-nums focus:outline-none focus:ring-2 focus:ring-emas"
                           aria-label="Kode Batch" placeholder="Kode batch (PKT-...)">
                    <button type="submit" class="btn-gold px-4 py-2.5 rounded-xl text-sm shrink-0">Cek QR</button>
                </form>
                <div class="inline-flex bg-white/12 p-1 rounded-xl gap-1 overflow-x-auto">
                    @foreach($allBatches->take(3) as $bItem)
                        <a href="{{ route('trace.show', ['batch_code' => $bItem->batch_code]) }}"
                           class="shrink-0 px-3 py-1.5 rounded-lg text-xs font-bold {{ ($batch && $batch->id === $bItem->id) ? 'bg-emas text-padi' : 'text-beras hover:bg-white/15' }}">
                            {{ $bItem->batch_code }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
        @if($notFound)
            <div class="mb-6 rounded-2xl bg-[#FEF2F2] border border-[#B91C1C]/35 text-[#B91C1C] px-4 py-3 text-sm font-semibold no-print">
                Kode batch <strong>{{ $searchedCode }}</strong> tidak ditemukan. Menampilkan data batch terbaru yang terverifikasi.
            </div>
        @endif

        @if($batch)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-start">
                {{-- Left Column: Identitas Batch + Stiker QR SVG + CTA Emas --}}
                <div class="lg:col-span-5 space-y-5">
                    <article class="warm-card rounded-2xl p-5 sm:p-6 space-y-4">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sawah/15 text-[#2B5924] text-xs font-bold mb-2">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                Terverifikasi Asli &bull; Dapur Ema Intan
                            </span>
                            <h2 class="font-serif-brand text-2xl font-bold text-padi leading-snug">{{ $batch->product?->name }}</h2>
                            <p class="text-xs font-semibold text-sawah mt-0.5">
                                {{ $batch->product?->category?->name }} &bull; {{ $batch->product?->shelf_label }} tanpa pengawet
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="rounded-xl bg-beras p-3 border border-padi/10">
                                <p class="text-[#4D5E52]">Kode Batch</p>
                                <p class="text-sm font-extrabold text-padi tabular-nums mt-0.5">{{ $batch->batch_code }}</p>
                            </div>
                            <div class="rounded-xl bg-beras p-3 border border-padi/10">
                                <p class="text-[#4D5E52]">Status Mutu</p>
                                <p class="text-sm font-extrabold text-[#2B5924] mt-0.5">Lulus Uji Dapur</p>
                            </div>
                            <div class="rounded-xl bg-beras p-3 border border-padi/10">
                                <p class="text-[#4D5E52]">Tanggal Produksi</p>
                                <p class="text-sm font-bold text-padi mt-0.5">{{ \App\Support\ProductCatalogMeta::tanggalIndo($batch->prod_date) }}</p>
                            </div>
                            <div class="rounded-xl bg-[#FEF9EC] p-3 border border-emas/45">
                                <p class="text-[#8A5A0A]">Batas Aman Konsumsi</p>
                                <p class="text-sm font-bold text-[#6F4B0C] mt-0.5">{{ \App\Support\ProductCatalogMeta::tanggalIndo($batch->exp_date) }}</p>
                            </div>
                        </div>

                        {{-- Info Petani Lokal Kuningan --}}
                        <div class="rounded-xl bg-beras-kartu p-3.5 border border-padi/10 text-xs space-y-1">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-aren">Pemasok Petani Lokal Kuningan</p>
                            <p class="font-bold text-padi text-sm">{{ $batch->supplier?->name }}</p>
                            <p class="text-[#4D5E52]">{{ $batch->supplier?->village }} &bull; Komoditas: {{ $batch->supplier?->commodity }}</p>
                        </div>

                        {{-- Stiker Label Kemasan QR Code SVG (simplesoftwareio/simple-qrcode) --}}
                        <div class="print-only-sticker qr-sticker-frame rounded-2xl p-4 flex items-center gap-4">
                            <div class="p-1.5 bg-white rounded-xl border border-padi/15 shrink-0">
                                {!! $qrSvg !!}
                            </div>
                            <div class="space-y-1 text-xs min-w-0">
                                <p class="font-serif-brand text-base font-bold text-padi">Dapur Ema Intan</p>
                                <p class="font-bold text-aren leading-snug">{{ $batch->product?->name }}</p>
                                <p class="text-[#4D5E52] tabular-nums">Batch: <strong class="text-padi">{{ $batch->batch_code }}</strong></p>
                                <p class="text-[#4D5E52]">Baik s.d.: <strong class="text-padi">{{ \App\Support\ProductCatalogMeta::tanggalIndo($batch->exp_date) }}</strong></p>
                                <p class="text-[10px] text-sawah font-semibold">Pindai untuk jejak petani Kuningan</p>
                            </div>
                        </div>

                        <div class="no-print flex flex-col sm:flex-row gap-3 pt-1">
                            <button type="button" onclick="window.print()" class="flex-1 btn-forest py-3 rounded-xl text-sm inline-flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                                Cetak Label Stiker
                            </button>
                            <a href="{{ route('catalog.index', ['reorder' => $batch->batch_code]) }}" class="flex-1 btn-gold py-3 rounded-xl text-sm inline-flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                                Pesan Ulang 1 Klik
                            </a>
                        </div>
                    </article>
                </div>

                {{-- Right Column: Timeline 4 Tahap & Cerita Kuliner Sunda --}}
                <div class="lg:col-span-7 space-y-6">
                    <article class="warm-card rounded-2xl p-6 sm:p-7">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-sawah">Ketertelusuran Bahan Baku</p>
                        <h2 class="font-serif-brand text-2xl sm:text-3xl font-bold text-padi mt-0.5 mb-6">Jejak dari Sawah ke Meja Anda</h2>
                        <ol class="relative border-l-2 border-sawah/35 ml-3 pl-7 space-y-6">
                            @foreach($timeline as $step)
                                @php $isLast = $loop->last; @endphp
                                <li class="relative">
                                    <span class="absolute -left-[41px] top-0 w-7 h-7 rounded-full {{ $isLast ? 'bg-emas border-padi text-padi' : 'bg-padi border-beras text-beras' }} border-2 flex items-center justify-center text-xs font-extrabold shadow-sm">
                                        {{ $step['step'] }}
                                    </span>
                                    <h3 class="text-base font-bold text-padi">{{ $step['title'] }}</h3>
                                    <p class="text-xs font-semibold text-sawah mt-0.5">{{ $step['meta'] }}</p>
                                    <p class="text-sm text-[#4D5E52] leading-relaxed mt-1">{{ $step['desc'] }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </article>

                    <article class="warm-card-cream rounded-2xl p-6 sm:p-7 border border-aren/20">
                        <svg class="w-8 h-8 text-emas/55 mb-2" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.17 17c.51 0 .98-.29 1.2-.74l1.42-2.84c.14-.28.21-.58.21-.89V8c0-.55-.45-1-1-1H5c-.55 0-1 .45-1 1v4c0 .55.45 1 1 1h2l-1.03 2.06c-.45.89.2 1.94 1.2 1.94zm10 0c.51 0 .98-.29 1.2-.74l1.42-2.84c.14-.28.21-.58.21-.89V8c0-.55-.45-1-1-1h-4c-.55 0-1 .45-1 1v4c0 .55.45 1 1 1h2l-1.03 2.06c-.45.89.2 1.94 1.2 1.94z"/></svg>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-aren">Cerita Kuliner Sunda</p>
                        <h3 class="font-serif-brand text-2xl font-bold text-padi mt-1">{{ $storyTitle }}</h3>
                        <p class="font-serif-brand italic text-base text-[#354639] leading-relaxed mt-3">&ldquo;{{ $storyBody }}&rdquo;</p>
                    </article>
                </div>
            </div>
        @endif
    </section>
@endsection
