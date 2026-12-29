@extends('layouts.admin')

@section('title', 'Admin: Kelola Kalender & Kuota PO — Dapur Ema Intan')

@section('topbar')
    <header class="bg-white/85 backdrop-blur-md border-b border-padi/10 px-6 py-4 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30">
        <div>
            <h1 class="font-serif-brand text-2xl font-bold text-padi">Kelola Kalender &amp; Kuota Pre-Order (PO)</h1>
            <p class="text-xs text-[#4D5E52]">Atur status tanggal (Tersedia / Hampir Penuh / Terkunci Penuh) &amp; kuota slot harian — langsung aktif di sisi pelanggan</p>
        </div>
        <a href="{{ route('catalog.kuota_ai', ['year' => $year, 'month' => $month]) }}" target="_blank" class="btn-forest px-4 py-2 rounded-xl text-xs">
            Lihat Kalender Pelanggan &rarr;
        </a>
    </header>
@endsection

@section('content')
    @php
        $prevDate = \Carbon\Carbon::create($year, $month, 1)->subMonth();
        $nextDate = \Carbon\Carbon::create($year, $month, 1)->addMonth();
        $existingOverride = $overrides->first(fn($o) => $o->date->toDateString() === $selectedDate);
    @endphp

    <div class="p-4 sm:p-6 max-w-6xl mx-auto space-y-6">
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            {{-- Left Column: Interactive Admin Month/Year Calendar --}}
            <section class="xl:col-span-7 warm-card rounded-2xl p-5 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.po_quotas', ['year' => $prevDate->year, 'month' => $prevDate->month]) }}"
                           class="w-9 h-9 rounded-xl bg-beras-kartu border border-padi/15 text-padi font-bold flex items-center justify-center hover:bg-emas/30"
                           aria-label="Bulan Sebelumnya">&larr;</a>
                        <h2 class="font-serif-brand text-xl sm:text-2xl font-bold text-padi min-w-[155px] text-center">
                            {{ $payload['monthLabel'] }}
                        </h2>
                        <a href="{{ route('admin.po_quotas', ['year' => $nextDate->year, 'month' => $nextDate->month]) }}"
                           class="w-9 h-9 rounded-xl bg-beras-kartu border border-padi/15 text-padi font-bold flex items-center justify-center hover:bg-emas/30"
                           aria-label="Bulan Berikutnya">&rarr;</a>
                    </div>

                    <form method="GET" action="{{ route('admin.po_quotas') }}" class="flex items-center gap-2">
                        <select name="month" onchange="this.form.submit()" class="px-2.5 py-2 rounded-xl bg-beras border border-padi/15 text-xs font-bold text-padi">
                            @foreach($monthsId as $mNum => $mName)
                                <option value="{{ $mNum }}" {{ $month === $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                            @endforeach
                        </select>
                        <select name="year" onchange="this.form.submit()" class="px-2.5 py-2 rounded-xl bg-beras border border-padi/15 text-xs font-bold text-padi">
                            @for($y = 2026; $y <= 2030; $y++)
                                <option value="{{ $y }}" {{ $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </form>
                </div>

                <div class="grid grid-cols-7 gap-1.5 text-center text-[10px] font-bold uppercase text-[#4D5E52]">
                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                </div>

                <div class="grid grid-cols-7 gap-1.5">
                    @for($i = 0; $i < $payload['firstDayOffset']; $i++)
                        <div class="min-h-[68px] rounded-xl bg-beras/40 border border-dashed border-padi/10"></div>
                    @endfor

                    @foreach($payload['days'] as $d)
                        @php
                            $isSel = $d['date'] === $selectedDate;
                            $cls = match ($d['status']) {
                                'full' => 'bg-[#FDE8E8] border-[#B91C1C]/45 text-[#991B1B]',
                                'limited' => 'bg-emas/22 border-emas/65 text-[#6F4B0C]',
                                'past' => 'bg-slate-100 border-slate-200 text-slate-400',
                                default => 'bg-sawah/12 border-sawah/35 text-padi hover:bg-sawah/20',
                            };
                            if ($isSel) $cls .= ' ring-2 ring-padi ring-offset-1';
                        @endphp
                        <a href="{{ route('admin.po_quotas', ['year' => $year, 'month' => $month, 'date' => $d['date']]) }}"
                           class="rounded-xl border p-1.5 min-h-[68px] flex flex-col justify-between transition-all {{ $cls }}">
                            <div class="flex items-center justify-between gap-1">
                                <span class="text-xs font-extrabold tabular-nums">{{ $d['day'] }}</span>
                                @if($d['hasOverride'])
                                    <span class="w-1.5 h-1.5 rounded-full bg-padi" title="Diatur manual oleh Admin"></span>
                                @endif
                            </div>
                            <div class="space-y-0.5 text-[9px] leading-tight">
                                <p class="font-bold truncate">
                                    {{ $d['status'] === 'full' ? 'PENUH' : ($d['status'] === 'limited' ? 'Hampir' : ($d['status'] === 'past' ? 'Lewat' : 'Buka')) }}
                                </p>
                                <p class="tabular-nums opacity-80">C:{{ $d['cateringLeft'] }}/{{ $d['cateringMax'] }}</p>
                                @if($d['ordersCount'] > 0)
                                    <p class="tabular-nums font-bold text-padi">{{ $d['ordersCount'] }} PO</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="flex flex-wrap gap-3 pt-3 border-t border-padi/10 text-[11px] text-[#4D5E52]">
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-sawah/25 border border-sawah"></span>Tersedia</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emas/30 border border-emas"></span>Hampir Penuh</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#FDE8E8] border border-[#B91C1C]/40"></span>Terkunci Penuh</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-slate-100 border border-slate-300"></span>Sudah Lewat</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-padi"></span>Pengaturan Manual Admin</span>
                </div>
            </section>

            {{-- Right Column: Editor Panel for Selected Date --}}
            <section class="xl:col-span-5 warm-card rounded-2xl p-5 space-y-5">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-aren">Pengaturan Tanggal Terpilih</p>
                        <h3 class="font-serif-brand text-2xl font-bold text-padi">{{ $selectedInfo['label'] }}</h3>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $selectedInfo['status'] === 'full' ? 'bg-[#B91C1C] text-white' : ($selectedInfo['status'] === 'limited' ? 'bg-emas text-padi' : ($selectedInfo['status'] === 'past' ? 'bg-slate-200 text-slate-600' : 'bg-sawah text-white')) }}">
                        {{ $selectedInfo['statusLabel'] }}
                    </span>
                </div>

                {{-- 1-Click Quick Status Toggles --}}
                <div class="space-y-2">
                    <p class="text-xs font-bold text-padi">Ubah Status Cepat (1 Klik):</p>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach(['tersedia' => ['Tersedia', 'bg-sawah/15 border-sawah text-[#2B5924]'], 'hampir_penuh' => ['Hampir Penuh', 'bg-emas/25 border-emas text-[#7A510A]'], 'penuh' => ['Tutup PO', 'bg-[#FEF2F2] border-[#B91C1C] text-[#B91C1C]']] as $stKey => [$stLbl, $stCls])
                            <form action="{{ route('admin.po_quotas.status') }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="date" value="{{ $selectedDate }}">
                                <input type="hidden" name="status" value="{{ $stKey }}">
                                <button type="submit" class="w-full py-2 px-2 rounded-xl border text-[11px] font-extrabold transition-all {{ $stCls }} {{ $selectedInfo['adminStatus'] === $stKey && $selectedInfo['hasOverride'] ? 'ring-2 ring-padi' : '' }}">
                                    {{ $stLbl }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>

                {{-- Current Slot Usage Info --}}
                <div class="grid grid-cols-2 gap-3 text-xs tabular-nums">
                    <div class="rounded-xl bg-beras p-3 border border-padi/10">
                        <p class="text-[#4D5E52]">Catering Terpakai</p>
                        <p class="text-lg font-extrabold text-padi">{{ $selectedInfo['cateringUsed'] }} / {{ $selectedInfo['cateringMax'] }}</p>
                    </div>
                    <div class="rounded-xl bg-beras p-3 border border-padi/10">
                        <p class="text-[#4D5E52]">Jajanan Terpakai</p>
                        <p class="text-lg font-extrabold text-padi">{{ $selectedInfo['jajananUsed'] }} / {{ $selectedInfo['jajananMax'] }}</p>
                    </div>
                </div>

                {{-- Detailed Schedule Form --}}
                <form action="{{ route('admin.po_quotas.save') }}" method="POST" class="space-y-3.5 pt-2 border-t border-padi/10">
                    @csrf
                    <input type="hidden" name="date" value="{{ $selectedDate }}">

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="max_catering_slot" class="text-xs font-bold text-padi block mb-1">Maks. Slot Catering</label>
                            <input id="max_catering_slot" name="max_catering_slot" type="number" min="0" max="50"
                                   value="{{ old('max_catering_slot', $selectedInfo['cateringMax']) }}"
                                   class="w-full px-3 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm font-bold text-padi tabular-nums">
                        </div>
                        <div>
                            <label for="max_snack_slot" class="text-xs font-bold text-padi block mb-1">Maks. Jajanan (pcs)</label>
                            <input id="max_snack_slot" name="max_snack_slot" type="number" min="0" max="2000"
                                   value="{{ old('max_snack_slot', $selectedInfo['jajananMax']) }}"
                                   class="w-full px-3 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm font-bold text-padi tabular-nums">
                        </div>
                    </div>

                    <div>
                        <label for="status" class="text-xs font-bold text-padi block mb-1">Status Ketersediaan</label>
                        <select id="status" name="status" class="w-full px-3 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm font-bold text-padi">
                            <option value="tersedia" {{ $selectedInfo['adminStatus'] === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="hampir_penuh" {{ $selectedInfo['adminStatus'] === 'hampir_penuh' ? 'selected' : '' }}>Hampir Penuh</option>
                            <option value="penuh" {{ $selectedInfo['adminStatus'] === 'penuh' ? 'selected' : '' }}>Terkunci Penuh (Tutup PO)</option>
                        </select>
                    </div>

                    <div>
                        <label for="notes" class="text-xs font-bold text-padi block mb-1">Catatan Jadwal (Opsional)</label>
                        <input id="notes" name="notes" type="text" maxlength="255"
                               value="{{ old('notes', $selectedInfo['notes']) }}"
                               placeholder="Contoh: Libur / Penuh Acara Keluarga"
                               class="w-full px-3 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm text-padi">
                    </div>

                    <button type="submit" class="w-full btn-gold py-3 rounded-xl text-sm font-extrabold">
                        Simpan Pengaturan Tanggal
                    </button>
                </form>

                @if($existingOverride)
                    <form action="{{ route('admin.po_quotas.destroy', $existingOverride) }}" method="POST" onsubmit="return confirm('Reset tanggal ini ke kapasitas default?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2 rounded-xl bg-beras-kartu border border-padi/15 text-xs font-bold text-[#4D5E52] hover:text-[#B91C1C]">
                            Reset ke Default (4 Catering / 150 Jajanan)
                        </button>
                    </form>
                @endif

                {{-- Orders on selected date --}}
                @if($selectedOrders->isNotEmpty())
                    <div class="pt-3 border-t border-padi/10 space-y-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-sawah">Pesanan Aktif ({{ $selectedOrders->count() }})</p>
                        @foreach($selectedOrders as $ord)
                            <div class="rounded-xl bg-beras p-2.5 border border-padi/10 text-xs flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-bold text-padi truncate">{{ $ord->order_code }} &bull; {{ $ord->display_customer_name }}</p>
                                    <p class="text-[10px] text-[#4D5E52]">{{ $ord->status_label }} &bull; {{ $ord->payment_status_label }}</p>
                                </div>
                                <span class="font-bold text-aren tabular-nums shrink-0">{{ \App\Support\ProductCatalogMeta::rupiah($ord->total_price) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        {{-- List of Custom Overrides --}}
        <section class="warm-card rounded-2xl p-5 sm:p-6 space-y-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-sawah">Jadwal Kustom Aktif</p>
                <h2 class="font-serif-brand text-xl sm:text-2xl font-bold text-padi">Daftar Tanggal yang Diatur Admin</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse min-w-[600px]">
                    <thead>
                        <tr class="bg-padi text-beras text-xs uppercase tracking-wider">
                            <th class="py-2.5 px-3 text-left rounded-tl-xl">Tanggal</th>
                            <th class="py-2.5 px-3 text-center">Status</th>
                            <th class="py-2.5 px-3 text-center">Maks. Catering</th>
                            <th class="py-2.5 px-3 text-center">Maks. Jajanan</th>
                            <th class="py-2.5 px-3 text-left">Catatan</th>
                            <th class="py-2.5 px-3 text-center rounded-tr-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-padi/10 tabular-nums">
                        @forelse($overrides as $ov)
                            <tr>
                                <td class="py-2.5 px-3 font-bold text-padi whitespace-nowrap">{{ \App\Support\ProductCatalogMeta::tanggalIndo($ov->date) }}</td>
                                <td class="py-2.5 px-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $ov->status === 'penuh' ? 'bg-[#FEF2F2] text-[#B91C1C]' : ($ov->status === 'hampir_penuh' ? 'bg-emas/25 text-[#7A510A]' : 'bg-sawah/15 text-[#2B5924]') }}">
                                        {{ $ov->status_label }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-center">{{ $ov->max_catering_slot }} paket</td>
                                <td class="py-2.5 px-3 text-center">{{ $ov->max_snack_slot }} pcs</td>
                                <td class="py-2.5 px-3 text-xs text-[#4D5E52]">{{ $ov->notes ?: '—' }}</td>
                                <td class="py-2.5 px-3 text-center whitespace-nowrap">
                                    <a href="{{ route('admin.po_quotas', ['year' => $ov->date->year, 'month' => $ov->date->month, 'date' => $ov->date->toDateString()]) }}"
                                       class="px-2.5 py-1 rounded-lg bg-beras-kartu border border-padi/15 text-padi text-xs font-bold hover:bg-emas/25">Ubah</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-5 text-center text-[#4D5E52] text-xs">Belum ada tanggal khusus yang diatur. Seluruh tanggal memakai kuota default (4 catering / 150 jajanan basah).</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
