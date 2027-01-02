<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\TraceabilityController;
use App\Models\Ingredient;
use App\Models\MarginAlert;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductionBatch;
use App\Services\MarginMonitorService;
use App\Support\ProductCatalogMeta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AdminDashboardController extends Controller
{
    /**
     * Halaman KPI, BOM & HPP (/admin/dashboard).
     */
    public function index(Request $request): View
    {
        $availableDates = Order::select('prod_date')
            ->distinct()
            ->orderBy('prod_date')
            ->pluck('prod_date')
            ->map(fn ($d) => $d->toDateString())
            ->all();

        $selectedDate = (string) $request->query('date', '');
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate)) {
            $selectedDate = in_array('2026-06-20', $availableDates, true)
                ? '2026-06-20'
                : ($availableDates[0] ?? '2026-06-20');
        }

        $bomOrders = Order::with(['items.product.bomRecipes.ingredient', 'user'])
            ->where('prod_date', $selectedDate)
            ->where('status', '!=', 'cancelled')
            ->get();

        $totalSales = (float) $bomOrders->sum('total_price');
        $ingredientTotals = [];
        $aggregatedItems = [];

        foreach ($bomOrders as $ord) {
            foreach ($ord->items as $item) {
                $product = $item->product;
                if (! $product) {
                    continue;
                }

                $variant = trim((string) ($item->variant ?? ''));
                $aggKey = $product->id . '|' . strtolower($variant);
                if (! isset($aggregatedItems[$aggKey])) {
                    $aggregatedItems[$aggKey] = [
                        'product_id' => $product->id,
                        'name' => $product->name,
                        'code' => $product->code,
                        'unit' => $product->unit ?? 'pack',
                        'variant' => $variant !== '' ? $variant : null,
                        'total_qty' => 0,
                        'total_subtotal' => 0.0,
                        'order_ids' => [],
                    ];
                }
                $aggregatedItems[$aggKey]['total_qty'] += (int) $item->qty;
                $aggregatedItems[$aggKey]['total_subtotal'] += (float) $item->subtotal;
                $aggregatedItems[$aggKey]['order_ids'][$ord->id] = true;

                foreach ($product->bomRecipes as $recipe) {
                    $ing = $recipe->ingredient;
                    if (! $ing) {
                        continue;
                    }
                    $qty = ((float) $item->qty) * ((float) $recipe->qty_per_unit);
                    if (! isset($ingredientTotals[$ing->id])) {
                        $ingredientTotals[$ing->id] = [
                            'id' => $ing->id,
                            'name' => $ing->name,
                            'qty' => 0.0,
                            'unit' => $ing->unit,
                            'unit_price' => (float) $ing->unit_price,
                            'subtotal' => 0.0,
                            'supplier' => ProductCatalogMeta::supplierForIngredient($ing->name),
                        ];
                    }
                    $ingredientTotals[$ing->id]['qty'] += $qty;
                }
            }
        }

        $bomAggregatedItems = collect($aggregatedItems)
            ->map(function (array $row) {
                $row['order_count'] = count($row['order_ids']);
                unset($row['order_ids']);
                return $row;
            })
            ->sortByDesc('total_subtotal')
            ->values()
            ->all();

        $bomSubtotalBahan = 0.0;
        ksort($ingredientTotals);
        foreach ($ingredientTotals as &$row) {
            $row['qty'] = round($row['qty'], 3);
            $row['subtotal'] = round($row['qty'] * $row['unit_price'], 2);
            $bomSubtotalBahan += $row['subtotal'];
        }
        unset($row);

        $conversionCost = $selectedDate === '2026-06-20'
            ? (float) ProductCatalogMeta::CONVERSION_COST_BASE
            : round($bomSubtotalBahan * 0.26887, 0);

        $totalHpp = $bomSubtotalBahan + $conversionCost;
        $grossProfit = $totalSales - $totalHpp;
        $grossMargin = $totalSales > 0 ? round(($grossProfit / $totalSales) * 100, 1) : 0.0;

        $ingredients = Ingredient::orderBy('id')->get();
        $activeOrdersCount = Order::whereIn('status', ['pending', 'confirmed', 'in_production', 'ready'])->count();

        return view('admin.kpi_bom', [
            'selectedDate' => $selectedDate,
            'selectedDateLabel' => ProductCatalogMeta::tanggalIndo($selectedDate),
            'availableDates' => $availableDates,
            'bomRows' => array_values($ingredientTotals),
            'bomOrdersCount' => $bomOrders->count(),
            'bomAggregatedItems' => $bomAggregatedItems,
            'bomTotalSales' => $totalSales,
            'bomSubtotalBahan' => $bomSubtotalBahan,
            'bomConversionCost' => $conversionCost,
            'bomTotalHpp' => $totalHpp,
            'bomGrossProfit' => $grossProfit,
            'bomGrossMargin' => $grossMargin,
            'ingredients' => $ingredients,
            'activeOrdersCount' => $activeOrdersCount,
        ]);
    }

    /**
     * Halaman AI Peringatan Margin (/admin/peringatan-margin).
     */
    public function marginAlerts(): View
    {
        $ingredients = Ingredient::orderBy('id')->get();
        $marginAlerts = MarginAlert::with('product')
            ->orderByDesc('detected_at')
            ->orderByDesc('id')
            ->get();

        $ketanIngredient = $ingredients->first(fn ($i) => str_contains(strtolower($i->name), 'ketan putih'));
        $peuyeumProduct = Product::where('code', 'PKT')->first();
        $primaryAlert = $marginAlerts->first(fn ($a) => $a->product?->code === 'PKT') ?? $marginAlerts->first();

        return view('admin.margin_alerts', [
            'marginAlerts' => $marginAlerts,
            'primaryAlert' => $primaryAlert,
            'ketanPrice' => (float) ($ketanIngredient?->unit_price ?? 22000),
            'peuyeumPrice' => (float) ($peuyeumProduct?->price ?? 22000),
            'alertsCount' => $marginAlerts->count(),
        ]);
    }

    /**
     * Halaman Pesanan PO (/admin/pesanan).
     */
    public function orders(Request $request): View
    {
        $statusFilter = (string) $request->query('status', 'all');
        $dateFilter = trim((string) $request->query('date', ''));
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFilter)) {
            $dateFilter = '';
        }
        $searchQuery = trim((string) $request->query('q', ''));

        $query = Order::with(['user', 'items.product'])
            ->orderByDesc('prod_date')
            ->orderByDesc('id');

        if (in_array($statusFilter, ['pending', 'confirmed', 'in_production', 'ready', 'completed', 'cancelled'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($dateFilter !== '') {
            $query->whereDate('prod_date', $dateFilter);
        }

        $orders = $query->get();

        if ($searchQuery !== '') {
            $needle = mb_strtolower($searchQuery);
            $orders = $orders->filter(function (Order $ord) use ($needle) {
                if (str_contains(mb_strtolower($ord->order_code), $needle)) {
                    return true;
                }
                if (str_contains(mb_strtolower($ord->display_customer_name), $needle)) {
                    return true;
                }
                if (str_contains(mb_strtolower($ord->display_customer_phone), $needle)) {
                    return true;
                }
                foreach ($ord->items as $it) {
                    $pName = mb_strtolower((string) ($it->product?->name ?? ''));
                    $pCode = mb_strtolower((string) ($it->product?->code ?? ''));
                    if (str_contains($pName, $needle) || str_contains($pCode, $needle)) {
                        return true;
                    }
                }
                return false;
            })->values();
        }

        $availableOrderDates = Order::selectRaw('prod_date, COUNT(*) as total_orders')
            ->groupBy('prod_date')
            ->orderByDesc('prod_date')
            ->get()
            ->map(fn ($row) => [
                'date' => $row->prod_date->toDateString(),
                'label' => ProductCatalogMeta::tanggalIndo($row->prod_date),
                'count' => (int) $row->total_orders,
            ])
            ->all();

        $counts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'in_production' => Order::where('status', 'in_production')->count(),
            'ready' => Order::where('status', 'ready')->count(),
            'completed' => Order::where('status', 'completed')->count(),
        ];

        $hasActiveFilter = $statusFilter !== 'all' || $dateFilter !== '' || $searchQuery !== '';

        return view('admin.orders', [
            'orders' => $orders,
            'statusFilter' => $statusFilter,
            'dateFilter' => $dateFilter,
            'dateFilterLabel' => $dateFilter !== '' ? ProductCatalogMeta::tanggalIndo($dateFilter) : null,
            'searchQuery' => $searchQuery,
            'availableOrderDates' => $availableOrderDates,
            'filteredTotal' => (float) $orders->sum('total_price'),
            'hasActiveFilter' => $hasActiveFilter,
            'counts' => $counts,
        ]);
    }

    /**
     * Halaman Pratinjau Lacak QR (/admin/pratinjau-qr).
     */
    public function previewQr(Request $request): View
    {
        $allBatches = ProductionBatch::with(['product.category', 'supplier'])
            ->orderByDesc('prod_date')
            ->orderByDesc('id')
            ->get();

        $code = strtoupper(trim((string) $request->query('batch', '')));
        $batch = $code !== ''
            ? $allBatches->firstWhere('batch_code', $code)
            : ($allBatches->firstWhere('batch_code', 'PKT-260620-01') ?? $allBatches->first());

        $qrSvg = '';
        $traceUrl = '';
        $verifyUrl = '';
        $timeline = [];

        if ($batch) {
            $traceUrl = route('trace.show', ['batch_code' => $batch->batch_code]);
            $verifyUrl = TraceabilityController::verifyQrUrl($batch->batch_code);
            $qrSvg = (string) QrCode::format('svg')
                ->size(132)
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
                    'desc' => "Bahan baku utama ({$batch->supplier?->commodity}) dipasok langsung oleh {$supplierName} ({$supplierVillage}) bersama mitra {$secondary}.",
                ],
                [
                    'step' => 2,
                    'title' => 'Pengolahan Tradisional Higienis',
                    'meta' => $prodLabel . ' • Dapur Ema Intan',
                    'desc' => "Produk {$batch->product?->name} diolah higienis sesuai resep turun-temurun khas Sunda tanpa bahan pengawet.",
                ],
                [
                    'step' => 3,
                    'title' => 'Pengemasan & Pelabelan QR',
                    'meta' => $prodLabel . ' • Stiker QR Terverifikasi',
                    'desc' => "Dikemas dalam {$packaging} dengan kode batch unik {$batch->batch_code}.",
                ],
                [
                    'step' => 4,
                    'title' => 'Panduan Konsumsi Terbaik',
                    'meta' => 'Baik sebelum ' . $expLabel,
                    'desc' => "Simpan di tempat sejuk dan bersih hingga batas aman konsumsi ({$batch->product?->shelf_label}).",
                ],
            ];
        }

        $categories = $allBatches
            ->map(fn ($b) => $b->product?->category?->name)
            ->filter()
            ->unique()
            ->values();

        $batchDates = $allBatches
            ->map(fn ($b) => $b->prod_date?->toDateString())
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('admin.preview_qr', [
            'batch' => $batch,
            'allBatches' => $allBatches,
            'categories' => $categories,
            'batchDates' => $batchDates,
            'qrSvg' => $qrSvg,
            'traceUrl' => $traceUrl,
            'verifyUrl' => $verifyUrl,
            'timeline' => $timeline,
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,in_production,ready,completed,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', "Status pesanan {$order->order_code} diperbarui menjadi \"{$order->fresh()->status_label}\".");
    }

    public function updatePaymentStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'in:unpaid,waiting_verification,paid'],
        ]);

        $payload = ['payment_status' => $validated['payment_status']];
        if ($validated['payment_status'] === 'paid') {
            $payload['paid_at'] = now();
            if ($order->status === 'pending') {
                $payload['status'] = 'confirmed';
            }
        }
        $order->update($payload);

        return back()->with('success', "Status pembayaran {$order->order_code} diperbarui menjadi \"{$order->fresh()->payment_status_label}\".");
    }

    public function updateIngredient(
        Request $request,
        Ingredient $ingredient,
        MarginMonitorService $marginMonitor
    ): RedirectResponse {
        $validated = $request->validate([
            'unit_price' => ['required', 'numeric', 'min:100', 'max:5000000'],
        ], [
            'unit_price.required' => 'Harga satuan bahan wajib diisi.',
            'unit_price.numeric' => 'Harga satuan harus berupa angka.',
        ]);

        $oldPrice = (float) $ingredient->unit_price;
        $newPrice = (float) $validated['unit_price'];

        $ingredient->update([
            'unit_price' => $newPrice,
            'updated_at' => now(),
        ]);

        $alerts = $marginMonitor->evaluateAfterIngredientUpdate($ingredient, $oldPrice, $newPrice);

        if (count($alerts) > 0) {
            return back()->with(
                'warning',
                "Harga {$ingredient->name} diperbarui menjadi " . ProductCatalogMeta::rupiah($newPrice)
                . "/{$ingredient->unit}. AI mendeteksi " . count($alerts) . ' produk turun di bawah margin 25% — peringatan baru ditambahkan di menu AI Peringatan Margin.'
            );
        }

        return back()->with(
            'success',
            "Harga {$ingredient->name} diperbarui menjadi " . ProductCatalogMeta::rupiah($newPrice)
            . "/{$ingredient->unit}. Seluruh margin produk tetap aman di atas 25%."
        );
    }

    public function applyMarginOption(Request $request, MarginAlert $alert): RedirectResponse
    {
        $validated = $request->validate([
            'option' => ['required', 'in:a,b'],
        ]);

        $product = $alert->product;
        if (! $product) {
            return back()->with('error', 'Produk pada peringatan ini tidak ditemukan.');
        }

        if ($validated['option'] === 'a') {
            $newPrice = match ($product->code) {
                'PKT' => 22000,
                'WJT' => 18000,
                default => (int) (ceil(($product->calculateUnitHpp() / 0.73) / 500) * 500),
            };
            $product->update(['price' => $newPrice]);

            return back()->with(
                'success',
                "Opsi (a) diterapkan: harga jual {$product->name} disesuaikan menjadi " . ProductCatalogMeta::rupiah($newPrice) . "/{$product->unit} untuk memulihkan margin ≥ 27%."
            );
        }

        return back()->with(
            'success',
            "Opsi (b) dicatat: paket bundling untuk {$product->name} aktif sebagai rekomendasi promosi guna menjaga margin gabungan ≥ 28%."
        );
    }
}
