@extends('layouts.admin')

@section('title', 'AI Peringatan Margin — Admin Dapur Ema Intan')

@section('topbar')
    <header class="bg-white/85 backdrop-blur-md border-b border-padi/10 px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30">
        <div>
            <h1 class="font-serif-brand text-2xl font-bold text-padi">AI Peringatan Margin</h1>
            <p class="text-xs text-[#4D5E52]">Deteksi otomatis penurunan margin di bawah 25%, uji sensitivitas harga, &amp; rekomendasi penyesuaian</p>
        </div>
        <a href="{{ route('admin.dashboard.alias') }}" class="px-4 py-2 rounded-xl bg-beras-kartu border border-padi/15 text-padi text-xs font-bold hover:bg-emas/20">&larr; Kembali ke KPI &amp; BOM</a>
    </header>
@endsection

@section('content')
    <div class="p-4 sm:p-6 max-w-6xl mx-auto space-y-6">
        {{-- Panel Utama AI Peringatan Margin --}}
        <section id="margin-alert" class="rounded-2xl border-2 border-[#B91C1C]/40 bg-[#FEF2F2] p-5 sm:p-6 shadow-md transition-colors" aria-label="AI Peringatan Margin">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                <div class="flex items-start gap-3">
                    <div id="margin-icon-box" class="w-11 h-11 rounded-xl bg-[#B91C1C] text-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-serif-brand text-xl sm:text-2xl font-bold text-[#7F1D1D]">
                                AI Peringatan Margin &mdash; {{ $primaryAlert ? \App\Support\ProductCatalogMeta::tanggalIndo($primaryAlert->detected_at) : 'Terbaru' }}
                            </h2>
                            <span id="margin-pill" class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-[#B91C1C] text-white">
                                {{ $alertsCount }} Peringatan Aktif
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-[#7F1D1D]/90 mt-0.5">
                            Produk Terdeteksi: <strong>Peuyeum Ketan Daun Jambu &amp; Wajit Tradisional</strong>
                        </p>
                    </div>
                </div>
                <div class="text-right tabular-nums">
                    <p class="text-[11px] font-bold uppercase text-[#7F1D1D]/75">Margin Peuyeum Ketan</p>
                    <p id="margin-pct" class="text-3xl font-extrabold text-[#B91C1C]">{{ \App\Support\ProductCatalogMeta::percent($primaryAlert->new_margin ?? 19.8) }}</p>
                    <p id="margin-sub" class="text-[11px] text-[#7F1D1D]">Turun dari {{ \App\Support\ProductCatalogMeta::percent($primaryAlert->old_margin ?? 29.0) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 bg-white/95 rounded-xl p-4 sm:p-5 border border-[#B91C1C]/20">
                <div class="lg:col-span-7 space-y-3 text-sm">
                    <p><strong class="text-padi">Analisis Kenaikan Harga:</strong> Beras ketan putih <strong class="tabular-nums">Rp18.000 &rarr; <span id="ketan-lbl">{{ \App\Support\ProductCatalogMeta::rupiah($ketanPrice) }}</span>/kg</strong> (<span id="ketan-pct" class="font-bold text-[#B91C1C]">+22,2%</span>) &amp; gula merah aren <strong class="tabular-nums">Rp24.000 &rarr; Rp28.000/kg (+16,7%)</strong>.</p>
                    <p><strong class="text-padi">Dampak HPP:</strong> Rp14.200 &rarr; <strong id="hpp-lbl" class="tabular-nums">Rp16.050</strong>/pack (harga jual saat ini <strong id="sell-lbl" class="tabular-nums">{{ \App\Support\ProductCatalogMeta::rupiah($peuyeumPrice) }}</strong>/pack).</p>
                    <div class="pt-2">
                        <div class="flex justify-between text-xs font-bold text-padi mb-1.5">
                            <label for="ketan-slider">Uji Harga Beras Ketan Putih (Real-Time):</label>
                            <span id="slider-val" class="tabular-nums bg-beras-kartu px-2.5 py-0.5 rounded">{{ \App\Support\ProductCatalogMeta::rupiah($ketanPrice) }}/kg</span>
                        </div>
                        <input id="ketan-slider" type="range" min="16000" max="28000" step="500" value="{{ (int) $ketanPrice }}" class="slider-padi">
                    </div>
                </div>
                <div class="lg:col-span-5 flex flex-col justify-center gap-2.5">
                    @if($primaryAlert)
                        <form action="{{ route('admin.margin_alerts.apply', $primaryAlert) }}" method="POST">
                            @csrf
                            <input type="hidden" name="option" value="a">
                            <button type="submit" class="w-full text-left p-3.5 rounded-xl bg-emas/20 hover:bg-emas/35 border border-emas/60 transition-colors">
                                <span class="text-xs font-extrabold text-padi block">Terapkan Opsi (a): Harga Rp22.000 &mdash; Margin 27,0%</span>
                                <span class="text-[11px] text-[#4D5E52]">Simpan penyesuaian harga jual produk secara otomatis</span>
                            </button>
                        </form>
                        <form action="{{ route('admin.margin_alerts.apply', $primaryAlert) }}" method="POST">
                            @csrf
                            <input type="hidden" name="option" value="b">
                            <button type="submit" class="w-full text-left p-3.5 rounded-xl bg-sawah/12 hover:bg-sawah/22 border border-sawah/40 transition-colors">
                                <span class="text-xs font-extrabold text-padi block">Terapkan Opsi (b): Bundling Rp55.000 &mdash; Margin 28,2%</span>
                                <span class="text-[11px] text-[#4D5E52]">Paket Oleh-oleh Kuningan bersama Opak Amis / Raginang</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </section>

        {{-- Riwayat Peringatan Margin (tanpa istilah teknis nama tabel) --}}
        <section class="warm-card rounded-2xl p-5 sm:p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-aren">Riwayat Deteksi</p>
                    <h2 class="font-serif-brand text-2xl font-bold text-padi">Catatan Peringatan Margin Tersimpan</h2>
                </div>
                <span class="px-3 py-1 rounded-full bg-beras-kartu border border-padi/15 text-xs font-bold text-padi">{{ $marginAlerts->count() }} Catatan</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($marginAlerts as $alert)
                    <article class="rounded-2xl bg-beras border border-[#B91C1C]/20 p-4 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-padi">{{ $alert->product?->name ?? 'Produk' }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FEF2F2] text-[#B91C1C] text-xs font-bold tabular-nums">
                                {{ \App\Support\ProductCatalogMeta::percent($alert->old_margin) }} &rarr; {{ \App\Support\ProductCatalogMeta::percent($alert->new_margin) }}
                            </span>
                        </div>
                        <p class="text-xs text-[#4D5E52] leading-relaxed">{{ $alert->ai_recommendation }}</p>
                        <div class="flex items-center justify-between pt-2 border-t border-padi/10">
                            <span class="text-[11px] font-semibold text-sawah">Terdeteksi: {{ $alert->detected_at?->format('d/m/Y H:i') }}</span>
                            <div class="flex gap-1.5">
                                <form action="{{ route('admin.margin_alerts.apply', $alert) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="option" value="a">
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-emas/25 hover:bg-emas/45 text-padi text-[11px] font-bold">Opsi (a)</button>
                                </form>
                                <form action="{{ route('admin.margin_alerts.apply', $alert) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="option" value="b">
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-sawah/15 hover:bg-sawah/30 text-[#2B5924] text-[11px] font-bold">Opsi (b)</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl bg-[#F0F7EE] border border-sawah/30 p-6 text-center text-sm text-[#2B5924] font-semibold">
                        Seluruh margin produk saat ini dalam kondisi sehat (&ge; 25%).
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const slider = document.getElementById("ketan-slider");
        if (!slider) return;
        const sellPrice = 20000;
        const fmtRp = n => "Rp" + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        const fmtPct = n => n.toFixed(1).replace(".", ",") + "%";

        function refresh() {
            const kp = Number(slider.value);
            const hpp = Math.round(16050 + (kp - 22000) * 0.4625);
            const dp = ((kp - 18000) / 18000) * 100;
            const m = ((sellPrice - hpp) / sellPrice) * 100;
            const isAlert = m < 25;

            document.getElementById("ketan-lbl").textContent = fmtRp(kp);
            document.getElementById("slider-val").textContent = `${fmtRp(kp)}/kg`;
            document.getElementById("ketan-pct").textContent = `${dp >= 0 ? "+" : ""}${dp.toFixed(1).replace(".", ",")}%`;
            document.getElementById("hpp-lbl").textContent = fmtRp(hpp);
            document.getElementById("margin-pct").textContent = fmtPct(m);

            const card = document.getElementById("margin-alert");
            const box = document.getElementById("margin-icon-box");
            const mp = document.getElementById("margin-pct");
            const kpEl = document.getElementById("ketan-pct");
            const sub = document.getElementById("margin-sub");

            if (isAlert) {
                card.className = "rounded-2xl border-2 border-[#B91C1C]/40 bg-[#FEF2F2] p-5 sm:p-6 shadow-md transition-colors";
                box.className = "w-11 h-11 rounded-xl bg-[#B91C1C] text-white flex items-center justify-center shrink-0";
                mp.className = "text-3xl font-extrabold text-[#B91C1C]";
                kpEl.className = "font-bold text-[#B91C1C]";
                sub.textContent = "Di bawah target minimum 25%";
            } else {
                card.className = "rounded-2xl border-2 border-sawah/50 bg-[#F0F7EE] p-5 sm:p-6 shadow-md transition-colors";
                box.className = "w-11 h-11 rounded-xl bg-sawah text-white flex items-center justify-center shrink-0";
                mp.className = "text-3xl font-extrabold text-[#2B5924]";
                kpEl.className = "font-bold text-[#2B5924]";
                sub.textContent = "Memenuhi target minimum 25%";
            }
        }
        slider.addEventListener("input", refresh);
    })();
</script>
@endpush
