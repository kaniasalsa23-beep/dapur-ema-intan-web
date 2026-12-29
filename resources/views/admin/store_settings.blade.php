@extends('layouts.admin')

@section('title', 'Pengaturan Toko & Lokasi Maps — Admin Dapur Ema Intan')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <style>
        #admin-map-picker { height: 300px; z-index: 1; }
    </style>
@endpush

@section('topbar')
    <header class="bg-white/85 backdrop-blur border-b border-padi/10 px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-sawah">Informasi Publik &amp; Lokasi</p>
            <h1 class="font-serif-brand text-2xl font-bold text-padi">Pengaturan Toko &amp; Lokasi Maps</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('catalog.index') }}#lokasi" class="btn-forest px-4 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
                Lihat Peta di Toko &rarr;
            </a>
        </div>
    </header>
@endsection

@section('content')
    <div class="p-4 sm:p-6 max-w-6xl mx-auto space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Form Pengaturan Toko --}}
            <form action="{{ route('admin.settings.update') }}" method="POST" class="lg:col-span-6 warm-card rounded-2xl p-5 sm:p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <h2 class="font-serif-brand text-xl font-bold text-padi">Data Alamat, Kontak &amp; Google Maps</h2>
                    <p class="text-xs text-[#4D5E52] mt-0.5">Perubahan yang disimpan langsung memperbarui kartu lokasi, iframe peta, tombol "Buka di Google Maps", serta footer di seluruh halaman.</p>
                </div>

                <div>
                    <label for="store_name" class="block text-xs font-bold text-padi uppercase tracking-wider mb-1">Nama Toko / Dapur *</label>
                    <input id="store_name" name="store_name" type="text" required value="{{ old('store_name', $setting->store_name) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm focus:outline-none focus:ring-2 focus:ring-emas">
                    @error('store_name') <p class="text-xs text-[#B91C1C] font-semibold mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="address" class="block text-xs font-bold text-padi uppercase tracking-wider mb-1">Alamat Lengkap Toko / Dapur *</label>
                    <textarea id="address" name="address" rows="3" required
                              class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm focus:outline-none focus:ring-2 focus:ring-emas"
                              placeholder="Desa, Kecamatan, Kabupaten, Provinsi">{{ old('address', $setting->address) }}</textarea>
                    @error('address') <p class="text-xs text-[#B91C1C] font-semibold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="operating_hours" class="block text-xs font-bold text-padi uppercase tracking-wider mb-1">Jam Operasional *</label>
                        <input id="operating_hours" name="operating_hours" type="text" required value="{{ old('operating_hours', $setting->operating_hours) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm focus:outline-none focus:ring-2 focus:ring-emas"
                               placeholder="Senin – Minggu, 07.00 – 19.00 WIB">
                        @error('operating_hours') <p class="text-xs text-[#B91C1C] font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="whatsapp_number" class="block text-xs font-bold text-padi uppercase tracking-wider mb-1">Nomor WhatsApp Resmi *</label>
                        <input id="whatsapp_number" name="whatsapp_number" type="tel" required value="{{ old('whatsapp_number', $setting->whatsapp_display) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-emas"
                               placeholder="081224831377">
                        @error('whatsapp_number') <p class="text-xs text-[#B91C1C] font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <hr class="border-padi/10">

                <div class="space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-aren">Titik Lokasi Google Maps</p>
                        <button type="button" id="btn-clear-coords" class="text-[11px] font-bold text-[#4D5E52] hover:text-padi underline">
                            Gunakan Pencarian Alamat Saja
                        </button>
                    </div>

                    <div>
                        <label for="maps_url" class="block text-xs font-bold text-padi mb-1">Link Google Maps (Opsional &mdash; tempel link share Google Maps)</label>
                        <div class="flex gap-2">
                            <input id="maps_url" name="maps_url" type="url" value="{{ old('maps_url', $setting->maps_url) }}"
                                   class="flex-1 min-w-0 px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emas"
                                   placeholder="https://www.google.com/maps/...">
                            <button type="button" id="btn-parse-url" class="px-3 py-2 rounded-xl bg-beras-kartu hover:bg-emas/25 border border-padi/15 text-padi text-xs font-bold shrink-0">
                                Ambil Titik
                            </button>
                        </div>
                        @error('maps_url') <p class="text-xs text-[#B91C1C] font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="maps_query" class="block text-xs font-bold text-padi mb-1">Kata Kunci / Query Peta (dipakai jika koordinat kosong)</label>
                        <input id="maps_query" name="maps_query" type="text" value="{{ old('maps_query', $setting->maps_query) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-beras border border-padi/20 text-sm focus:outline-none focus:ring-2 focus:ring-emas"
                               placeholder="Desa Karangkancana, Kecamatan Karangkancana, Kuningan">
                        @error('maps_query') <p class="text-xs text-[#B91C1C] font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="latitude" class="block text-xs font-bold text-padi mb-1">Latitude</label>
                            <input id="latitude" name="latitude" type="number" step="0.0000001" value="{{ old('latitude', $setting->latitude) }}"
                                   class="w-full px-3 py-2.5 rounded-xl bg-beras border border-padi/20 text-xs sm:text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-emas"
                                   placeholder="-7.0878500">
                            @error('latitude') <p class="text-xs text-[#B91C1C] font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="longitude" class="block text-xs font-bold text-padi mb-1">Longitude</label>
                            <input id="longitude" name="longitude" type="number" step="0.0000001" value="{{ old('longitude', $setting->longitude) }}"
                                   class="w-full px-3 py-2.5 rounded-xl bg-beras border border-padi/20 text-xs sm:text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-emas"
                                   placeholder="108.6657500">
                            @error('longitude') <p class="text-xs text-[#B91C1C] font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex flex-wrap gap-3">
                    <button type="submit" class="flex-1 btn-gold py-3 rounded-xl text-sm font-extrabold">
                        Simpan Pengaturan Lokasi &amp; Toko
                    </button>
                </div>
            </form>

            {{-- Kolom Kanan: Picker Peta Interaktif + Pratinjau Google Maps --}}
            <div class="lg:col-span-6 space-y-5">
                <section class="warm-card rounded-2xl p-5 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-sawah">Pilih Titik Interaktif</p>
                            <h2 class="font-serif-brand text-lg font-bold text-padi">Klik atau Geser Pin Lokasi</h2>
                        </div>
                        <button type="button" id="btn-reset-kuningan" class="text-[11px] font-bold px-3 py-1.5 rounded-lg bg-beras-kartu border border-padi/15 text-padi hover:bg-emas/25">
                            Pusatkan ke Kuningan
                        </button>
                    </div>
                    <div id="admin-map-picker" class="rounded-2xl overflow-hidden border border-padi/15"></div>
                    <p id="picker-status" class="text-[11px] text-[#4D5E52]">
                        Klik sembarang titik di peta atau geser marker untuk mengisi <strong>Latitude</strong>, <strong>Longitude</strong>, dan memperbarui pratinjau Google Maps secara otomatis.
                    </p>
                </section>

                <section class="warm-card rounded-2xl overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-padi/10 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-aren">Pratinjau Live</p>
                            <h3 class="font-serif-brand text-base font-bold text-padi">Tampilan Iframe Google Maps di Toko</h3>
                        </div>
                        <a id="preview-open-link" href="{{ $setting->maps_open_url }}" target="_blank" rel="noopener"
                           class="px-3 py-1.5 rounded-lg bg-padi text-beras text-[11px] font-bold hover:bg-padi-hutan shrink-0">
                            Buka di Google Maps
                        </a>
                    </div>
                    <iframe id="preview-gmap-frame"
                            title="Pratinjau Google Maps"
                            src="{{ $setting->maps_embed_url }}"
                            class="w-full h-[270px] border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    (function () {
        const latInput = document.getElementById("latitude");
        const lngInput = document.getElementById("longitude");
        const queryInput = document.getElementById("maps_query");
        const addrInput = document.getElementById("address");
        const urlInput = document.getElementById("maps_url");
        const iframe = document.getElementById("preview-gmap-frame");
        const openLink = document.getElementById("preview-open-link");
        const statusEl = document.getElementById("picker-status");

        const defaultLat = -7.08785;
        const defaultLng = 108.66575;

        const initLat = parseFloat(latInput.value) || defaultLat;
        const initLng = parseFloat(lngInput.value) || defaultLng;

        const map = L.map("admin-map-picker").setView([initLat, initLng], 14);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: "&copy; OpenStreetMap"
        }).addTo(map);

        const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);

        let iframeTimer = null;
        function refreshPreview() {
            clearTimeout(iframeTimer);
            iframeTimer = setTimeout(() => {
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);
                const q = (queryInput.value || addrInput.value || "").trim();

                if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
                    const pair = `${lat.toFixed(7)},${lng.toFixed(7)}`;
                    iframe.src = `https://maps.google.com/maps?q=${encodeURIComponent(pair)}&t=&z=15&ie=UTF8&iwloc=&output=embed`;
                    openLink.href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(pair)}`;
                } else if (q) {
                    iframe.src = `https://maps.google.com/maps?q=${encodeURIComponent(q)}&t=&z=14&ie=UTF8&iwloc=&output=embed`;
                    openLink.href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(q)}`;
                }
            }, 350);
        }

        function setCoords(lat, lng, moveMap) {
            const rLat = Number(lat).toFixed(7);
            const rLng = Number(lng).toFixed(7);
            latInput.value = rLat;
            lngInput.value = rLng;
            marker.setLatLng([lat, lng]);
            if (moveMap) map.setView([lat, lng], 15);
            statusEl.textContent = `Titik terpilih: ${rLat}, ${rLng}. Jangan lupa klik "Simpan Pengaturan Lokasi & Toko".`;
            refreshPreview();
        }

        map.on("click", (e) => setCoords(e.latlng.lat, e.latlng.lng, false));
        marker.on("dragend", () => {
            const pos = marker.getLatLng();
            setCoords(pos.lat, pos.lng, false);
        });

        [latInput, lngInput].forEach(el => {
            el.addEventListener("change", () => {
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);
                if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
                    marker.setLatLng([lat, lng]);
                    map.setView([lat, lng], 15);
                }
                refreshPreview();
            });
        });

        [queryInput, addrInput].forEach(el => el.addEventListener("input", refreshPreview));

        document.getElementById("btn-parse-url")?.addEventListener("click", () => {
            const raw = (urlInput.value || "").trim();
            if (!raw) return;
            const patterns = [
                /@(-?\d+\.\d+),(-?\d+\.\d+)/,
                /!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/,
                /[?&](?:q|ll|query|center)=(-?\d+\.\d+)(?:%2C|,)\s*(-?\d+\.\d+)/i
            ];
            for (const p of patterns) {
                const m = raw.match(p);
                if (m) {
                    setCoords(parseFloat(m[1]), parseFloat(m[2]), true);
                    return;
                }
            }
            statusEl.textContent = "Link Google Maps belum memuat angka koordinat. Anda dapat memilih titik langsung di peta di atas.";
        });

        document.getElementById("btn-clear-coords")?.addEventListener("click", () => {
            latInput.value = "";
            lngInput.value = "";
            statusEl.textContent = "Koordinat dikosongkan. Peta akan mengikuti Kata Kunci / Alamat Lengkap.";
            refreshPreview();
        });

        document.getElementById("btn-reset-kuningan")?.addEventListener("click", () => {
            setCoords(defaultLat, defaultLng, true);
        });
    })();
</script>
@endpush
