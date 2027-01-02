@extends('layouts.admin')

@section('title', 'Admin: Master Pemasok & Generator Batch QR — Dapur Ema Intan')

@section('topbar')
    <header class="no-print bg-white/85 backdrop-blur-md border-b border-padi/10 px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30">
        <div>
            <h1 class="font-serif-brand text-2xl font-bold text-padi">Data Master Pemasok &amp; Generator Batch QR</h1>
            <p class="text-xs text-[#4D5E52]">Referensi {{ $suppliers->count() }} pemasok petani lokal &amp; pencetakan stiker traceability unik per batch</p>
        </div>
        <a href="{{ route('admin.dashboard.alias') }}" class="px-4 py-2 rounded-xl bg-beras-kartu border border-padi/15 text-padi text-xs font-bold hover:bg-emas/20">&larr; Kembali ke KPI &amp; BOM</a>
    </header>
@endsection

@section('content')
    @php
        $defaultSup = $suppliers->first(fn($s) => str_contains($s->name, 'Sindangbarang')) ?? $suppliers->first();
        $suppliersJson = $suppliers->map(fn($s) => [
            'id' => $s->id,
            'name' => $s->name,
            'village' => $s->village,
            'commodity' => $s->commodity,
            'phone' => $s->phone,
            'display' => "{$s->name} — {$s->commodity}",
        ])->values();
    @endphp

    <div class="p-4 sm:p-6 max-w-6xl mx-auto space-y-6">
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            {{-- Left Column: Master Pemasok Petani + CRUD --}}
            <section class="xl:col-span-7 warm-card rounded-2xl p-5 sm:p-6 space-y-4 no-print" aria-label="Tabel Data Master Pemasok">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-aren">Data Master Petani Lokal</p>
                        <h2 class="font-serif-brand text-2xl font-bold text-padi">{{ $suppliers->count() }} Pemasok &amp; Petani Lokal Kuningan</h2>
                    </div>
                    <button type="button" data-open-sup-modal class="btn-forest px-4 py-2 rounded-xl text-xs">+ Tambah Pemasok</button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse min-w-[540px]">
                        <thead>
                            <tr class="bg-padi text-beras text-xs uppercase tracking-wider">
                                <th class="py-2.5 px-3 text-center rounded-tl-xl w-10">No</th>
                                <th class="py-2.5 px-3 text-left">Pemasok</th>
                                <th class="py-2.5 px-3 text-left">Wilayah &amp; Kontak</th>
                                <th class="py-2.5 px-3 text-left">Komoditas Utama</th>
                                <th class="py-2.5 px-3 text-center rounded-tr-xl w-20">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="sup-table-body" class="divide-y divide-padi/10">
                            @foreach($suppliers as $i => $sup)
                                <tr class="{{ $i % 2 ? 'bg-beras/55' : 'bg-white' }}">
                                    <td class="py-2.5 px-3 text-center text-[#4D5E52] text-xs">{{ $i + 1 }}</td>
                                    <td class="py-2.5 px-3 font-bold text-padi text-xs">{{ $sup->name }}</td>
                                    <td class="py-2.5 px-3 text-xs text-[#4D5E52]">
                                        <p>{{ $sup->village }}</p>
                                        <p class="text-[11px] font-semibold text-sawah">{{ $sup->phone }}</p>
                                    </td>
                                    <td class="py-2.5 px-3 text-xs text-[#4D5E52]">{{ $sup->commodity }}</td>
                                    <td class="py-2.5 px-3 text-center">
                                        @if($sup->production_batches_count === 0)
                                            <form action="{{ route('admin.suppliers.destroy', $sup) }}" method="POST" onsubmit="return confirm('Hapus pemasok ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 rounded-lg bg-[#FEF2F2] text-[#B91C1C] text-[10px] font-bold hover:bg-[#FEE2E2]">Hapus</button>
                                            </form>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full bg-sawah/15 text-[#2B5924] text-[10px] font-bold">{{ $sup->production_batches_count }} Batch</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Right Column: Input Batch QR + Searchable Supplier Combobox --}}
            <section class="xl:col-span-5 warm-card rounded-2xl p-5 sm:p-6 space-y-4" aria-label="Generator Batch QR">
                <div class="no-print">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-sawah">Traceability Kemasan</p>
                    <h2 class="font-serif-brand text-2xl font-bold text-padi">Input Batch &amp; Stiker QR</h2>
                </div>

                <form action="{{ route('admin.batches.store') }}" method="POST" class="space-y-3.5 text-sm no-print">
                    @csrf
                    <div>
                        <label for="b-prod" class="text-xs font-bold text-padi block mb-1">Pilih Produk ({{ $products->count() }} SKU)</label>
                        <select id="b-prod" name="product_id" required class="w-full px-3 py-2.5 rounded-xl bg-beras border border-padi/15 text-sm">
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}" data-days="{{ $prod->shelf_days }}" {{ $prod->code === 'PKT' ? 'selected' : '' }}>
                                    {{ $prod->name }} ({{ $prod->shelf_label }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Searchable Combobox Pemasok Bahan Utama + Tombol Popup "+ Tambah Pemasok" --}}
                    <div class="relative">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <label for="b-sup-input" class="text-xs font-bold text-padi">Pemasok Bahan Utama</label>
                            <button type="button" data-open-sup-modal class="text-[11px] font-extrabold text-sawah hover:text-padi underline">
                                + Tambah Pemasok
                            </button>
                        </div>

                        <input type="hidden" id="b-sup-id" name="supplier_id" value="{{ $defaultSup?->id }}">
                        <input id="b-sup-input" name="supplier_input" type="text" autocomplete="off" required
                               value="{{ $defaultSup ? $defaultSup->name : '' }}"
                               placeholder="Ketik nama pemasok atau pilih dari daftar..."
                               class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm text-padi font-medium focus:outline-none focus:ring-2 focus:ring-emas/55">
                        <p id="b-sup-hint" class="text-[11px] text-[#4D5E52] mt-1 leading-snug">
                            @if($defaultSup)
                                Terpilih: <strong class="text-padi">{{ $defaultSup->name }}</strong> &bull; {{ $defaultSup->commodity }}
                            @else
                                Ketik untuk mencari pemasok yang ada atau tambahkan pemasok baru.
                            @endif
                        </p>
                        @error('supplier_input')
                            <p class="text-xs font-semibold text-[#B91C1C] mt-1">{{ $message }}</p>
                        @enderror

                        {{-- Autocomplete Dropdown Panel --}}
                        <div id="b-sup-dropdown" class="hidden absolute z-30 left-0 right-0 mt-1 max-h-60 overflow-y-auto slim-scroll bg-white border border-padi/20 rounded-2xl shadow-xl divide-y divide-padi/10"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="b-date" class="text-xs font-bold text-padi block mb-1">Tanggal Produksi</label>
                            <input id="b-date" name="prod_date" type="date" value="2026-06-20" required class="w-full px-3 py-2.5 rounded-xl bg-beras border border-padi/15 text-sm">
                        </div>
                        <div>
                            <label for="b-exp" class="text-xs font-bold text-padi block mb-1">Kedaluwarsa Otomatis</label>
                            <input id="b-exp" type="text" readonly class="w-full px-3 py-2.5 rounded-xl bg-[#FEF9EC] border border-emas/45 text-sm font-bold text-[#6F4B0C]">
                        </div>
                    </div>

                    {{-- Bagian Lipat / Collapsible Opsional: Kustomisasi Paspor Digital --}}
                    <details id="create-passport-details" class="rounded-2xl bg-beras border border-padi/15 overflow-hidden group">
                        <summary class="cursor-pointer select-none list-none px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs font-bold text-padi hover:bg-beras-kartu/70 transition-colors">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-sawah shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                <span>Kustomisasi Deskripsi Hasil Scan QR <span class="font-medium text-[#4D5E52]">(Opsional)</span></span>
                            </span>
                            <svg class="w-4 h-4 text-[#4D5E52] transition-transform group-open:rotate-180 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
                        </summary>
                        <div class="px-3.5 pb-3.5 pt-2.5 border-t border-padi/10 bg-white space-y-2.5 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[11px] text-[#4D5E52] leading-snug">Kosongkan bila ingin memakai profil bawaan produk secara otomatis.</p>
                                <button type="button" id="btn-autofill-create-passport" class="shrink-0 px-2.5 py-1 rounded-lg bg-beras-kartu border border-padi/15 text-[10.5px] font-bold text-padi hover:bg-emas/20">
                                    Isi Default Produk
                                </button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <div>
                                    <label for="c-status-mutu" class="block text-[10.5px] font-bold text-padi mb-0.5">Status Mutu</label>
                                    <input id="c-status-mutu" name="passport[status_mutu]" type="text" placeholder="Lulus Uji Dapur • Tanpa Pengawet" class="w-full px-2.5 py-2 rounded-lg bg-beras border border-padi/15 text-xs">
                                </div>
                                <div>
                                    <label for="c-kemasan" class="block text-[10.5px] font-bold text-padi mb-0.5">Kemasan &amp; Berat Bersih</label>
                                    <input id="c-kemasan" name="passport[kemasan]" type="text" placeholder="Contoh: Besek isi ±25 bungkus" class="w-full px-2.5 py-2 rounded-lg bg-beras border border-padi/15 text-xs">
                                </div>
                            </div>
                            <div>
                                <label for="c-bentuk" class="block text-[10.5px] font-bold text-padi mb-0.5">Bentuk &amp; Tampilan Fisik Produk</label>
                                <textarea id="c-bentuk" name="passport[bentuk]" rows="2" class="w-full px-2.5 py-2 rounded-lg bg-beras border border-padi/15 text-xs" placeholder="Ciri bentuk fisik & tampilan produk..."></textarea>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <div>
                                    <label for="c-tekstur" class="block text-[10.5px] font-bold text-padi mb-0.5">Tekstur</label>
                                    <textarea id="c-tekstur" name="passport[tekstur]" rows="2" class="w-full px-2.5 py-2 rounded-lg bg-beras border border-padi/15 text-xs" placeholder="Tekstur..."></textarea>
                                </div>
                                <div>
                                    <label for="c-aroma" class="block text-[10.5px] font-bold text-padi mb-0.5">Aroma</label>
                                    <textarea id="c-aroma" name="passport[aroma]" rows="2" class="w-full px-2.5 py-2 rounded-lg bg-beras border border-padi/15 text-xs" placeholder="Aroma..."></textarea>
                                </div>
                                <div>
                                    <label for="c-rasa" class="block text-[10.5px] font-bold text-padi mb-0.5">Cita Rasa</label>
                                    <textarea id="c-rasa" name="passport[rasa]" rows="2" class="w-full px-2.5 py-2 rounded-lg bg-beras border border-padi/15 text-xs" placeholder="Profil rasa..."></textarea>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <div>
                                    <label for="c-deskripsi" class="block text-[10.5px] font-bold text-padi mb-0.5">Deskripsi / Cerita Kuliner</label>
                                    <textarea id="c-deskripsi" name="passport[deskripsi]" rows="2" class="w-full px-2.5 py-2 rounded-lg bg-beras border border-padi/15 text-xs" placeholder="Cerita produk khas Sunda Kuningan..."></textarea>
                                </div>
                                <div>
                                    <label for="c-proses" class="block text-[10.5px] font-bold text-padi mb-0.5">Proses Produksi Higienis</label>
                                    <textarea id="c-proses" name="passport[proses]" rows="2" class="w-full px-2.5 py-2 rounded-lg bg-beras border border-padi/15 text-xs" placeholder="Ringkasan pengolahan higienis..."></textarea>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <div>
                                    <label for="c-penyimpanan" class="block text-[10.5px] font-bold text-padi mb-0.5">Panduan Penyimpanan</label>
                                    <textarea id="c-penyimpanan" name="passport[penyimpanan]" rows="2" class="w-full px-2.5 py-2 rounded-lg bg-beras border border-padi/15 text-xs" placeholder="Cara simpan terbaik..."></textarea>
                                </div>
                                <div>
                                    <label for="c-penyajian" class="block text-[10.5px] font-bold text-padi mb-0.5">Saran Penyajian Terbaik</label>
                                    <textarea id="c-penyajian" name="passport[penyajian]" rows="2" class="w-full px-2.5 py-2 rounded-lg bg-beras border border-padi/15 text-xs" placeholder="Cara penyajian terbaik..."></textarea>
                                </div>
                            </div>
                            <div>
                                <label for="c-catatan" class="block text-[10.5px] font-bold text-padi mb-0.5">Catatan Tambahan Bahan Baku / Asal Petani (Opsional)</label>
                                <textarea id="c-catatan" name="passport[catatan_bahan]" rows="2" class="w-full px-2.5 py-2 rounded-lg bg-beras border border-padi/15 text-xs" placeholder="Contoh: Ketan panen musim kemarau dari lahan Blok Sawah Girang..."></textarea>
                            </div>
                        </div>
                    </details>

                    <button type="submit" class="w-full btn-gold py-2.5 rounded-xl text-sm font-extrabold">
                        + Simpan Batch &amp; Buat QR Code SVG
                    </button>
                </form>

                {{-- Printable Label Sticker SVG --}}
                @if($previewBatch)
                    <div class="print-only-sticker qr-sticker-frame rounded-2xl p-4 flex items-center gap-4">
                        <div class="p-1.5 bg-white rounded-xl border border-padi/15 shrink-0">
                            {!! $previewQrSvg !!}
                        </div>
                        <div class="space-y-1 text-xs min-w-0">
                            <p class="font-serif-brand font-bold text-padi text-base">Dapur Ema Intan</p>
                            <p class="font-bold text-aren leading-snug">{{ $previewBatch->product?->name }}</p>
                            <p class="text-[#4D5E52] tabular-nums">Batch: <strong class="text-padi">{{ $previewBatch->batch_code }}</strong></p>
                            <p class="text-[11px] text-[#4D5E52]">{{ $previewBatch->supplier?->name }}</p>
                            <p class="text-[11px] font-bold text-sawah">Baik s.d.: {{ \App\Support\ProductCatalogMeta::tanggalIndo($previewBatch->exp_date) }}</p>
                            <p class="text-[9.5px] text-[#4D5E52] break-all no-print">QR: {{ $previewVerifyUrl }}</p>
                        </div>
                    </div>

                    <div class="no-print space-y-2">
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('trace.verify', ['batch_code' => $previewBatch->batch_code]) }}"
                               class="flex-1 btn-forest py-2.5 px-4 rounded-full text-xs font-extrabold text-center inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                                <span>Hasil Scan QR &rarr;</span>
                            </a>
                            <a href="{{ route('trace.show', ['batch_code' => $previewBatch->batch_code]) }}" target="_blank" rel="noopener"
                               class="flex-1 btn-gold py-2.5 px-4 rounded-full text-xs font-extrabold text-center inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                                <span>Buka Halaman Publik &rarr;</span>
                            </a>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" data-open-edit-qr="{{ $previewBatch->id }}"
                                    class="flex-1 py-2 px-3 rounded-xl bg-beras-kartu border border-padi/20 text-padi text-xs font-extrabold hover:bg-emas/20 inline-flex items-center justify-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-aren" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                <span>Edit Isi Scan QR</span>
                            </button>
                            <button type="button" onclick="window.print()" class="py-2 px-4 rounded-xl bg-white border border-padi/20 text-padi text-xs font-bold hover:bg-beras-kartu inline-flex items-center justify-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-sawah" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                                <span>Cetak Stiker</span>
                            </button>
                        </div>
                    </div>
                @endif
            </section>
        </div>

        {{-- Arsip Batch Produksi --}}
        <section class="warm-card rounded-2xl p-5 sm:p-6 no-print" aria-label="Daftar Batch Produksi">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-sawah">Arsip Traceability</p>
                    <h2 class="font-serif-brand text-2xl font-bold text-padi">Batch Produksi Terdaftar</h2>
                </div>
                <span class="text-xs font-bold text-padi bg-beras-kartu px-3 py-1 rounded-full border border-padi/12">{{ $batches->count() }} Batch</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse min-w-[680px]">
                    <thead>
                        <tr class="bg-padi text-beras text-xs uppercase tracking-wider">
                            <th class="py-2.5 px-3 text-left rounded-tl-xl">Kode Batch</th>
                            <th class="py-2.5 px-3 text-left">Produk</th>
                            <th class="py-2.5 px-3 text-left">Pemasok Lokal</th>
                            <th class="py-2.5 px-3 text-left">Produksi</th>
                            <th class="py-2.5 px-3 text-left">Kedaluwarsa</th>
                            <th class="py-2.5 px-3 text-center rounded-tr-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-padi/10 tabular-nums">
                        @foreach($batches as $b)
                            @php
                                $hasCustomPassport = ! empty(array_filter(is_array($b->passport_data) ? $b->passport_data : [], fn ($v) => trim((string) $v) !== ''));
                            @endphp
                            <tr class="hover:bg-beras/60">
                                <td class="py-2.5 px-3 font-extrabold text-padi text-xs whitespace-nowrap">
                                    <span>{{ $b->batch_code }}</span>
                                    @if($hasCustomPassport)
                                        <span class="ml-1 inline-flex items-center px-1.5 py-0.5 rounded-full bg-[#FEF9EC] border border-emas/45 text-[#8A5A0A] text-[9.5px] font-bold">Kustom</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-xs font-semibold text-padi">{{ $b->product?->name }}</td>
                                <td class="py-2.5 px-3 text-xs text-[#4D5E52]">{{ $b->supplier?->name }}</td>
                                <td class="py-2.5 px-3 text-xs whitespace-nowrap">{{ \App\Support\ProductCatalogMeta::tanggalIndo($b->prod_date) }}</td>
                                <td class="py-2.5 px-3 text-xs font-bold text-[#8A5A0A] whitespace-nowrap">{{ \App\Support\ProductCatalogMeta::tanggalIndo($b->exp_date) }}</td>
                                <td class="py-2.5 px-3 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('trace.verify', ['batch_code' => $b->batch_code]) }}"
                                           class="px-2.5 py-1 rounded-full bg-padi text-beras text-[11px] font-bold hover:bg-padi-hutan">
                                            Hasil Scan QR &rarr;
                                        </a>
                                        <a href="{{ route('trace.show', ['batch_code' => $b->batch_code]) }}" target="_blank" rel="noopener"
                                           class="px-2.5 py-1 rounded-full bg-emas text-padi text-[11px] font-extrabold hover:bg-emas-hover">
                                            Publik &rarr;
                                        </a>
                                        <button type="button" data-open-edit-qr="{{ $b->id }}"
                                                class="px-2.5 py-1 rounded-lg bg-[#FEF9EC] border border-emas/55 text-[#6F4B0C] text-[11px] font-extrabold hover:bg-emas/25">
                                            Edit Isi QR
                                        </button>
                                        <a href="{{ route('admin.suppliers_qr', ['preview' => $b->batch_code]) }}"
                                           class="px-2.5 py-1 rounded-lg bg-beras-kartu border border-padi/15 text-padi text-[11px] font-bold hover:bg-emas/20">
                                            Cetak Stiker
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- Modal Popup "+ Tambah Pemasok" --}}
    <div id="sup-modal-backdrop" class="hidden fixed inset-0 z-[80] bg-black/55 backdrop-blur-xs flex items-center justify-center p-4 no-print">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-padi text-beras px-5 py-4 flex items-center justify-between">
                <div>
                    <h3 class="font-serif-brand text-xl font-bold">Tambah Pemasok Baru</h3>
                    <p class="text-[11px] text-[#DCE6CF]">Tersimpan ke database &amp; langsung terpilih di form batch</p>
                </div>
                <button type="button" id="sup-modal-close" class="p-2 rounded-lg hover:bg-white/15" aria-label="Tutup">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <form id="sup-modal-form" class="p-5 space-y-3.5">
                <div>
                    <label for="m-sup-name" class="text-xs font-bold text-padi block mb-1">Nama Pemasok *</label>
                    <input id="m-sup-name" type="text" required class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm" placeholder="Contoh: Kelompok Tani Maleber">
                </div>
                <div>
                    <label for="m-sup-village" class="text-xs font-bold text-padi block mb-1">Asal Desa / Lokasi *</label>
                    <input id="m-sup-village" type="text" required class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm" placeholder="Contoh: Desa Maleber, Kab. Kuningan">
                </div>
                <div>
                    <label for="m-sup-commodity" class="text-xs font-bold text-padi block mb-1">Komoditas *</label>
                    <input id="m-sup-commodity" type="text" required class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm" placeholder="Contoh: Beras ketan putih & daun jambu">
                </div>
                <div>
                    <label for="m-sup-phone" class="text-xs font-bold text-padi block mb-1">No. Kontak (Opsional)</label>
                    <input id="m-sup-phone" type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm" placeholder="Contoh: 0812xxxxxxxx">
                </div>
                <p id="sup-modal-err" class="hidden text-xs font-semibold text-[#B91C1C]"></p>
                <div class="flex gap-2.5 pt-2">
                    <button type="button" id="sup-modal-cancel" class="flex-1 py-2.5 rounded-xl bg-beras-kartu text-padi text-xs font-bold">Batal</button>
                    <button type="submit" id="sup-modal-submit" class="flex-1 btn-gold py-2.5 rounded-xl text-xs font-extrabold">Simpan &amp; Pilih</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Popup "Edit Isi Paspor Digital QR" --}}
    <div id="edit-qr-backdrop" class="hidden fixed inset-0 z-[85] bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 no-print">
        <div class="w-full max-w-2xl max-h-[92vh] bg-beras rounded-3xl shadow-2xl border border-padi/15 overflow-hidden flex flex-col">
            {{-- Header Hijau Padi --}}
            <div class="bg-padi text-beras px-5 py-4 flex items-start justify-between gap-3 shrink-0">
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#F2DC9F]">Paspor Digital Produk &bull; Editor Admin</p>
                    <h3 class="font-serif-brand text-xl font-bold leading-tight mt-0.5">Edit Isi QR &mdash; <span id="eq-batch-code" class="tabular-nums text-emas"></span></h3>
                    <p id="eq-product-name" class="text-xs text-[#DCE6CF] mt-0.5 truncate"></p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a id="eq-preview-link" href="#" target="_blank"
                       class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-beras text-[11px] font-bold">
                        Lihat Hasil Scan &nearr;
                    </a>
                    <button type="button" id="eq-close-btn" class="p-2 rounded-lg hover:bg-white/15" aria-label="Tutup Modal Edit QR">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
            </div>

            {{-- Body Scrollable --}}
            <form id="eq-form" method="POST" action="#" class="flex-1 flex flex-col overflow-hidden">
                @csrf
                @method('PUT')
                <div class="flex-1 overflow-y-auto slim-scroll p-4 sm:p-5 space-y-4 text-xs">
                    {{-- Bagian 1: Data Batch --}}
                    <div class="rounded-2xl bg-white border border-padi/12 p-4 space-y-3">
                        <div class="flex items-center gap-3 pb-3 border-b border-padi/10">
                            <img id="eq-photo" src="" alt="" class="hidden w-14 h-14 rounded-xl object-cover border border-padi/15 shrink-0 bg-beras">
                            <div class="min-w-0">
                                <p class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-aren">1. Identitas &amp; Data Batch</p>
                                <p id="eq-product-heading" class="text-sm font-bold text-padi truncate mt-0.5"></p>
                                <span id="eq-category-badge" class="inline-flex items-center mt-1 px-2 py-0.5 rounded-full bg-sawah/12 text-[#2B5924] text-[10px] font-bold border border-sawah/25"></span>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="eq-supplier" class="block font-bold text-padi mb-1">Pemasok Bahan Utama *</label>
                                <select id="eq-supplier" name="supplier_id" required class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/20 text-xs font-semibold text-padi">
                                    @foreach($suppliers as $sup)
                                        <option value="{{ $sup->id }}">{{ $sup->name }} &mdash; {{ $sup->village }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="eq-status-mutu" class="block font-bold text-padi mb-1">Status Mutu</label>
                                <input id="eq-status-mutu" name="passport[status_mutu]" type="text"
                                       class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/20 text-xs font-semibold text-padi"
                                       placeholder="Lulus Uji Dapur • Tanpa Pengawet">
                            </div>
                            <div>
                                <label for="eq-prod-date" class="block font-bold text-padi mb-1">Tanggal Produksi *</label>
                                <input id="eq-prod-date" name="prod_date" type="date" required
                                       class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/20 text-xs font-semibold text-padi tabular-nums">
                            </div>
                            <div>
                                <label for="eq-exp-date" class="block font-bold text-[#8A5A0A] mb-1">Batas Aman Konsumsi (exp_date) *</label>
                                <input id="eq-exp-date" name="exp_date" type="date" required
                                       class="w-full px-3 py-2 rounded-xl bg-[#FEF9EC] border border-emas/55 text-xs font-bold text-[#6F4B0C] tabular-nums">
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 2: Konten Paspor Digital --}}
                    <div class="rounded-2xl bg-white border border-padi/12 p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-[10.5px] font-extrabold uppercase tracking-[0.14em] text-sawah">2. Konten Paspor Digital (Hasil Scan QR)</p>
                            <button type="button" id="eq-reset-default" class="px-2.5 py-1 rounded-lg bg-beras-kartu border border-padi/15 text-[10.5px] font-bold text-padi hover:bg-emas/20">
                                Isi Ulang Default Produk
                            </button>
                        </div>

                        <div>
                            <label for="eq-kemasan" class="block font-bold text-padi mb-1">Kemasan &amp; Berat Bersih</label>
                            <input id="eq-kemasan" name="passport[kemasan]" type="text"
                                   class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/20 text-xs text-padi">
                        </div>

                        <div>
                            <label for="eq-bentuk" class="block font-bold text-padi mb-1">Bentuk &amp; Tampilan Fisik Produk</label>
                            <textarea id="eq-bentuk" name="passport[bentuk]" rows="2"
                                      class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/20 text-xs text-padi leading-relaxed"></textarea>
                        </div>

                        <div class="rounded-xl bg-beras/70 border border-padi/10 p-3 space-y-2">
                            <p class="text-[10.5px] font-bold text-padi">Tekstur, Aroma &amp; Profil Cita Rasa</p>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                <div>
                                    <label for="eq-tekstur" class="block text-[10.5px] font-semibold text-[#4D5E52] mb-1">Tekstur</label>
                                    <textarea id="eq-tekstur" name="passport[tekstur]" rows="3"
                                              class="w-full px-2.5 py-2 rounded-xl bg-white border border-padi/15 text-xs text-padi leading-snug"></textarea>
                                </div>
                                <div>
                                    <label for="eq-aroma" class="block text-[10.5px] font-semibold text-[#4D5E52] mb-1">Aroma</label>
                                    <textarea id="eq-aroma" name="passport[aroma]" rows="3"
                                              class="w-full px-2.5 py-2 rounded-xl bg-white border border-padi/15 text-xs text-padi leading-snug"></textarea>
                                </div>
                                <div>
                                    <label for="eq-rasa" class="block text-[10.5px] font-semibold text-[#4D5E52] mb-1">Profil Cita Rasa</label>
                                    <textarea id="eq-rasa" name="passport[rasa]" rows="3"
                                              class="w-full px-2.5 py-2 rounded-xl bg-white border border-padi/15 text-xs text-padi leading-snug"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="eq-deskripsi" class="block font-bold text-padi mb-1">Deskripsi / Cerita Kuliner</label>
                                <textarea id="eq-deskripsi" name="passport[deskripsi]" rows="3"
                                          class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/20 text-xs text-padi leading-relaxed"></textarea>
                            </div>
                            <div>
                                <label for="eq-proses" class="block font-bold text-padi mb-1">Proses Produksi Higienis</label>
                                <textarea id="eq-proses" name="passport[proses]" rows="3"
                                          class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/20 text-xs text-padi leading-relaxed"></textarea>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="eq-penyimpanan" class="block font-bold text-padi mb-1">Panduan Penyimpanan</label>
                                <textarea id="eq-penyimpanan" name="passport[penyimpanan]" rows="3"
                                          class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/20 text-xs text-padi leading-relaxed"></textarea>
                            </div>
                            <div>
                                <label for="eq-penyajian" class="block font-bold text-padi mb-1">Saran Penyajian Terbaik</label>
                                <textarea id="eq-penyajian" name="passport[penyajian]" rows="3"
                                          class="w-full px-3 py-2 rounded-xl bg-beras border border-padi/20 text-xs text-padi leading-relaxed"></textarea>
                            </div>
                        </div>

                        <div>
                            <label for="eq-catatan" class="block font-bold text-padi mb-1">Catatan Tambahan Bahan Baku / Asal Petani <span class="font-normal text-[#4D5E52]">(Opsional)</span></label>
                            <textarea id="eq-catatan" name="passport[catatan_bahan]" rows="2"
                                      class="w-full px-3 py-2 rounded-xl bg-[#FEF9EC]/60 border border-emas/40 text-xs text-padi leading-relaxed"
                                      placeholder="Opsional: catatan panen khusus, nomor lot bahan baku, atau pesan dari petani lokal..."></textarea>
                        </div>
                    </div>
                </div>

                {{-- Footer Sticky --}}
                <div class="bg-white border-t border-padi/12 px-5 py-3.5 flex flex-wrap items-center justify-end gap-2.5 shrink-0">
                    <button type="button" id="eq-cancel-btn" class="px-4 py-2.5 rounded-xl bg-beras-kartu border border-padi/15 text-padi text-xs font-bold hover:bg-padi/10">
                        Batal
                    </button>
                    <button type="submit" class="btn-gold px-5 py-2.5 rounded-xl text-xs font-extrabold">
                        Simpan Perubahan Isi QR
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const suppliers = @json($suppliersJson);
        const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || "";
        const STORE_URL = @json(route('admin.suppliers.store'));

        const supInput = document.getElementById("b-sup-input");
        const supId = document.getElementById("b-sup-id");
        const supHint = document.getElementById("b-sup-hint");
        const dropdown = document.getElementById("b-sup-dropdown");

        function renderDropdown(filterText) {
            const q = (filterText || "").trim().toLowerCase();
            const matches = suppliers.filter(s =>
                !q || s.name.toLowerCase().includes(q) || s.commodity.toLowerCase().includes(q) || s.village.toLowerCase().includes(q)
            );
            dropdown.innerHTML = "";

            if (!matches.length) {
                const info = document.createElement("div");
                info.className = "p-3 text-xs text-[#4D5E52] space-y-2";
                const msg = document.createElement("p");
                msg.textContent = `Tidak ditemukan. "${filterText}" akan disimpan sebagai pemasok baru.`;
                const quickAdd = document.createElement("button");
                quickAdd.type = "button";
                quickAdd.className = "text-xs font-extrabold text-sawah underline";
                quickAdd.textContent = "+ Lengkapi data lewat Popup";
                quickAdd.addEventListener("click", () => {
                    dropdown.classList.add("hidden");
                    document.getElementById("m-sup-name").value = filterText;
                    openSupModal();
                });
                info.append(msg, quickAdd);
                dropdown.appendChild(info);
                dropdown.classList.remove("hidden");
                return;
            }

            matches.forEach(s => {
                const btn = document.createElement("button");
                btn.type = "button";
                btn.className = "w-full text-left px-3.5 py-2.5 hover:bg-beras transition-colors";
                const nameEl = document.createElement("p");
                nameEl.className = "text-xs font-bold text-padi";
                nameEl.textContent = s.name;
                const metaEl = document.createElement("p");
                metaEl.className = "text-[11px] text-[#4D5E52] leading-snug";
                metaEl.textContent = `${s.commodity} • ${s.village}`;
                btn.append(nameEl, metaEl);
                btn.addEventListener("mousedown", (e) => {
                    e.preventDefault();
                    selectSupplier(s);
                });
                dropdown.appendChild(btn);
            });
            dropdown.classList.remove("hidden");
        }

        function selectSupplier(s) {
            supId.value = String(s.id);
            supInput.value = s.name;
            supHint.innerHTML = "";
            const lbl = document.createTextNode("Terpilih: ");
            const strong = document.createElement("strong");
            strong.className = "text-padi";
            strong.textContent = s.name;
            const com = document.createTextNode(` • ${s.commodity}`);
            supHint.append(lbl, strong, com);
            dropdown.classList.add("hidden");
        }

        supInput.addEventListener("focus", () => renderDropdown(supInput.value));
        supInput.addEventListener("input", () => {
            supId.value = "";
            supHint.textContent = supInput.value.trim()
                ? `Ketik untuk memilih, atau "${supInput.value.trim()}" akan disimpan sebagai pemasok baru.`
                : "Ketik untuk mencari pemasok yang ada atau tambahkan pemasok baru.";
            renderDropdown(supInput.value);
        });
        document.addEventListener("click", (e) => {
            if (!e.target.closest("#b-sup-input") && !e.target.closest("#b-sup-dropdown")) {
                dropdown.classList.add("hidden");
            }
        });

        // Popup Modal Add Supplier
        const modal = document.getElementById("sup-modal-backdrop");
        const mErr = document.getElementById("sup-modal-err");
        function openSupModal() { mErr.classList.add("hidden"); modal.classList.remove("hidden"); document.getElementById("m-sup-name").focus(); }
        function closeSupModal() { modal.classList.add("hidden"); }

        document.querySelectorAll("[data-open-sup-modal]").forEach(b => b.addEventListener("click", openSupModal));
        document.getElementById("sup-modal-close").addEventListener("click", closeSupModal);
        document.getElementById("sup-modal-cancel").addEventListener("click", closeSupModal);
        modal.addEventListener("click", (e) => { if (e.target === modal) closeSupModal(); });

        document.getElementById("sup-modal-form").addEventListener("submit", async (e) => {
            e.preventDefault();
            const submitBtn = document.getElementById("sup-modal-submit");
            submitBtn.disabled = true;
            submitBtn.textContent = "Menyimpan...";
            mErr.classList.add("hidden");

            try {
                const res = await fetch(STORE_URL, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": CSRF
                    },
                    body: JSON.stringify({
                        name: document.getElementById("m-sup-name").value.trim(),
                        village: document.getElementById("m-sup-village").value.trim(),
                        commodity: document.getElementById("m-sup-commodity").value.trim(),
                        phone: document.getElementById("m-sup-phone").value.trim(),
                    })
                });
                const data = await res.json();
                if (!res.ok) {
                    mErr.textContent = data.message || "Gagal menyimpan pemasok.";
                    mErr.classList.remove("hidden");
                    return;
                }
                const s = data.supplier;
                suppliers.push({ id: s.id, name: s.name, village: s.village, commodity: s.commodity, phone: s.phone, display: data.display });
                selectSupplier(s);

                // Append to master table dynamically
                const tbody = document.getElementById("sup-table-body");
                if (tbody) {
                    const tr = document.createElement("tr");
                    tr.className = "bg-[#F0F7EE]";
                    tr.innerHTML = `<td class="py-2.5 px-3 text-center text-[#4D5E52] text-xs">${tbody.children.length + 1}</td>
                        <td class="py-2.5 px-3 font-bold text-padi text-xs"></td>
                        <td class="py-2.5 px-3 text-xs text-[#4D5E52]"><p></p><p class="text-[11px] font-semibold text-sawah"></p></td>
                        <td class="py-2.5 px-3 text-xs text-[#4D5E52]"></td>
                        <td class="py-2.5 px-3 text-center"><span class="px-2 py-0.5 rounded-full bg-sawah/15 text-[#2B5924] text-[10px] font-bold">Baru</span></td>`;
                    tr.children[1].textContent = s.name;
                    tr.children[2].children[0].textContent = s.village;
                    tr.children[2].children[1].textContent = s.phone || "-";
                    tr.children[3].textContent = s.commodity;
                    tbody.appendChild(tr);
                }

                e.target.reset();
                closeSupModal();
            } catch (err) {
                mErr.textContent = "Terjadi kesalahan koneksi saat menyimpan pemasok.";
                mErr.classList.remove("hidden");
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = "Simpan & Pilih";
            }
        });

        // Auto-calc expiration date
        const months = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
        const prodSel = document.getElementById("b-prod");
        const dateInp = document.getElementById("b-date");
        const expInp = document.getElementById("b-exp");

        function calcExp() {
            const opt = prodSel.options[prodSel.selectedIndex];
            const days = Number(opt?.dataset?.days || 1);
            const dv = dateInp.value;
            if (!dv) return;
            const [y, m, d] = dv.split("-").map(Number);
            const dt = new Date(y, m - 1, d);
            dt.setDate(dt.getDate() + Math.max(1, days));
            expInp.value = `${dt.getDate()} ${months[dt.getMonth()]} ${dt.getFullYear()}`;
        }

        prodSel?.addEventListener("change", calcExp);
        dateInp?.addEventListener("change", calcExp);
        calcExp();

        // Auto-fill collapsible "Kustomisasi Deskripsi Hasil Scan QR (Opsional)" di form Tambah Batch
        const productDefaults = @json($productDefaults);
        const batchesEditData = @json($batchesEditData);

        document.getElementById("btn-autofill-create-passport")?.addEventListener("click", () => {
            const d = productDefaults[String(prodSel?.value || "")];
            if (!d) return;
            const map = {
                "c-status-mutu": d.status_mutu,
                "c-kemasan": d.kemasan,
                "c-bentuk": d.bentuk,
                "c-tekstur": d.tekstur,
                "c-aroma": d.aroma,
                "c-rasa": d.rasa,
                "c-deskripsi": d.deskripsi,
                "c-proses": d.proses,
                "c-penyimpanan": d.penyimpanan,
                "c-penyajian": d.penyajian,
                "c-catatan": d.catatan_bahan || ""
            };
            Object.entries(map).forEach(([elId, val]) => {
                const el = document.getElementById(elId);
                if (el) el.value = val || "";
            });
        });

        // Modal Edit Isi Paspor Digital QR
        const eqModal = document.getElementById("edit-qr-backdrop");
        const eqForm = document.getElementById("eq-form");
        let activeEditBatchId = null;

        function fillEditModal(data) {
            document.getElementById("eq-batch-code").textContent = data.batch_code || "";
            document.getElementById("eq-product-name").textContent = data.product_name || "";
            document.getElementById("eq-product-heading").textContent = `${data.product_name || ""}${data.product_code ? " (" + data.product_code + ")" : ""}`;
            const catEl = document.getElementById("eq-category-badge");
            if (catEl) {
                catEl.textContent = data.category_name || "Kuliner Dapur Ema Intan";
            }
            const photoEl = document.getElementById("eq-photo");
            if (photoEl) {
                if (data.photo_url) {
                    photoEl.src = data.photo_url;
                    photoEl.alt = data.product_name || "Foto produk";
                    photoEl.classList.remove("hidden");
                } else {
                    photoEl.classList.add("hidden");
                }
            }
            document.getElementById("eq-preview-link").href = data.verify_url || "#";
            eqForm.action = data.update_url || "#";

            document.getElementById("eq-supplier").value = String(data.supplier_id || "");
            document.getElementById("eq-prod-date").value = data.prod_date || "";
            document.getElementById("eq-exp-date").value = data.exp_date || "";

            document.getElementById("eq-status-mutu").value = data.status_mutu || "";
            document.getElementById("eq-kemasan").value = data.kemasan || "";
            document.getElementById("eq-bentuk").value = data.bentuk || "";
            document.getElementById("eq-tekstur").value = data.tekstur || "";
            document.getElementById("eq-aroma").value = data.aroma || "";
            document.getElementById("eq-rasa").value = data.rasa || "";
            document.getElementById("eq-deskripsi").value = data.deskripsi || "";
            document.getElementById("eq-proses").value = data.proses || "";
            document.getElementById("eq-penyimpanan").value = data.penyimpanan || "";
            document.getElementById("eq-penyajian").value = data.penyajian || "";
            document.getElementById("eq-catatan").value = data.catatan_bahan || "";
        }

        function openEditQrModal(batchId) {
            const data = batchesEditData[String(batchId)];
            if (!data) return;
            activeEditBatchId = String(batchId);
            fillEditModal(data);
            eqModal.classList.remove("hidden");
            document.body.classList.add("overflow-hidden");
        }

        function closeEditQrModal() {
            eqModal.classList.add("hidden");
            document.body.classList.remove("overflow-hidden");
            activeEditBatchId = null;
        }

        document.addEventListener("click", (e) => {
            const btn = e.target.closest("[data-open-edit-qr]");
            if (btn) {
                openEditQrModal(btn.getAttribute("data-open-edit-qr"));
            }
        });

        document.getElementById("eq-close-btn")?.addEventListener("click", closeEditQrModal);
        document.getElementById("eq-cancel-btn")?.addEventListener("click", closeEditQrModal);
        eqModal?.addEventListener("click", (e) => {
            if (e.target === eqModal) closeEditQrModal();
        });
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && eqModal && !eqModal.classList.contains("hidden")) {
                closeEditQrModal();
            }
        });

        document.getElementById("eq-reset-default")?.addEventListener("click", () => {
            if (!activeEditBatchId) return;
            const current = batchesEditData[activeEditBatchId];
            if (!current) return;
            const d = productDefaults[String(current.product_id || "")];
            if (!d) return;
            document.getElementById("eq-status-mutu").value = d.status_mutu || "";
            document.getElementById("eq-kemasan").value = d.kemasan || "";
            document.getElementById("eq-bentuk").value = d.bentuk || "";
            document.getElementById("eq-tekstur").value = d.tekstur || "";
            document.getElementById("eq-aroma").value = d.aroma || "";
            document.getElementById("eq-rasa").value = d.rasa || "";
            document.getElementById("eq-deskripsi").value = d.deskripsi || "";
            document.getElementById("eq-proses").value = d.proses || "";
            document.getElementById("eq-penyimpanan").value = d.penyimpanan || "";
            document.getElementById("eq-penyajian").value = d.penyajian || "";
            document.getElementById("eq-catatan").value = "";
        });

        // Auto-open modal bila datang dari tombol "Edit Isi" di halaman /verifikasi/{batch_code}
        const editCodeParam = new URLSearchParams(window.location.search).get("edit");
        if (editCodeParam) {
            const needle = editCodeParam.trim().toUpperCase();
            const found = Object.values(batchesEditData).find(item => (item.batch_code || "").toUpperCase() === needle);
            if (found) {
                openEditQrModal(found.id);
            }
        }
    })();
</script>
@endpush
