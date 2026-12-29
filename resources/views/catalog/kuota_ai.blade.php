@extends('layouts.app')

@section('title', 'Kuota PO & Asisten Ema AI — Dapur Ema Intan')
@section('body_class', 'bg-contour-sawah text-[#1C2B21] min-h-screen flex flex-col')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-7 sm:py-9 w-full space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-sawah">Smart Pre-Order Berbasis AI</p>
                <h1 class="font-serif-brand text-2xl sm:text-4xl font-bold text-padi mt-0.5">Kalender Kuota PO &amp; Asisten Ema AI</h1>
                <p class="text-xs sm:text-sm text-[#4D5E52] mt-1">
                    Pilih tanggal Pre-Order (PO) yang tersedia di kalender — otomatis terhubung ke keranjang &amp; checkout Anda.
                </p>
            </div>
            <div class="px-3.5 py-2 rounded-2xl bg-padi text-beras text-xs font-bold inline-flex items-center gap-2 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-emas"></span>
                <span>Tanggal PO Aktif:</span>
                <span id="active-po-badge" class="text-emas tabular-nums">{{ \App\Support\ProductCatalogMeta::tanggalIndo($defaultPoDate) }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left Column: Kalender Kuota PO Dinamis dari Database (Multi-Bulan/Tahun) --}}
            <section id="kalender-kuota" class="lg:col-span-6 space-y-4" aria-label="Kalender Kuota Harian PO">
                <div class="warm-card rounded-2xl p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <div class="flex items-center gap-2">
                            <button type="button" id="cal-prev" class="w-9 h-9 rounded-xl bg-beras-kartu border border-padi/15 text-padi font-bold hover:bg-emas/30" aria-label="Bulan Sebelumnya">&larr;</button>
                            <h2 id="cal-month-title" class="font-serif-brand text-lg sm:text-2xl font-bold text-padi min-w-[140px] text-center">{{ $monthPayload['monthLabel'] }}</h2>
                            <button type="button" id="cal-next" class="w-9 h-9 rounded-xl bg-beras-kartu border border-padi/15 text-padi font-bold hover:bg-emas/30" aria-label="Bulan Berikutnya">&rarr;</button>
                        </div>
                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-beras-kartu text-padi border border-padi/10">Real-time DB</span>
                    </div>

                    <div class="grid grid-cols-7 gap-1.5 sm:gap-2 text-center text-[10px] sm:text-[11px] font-bold uppercase text-[#4D5E52] mb-2">
                        <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                    </div>
                    <div id="dk-cal-grid" class="grid grid-cols-7 gap-1.5 sm:gap-2"></div>

                    <div class="flex flex-wrap gap-3 pt-4 mt-4 border-t border-padi/10 text-[11px] text-[#4D5E52]">
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-sawah/25 border border-sawah"></span>Tersedia</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emas/30 border border-emas"></span>Hampir Penuh</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-padi"></span>Tanggal PO Terpilih</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#FDE8E8] border border-[#B91C1C]/40"></span>Penuh / Tutup PO</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-slate-200 border border-slate-300"></span>Sudah Lewat</span>
                    </div>
                </div>

                <div id="dk-quota-detail" class="warm-card rounded-2xl p-5 border-l-4 border-l-padi"></div>
            </section>

            {{-- Right Column: Chatbot AI Asisten Ema --}}
            <section id="asisten-ai" class="lg:col-span-6 warm-card rounded-2xl flex flex-col min-h-[600px]" aria-label="Chatbot AI Asisten Ema">
                <div class="bg-padi text-beras px-5 py-4 rounded-t-2xl flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emas/20 border border-emas/45 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emas" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M12 2a3 3 0 0 0-3 3v1H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-3V5a3 3 0 0 0-3-3z"/><circle cx="9" cy="12" r="1"/><circle cx="15" cy="12" r="1"/></svg>
                        </div>
                        <div>
                            <h2 class="font-serif-brand text-xl font-bold leading-tight">Asisten Ema (AI)</h2>
                            <p class="text-[11px] text-[#DCE6CF] flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-[#7EE081]"></span>
                                Online 24 Jam &bull; Rekomendasi Paket &amp; Anggaran
                            </p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-white/12 text-[11px] font-semibold">Katalog Aktif {{ $productsCount }} SKU</span>
                </div>

                <div id="dk-chat-msgs" class="flex-1 p-4 sm:p-5 space-y-4 bg-anyaman-bambu overflow-y-auto max-h-[430px] slim-scroll">
                    <div class="flex justify-end">
                        <div class="max-w-[82%] rounded-2xl rounded-tr-sm bg-padi text-beras px-4 py-3 text-sm shadow-sm">
                            Saya butuh hidangan pengajian untuk 50 orang dengan budget Rp1.200.000
                        </div>
                    </div>
                    <div class="flex justify-start">
                        <div class="max-w-[92%] rounded-2xl rounded-tl-sm bg-white border border-padi/12 px-4 py-3.5 text-sm shadow-sm space-y-3">
                            <p class="font-semibold text-padi">Wilujeng sumping! Berikut kombinasi paket hemat untuk pengajian <strong>50 orang</strong> sesuai anggaran <strong>Rp1.200.000</strong>:</p>
                            <ul class="space-y-1.5 text-[13px] bg-beras-kartu rounded-xl p-3 border border-padi/10 tabular-nums">
                                <li class="flex justify-between gap-2"><span>2 &times; Paket Nasi Liwet Sunda</span><span class="font-bold text-padi">Rp500.000</span></li>
                                <li class="flex justify-between gap-2"><span>2 &times; Paket Tampah Jajanan Pasar</span><span class="font-bold text-padi">Rp420.000</span></li>
                                <li class="flex justify-between gap-2"><span>25 &times; Nagasari</span><span class="font-bold text-padi">Rp100.000</span></li>
                                <li class="flex justify-between gap-2"><span>8 &times; Peuyeum Ketan Daun Jambu</span><span class="font-bold text-padi">Rp176.000</span></li>
                                <li class="pt-2 mt-1 border-t border-padi/15 flex justify-between font-extrabold text-padi"><span>Total Estimasi</span><span>Rp1.196.000</span></li>
                            </ul>
                            <p class="text-xs font-semibold text-[#2B5924] bg-sawah/12 px-2.5 py-1.5 rounded-lg">
                                Hemat Rp4.000 dari anggaran Anda &bull; Menggunakan Tanggal PO terpilih di kalender.
                            </p>
                            <button id="dk-ai-add" type="button" class="w-full btn-gold py-2.5 rounded-xl text-sm">
                                Masukkan ke Keranjang PO
                            </button>
                        </div>
                    </div>
                </div>

                <div class="px-4 pt-2.5 pb-2 bg-white border-t border-padi/10 flex flex-wrap gap-2">
                    <button type="button" data-p="Saya butuh hidangan pengajian untuk 50 orang dengan budget Rp1.200.000" class="dk-chip text-xs font-semibold px-3 py-1 rounded-full bg-beras-kartu text-padi border border-padi/12 hover:bg-emas/25">Pengajian Rp1,2 Jt</button>
                    <button type="button" data-p="Budget Rp20.000 dapat oleh-oleh apa?" class="dk-chip text-xs font-semibold px-3 py-1 rounded-full bg-beras-kartu text-padi border border-padi/12 hover:bg-emas/25">Budget Rp20.000</button>
                    <button type="button" data-p="Paket arisan 20 orang budget Rp350.000" class="dk-chip text-xs font-semibold px-3 py-1 rounded-full bg-beras-kartu text-padi border border-padi/12 hover:bg-emas/25">Arisan Rp350.000</button>
                    <button type="button" data-p="Cek kuota PO bulan ini" class="dk-chip text-xs font-semibold px-3 py-1 rounded-full bg-beras-kartu text-padi border border-padi/12 hover:bg-emas/25">Cek Kuota Bulan Ini</button>
                </div>

                <form id="dk-chat-form" class="p-4 pt-1 bg-white rounded-b-2xl flex items-center gap-2.5">
                    <input id="dk-chat-input" type="text" class="flex-1 px-4 py-2.5 rounded-xl bg-beras border border-padi/15 text-sm focus:outline-none focus:ring-2 focus:ring-emas/50" placeholder="Tulis kebutuhan acara &amp; anggaran...">
                    <button type="submit" id="dk-chat-submit" class="btn-forest px-5 py-2.5 rounded-xl text-sm shrink-0">Kirim</button>
                </form>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        let payload = @json($monthPayload);
        const CATALOG = @json($catalogJson);
        const QUOTA_API = @json(route('api.po_quota'));
        const AI_URL = @json(route('ai.chat'));
        const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || "";
        const DEFAULT_PO_DATE = @json($defaultPoDate);

        let selectedDate = window.DEI_PO_DATE.get() || DEFAULT_PO_DATE;
        if (!window.DEI_PO_DATE.get()) window.DEI_PO_DATE.set(selectedDate);

        function findByCode(code) {
            return CATALOG.find(x => x.code === code);
        }

        function formatIndo(dateStr) {
            const months = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
            const [y, m, d] = dateStr.split("-").map(Number);
            return `${d} ${months[m - 1] || ""} ${y}`;
        }

        function updateActiveBadge() {
            const el = document.getElementById("active-po-badge");
            if (el) el.textContent = formatIndo(selectedDate);
        }

        async function loadMonth(year, month) {
            const res = await fetch(`${QUOTA_API}?year=${year}&month=${month}&selected=${encodeURIComponent(selectedDate)}`, {
                headers: { "Accept": "application/json" }
            });
            if (!res.ok) return;
            payload = await res.json();
            renderCalendar();
            const match = payload.days.find(d => d.date === selectedDate) || payload.days.find(d => !d.isBlocked) || payload.days[0];
            if (match) renderDetail(match);
        }

        function renderCalendar() {
            document.getElementById("cal-month-title").textContent = payload.monthLabel;
            const grid = document.getElementById("dk-cal-grid");
            grid.innerHTML = "";

            for (let i = 0; i < (payload.firstDayOffset || 0); i++) {
                const spacer = document.createElement("div");
                spacer.className = "min-h-[54px] sm:min-h-[60px] rounded-xl bg-beras/40";
                grid.appendChild(spacer);
            }

            (payload.days || []).forEach(info => {
                const isSelected = info.date === selectedDate && !info.isBlocked;
                let cls = "bg-sawah/12 border-sawah/35 text-padi hover:bg-sawah/22 cursor-pointer";
                let label = `Sisa ${info.cateringLeft}`;
                let icon = "";

                if (info.isPast) {
                    cls = "bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed opacity-70";
                    label = "Lewat";
                } else if (info.status === "full") {
                    cls = "bg-[#FDE8E8] border-[#B91C1C]/40 text-[#991B1B] cursor-not-allowed opacity-85";
                    label = "Penuh";
                    icon = `<svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>`;
                } else if (isSelected) {
                    cls = "bg-padi border-padi text-beras ring-2 ring-emas cursor-pointer";
                    label = "Terpilih";
                } else if (info.status === "limited") {
                    cls = "bg-emas/22 border-emas/65 text-[#6F4B0C] hover:bg-emas/35 cursor-pointer";
                    label = "Hampir";
                }

                const btn = document.createElement("button");
                btn.type = "button";
                if (info.isBlocked) btn.setAttribute("aria-disabled", "true");
                btn.className = `rounded-xl border p-1.5 sm:p-2 text-left min-h-[54px] sm:min-h-[60px] flex flex-col justify-between transition-all ${cls}`;
                btn.innerHTML = `<div class="flex items-center justify-between gap-1"><span class="text-xs sm:text-sm font-extrabold tabular-nums">${info.day}</span>${icon}</div><span class="text-[9px] sm:text-[10px] font-semibold truncate">${label}</span>`;
                btn.title = info.isBlocked ? `${info.label}: ${info.note}` : `Pilih ${info.label} sebagai Tanggal PO`;

                btn.addEventListener("click", () => {
                    renderDetail(info);
                    if (info.isPast) {
                        window.showDeiToast(`Tanggal ${info.label} sudah lewat dan tidak dapat dipilih.`, true);
                        return;
                    }
                    if (info.status === "full") {
                        window.showDeiToast(`Slot pada ${info.label} sudah penuh / ditutup. Silakan pilih tanggal lain.`, true);
                        return;
                    }
                    selectedDate = info.date;
                    window.DEI_PO_DATE.set(selectedDate);
                    updateActiveBadge();
                    renderCalendar();
                    window.showDeiToast(`Tanggal PO dipilih: ${info.label}`);
                });

                grid.appendChild(btn);
            });
        }

        function renderDetail(info) {
            if (!info) return;
            const styleMap = {
                available: ["Tersedia", "bg-sawah/15 text-[#2B5924]", "border-l-sawah"],
                limited: ["Hampir Penuh", "bg-emas/25 text-[#7A510A]", "border-l-emas"],
                full: ["Terkunci Penuh", "bg-[#FEF2F2] text-[#B91C1C]", "border-l-[#B91C1C]"],
                past: ["Sudah Lewat", "bg-slate-200 text-slate-600", "border-l-slate-400"]
            }[info.status] || ["Tersedia", "bg-sawah/15 text-[#2B5924]", "border-l-sawah"];

            const box = document.getElementById("dk-quota-detail");
            box.className = `warm-card rounded-2xl p-5 border-l-4 ${styleMap[2]}`;
            box.innerHTML = `
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h3 class="font-serif-brand text-xl font-bold text-padi">${info.label}</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold ${styleMap[1]}">${styleMap[0]}</span>
                </div>
                <div class="grid grid-cols-2 gap-3 text-xs tabular-nums mb-3">
                    <div class="bg-beras rounded-xl p-3 border border-padi/10">
                        <p class="text-[#4D5E52]">Sisa Catering</p>
                        <p class="text-lg font-extrabold text-padi">${info.cateringLeft}/${info.cateringMax} paket</p>
                        <div class="w-full h-1.5 rounded-full bg-padi/12 mt-1.5"><div class="h-full rounded-full bg-sawah" style="width:${info.cateringMax > 0 ? Math.min(100, (info.cateringLeft / info.cateringMax) * 100) : 0}%"></div></div>
                    </div>
                    <div class="bg-beras rounded-xl p-3 border border-padi/10">
                        <p class="text-[#4D5E52]">Sisa Jajanan Basah</p>
                        <p class="text-lg font-extrabold text-padi">${info.jajananLeft}/${info.jajananMax} pcs</p>
                        <div class="w-full h-1.5 rounded-full bg-padi/12 mt-1.5"><div class="h-full rounded-full bg-emas" style="width:${info.jajananMax > 0 ? Math.min(100, (info.jajananLeft / info.jajananMax) * 100) : 0}%"></div></div>
                    </div>
                </div>
                <p class="text-xs text-[#4D5E52]">${info.note}</p>
                ${info.date === selectedDate && !info.isBlocked ? `<p class="text-[11px] font-bold text-[#2B5924] mt-2">✓ Aktif sebagai Tanggal PO pesanan Anda.</p>` : ''}
            `;
        }

        document.getElementById("cal-prev").addEventListener("click", () => {
            let y = payload.year, m = payload.month - 1;
            if (m < 1) { m = 12; y--; }
            loadMonth(y, m);
        });
        document.getElementById("cal-next").addEventListener("click", () => {
            let y = payload.year, m = payload.month + 1;
            if (m > 12) { m = 1; y++; }
            loadMonth(y, m);
        });

        document.getElementById("dk-ai-add").addEventListener("click", () => {
            if (!window.DEI_AUTH.requireLogin("Silakan login terlebih dahulu untuk memasukkan paket rekomendasi AI ke keranjang.")) return;
            window.DEI_PO_DATE.set(selectedDate);
            const combo = [["LWT", 2], ["TPH", 2], ["NGS", 25], ["PKT", 8]];
            combo.forEach(([code, qty]) => {
                const p = findByCode(code);
                if (p) window.DEI_CART.addItemObj(p, qty, p.variant || "Original", "Paket Rekomendasi Asisten AI");
            });
            window.openDeiCart();
            window.showDeiToast(`Paket AI masuk ke Keranjang PO untuk tanggal ${formatIndo(selectedDate)}!`);
        });

        async function sendPrompt(text) {
            const msgs = document.getElementById("dk-chat-msgs");
            const btn = document.getElementById("dk-chat-submit");

            const uWrap = document.createElement("div");
            uWrap.className = "flex justify-end";
            const uBubble = document.createElement("div");
            uBubble.className = "max-w-[82%] rounded-2xl rounded-tr-sm bg-padi text-beras px-4 py-3 text-sm shadow-sm";
            uBubble.textContent = text;
            uWrap.appendChild(uBubble);
            msgs.appendChild(uWrap);
            msgs.scrollTop = msgs.scrollHeight;

            btn.disabled = true;
            btn.textContent = "...";

            try {
                const res = await fetch(AI_URL, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": CSRF
                    },
                    body: JSON.stringify({ message: text })
                });
                const data = await res.json();

                const aiWrap = document.createElement("div");
                aiWrap.className = "flex justify-start";
                const card = document.createElement("div");
                card.className = "max-w-[92%] rounded-2xl rounded-tl-sm bg-white border border-padi/12 px-4 py-3.5 text-sm shadow-sm space-y-2.5";

                const p = document.createElement("p");
                p.className = "text-padi leading-snug";
                p.innerHTML = data.reply_html || "Maaf, silakan coba lagi.";
                card.appendChild(p);

                if (Array.isArray(data.items) && data.items.length > 0) {
                    const ul = document.createElement("ul");
                    ul.className = "space-y-1.5 text-[13px] bg-beras-kartu rounded-xl p-3 border border-padi/10 tabular-nums";
                    data.items.forEach(it => {
                        const li = document.createElement("li");
                        li.className = "flex justify-between gap-2";
                        const nameSp = document.createElement("span");
                        nameSp.textContent = `${it.qty} × ${it.name}`;
                        const prSp = document.createElement("span");
                        prSp.className = "font-bold text-padi";
                        prSp.textContent = window.formatRupiah(it.subtotal);
                        li.append(nameSp, prSp);
                        ul.appendChild(li);
                    });
                    if (data.items.length > 1) {
                        const totLi = document.createElement("li");
                        totLi.className = "pt-2 mt-1 border-t border-padi/15 flex justify-between font-extrabold text-padi";
                        totLi.innerHTML = `<span>Total Estimasi</span><span>${window.formatRupiah(data.total)}</span>`;
                        ul.appendChild(totLi);
                    }
                    card.appendChild(ul);

                    const addBtn = document.createElement("button");
                    addBtn.type = "button";
                    addBtn.className = "w-full btn-gold py-2.5 rounded-xl text-sm";
                    addBtn.textContent = "Masukkan ke Keranjang PO";
                    addBtn.addEventListener("click", () => {
                        if (!window.DEI_AUTH.requireLogin("Silakan login terlebih dahulu untuk memasukkan rekomendasi AI ke keranjang.")) return;
                        window.DEI_PO_DATE.set(selectedDate);
                        data.items.forEach(it => {
                            const metaItem = findByCode(it.code) || it;
                            window.DEI_CART.addItemObj({ ...metaItem, ...it }, it.qty, metaItem.variant || "Original", "Rekomendasi AI");
                        });
                        window.openDeiCart();
                        window.showDeiToast(`Rekomendasi AI masuk untuk Tanggal PO ${formatIndo(selectedDate)}!`);
                    });
                    card.appendChild(addBtn);
                }

                if (data.note) {
                    const note = document.createElement("p");
                    note.className = "text-xs font-semibold text-[#2B5924] bg-sawah/12 px-2.5 py-1.5 rounded-lg";
                    note.textContent = data.note;
                    card.appendChild(note);
                }

                aiWrap.appendChild(card);
                msgs.appendChild(aiWrap);
                msgs.scrollTop = msgs.scrollHeight;
            } catch (e) {
                window.showDeiToast("Gagal menghubungi Asisten Ema AI.", true);
            } finally {
                btn.disabled = false;
                btn.textContent = "Kirim";
            }
        }

        document.getElementById("dk-chat-form").addEventListener("submit", (e) => {
            e.preventDefault();
            const inp = document.getElementById("dk-chat-input");
            if (!inp.value.trim()) return;
            const val = inp.value.trim();
            inp.value = "";
            sendPrompt(val);
        });
        document.querySelectorAll(".dk-chip").forEach(c => c.addEventListener("click", () => sendPrompt(c.dataset.p)));

        updateActiveBadge();
        renderCalendar();
        const initialInfo = (payload.days || []).find(d => d.date === selectedDate) || (payload.days || []).find(d => !d.isBlocked) || (payload.days || [])[0];
        if (initialInfo) renderDetail(initialInfo);
    })();
</script>
@endpush
