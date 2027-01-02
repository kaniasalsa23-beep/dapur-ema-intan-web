<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#1F3B2C">
    <meta name="robots" content="noindex, nofollow">
    <title>Paspor Digital {{ $batch->batch_code }} &mdash; {{ $product?->name ?? 'Dapur Ema Intan' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        padi: { DEFAULT: '#1F3B2C', hutan: '#2D4F38', gelap: '#162B20' },
                        sawah: { DEFAULT: '#5E8C54', muda: '#7DA86B' },
                        emas: { DEFAULT: '#D99B26', hover: '#C2861B', lembut: '#F7EBD0' },
                        beras: { DEFAULT: '#FAF6EE', kartu: '#F3ECDE' },
                        aren: { DEFAULT: '#8C4A27' }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">

    <style>
        body.passport-bg {
            background-color: #EFE9DC;
            background-image:
                radial-gradient(circle at 20% 0%, rgba(217, 155, 38, 0.10), transparent 45%),
                radial-gradient(circle at 80% 100%, rgba(31, 59, 44, 0.10), transparent 45%);
            color: #1C2B21;
        }
        .passport-header {
            background-color: #1F3B2C;
            background-image:
                radial-gradient(circle at 90% 12%, rgba(217, 155, 38, 0.22), transparent 48%),
                radial-gradient(circle at 8% 88%, rgba(94, 140, 84, 0.26), transparent 52%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='110' viewBox='0 0 220 110'%3E%3Cg fill='none' stroke='%23D99B26' stroke-width='0.75' opacity='0.14'%3E%3Cpath d='M-10 22 Q 55 -2, 110 22 T 230 22'/%3E%3Cpath d='M-10 52 Q 55 28, 110 52 T 230 52'/%3E%3Cpath d='M-10 82 Q 55 58, 110 82 T 230 82'/%3E%3C/g%3E%3C/svg%3E");
            background-size: auto, auto, 220px 110px;
        }
        .cert-gold-rule {
            height: 3px;
            background: linear-gradient(90deg, #9F6D14 0%, #E8BC5A 35%, #D99B26 65%, #9F6D14 100%);
        }
        .passport-card {
            background: #FFFFFF;
            border: 1px solid rgba(31, 59, 44, 0.10);
            box-shadow: 0 12px 30px -18px rgba(31, 59, 44, 0.22);
        }
        .passport-sheet {
            background: #FAF6EE;
            box-shadow: 0 24px 60px -24px rgba(31, 59, 44, 0.35);
        }
        .verified-pill {
            background: linear-gradient(135deg, #1E7E46 0%, #2B9354 100%);
            box-shadow: 0 4px 14px -4px rgba(30, 126, 70, 0.55);
        }
        .passport-section-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #5E8C54;
        }
    </style>
</head>
<body class="passport-bg font-sans antialiased min-h-screen sm:py-6">
    @if(auth()->check() && auth()->user()->role === 'admin')
        <nav aria-label="Navigasi Admin" class="max-w-md mx-auto mb-0 sm:mb-3 px-3 sm:px-0 py-2.5 sm:py-0 bg-[#162B20] sm:bg-transparent border-b border-white/10 sm:border-0 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-1.5">
                <a href="{{ route('admin.dashboard.alias') }}"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#1F3B2C] hover:bg-[#2D4F38] text-[#FAF6EE] text-[11px] font-bold shadow-sm border border-[#E8BC5A]/30 transition-colors">
                    <span>&larr; Dashboard Admin</span>
                </a>
                <a href="{{ route('admin.suppliers_qr', ['preview' => $batch->batch_code]) }}"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#FAF6EE] hover:bg-[#F3ECDE] text-[#1F3B2C] text-[11px] font-bold shadow-sm border border-[#1F3B2C]/15 transition-colors">
                    <span>Master Pemasok &amp; QR</span>
                </a>
            </div>
            <a href="{{ route('admin.suppliers_qr', ['preview' => $batch->batch_code, 'edit' => $batch->batch_code]) }}"
               class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-[#D99B26] hover:bg-[#C2861B] text-[#1F3B2C] text-[11px] font-extrabold shadow-sm transition-colors">
                <span>Edit Isi</span>
            </a>
        </nav>
    @endif

    <main class="passport-sheet max-w-md mx-auto min-h-screen sm:min-h-0 sm:rounded-[28px] overflow-hidden border border-[#1F3B2C]/10 flex flex-col">

        {{-- 1. HEADER SERTIFIKAT RESMI --}}
        <header class="passport-header text-[#FAF6EE] px-5 pt-6 pb-5 relative">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="p-0.5 rounded-full bg-gradient-to-br from-[#F2CE74] via-[#D99B26] to-[#9B6B12] shrink-0 shadow-md">
                        <img src="{{ asset('assets/logo.svg') }}" alt="Logo Dapur Ema Intan" width="48" height="48"
                             class="w-11 h-11 rounded-full block bg-[#1F3B2C]">
                    </div>
                    <div class="min-w-0">
                        <p class="font-serif-brand text-lg font-bold leading-tight text-[#FAF6EE] truncate">Dapur Ema Intan</p>
                        <p class="text-[10px] tracking-[0.14em] uppercase text-[#DCE6CF] font-semibold mt-0.5">
                            Kuliner Khas Sunda &bull; Kuningan
                        </p>
                    </div>
                </div>

                {{-- Segel verifikasi kecil --}}
                <div class="w-9 h-9 rounded-full bg-[#1E7E46]/30 border border-[#7EE081]/50 flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-5 h-5 text-[#9DF0A0]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l7 4v6c0 5-3.5 9.5-7 10-3.5-.5-7-5-7-10V6l7-4z"/>
                        <polyline points="9 12 11 14 15 10"/>
                    </svg>
                </div>
            </div>

            {{-- Badge Resmi Hijau --}}
            <div class="mt-4">
                <span class="verified-pill inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-extrabold tracking-[0.07em] uppercase text-white border border-white/25">
                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span>Terverifikasi Asli &bull; Paspor Digital Produk</span>
                </span>
            </div>

            {{-- Kode Batch & Status Mutu --}}
            <div class="mt-4 rounded-2xl bg-black/20 border border-[#E8BC5A]/30 backdrop-blur-xs p-3.5 grid grid-cols-2 gap-3">
                <div class="min-w-0">
                    <p class="text-[9.5px] uppercase tracking-[0.14em] text-[#F2DC9F] font-semibold">Kode Batch</p>
                    <p class="text-[15px] font-extrabold text-white tabular-nums tracking-wide mt-0.5 truncate">{{ $batch->batch_code }}</p>
                </div>
                <div class="min-w-0 border-l border-white/15 pl-3">
                    <p class="text-[9.5px] uppercase tracking-[0.14em] text-[#F2DC9F] font-semibold">Status Mutu</p>
                    <p class="text-[11.5px] font-bold text-[#B8F5BB] leading-snug mt-0.5">{{ $statusMutu }}</p>
                </div>
            </div>
        </header>
        <div class="cert-gold-rule" aria-hidden="true"></div>

        {{-- KONTEN UTAMA --}}
        <div class="px-4 py-5 space-y-4 flex-1">

            {{-- 2. FOTO & IDENTITAS PRODUK --}}
            <section class="passport-card rounded-2xl overflow-hidden" aria-label="Identitas Produk">
                <div class="relative aspect-[16/10] bg-[#F3ECDE] overflow-hidden">
                    @if($photoUrl)
                        <img src="{{ $photoUrl }}" alt="{{ $product?->name }}"
                             class="w-full h-full object-cover object-center">
                    @else
                        <div class="w-full h-full p-6 flex items-center justify-center">
                            {!! \App\Support\ProductCatalogMeta::productEmblemSvg($emblem, $product?->category_key ?? 'kering') !!}
                        </div>
                    @endif
                    <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#1F3B2C]/70 to-transparent pointer-events-none"></div>
                    @if($product?->category?->name)
                        <span class="absolute top-3 left-3 inline-flex items-center px-2.5 py-1 rounded-full bg-[#FAF6EE]/95 text-[#1F3B2C] text-[10px] font-extrabold tracking-wide shadow-sm border border-[#1F3B2C]/10">
                            {{ $product->category->name }}
                        </span>
                    @endif
                </div>

                <div class="p-4 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <h1 class="font-serif-brand text-[22px] font-bold text-[#1F3B2C] leading-tight">
                            {{ $product?->name ?? 'Produk Dapur Ema Intan' }}
                        </h1>
                        @if($product?->code)
                            <span class="shrink-0 text-[10px] font-extrabold px-2 py-0.5 rounded-md bg-[#F3ECDE] text-[#8C4A27] border border-[#8C4A27]/20 tabular-nums mt-0.5">
                                {{ $product->code }}
                            </span>
                        @endif
                    </div>

                    <div class="flex items-start gap-2 text-xs text-[#4D5E52] bg-[#FAF6EE] rounded-xl px-3 py-2 border border-[#1F3B2C]/10">
                        <svg class="w-4 h-4 text-[#8C4A27] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                            <line x1="12" y1="22.08" x2="12" y2="12"/>
                        </svg>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#8C4A27]">Kemasan &amp; Berat / Isi</p>
                            <p class="font-semibold text-[#1F3B2C] leading-snug mt-0.5">{{ $packagingLabel }}</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 3. MENGENAL PRODUK (BENTUK, TEKSTUR & CITA RASA) --}}
            <section class="passport-card rounded-2xl p-4 space-y-3" aria-label="Mengenal Produk">
                <div>
                    <p class="passport-section-label">Profil Kuliner Sunda Kuningan</p>
                    <h2 class="font-serif-brand text-lg font-bold text-[#1F3B2C] mt-0.5">Mengenal Produk</h2>
                </div>

                <p class="text-[13px] text-[#354639] leading-relaxed">
                    {{ $profile['deskripsi'] }}
                </p>

                <div class="grid grid-cols-1 gap-2.5 pt-0.5">
                    @php
                        $sensoryItems = [
                            [
                                'title' => 'Bentuk & Tampilan',
                                'value' => $profile['bentuk'],
                                'bg' => 'bg-[#F3ECDE]/75',
                                'icon_color' => 'text-[#8C4A27]',
                                'icon' => '<path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>',
                            ],
                            [
                                'title' => 'Tekstur',
                                'value' => $profile['tekstur'],
                                'bg' => 'bg-[#F0F6EE]',
                                'icon_color' => 'text-[#2D4F38]',
                                'icon' => '<path d="M12 22c4.97 0 9-4.03 9-9-4.97 0-9-4.03-9-9-4.97 0-9 4.03-9 9s4.03 9 9 9z"/><path d="M12 13v.01"/>',
                            ],
                            [
                                'title' => 'Aroma',
                                'value' => $profile['aroma'],
                                'bg' => 'bg-[#FEF9EC]',
                                'icon_color' => 'text-[#9F6D14]',
                                'icon' => '<path d="M8 14s1.5-2 1.5-4.5S8 5 8 5"/><path d="M12 16s1.5-2 1.5-4.5S12 7 12 7"/><path d="M16 14s1.5-2 1.5-4.5S16 5 16 5"/><path d="M5 19h14"/>',
                            ],
                            [
                                'title' => 'Cita Rasa Khas',
                                'value' => $profile['rasa'],
                                'bg' => 'bg-[#F7EFE8]',
                                'icon_color' => 'text-[#8C4A27]',
                                'icon' => '<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>',
                            ],
                        ];
                    @endphp
                    @foreach($sensoryItems as $si)
                        <div class="rounded-xl {{ $si['bg'] }} border border-[#1F3B2C]/8 p-3 flex items-start gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-white border border-[#1F3B2C]/10 flex items-center justify-center shrink-0 mt-0.5 {{ $si['icon_color'] }}">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $si['icon'] !!}</svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[11px] font-extrabold text-[#1F3B2C]">{{ $si['title'] }}</p>
                                <p class="text-[12px] text-[#354639] leading-snug mt-0.5">{{ $si['value'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- 4. DETAIL BATCH & KEAMANAN PANGAN --}}
            <section class="passport-card rounded-2xl p-4 space-y-3" aria-label="Detail Batch dan Keamanan Pangan">
                <div>
                    <p class="passport-section-label">Keamanan Pangan &amp; Kesegaran</p>
                    <h2 class="font-serif-brand text-lg font-bold text-[#1F3B2C] mt-0.5">Detail Batch &amp; Penyimpanan</h2>
                </div>

                <div class="grid grid-cols-2 gap-2.5 text-xs">
                    <div class="rounded-xl bg-[#FAF6EE] border border-[#1F3B2C]/12 p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#4D5E52]">Tanggal Produksi</p>
                        <p class="text-[13px] font-extrabold text-[#1F3B2C] mt-1 tabular-nums leading-snug">{{ $prodLabel }}</p>
                    </div>
                    <div class="rounded-xl bg-[#FEF9EC] border border-[#D99B26]/55 p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#8A5A0A]">Batas Aman Konsumsi</p>
                        <p class="text-[13px] font-extrabold text-[#6F4B0C] mt-1 tabular-nums leading-snug">{{ $expLabel }}</p>
                    </div>
                    <div class="col-span-2 rounded-xl bg-[#F0F6EE] border border-[#5E8C54]/30 px-3 py-2.5 flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold text-[#2D4F38]">Masa Simpan Alami</span>
                        <span class="text-xs font-extrabold text-[#1F3B2C] bg-white px-2.5 py-0.5 rounded-full border border-[#5E8C54]/25 tabular-nums">
                            {{ $shelfDays }} hari ({{ $shelfLabel }})
                        </span>
                    </div>
                </div>

                <div class="rounded-xl bg-[#FAF6EE] border border-[#1F3B2C]/10 p-3 space-y-2.5">
                    <div>
                        <p class="text-[10.5px] font-extrabold uppercase tracking-wider text-[#1F3B2C] flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#5E8C54]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            Panduan Penyimpanan
                        </p>
                        <p class="text-[12px] text-[#354639] leading-relaxed mt-1">{{ $profile['penyimpanan'] }}</p>
                    </div>
                    <div class="border-t border-[#1F3B2C]/10 pt-2.5">
                        <p class="text-[10.5px] font-extrabold uppercase tracking-wider text-[#8C4A27] flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#D99B26]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                            Saran Penyajian Terbaik
                        </p>
                        <p class="text-[12px] text-[#354639] leading-relaxed mt-1">{{ $profile['penyajian'] }}</p>
                    </div>
                </div>
            </section>

            {{-- 5. KOMPOSISI BAHAN BAKU & ASAL PETANI LOKAL (FARM-TO-TABLE) --}}
            <section class="passport-card rounded-2xl p-4 space-y-3.5" aria-label="Komposisi dan Asal Petani Lokal">
                <div>
                    <p class="passport-section-label">Transparansi Farm-to-Table</p>
                    <h2 class="font-serif-brand text-lg font-bold text-[#1F3B2C] mt-0.5">Komposisi &amp; Asal Petani Lokal</h2>
                </div>

                {{-- Daftar Bahan Baku Utama (dari relasi BOM database jika tersedia) --}}
                <div>
                    <p class="text-[11px] font-extrabold text-[#1F3B2C] mb-2">Bahan Baku Utama</p>
                    @if($bomIngredients->isNotEmpty())
                        <ul class="space-y-1.5">
                            @foreach($bomIngredients as $ing)
                                <li class="flex items-center justify-between gap-2 rounded-xl bg-[#FAF6EE] border border-[#1F3B2C]/8 px-3 py-2 text-[12px]">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#5E8C54] shrink-0"></span>
                                        <span class="font-bold text-[#1F3B2C] truncate">{{ $ing['name'] }}</span>
                                    </div>
                                    <span class="text-[10.5px] font-semibold text-[#5E8C54] shrink-0 text-right">{{ $ing['supplier'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @elseif(!empty($fallbackIngredients))
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($fallbackIngredients as $ingText)
                                <span class="px-2.5 py-1 rounded-full bg-[#FAF6EE] border border-[#1F3B2C]/12 text-[11.5px] font-semibold text-[#1F3B2C]">
                                    {{ $ingText }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-[12px] text-[#4D5E52]">Bahan segar pilihan petani lokal Kabupaten Kuningan tanpa bahan pengawet.</p>
                    @endif
                </div>

                {{-- Kartu Asal Petani Lokal Pemasok Utama --}}
                <div class="rounded-2xl bg-[#F3ECDE] border border-[#8C4A27]/22 p-3.5 space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#8C4A27]">Pemasok Petani Lokal</p>
                        <span class="text-[10px] font-bold text-[#2D4F38] bg-white/80 px-2 py-0.5 rounded-full border border-[#1F3B2C]/10">
                            Panen {{ $panenLabel }}
                        </span>
                    </div>
                    <p class="font-serif-brand text-[17px] font-bold text-[#1F3B2C] leading-snug">{{ $supplierName }}</p>
                    <p class="text-[12px] text-[#354639] flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-[#8C4A27] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>{{ $supplierVillage }}</span>
                    </p>
                    <p class="text-[11.5px] text-[#4D5E52] leading-snug pt-0.5">
                        <strong class="text-[#1F3B2C]">Komoditas:</strong> {{ $supplierCommodity }}
                    </p>
                    @if($secondarySupplier)
                        <p class="text-[11px] text-[#4D5E52] border-t border-[#8C4A27]/15 pt-1.5 mt-1.5">
                            Mitra pendukung: <strong class="text-[#1F3B2C]">{{ $secondarySupplier }}</strong>, Kab. Kuningan
                        </p>
                    @endif
                </div>

                {{-- Catatan Tambahan Bahan Baku / Asal Petani (Opsional) --}}
                @if(!empty($catatanBahan))
                    <div class="rounded-xl bg-[#FEF9EC] border border-[#D99B26]/45 p-3">
                        <p class="text-[10.5px] font-extrabold uppercase tracking-wider text-[#8A5A0A] mb-1">Catatan Bahan &amp; Asal Petani</p>
                        <p class="text-[12px] text-[#5C3F0A] leading-relaxed">{{ $catatanBahan }}</p>
                    </div>
                @endif

                {{-- Ringkasan Proses Produksi Higienis --}}
                <div class="rounded-xl bg-[#F0F6EE]/80 border border-[#5E8C54]/25 p-3">
                    <p class="text-[10.5px] font-extrabold uppercase tracking-wider text-[#2D4F38] mb-1">Proses Produksi Higienis</p>
                    <p class="text-[12px] text-[#354639] leading-relaxed">{{ $profile['proses'] }}</p>
                </div>
            </section>

            {{-- 6. AKSI MINIMALIS DI PALING BAWAH --}}
            <section class="pt-1 pb-2 text-center space-y-3" aria-label="Tindakan Produk">
                <a href="{{ route('catalog.index', ['reorder' => $batch->batch_code]) }}"
                   class="btn-gold w-full py-3.5 px-5 rounded-2xl text-sm font-extrabold inline-flex items-center justify-center gap-2 tracking-wide">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 4 23 10 17 10"/>
                        <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                    </svg>
                    <span>Pesan Ulang 1 Klik</span>
                </a>

                <div>
                    <a href="{{ route('catalog.index') }}"
                       class="inline-block text-[11.5px] font-semibold text-[#4D5E52] hover:text-[#1F3B2C] underline decoration-[#1F3B2C]/25 underline-offset-4 transition-colors">
                        Lihat Katalog Dapur Ema Intan
                    </a>
                </div>
            </section>
        </div>

        {{-- Footer sertifikat sangat ringkas --}}
        <footer class="px-5 py-3.5 bg-[#1F3B2C] text-[#DCE6CF] text-center">
            <p class="text-[10px] font-semibold tracking-wide">
                Dokumen Verifikasi Resmi &bull; {{ $storeSetting->store_name }}
            </p>
            <p class="text-[9.5px] text-[#B8C9AE] mt-0.5 leading-snug">
                {{ $storeSetting->footer_address }}
            </p>
        </footer>
    </main>
</body>
</html>
