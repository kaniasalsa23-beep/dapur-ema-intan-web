<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductionBatch;
use App\Services\AiAssistantService;
use App\Services\QuotaService;
use App\Support\ProductCatalogMeta;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public const WA_DISPLAY = '081224831377';
    public const WA_INTL = '6281224831377';

    public function index(Request $request, QuotaService $quotaService): View
    {
        $categories = Category::withCount('products')->orderBy('id')->get();
        $products = Product::with('category')->orderBy('id')->get();
        $defaultPoDate = $quotaService->getFirstAvailableDate();
        $activeQuota = $quotaService->getDateInfo($defaultPoDate);

        $reorderProduct = null;
        $reorderCode = trim((string) $request->query('reorder', ''));
        if ($reorderCode !== '') {
            $batch = ProductionBatch::with('product')->where('batch_code', strtoupper($reorderCode))->first();
            $reorderProduct = $batch?->product;
        }

        $catalogJson = $products->map(function (Product $p) use ($activeQuota) {
            $meta = $p->meta;
            $emblem = $meta['emblem'] ?? 'opak_asin';
            return [
                'id' => $p->id,
                'code' => $p->code,
                'name' => $p->name,
                'category' => $p->category_key,
                'categoryLabel' => $p->category?->name ?? '',
                'orderMethod' => $p->order_method_label,
                'price' => (float) $p->price,
                'unit' => $p->unit,
                'shelfLife' => $p->shelf_label,
                'ingredients' => $meta['ingredients'] ?? '',
                'portions' => $meta['portions'] ?? null,
                'image' => asset("images/{$emblem}.jpg"),
                'variants' => $meta['variants'] ?? ['Original', 'Kemasan Besek', 'Kemasan Kraft'],
                'variantPrices' => $meta['variant_prices'] ?? [],
                'packageDetails' => $meta['package_details'] ?? ($meta['ingredients'] ?? ''),
                'variantBenefits' => $meta['variant_benefits'] ?? [],
                'quotaInfo' => $p->category?->order_method === 'ready_stock'
                    ? 'Ready Stock • Siap kirim atau ikut jadwal PO'
                    : ($p->category_key === 'catering'
                        ? "Sisa {$activeQuota['cateringLeft']}/{$activeQuota['cateringMax']} slot catering ({$activeQuota['label']})"
                        : "Sisa {$activeQuota['jajananLeft']}/{$activeQuota['jajananMax']} pcs jajanan basah ({$activeQuota['label']})"),
            ];
        })->values();

        return view('catalog.index', [
            'categories' => $categories,
            'products' => $products,
            'catalogJson' => $catalogJson,
            'activeQuota' => $activeQuota,
            'defaultPoDate' => $defaultPoDate,
            'reorderProduct' => $reorderProduct,
            'reorderCode' => $reorderCode,
            'totalSuppliers' => DB::table('suppliers')->count(),
            'waDisplay' => self::WA_DISPLAY,
            'waIntl' => self::WA_INTL,
        ]);
    }

    public function kuotaAi(Request $request, QuotaService $quotaService): View
    {
        $defaultPoDate = $quotaService->getFirstAvailableDate();
        $today = Carbon::today();
        $year = (int) $request->query('year', $today->year);
        $month = (int) $request->query('month', $today->month);
        $year = max(2024, min(2035, $year));
        $month = max(1, min(12, $month));

        $monthPayload = $quotaService->getMonthPayload($year, $month, $defaultPoDate);
        $products = Product::with('category')->orderBy('id')->get();

        $catalogJson = $products->map(function (Product $p) {
            $meta = $p->meta;
            $emblem = $meta['emblem'] ?? 'opak_asin';
            $defaultVariant = $meta['variants'][0] ?? 'Original';
            return [
                'id' => $p->id,
                'code' => $p->code,
                'name' => $p->name,
                'price' => ProductCatalogMeta::resolveVariantPrice($p->code, $defaultVariant, (float) $p->price),
                'unit' => $p->unit,
                'image' => asset("images/{$emblem}.jpg"),
                'variant' => $defaultVariant,
            ];
        })->values();

        return view('catalog.kuota_ai', [
            'monthPayload' => $monthPayload,
            'defaultPoDate' => $defaultPoDate,
            'productsCount' => $products->count(),
            'catalogJson' => $catalogJson,
            'monthsId' => QuotaService::MONTHS_ID,
        ]);
    }

    public function apiMonthQuota(Request $request, QuotaService $quotaService): JsonResponse
    {
        $today = Carbon::today();
        $year = (int) $request->query('year', $today->year);
        $month = (int) $request->query('month', $today->month);
        $selectedDate = (string) $request->query('selected', '');

        return response()->json(
            $quotaService->getMonthPayload($year, $month, $selectedDate !== '' ? $selectedDate : null)
        )->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function apiDateQuota(Request $request, QuotaService $quotaService): JsonResponse
    {
        $date = (string) $request->query('date', '');
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return response()->json(['ok' => false, 'message' => 'Format tanggal tidak valid.'], 422);
        }

        return response()->json([
            'ok' => true,
            'info' => $quotaService->getDateInfo($date),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function aiChat(Request $request, AiAssistantService $ai): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ], [
            'message.required' => 'Tulis pertanyaan terlebih dahulu.',
        ]);

        return response()->json($ai->respond($validated['message']));
    }

    public function checkout(Request $request, QuotaService $quotaService): JsonResponse
    {
        if (! Auth::check()) {
            return response()->json([
                'ok' => false,
                'message' => 'Silakan login terlebih dahulu untuk melakukan pemesanan.',
                'redirect_url' => route('login'),
            ], 401);
        }

        if (Auth::user()->isAdmin()) {
            return response()->json([
                'ok' => false,
                'message' => 'Anda sedang login sebagai Admin (Mode Pratinjau Toko). Keluar dari akun Admin terlebih dahulu untuk memesan sebagai pelanggan.',
            ], 403);
        }

        $validated = $request->validate([
            'prod_date' => ['required', 'date'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+\-\s]+$/'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:500'],
            'items.*.variant' => ['nullable', 'string', 'max:100'],
            'items.*.note' => ['nullable', 'string', 'max:255'],
        ], [
            'prod_date.required' => 'Pilih tanggal produksi Pre-Order.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi untuk konfirmasi PO.',
            'items.required' => 'Keranjang PO masih kosong.',
        ]);

        $productsById = Product::with('category')
            ->whereIn('id', collect($validated['items'])->pluck('id'))
            ->get()
            ->keyBy('id');

        $normalized = [];
        $totalPrice = 0.0;
        $notesSummary = [];
        foreach ($validated['items'] as $row) {
            $product = $productsById->get((int) $row['id']);
            if (! $product) {
                continue;
            }
            $qty = (int) $row['qty'];
            $variant = isset($row['variant']) ? trim((string) $row['variant']) : null;
            $note = isset($row['note']) ? trim((string) $row['note']) : null;
            $unitPrice = ProductCatalogMeta::resolveVariantPrice($product->code, $variant, (float) $product->price);
            $subtotal = $unitPrice * $qty;
            $totalPrice += $subtotal;

            if ($note) {
                $notesSummary[] = "{$product->name}: {$note}";
            }

            $normalized[] = [
                'product' => $product,
                'qty' => $qty,
                'variant' => $variant ?: null,
                'note' => $note ?: null,
                'subtotal' => $subtotal,
            ];
        }

        if (empty($normalized)) {
            return response()->json(['message' => 'Tidak ada produk valid di keranjang.'], 422);
        }

        $availability = $quotaService->validateAvailability($validated['prod_date'], $normalized);
        if (! $availability['ok']) {
            return response()->json(['message' => $availability['message']], 422);
        }

        $user = Auth::user();
        $custName = trim((string) ($validated['customer_name'] ?? '')) ?: $user->name;
        $custPhone = trim((string) $validated['customer_phone']);

        $order = DB::transaction(function () use ($user, $custName, $custPhone, $validated, $normalized, $totalPrice, $notesSummary) {
            $ord = Order::create([
                'user_id' => $user->id,
                'customer_name' => $custName,
                'customer_phone' => $custPhone,
                'order_date' => now()->toDateString(),
                'prod_date' => Carbon::parse($validated['prod_date'])->toDateString(),
                'status' => 'pending',
                'total_price' => $totalPrice,
                'payment_status' => 'unpaid',
                'order_notes' => ! empty($notesSummary) ? implode(' | ', $notesSummary) : null,
            ]);

            foreach ($normalized as $item) {
                OrderItem::create([
                    'order_id' => $ord->id,
                    'product_id' => $item['product']->id,
                    'qty' => $item['qty'],
                    'variant' => $item['variant'],
                    'note' => $item['note'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $ord;
        });

        $order->load(['items.product', 'user']);
        $dateLabel = ProductCatalogMeta::tanggalIndo($order->prod_date);
        $waUrl = $order->buildWhatsappUrl('payment');

        return response()->json([
            'ok' => true,
            'order_id' => $order->id,
            'order_code' => $order->order_code,
            'prod_date_label' => $dateLabel,
            'total_formatted' => ProductCatalogMeta::rupiah($order->total_price),
            'whatsapp_url' => $waUrl,
            'redirect_url' => route('payment.show', $order),
            'message' => "Pesanan {$order->order_code} berhasil dibuat! Mengarahkan ke halaman Pembayaran...",
        ]);
    }
}
