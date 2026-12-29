@extends('layouts.app')

@section('title', "Pembayaran {$order->order_code} — Dapur Ema Intan")
@section('body_class', 'bg-contour-sawah text-[#1C2B21] min-h-screen flex flex-col')

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-sawah">Penyelesaian Pesanan</p>
                <h1 class="font-serif-brand text-2xl sm:text-3xl font-bold text-padi mt-0.5">Pembayaran Pesanan {{ $order->order_code }}</h1>
                <p class="text-xs sm:text-sm text-[#4D5E52] mt-1">
                    Pilih metode pembayaran, unggah bukti transfer, atau konfirmasi langsung ke WhatsApp resmi <strong>{{ $waDisplay }}</strong>.
                </p>
            </div>
            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold {{ $order->payment_status === 'paid' ? 'bg-sawah text-white' : ($order->payment_status === 'waiting_verification' ? 'bg-emas text-padi' : 'bg-[#FEF2F2] text-[#B91C1C] border border-[#B91C1C]/30') }}">
                Status: {{ $order->payment_status_label }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left Column: Pilihan Metode Pembayaran + Form Upload Bukti --}}
            <div class="lg:col-span-7 space-y-5">
                <div class="warm-card rounded-3xl p-5 sm:p-6 space-y-5">
                    <h2 class="font-serif-brand text-xl font-bold text-padi">1. Pilih Metode Pembayaran</h2>

                    <div class="grid grid-cols-3 gap-2.5" role="tablist">
                        <button type="button" data-pay-tab="qris" class="pay-tab px-3 py-3 rounded-2xl border-2 border-padi bg-padi text-beras text-xs sm:text-sm font-bold text-center">
                            QRIS
                        </button>
                        <button type="button" data-pay-tab="transfer" class="pay-tab px-3 py-3 rounded-2xl border border-padi/20 bg-beras text-padi text-xs sm:text-sm font-bold text-center">
                            Transfer Bank
                        </button>
                        <button type="button" data-pay-tab="ewallet" class="pay-tab px-3 py-3 rounded-2xl border border-padi/20 bg-beras text-padi text-xs sm:text-sm font-bold text-center">
                            E-Wallet
                        </button>
                    </div>

                    {{-- Panel QRIS --}}
                    <div id="panel-qris" class="pay-panel rounded-2xl bg-beras-kartu border border-padi/12 p-5 text-center space-y-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-aren">QRIS Dapur Ema Intan Kuningan</p>
                        <div class="inline-block bg-white p-3 rounded-2xl border-2 border-padi/15 shadow-sm">
                            {!! $qrisSvg !!}
                        </div>
                        <p class="text-sm font-extrabold text-padi tabular-nums">Total: {{ \App\Support\ProductCatalogMeta::rupiah($order->total_price) }}</p>
                        <p class="text-xs text-[#4D5E52] max-w-sm mx-auto">
                            Pindai QR di atas menggunakan aplikasi BCA Mobile, BRImo, Livin' by Mandiri, DANA, GoPay, OVO, atau ShopeePay.
                        </p>
                    </div>

                    {{-- Panel Transfer Bank --}}
                    <div id="panel-transfer" class="pay-panel hidden space-y-3">
                        @foreach($bankAccounts as $acc)
                            <div class="rounded-2xl bg-beras-kartu border border-padi/12 p-4 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-extrabold uppercase tracking-wider text-padi">Bank {{ $acc['bank'] }}</p>
                                    <p class="text-lg font-extrabold text-aren tabular-nums mt-0.5">{{ $acc['account_display'] }}</p>
                                    <p class="text-xs text-[#4D5E52]">a.n. {{ $acc['holder'] }}</p>
                                </div>
                                <button type="button" data-copy="{{ $acc['account_number'] }}" class="btn-copy btn-forest px-4 py-2 rounded-xl text-xs font-bold">
                                    Salin No. Rekening
                                </button>
                            </div>
                        @endforeach
                    </div>

                    {{-- Panel E-Wallet (DANA / GoPay ke 081224831377) --}}
                    <div id="panel-ewallet" class="pay-panel hidden space-y-3">
                        <div class="rounded-2xl bg-beras-kartu border border-padi/12 p-5 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-wider text-padi">DANA / GoPay</p>
                                <p class="text-2xl font-extrabold text-aren tabular-nums mt-0.5">{{ $ewalletNumber }}</p>
                                <p class="text-xs text-[#4D5E52]">a.n. Dapur Ema Intan (Kania Salsabila)</p>
                            </div>
                            <button type="button" data-copy="{{ $ewalletNumber }}" class="btn-copy btn-forest px-4 py-2.5 rounded-xl text-xs font-bold">
                                Salin Nomor
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Form Upload Bukti Pembayaran --}}
                <form action="{{ route('payment.confirm', $order) }}" method="POST" enctype="multipart/form-data"
                      class="warm-card rounded-3xl p-5 sm:p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="payment_method" id="selected-method" value="{{ $order->payment_method ?: 'qris' }}">

                    <h2 class="font-serif-brand text-xl font-bold text-padi">2. Upload Bukti Pembayaran</h2>

                    @if($order->payment_proof)
                        <div class="rounded-2xl bg-[#F0F7EE] border border-sawah/35 p-3.5 flex items-center gap-3">
                            <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran" class="w-16 h-16 rounded-xl object-cover border border-padi/15">
                            <div class="text-xs">
                                <p class="font-bold text-[#2B5924]">Bukti pembayaran sudah diunggah</p>
                                <p class="text-[#4D5E52]">Anda dapat mengunggah ulang file baru jika ingin mengganti bukti.</p>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-1.5">
                        <label for="payment_proof" class="text-xs font-bold text-padi uppercase tracking-wider">Foto / Screenshot Bukti Bayar (JPG, PNG, WEBP, Maks 3 MB)</label>
                        <input id="payment_proof" name="payment_proof" type="file" accept=".jpg,.jpeg,.png,.webp" required
                               class="w-full px-4 py-3 rounded-xl bg-beras border border-dashed border-padi/30 text-sm text-padi">
                        @error('payment_proof')
                            <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <button type="submit" class="btn-gold py-3 rounded-xl text-sm font-extrabold">
                            Konfirmasi Pembayaran
                        </button>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                           class="py-3 px-4 rounded-xl bg-[#25D366] hover:bg-[#1EB958] text-white text-sm font-bold text-center inline-flex items-center justify-center gap-2 shadow-sm">
                            Konfirmasi WA {{ $waDisplay }}
                        </a>
                    </div>
                </form>
            </div>

            {{-- Right Column: Ringkasan Pesanan --}}
            <aside class="lg:col-span-5 warm-card rounded-3xl p-5 sm:p-6 space-y-4">
                <h2 class="font-serif-brand text-xl font-bold text-padi">Ringkasan Pesanan</h2>
                <div class="text-xs space-y-1.5 bg-beras rounded-2xl p-4 border border-padi/10">
                    <div class="flex justify-between"><span class="text-[#4D5E52]">Kode Pesanan</span><strong class="text-padi tabular-nums">{{ $order->order_code }}</strong></div>
                    <div class="flex justify-between"><span class="text-[#4D5E52]">Nama Pemesan</span><strong class="text-padi">{{ $order->display_customer_name }}</strong></div>
                    <div class="flex justify-between"><span class="text-[#4D5E52]">No. WhatsApp</span><strong class="text-padi tabular-nums">{{ $order->display_customer_phone }}</strong></div>
                    <div class="flex justify-between"><span class="text-[#4D5E52]">Tanggal Produksi</span><strong class="text-padi">{{ \App\Support\ProductCatalogMeta::tanggalIndo($order->prod_date) }}</strong></div>
                    <div class="flex justify-between"><span class="text-[#4D5E52]">Status Pesanan</span><strong class="text-sawah">{{ $order->status_label }}</strong></div>
                </div>

                <ul class="divide-y divide-padi/10 text-sm">
                    @foreach($order->items as $item)
                        <li class="py-2.5 flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-bold text-padi text-xs sm:text-sm">{{ $item->qty }}&times; {{ $item->product?->name }}</p>
                                @if($item->variant)
                                    <span class="inline-block text-[10px] font-semibold bg-beras-kartu text-aren px-1.5 py-0.5 rounded mt-0.5">{{ $item->variant }}</span>
                                @endif
                                @if($item->note)
                                    <p class="text-[11px] text-[#4D5E52] mt-0.5">Catatan: {{ $item->note }}</p>
                                @endif
                            </div>
                            <span class="font-bold text-padi text-xs sm:text-sm tabular-nums shrink-0">{{ \App\Support\ProductCatalogMeta::rupiah($item->subtotal) }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="pt-3 border-t-2 border-padi/15 flex items-center justify-between">
                    <span class="text-sm font-bold text-padi">Total Pembayaran</span>
                    <span class="text-2xl font-extrabold text-aren tabular-nums">{{ \App\Support\ProductCatalogMeta::rupiah($order->total_price) }}</span>
                </div>

                <a href="{{ route('trace.index') }}" class="block w-full text-center btn-forest py-2.5 rounded-xl text-xs font-bold">
                    Lacak Status Pesanan Saya &rarr;
                </a>
            </aside>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const tabs = document.querySelectorAll(".pay-tab");
        const panels = document.querySelectorAll(".pay-panel");
        const methodInput = document.getElementById("selected-method");

        function switchMethod(m) {
            methodInput.value = m;
            tabs.forEach(t => {
                const act = t.dataset.payTab === m;
                t.className = act
                    ? "pay-tab px-3 py-3 rounded-2xl border-2 border-padi bg-padi text-beras text-xs sm:text-sm font-bold text-center"
                    : "pay-tab px-3 py-3 rounded-2xl border border-padi/20 bg-beras text-padi text-xs sm:text-sm font-bold text-center";
            });
            panels.forEach(p => {
                p.classList.toggle("hidden", p.id !== `panel-${m}`);
            });
        }

        tabs.forEach(t => t.addEventListener("click", () => switchMethod(t.dataset.payTab)));
        switchMethod(methodInput.value || "qris");

        document.querySelectorAll(".btn-copy").forEach(btn => {
            btn.addEventListener("click", async () => {
                const txt = btn.dataset.copy;
                try {
                    await navigator.clipboard.writeText(txt);
                    window.showDeiToast(`Berhasil disalin: ${txt}`);
                } catch (e) {
                    window.showDeiToast(`Nomor: ${txt}`);
                }
            });
        });
    })();
</script>
@endpush
