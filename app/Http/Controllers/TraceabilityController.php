<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductionBatch;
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
        $qrSvg = (string) QrCode::format('svg')
            ->size(116)
            ->margin(1)
            ->color(30, 58, 42)
            ->backgroundColor(255, 255, 255)
            ->generate($traceUrl);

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
}
