@extends('layouts.admin')

@section('title', 'KPI, BOM & HPP — Admin Dapur Ema Intan')

@section('topbar')
    <header class="bg-white/85 backdrop-blur-md border-b border-padi/10 px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30">
        <div>
            <h1 class="font-serif-brand text-2xl font-bold text-padi">KPI, BOM &amp; HPP</h1>
            <p class="text-xs text-[#4D5E52]">Ringkasan kinerja operasional &amp; kalkulasi kebutuhan bahan baku otomatis</p>
        </div>
        <a href="{{ route('admin.margin_alerts') }}" class="btn-forest px-4 py-2 rounded-xl text-xs">Cek AI Peringatan Margin &rarr;</a>
    </header>
@endsection

@section('content')
    <div class="p-4 sm:p-6 max-w-6xl mx-auto space-y-6">
        {{-- 4 Kartu KPI --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4" aria-label="KPI Operasional">
            <article class="warm-card rounded-2xl p-5 border-t-4 border-t-sawah">
                <p class="text-xs font-bold uppercase tracking-wider text-[#4D5E52]">Konflik Jadwal PO</p>
                <p class="text-3xl font-extrabold text-padi mt-1.5 tabular-nums">0,0%</p>
                <p class="text-xs font-semibold text-[#2B5924] mt-1">&darr; {{ $activeOrdersCount }} pesanan aktif terjadwal rapi</p>
            </article>
            <article class="warm-card rounded-2xl p-5 border-t-4 border-t-emas">
                <p class="text-xs font-bold uppercase tracking-wider text-[#4D5E52]">Waktu Respons AI</p>
                <p class="text-3xl font-extrabold text-padi mt-1.5 tabular-nums">&lt; 1 Menit</p>
                <p class="text-xs font-semibold text-[#8A5A0A] mt-1">&darr; Turun dari 45 menit</p>
            </article>
            <article class="warm-card rounded-2xl p-5 border-t-4 border-t-padi">
                <p class="text-xs font-bold uppercase tracking-wider text-[#4D5E52]">Akurasi BOM</p>
                <p class="text-3xl font-extrabold text-padi mt-1.5 tabular-nums">98,8%</p>
                <p class="text-xs font-semibold text-[#2B5924] mt-1">Selisih 1,2% (dari 14,5%)</p>
            </article>
            <article class="warm-card rounded-2xl p-5 border-t-4 border-t-aren">
                <p class="text-xs font-bold uppercase tracking-wider text-[#4D5E52]">Margin Kotor</p>
                <p class="text-3xl font-extrabold text-padi mt-1.5 tabular-nums">{{ \App\Support\ProductCatalogMeta::percent($bomGrossMargin) }}</p>
                <p class="text-xs font-semibold {{ $bomGrossMargin >= 25 ? 'text-[#2B5924]' : 'text-[#B91C1C]' }} mt-1">
                    {{ $bomGrossMargin >= 25 ? 'Stabil di atas target 25%' : 'Di bawah target minimum 25%' }}
                </p>
            </article>
        </section>

        {{-- Tabel BOM Otomatis --}}
        <section class="warm-card rounded-2xl p-5 sm:p-6" aria-label="Tabel BOM Otomatis">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-sawah">Bill of Materials Otomatis</p>
                    <div class="flex flex-wrap items-center gap-2.5 mt-0.5">
                        <h2 class="font-serif-brand text-2xl font-bold text-padi">Pesanan Terjadwal {{ $selectedDateLabel }}</h2>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sawah/15 text-[#2B5924] text-xs font-bold">
                            {{ $bomOrdersCount }} Pesanan PO pada {{ $selectedDateLabel }}
                        </span>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.dashboard.alias') }}" class="flex items-center gap-2 shrink-0">
                    <label for="date-filter" class="text-xs font-bold text-padi">Tanggal:</label>
                    <select id="date-filter" name="date" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-beras border border-padi/15 text-xs font-bold text-padi">
                        @forelse($availableDates as $d)
                            <option value="{{ $d }}" {{ $selectedDate === $d ? 'selected' : '' }}>
                                {{ \App\Support\ProductCatalogMeta::tanggalIndo($d) }}
                            </option>
                        @empty
                            <option value="{{ $selectedDate }}">{{ $selectedDateLabel }}</option>
                        @endforelse
                    </select>
                </form>
            </div>

            {{-- Ringkasan Cepat Tanggal Terpilih --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4 tabular-nums">
                <div class="rounded-xl bg-beras-kartu border border-padi/15 px-4 py-3">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#4D5E52]">Total Penjualan</p>
                    <p class="text-xl font-extrabold text-padi mt-0.5">{{ \App\Support\ProductCatalogMeta::rupiah($bomTotalSales) }}</p>
                    <p class="text-[11px] text-[#4D5E52] mt-0.5">{{ $bomOrdersCount }} Pesanan PO &bull; {{ count($bomAggregatedItems) }} Produk</p>
                </div>
                <div class="rounded-xl bg-beras border border-padi/15 px-4 py-3">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#4D5E52]">Estimasi Total HPP (Bahan Baku &amp; Konversi)</p>
                    <p class="text-xl font-extrabold text-padi mt-0.5">{{ \App\Support\ProductCatalogMeta::rupiah($bomTotalHpp) }}</p>
                    <p class="text-[11px] text-[#4D5E52] mt-0.5">Bahan Baku: {{ \App\Support\ProductCatalogMeta::rupiah($bomSubtotalBahan) }}</p>
                </div>
                <div class="rounded-xl {{ $bomGrossMargin >= 25 ? 'bg-[#F0F7EE] border-sawah/35' : 'bg-[#FEF2F2] border-[#B91C1C]/30' }} border px-4 py-3">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#4D5E52]">Estimasi Margin Kotor</p>
                    <div class="flex items-baseline gap-2 mt-0.5">
                        <p class="text-xl font-extrabold {{ $bomGrossMargin >= 25 ? 'text-[#2B5924]' : 'text-[#B91C1C]' }}">
                            {{ \App\Support\ProductCatalogMeta::percent($bomGrossMargin) }}
                        </p>
                        <span class="text-xs font-bold {{ $bomGrossMargin >= 25 ? 'text-[#2B5924]' : 'text-[#B91C1C]' }}">
                            ({{ \App\Support\ProductCatalogMeta::rupiah($bomGrossProfit) }})
                        </span>
                    </div>
                    <p class="text-[11px] {{ $bomGrossMargin >= 25 ? 'text-[#2B5924]' : 'text-[#B91C1C]' }} mt-0.5">
                        {{ $bomGrossMargin >= 25 ? 'Profit sehat di atas target 25%' : 'Margin di bawah target minimum 25%' }}
                    </p>
                </div>
            </div>

            {{-- Rincian Produk Terjadwal (Agregasi per Produk & Varian) --}}
            <details open class="rounded-xl bg-beras border border-padi/12 p-3.5 mb-5 group">
                <summary class="cursor-pointer list-none flex items-center justify-between gap-2 text-xs font-bold text-padi select-none">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emas"></span>
                        <span>Rincian Produk Terjadwal ({{ count($bomAggregatedItems) }} Item dari {{ $bomOrdersCount }} Pesanan PO)</span>
                    </span>
                    <span class="text-[11px] text-sawah font-semibold group-open:hidden">Tampilkan &darr;</span>
                    <span class="text-[11px] text-sawah font-semibold hidden group-open:inline">Sembunyikan &uarr;</span>
                </summary>

                @if(count($bomAggregatedItems) > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 mt-3 pt-3 border-t border-padi/10">
                        @foreach($bomAggregatedItems as $agg)
                            <div class="rounded-xl bg-white border border-padi/12 px-3.5 py-2.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-padi truncate">{{ $agg['name'] }}</p>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                        @if($agg['variant'])
                                            <span class="px-1.5 py-0.5 rounded bg-beras-kartu text-[10px] font-semibold text-aren">{{ $agg['variant'] }}</span>
                                        @endif
                                        <span class="text-[10px] font-semibold text-[#4D5E52]">
                                            {{ $agg['order_count'] }} Pesanan PO
                                        </span>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 tabular-nums">
                                    <p class="text-xs font-extrabold text-padi">{{ $agg['total_qty'] }} {{ $agg['unit'] }}</p>
                                    <p class="text-[11px] font-bold text-sawah">{{ \App\Support\ProductCatalogMeta::rupiah($agg['total_subtotal']) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-[#4D5E52] mt-3 pt-3 border-t border-padi/10">Belum ada pesanan aktif pada tanggal ini.</p>
                @endif
            </details>

            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse min-w-[720px]">
                    <thead>
                        <tr class="bg-padi text-beras text-xs uppercase tracking-wider">
                            <th class="py-2.5 px-3 text-center rounded-tl-xl w-10">No</th>
                            <th class="py-2.5 px-3 text-left">Komponen Bahan Baku / Kemasan</th>
                            <th class="py-2.5 px-3 text-center">Jumlah</th>
                            <th class="py-2.5 px-3 text-center">Satuan</th>
                            <th class="py-2.5 px-3 text-right">Harga Satuan</th>
                            <th class="py-2.5 px-3 text-right">Subtotal</th>
                            <th class="py-2.5 px-3 text-left rounded-tr-xl">Pemasok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-padi/10 tabular-nums">
                        @forelse($bomRows as $idx => $row)
                            @php $qtyFmt = rtrim(rtrim(number_format($row['qty'], 3, ',', '.'), '0'), ','); @endphp
                            <tr class="{{ $idx % 2 ? 'bg-beras/55' : 'bg-white' }}">
                                <td class="py-2.5 px-3 text-center text-[#4D5E52]">{{ $idx + 1 }}</td>
                                <td class="py-2.5 px-3 font-semibold text-padi">
                                    {{ $row['name'] }}
                                    @if(str_contains(strtolower($row['name']), 'ketan putih'))
                                        <span class="text-[10px] font-bold text-[#B91C1C]">(+22,2%)</span>
                                    @elseif(str_contains(strtolower($row['name']), 'gula merah'))
                                        <span class="text-[10px] font-bold text-[#B91C1C]">(+16,7%)</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-center">{{ $qtyFmt }}</td>
                                <td class="py-2.5 px-3 text-center text-[#4D5E52]">{{ $row['unit'] }}</td>
                                <td class="py-2.5 px-3 text-right">{{ \App\Support\ProductCatalogMeta::rupiah($row['unit_price']) }}</td>
                                <td class="py-2.5 px-3 text-right font-bold text-padi">{{ \App\Support\ProductCatalogMeta::rupiah($row['subtotal']) }}</td>
                                <td class="py-2.5 px-3 text-xs text-[#4D5E52]">{{ $row['supplier'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-6 text-center text-[#4D5E52]">Tidak ada pesanan aktif pada tanggal ini.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-beras font-semibold text-padi border-t-2 border-padi/20">
                            <td colspan="5" class="py-2.5 px-3 text-right">Subtotal Bahan &amp; Kemasan</td>
                            <td class="py-2.5 px-3 text-right tabular-nums">{{ \App\Support\ProductCatalogMeta::rupiah($bomSubtotalBahan) }}</td>
                            <td class="py-2.5 px-3 text-xs text-[#4D5E52]">{{ count($bomRows) }} komponen</td>
                        </tr>
                        <tr class="bg-beras font-semibold text-padi">
                            <td colspan="5" class="py-2.5 px-3 text-right">Tenaga Kerja &amp; Bahan Bakar</td>
                            <td class="py-2.5 px-3 text-right tabular-nums">{{ \App\Support\ProductCatalogMeta::rupiah($bomConversionCost) }}</td>
                            <td class="py-2.5 px-3 text-xs text-[#4D5E52]">Internal Dapur</td>
                        </tr>
                        <tr class="bg-padi text-beras font-extrabold">
                            <td colspan="5" class="py-3 px-3 text-right">Total HPP</td>
                            <td class="py-3 px-3 text-right text-emas tabular-nums">{{ \App\Support\ProductCatalogMeta::rupiah($bomTotalHpp) }}</td>
                            <td class="py-3 px-3 text-xs font-medium text-[#DCE6CF]">Akurasi 98,8%</td>
                        </tr>
                        <tr class="bg-sawah/15 text-padi font-extrabold">
                            <td colspan="5" class="py-3 px-3 text-right rounded-bl-xl">Laba Kotor (Penjualan {{ \App\Support\ProductCatalogMeta::rupiah($bomTotalSales) }} &minus; HPP)</td>
                            <td class="py-3 px-3 text-right text-[#2B5924] tabular-nums">{{ \App\Support\ProductCatalogMeta::rupiah($bomGrossProfit) }}</td>
                            <td class="py-3 px-3 rounded-br-xl">
                                <span class="px-2 py-0.5 rounded-full {{ $bomGrossMargin >= 25 ? 'bg-sawah text-white' : 'bg-[#B91C1C] text-white' }} text-xs font-bold">
                                    Margin {{ \App\Support\ProductCatalogMeta::percent($bomGrossMargin) }}
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        {{-- Form Update Harga 10 Bahan Baku --}}
        <section class="warm-card rounded-2xl p-5 sm:p-6" aria-label="Update Harga Bahan Baku">
            <div class="mb-4">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-aren">Fluktuasi Pasar Kuningan</p>
                <h2 class="font-serif-brand text-2xl font-bold text-padi">Perbarui Harga 10 Bahan Baku</h2>
                <p class="text-xs text-[#4D5E52] mt-0.5">Mengubah harga bahan di bawah ini otomatis menghitung ulang margin seluruh produk terkait dan mengirim peringatan ke menu AI Peringatan Margin jika margin turun &lt; 25%.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($ingredients as $ing)
                    <form action="{{ route('admin.ingredients.update', $ing) }}" method="POST" class="rounded-xl bg-beras p-3 border border-padi/12 flex items-center justify-between gap-3">
                        @csrf
                        @method('PUT')
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-padi truncate">{{ $ing->name }}</p>
                            <p class="text-[11px] text-[#4D5E52]">per {{ $ing->unit }} &bull; Update: {{ $ing->updated_at?->format('d/m/Y') }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <input type="number" name="unit_price" step="500" min="100" value="{{ (int) $ing->unit_price }}"
                                   class="w-28 px-2.5 py-1.5 rounded-lg bg-white border border-padi/20 text-xs font-bold text-padi text-right tabular-nums">
                            <button type="submit" class="btn-forest px-3 py-1.5 rounded-lg text-xs">Simpan</button>
                        </div>
                    </form>
                @endforeach
            </div>
        </section>
    </div>
@endsection
