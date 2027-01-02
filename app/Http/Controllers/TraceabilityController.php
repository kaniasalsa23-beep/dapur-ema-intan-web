<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductionBatch;
use App\Models\StoreSetting;
use App\Support\ProductCatalogMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TraceabilityController extends Controller
{
    public const WA_DISPLAY = '081224831377';
    public const WA_INTL = '6281224831377';

    /**
     * Halaman Lacak dengan proteksi privasi:
     * - SUDAH LOGIN: tampilkan otomatis pesanan HANYA milik akun aktif (user_id) tanpa pencarian nama publik.
     * - BELUM LOGIN (Guest): hanya tampilkan Lacak QR / Traceability Kemasan (tanpa daftar/pencarian pesanan).
     */
    public function index(Request $request): View
    {
        $orders = collect();
        if (Auth::check()) {
            $orders = Order::with(['user', 'items.product'])
                ->where('user_id', Auth::id())
                ->orderByDesc('id')
                ->get();
        }

        $allBatches = ProductionBatch::with(['product.category', 'supplier'])
            ->orderByDesc('prod_date')
            ->orderBy('id')
            ->get();

        $batchQuery = strtoupper(trim((string) $request->query('batch', '')));
        $filteredBatches = $batchQuery !== ''
            ? $allBatches->filter(fn ($b) => str_contains(strtoupper($b->batch_code), $batchQuery) || str_contains(strtoupper($b->product?->name ?? ''), $batchQuery))->values()
            : $allBatches;

        return view('trace.track_orders', [
            'orders' => $orders,
            'allBatches' => $filteredBatches,
            'batchQuery' => $batchQuery,
            'waDisplay' => self::WA_DISPLAY,
            'waIntl' => self::WA_INTL,
            'statusSteps' => [
                'pending' => ['label' => 'Menunggu Pembayaran', 'step' => 1],
                'confirmed' => ['label' => 'Dikonfirmasi', 'step' => 2],
                'in_production' => ['label' => 'Sedang Diproduksi', 'step' => 3],
                'ready' => ['label' => 'Siap Diambil / Dikirim', 'step' => 4],
                'completed' => ['label' => 'Selesai', 'step' => 5],
            ],
        ]);
    }

    /**
     * Bangun URL halaman verifikasi resmi (/verifikasi/{batch_code}) berbasis APP_URL saat ini
     * agar isi QR Code selalu siap dipindai dari ponsel.
     */
    public static function verifyQrUrl(string $batchCode): string
    {
        $appUrl = rtrim((string) config('app.url'), '/');
        $relative = route('trace.verify', ['batch_code' => $batchCode], false);

        return $appUrl !== '' ? $appUrl . $relative : route('trace.verify', ['batch_code' => $batchCode]);
    }

    /**
     * Halaman detail jejak asal bahan QR Code kemasan (/trace/{batch_code}).
     */
    public function show(string $batchCode): View
    {
        $code = strtoupper(trim($batchCode));
        $allBatches = ProductionBatch::with(['product.category', 'supplier'])
            ->orderByDesc('prod_date')
            ->orderBy('id')
            ->get();

        $batch = $allBatches->firstWhere('batch_code', $code);
        if (! $batch) {
            abort(404, "Kode batch {$code} tidak ditemukan dalam sistem traceability Dapur Ema Intan.");
        }

        $traceUrl = route('trace.show', ['batch_code' => $batch->batch_code]);
        $verifyUrl = self::verifyQrUrl($batch->batch_code);
        $qrSvg = (string) QrCode::format('svg')
            ->size(116)
            ->margin(1)
            ->color(30, 58, 42)
            ->backgroundColor(255, 255, 255)
            ->generate($verifyUrl);

        $meta = $batch->product?->meta ?? [];
        $prodLabel = ProductCatalogMeta::tanggalIndo($batch->prod_date);
        $expLabel = ProductCatalogMeta::tanggalIndo($batch->exp_date);
        $supplierName = $batch->supplier?->name ?? 'Poktan Lokal Kuningan';
        $supplierVillage = $batch->supplier?->village ?? 'Kab. Kuningan';
        $secondary = $meta['secondary_supplier'] ?? 'Petani Kebun Jalaksana';
        $packaging = $meta['packaging'] ?? 'Kemasan food-grade & label QR resmi Dapur Ema Intan';
        $panenDate = ProductCatalogMeta::tanggalIndo($batch->prod_date->copy()->subDays(2));

        $timeline = [
            [
                'step' => 1,
                'title' => 'Panen Bahan Tani Lokal',
                'meta' => $panenDate . ' • ' . $supplierVillage,
                'desc' => "Bahan baku utama ({$batch->supplier?->commodity}) dipasok langsung oleh {$supplierName} ({$supplierVillage}) bersama mitra {$secondary}, Kabupaten Kuningan.",
            ],
            [
                'step' => 2,
                'title' => 'Pengolahan Tradisional Higienis',
                'meta' => $prodLabel . ' • Dapur Ema Intan',
                'desc' => "Produk {$batch->product?->name} diolah higienis sesuai resep turun-temurun khas Sunda tanpa bahan pengawet di Dapur Ema Intan, Kuningan.",
            ],
            [
                'step' => 3,
                'title' => 'Pengemasan & Pelabelan QR',
                'meta' => $prodLabel . ' • Stiker QR Terverifikasi',
                'desc' => "Dikemas dalam {$packaging} dan diberi kode batch unik {$batch->batch_code} untuk ketertelusuran penuh.",
            ],
            [
                'step' => 4,
                'title' => 'Panduan Konsumsi Terbaik',
                'meta' => 'Baik sebelum ' . $expLabel,
                'desc' => "Simpan di tempat sejuk dan bersih agar cita rasa, aroma, dan mutu kesegaran terjaga hingga batas aman konsumsi ({$batch->product?->shelf_label}).",
            ],
        ];

        return view('trace.show', [
            'batch' => $batch,
            'allBatches' => $allBatches,
            'qrSvg' => $qrSvg,
            'traceUrl' => $traceUrl,
            'timeline' => $timeline,
            'storyTitle' => $meta['story_title'] ?? "Warisan Rasa Asli {$batch->product?->name}",
            'storyBody' => $meta['story_body'] ?? "Setiap kemasan {$batch->product?->name} dari Dapur Ema Intan lahir dari kerja sama erat dengan petani lokal {$supplierName} di Kabupaten Kuningan.",
            'notFound' => false,
            'searchedCode' => $code,
        ]);
    }

    /**
     * Halaman khusus hasil scan QR Code bergaya "Paspor Digital / Verifikasi Produk Resmi"
     * (/verifikasi/{batch_code}) — mandiri, mobile-first, tanpa layout toko.
     */
    public function verify(string $batchCode): View
    {
        $code = strtoupper(trim($batchCode));

        $batch = ProductionBatch::with([
            'product.category',
            'product.bomRecipes.ingredient',
            'supplier',
        ])
            ->whereRaw('UPPER(batch_code) = ?', [$code])
            ->first();

        if (! $batch) {
            abort(404, "Kode batch {$code} tidak ditemukan dalam sistem verifikasi resmi Dapur Ema Intan.");
        }

        $product = $batch->product;
        $productCode = (string) ($product?->code ?? '');
        $meta = $product?->meta ?? [];
        $profile = ProductCatalogMeta::verifyProfile($productCode, $product?->name);
        $saved = is_array($batch->passport_data) ? $batch->passport_data : [];
        $pick = static fn (string $key, string $fallback = ''): string =>
            trim((string) ($saved[$key] ?? '')) !== '' ? trim((string) $saved[$key]) : $fallback;

        $profile['bentuk'] = $pick('bentuk', $profile['bentuk']);
        $profile['tekstur'] = $pick('tekstur', $profile['tekstur']);
        $profile['aroma'] = $pick('aroma', $profile['aroma']);
        $profile['rasa'] = $pick('rasa', $profile['rasa']);
        $profile['deskripsi'] = $pick('deskripsi', $profile['deskripsi']);
        $profile['proses'] = $pick('proses', $profile['proses']);
        $profile['penyimpanan'] = $pick('penyimpanan', $profile['penyimpanan']);
        $profile['penyajian'] = $pick('penyajian', $profile['penyajian']);
        $statusMutu = $pick('status_mutu', 'Lulus Uji Dapur • Tanpa Pengawet');
        $catatanBahan = trim((string) ($saved['catatan_bahan'] ?? ''));

        $emblem = $meta['emblem'] ?? 'opak_asin';
        $photoRelPath = "images/{$emblem}.jpg";
        $photoUrl = file_exists(public_path($photoRelPath)) ? asset($photoRelPath) : null;

        $bomIngredients = collect();
        if ($product && $product->bomRecipes->isNotEmpty()) {
            $bomIngredients = $product->bomRecipes
                ->filter(fn ($r) => $r->ingredient !== null && ! str_contains(strtolower($r->ingredient->name), 'kemasan'))
                ->map(function ($recipe) {
                    $ing = $recipe->ingredient;
                    return [
                        'name' => $ing->name,
                        'supplier' => ProductCatalogMeta::supplierForIngredient($ing->name),
                        'qty' => (float) $recipe->qty_per_unit,
                        'unit' => $ing->unit,
                    ];
                })
                ->values();
        }

        $fallbackIngredients = array_values(array_filter(array_map(
            'trim',
            explode(',', (string) ($meta['ingredients'] ?? ''))
        )));

        $prodLabel = ProductCatalogMeta::tanggalIndo($batch->prod_date);
        $expLabel = ProductCatalogMeta::tanggalIndo($batch->exp_date);
        $shelfDays = max(1, (int) ($product?->shelf_days ?? 1));
        $shelfLabel = $product?->shelf_label ?? ($shelfDays . ' hari');
        $panenLabel = ProductCatalogMeta::tanggalIndo($batch->prod_date->copy()->subDays(2));

        $supplierName = $batch->supplier?->name ?? ($meta['default_supplier'] ?? 'Poktan Lokal Kuningan');
        $supplierVillage = $batch->supplier?->village ?? 'Kab. Kuningan, Jawa Barat';
        $supplierCommodity = $batch->supplier?->commodity ?? 'Bahan baku segar pilihan lokal';
        $secondarySupplier = $meta['secondary_supplier'] ?? null;
        if ($secondarySupplier && strcasecmp($secondarySupplier, $supplierName) === 0) {
            $secondarySupplier = null;
        }

        $storeSetting = StoreSetting::current();

        return view('trace.verify', [
            'batch' => $batch,
            'product' => $product,
            'meta' => $meta,
            'profile' => $profile,
            'photoUrl' => $photoUrl,
            'emblem' => $emblem,
            'bomIngredients' => $bomIngredients,
            'fallbackIngredients' => $fallbackIngredients,
            'prodLabel' => $prodLabel,
            'expLabel' => $expLabel,
            'panenLabel' => $panenLabel,
            'shelfDays' => $shelfDays,
            'shelfLabel' => $shelfLabel,
            'supplierName' => $supplierName,
            'supplierVillage' => $supplierVillage,
            'supplierCommodity' => $supplierCommodity,
            'secondarySupplier' => $secondarySupplier,
            'packagingLabel' => $pick('kemasan', (string) ($meta['packaging'] ?? $profile['kemasan'])),
            'statusMutu' => $statusMutu,
            'catatanBahan' => $catatanBahan,
            'storeSetting' => $storeSetting,
            'verifyUrl' => self::verifyQrUrl($batch->batch_code),
        ]);
    }
}
