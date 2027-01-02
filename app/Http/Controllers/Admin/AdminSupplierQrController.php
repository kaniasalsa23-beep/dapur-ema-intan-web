<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\TraceabilityController;
use App\Models\Product;
use App\Models\ProductionBatch;
use App\Models\Supplier;
use App\Support\ProductCatalogMeta;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AdminSupplierQrController extends Controller
{
    public const DEFAULT_STATUS_MUTU = 'Lulus Uji Dapur • Tanpa Pengawet';

    public function index(Request $request): View
    {
        $suppliers = Supplier::withCount('productionBatches')->orderBy('id')->get();
        $products = Product::with('category')->orderBy('id')->get();
        $batches = ProductionBatch::with(['product.category', 'supplier'])
            ->orderByDesc('prod_date')
            ->orderByDesc('id')
            ->get();

        $previewCode = strtoupper(trim((string) $request->query('preview', '')));
        $previewBatch = $previewCode !== ''
            ? $batches->firstWhere('batch_code', $previewCode)
            : ($batches->firstWhere('batch_code', 'PKT-260620-01') ?? $batches->first());

        $previewQrSvg = '';
        $previewVerifyUrl = '';
        if ($previewBatch) {
            $previewVerifyUrl = TraceabilityController::verifyQrUrl($previewBatch->batch_code);
            $previewQrSvg = (string) QrCode::format('svg')
                ->size(112)
                ->margin(1)
                ->color(30, 58, 42)
                ->backgroundColor(255, 255, 255)
                ->generate($previewVerifyUrl);
        }

        // Data default profil produk untuk auto-fill collapsible form tambah batch
        $productDefaults = [];
        foreach ($products as $prod) {
            $meta = ProductCatalogMeta::forCode($prod->code);
            $prof = ProductCatalogMeta::verifyProfile($prod->code, $prod->name);
            $productDefaults[(string) $prod->id] = [
                'status_mutu' => self::DEFAULT_STATUS_MUTU,
                'kemasan' => $meta['packaging'] ?? $prof['kemasan'],
                'bentuk' => $prof['bentuk'],
                'tekstur' => $prof['tekstur'],
                'aroma' => $prof['aroma'],
                'rasa' => $prof['rasa'],
                'deskripsi' => $prof['deskripsi'],
                'proses' => $prof['proses'],
                'penyimpanan' => $prof['penyimpanan'],
                'penyajian' => $prof['penyajian'],
                'catatan_bahan' => '',
            ];
        }

        // Data pre-fill modal "Edit Isi QR" per batch (prioritas passport_data, fallback default produk)
        $batchesEditData = [];
        foreach ($batches as $b) {
            $prod = $b->product;
            $meta = $prod ? ProductCatalogMeta::forCode($prod->code) : [];
            $prof = ProductCatalogMeta::verifyProfile((string) ($prod?->code ?? ''), $prod?->name);
            $saved = is_array($b->passport_data) ? $b->passport_data : [];
            $pick = static fn (string $k, string $fallback = ''): string =>
                trim((string) ($saved[$k] ?? '')) !== '' ? trim((string) $saved[$k]) : $fallback;

            $emblem = $meta['emblem'] ?? 'opak_asin';
            $photoRel = "images/{$emblem}.jpg";

            $batchesEditData[(string) $b->id] = [
                'id' => $b->id,
                'product_id' => $b->product_id,
                'batch_code' => $b->batch_code,
                'product_name' => $prod?->name ?? 'Produk',
                'product_code' => $prod?->code ?? '',
                'category_name' => $prod?->category?->name ?? '',
                'photo_url' => file_exists(public_path($photoRel)) ? asset($photoRel) : '',
                'supplier_id' => $b->supplier_id,
                'prod_date' => $b->prod_date?->toDateString() ?? '',
                'exp_date' => $b->exp_date?->toDateString() ?? '',
                'verify_url' => route('trace.verify', ['batch_code' => $b->batch_code]),
                'update_url' => route('admin.batches.update', $b),
                'has_custom' => ! empty(array_filter($saved, fn ($v) => trim((string) $v) !== '')),
                'status_mutu' => $pick('status_mutu', self::DEFAULT_STATUS_MUTU),
                'kemasan' => $pick('kemasan', (string) ($meta['packaging'] ?? $prof['kemasan'])),
                'bentuk' => $pick('bentuk', $prof['bentuk']),
                'tekstur' => $pick('tekstur', $prof['tekstur']),
                'aroma' => $pick('aroma', $prof['aroma']),
                'rasa' => $pick('rasa', $prof['rasa']),
                'deskripsi' => $pick('deskripsi', $prof['deskripsi']),
                'proses' => $pick('proses', $prof['proses']),
                'penyimpanan' => $pick('penyimpanan', $prof['penyimpanan']),
                'penyajian' => $pick('penyajian', $prof['penyajian']),
                'catatan_bahan' => $pick('catatan_bahan', ''),
            ];
        }

        return view('admin.suppliers_qr', [
            'suppliers' => $suppliers,
            'products' => $products,
            'batches' => $batches,
            'previewBatch' => $previewBatch,
            'previewQrSvg' => $previewQrSvg,
            'previewVerifyUrl' => $previewVerifyUrl,
            'productDefaults' => $productDefaults,
            'batchesEditData' => $batchesEditData,
        ]);
    }

    public function storeSupplier(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'village' => ['required', 'string', 'max:120'],
            'commodity' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama pemasok wajib diisi.',
            'village.required' => 'Asal desa/lokasi wajib diisi.',
            'commodity.required' => 'Komoditas utama wajib diisi.',
        ]);

        $validated['phone'] = trim((string) ($validated['phone'] ?? '')) ?: '-';

        $supplier = Supplier::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'supplier' => $supplier,
                'display' => "{$supplier->name} — {$supplier->commodity}",
                'message' => "Pemasok \"{$supplier->name}\" berhasil ditambahkan dan otomatis dipilih.",
            ]);
        }

        return back()->with('success', "Pemasok \"{$supplier->name}\" berhasil ditambahkan ke Data Master.");
    }

    public function updateSupplier(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'village' => ['required', 'string', 'max:120'],
            'commodity' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $validated['phone'] = trim((string) ($validated['phone'] ?? '')) ?: '-';
        $supplier->update($validated);

        return back()->with('success', "Data pemasok \"{$supplier->name}\" berhasil diperbarui.");
    }

    public function destroySupplier(Supplier $supplier): RedirectResponse
    {
        if ($supplier->productionBatches()->exists()) {
            return back()->with('error', "Pemasok \"{$supplier->name}\" tidak dapat dihapus karena masih terhubung dengan batch produksi QR.");
        }

        $name = $supplier->name;
        $supplier->delete();

        return back()->with('success', "Pemasok \"{$name}\" berhasil dihapus.");
    }

    public function storeBatch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'supplier_input' => ['nullable', 'string', 'max:200'],
            'prod_date' => ['required', 'date'],
        ], [
            'product_id.required' => 'Pilih produk terlebih dahulu.',
            'prod_date.required' => 'Tanggal produksi wajib diisi.',
        ]);

        $supplierId = $validated['supplier_id'] ?? null;
        $typed = trim((string) ($validated['supplier_input'] ?? ''));

        if (! $supplierId && $typed !== '') {
            // Pisahkan "Nama Pemasok — Komoditas" jika user mengetik manual atau hasil autocomplete
            $parts = preg_split('/\s+[—–-]\s+/', $typed, 2);
            $supName = trim($parts[0]);
            $supCommodity = isset($parts[1]) ? trim($parts[1]) : 'Bahan baku lokal Kuningan';

            $existing = Supplier::whereRaw('LOWER(name) = ?', [strtolower($supName)])->first();
            if ($existing) {
                $supplierId = $existing->id;
            } else {
                $newSup = Supplier::create([
                    'name' => $supName,
                    'village' => 'Kab. Kuningan',
                    'commodity' => $supCommodity,
                    'phone' => '-',
                ]);
                $supplierId = $newSup->id;
            }
        }

        if (! $supplierId) {
            return back()->withErrors(['supplier_input' => 'Pilih pemasok dari daftar atau ketik nama pemasok baru.']);
        }

        $product = Product::findOrFail($validated['product_id']);
        $prodDate = Carbon::parse($validated['prod_date']);
        $expDate = $prodDate->copy()->addDays(max(1, (int) $product->shelf_days));

        $prefix = $product->code . '-' . $prodDate->format('ymd') . '-';
        $existingCount = ProductionBatch::where('batch_code', 'like', $prefix . '%')->count();
        $seq = $existingCount + 1;
        do {
            $batchCode = $prefix . str_pad((string) $seq, 2, '0', STR_PAD_LEFT);
            $seq++;
        } while (ProductionBatch::where('batch_code', $batchCode)->exists());

        $qrToken = 'dei-' . strtolower($batchCode) . '-' . strtolower(Str::random(6));

        $passportData = $this->extractPassportData($request);

        $batch = ProductionBatch::create([
            'product_id' => $product->id,
            'supplier_id' => $supplierId,
            'batch_code' => $batchCode,
            'prod_date' => $prodDate->toDateString(),
            'exp_date' => $expDate->toDateString(),
            'qr_token' => $qrToken,
            'passport_data' => $passportData,
        ]);

        return redirect()
            ->route('admin.suppliers_qr', ['preview' => $batch->batch_code])
            ->with(
                'success',
                "Batch {$batch->batch_code} berhasil dibuat! Kedaluwarsa otomatis: " . ProductCatalogMeta::tanggalIndo($expDate) . '.'
            );
    }

    public function updateBatch(Request $request, ProductionBatch $batch): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'prod_date' => ['required', 'date'],
            'exp_date' => ['required', 'date', 'after_or_equal:prod_date'],
        ], [
            'supplier_id.required' => 'Pemasok bahan utama wajib dipilih.',
            'prod_date.required' => 'Tanggal produksi wajib diisi.',
            'exp_date.required' => 'Batas aman konsumsi wajib diisi.',
            'exp_date.after_or_equal' => 'Batas aman konsumsi tidak boleh lebih awal dari tanggal produksi.',
        ]);

        $passportData = $this->extractPassportData($request);

        $batch->update([
            'supplier_id' => (int) $validated['supplier_id'],
            'prod_date' => Carbon::parse($validated['prod_date'])->toDateString(),
            'exp_date' => Carbon::parse($validated['exp_date'])->toDateString(),
            'passport_data' => $passportData,
        ]);

        $message = "Isi Paspor Digital QR untuk batch {$batch->batch_code} berhasil diperbarui! Halaman /verifikasi/{$batch->batch_code} langsung menampilkan data terbaru.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'batch' => $batch->fresh(['product', 'supplier']),
                'verify_url' => route('trace.verify', ['batch_code' => $batch->batch_code]),
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('admin.suppliers_qr', ['preview' => $batch->batch_code])
            ->with('success', $message);
    }

    /**
     * Sanitasi & ambil field opsional Paspor Digital dari form tambah/edit batch.
     */
    private function extractPassportData(Request $request): ?array
    {
        $validated = $request->validate([
            'passport' => ['nullable', 'array'],
            'passport.status_mutu' => ['nullable', 'string', 'max:160'],
            'passport.kemasan' => ['nullable', 'string', 'max:255'],
            'passport.bentuk' => ['nullable', 'string', 'max:1000'],
            'passport.tekstur' => ['nullable', 'string', 'max:1000'],
            'passport.aroma' => ['nullable', 'string', 'max:1000'],
            'passport.rasa' => ['nullable', 'string', 'max:1000'],
            'passport.deskripsi' => ['nullable', 'string', 'max:2000'],
            'passport.proses' => ['nullable', 'string', 'max:2000'],
            'passport.penyimpanan' => ['nullable', 'string', 'max:1200'],
            'passport.penyajian' => ['nullable', 'string', 'max:1200'],
            'passport.catatan_bahan' => ['nullable', 'string', 'max:1500'],
        ]);

        $raw = $validated['passport'] ?? [];
        if (! is_array($raw) || empty($raw)) {
            return null;
        }

        $allowed = [
            'status_mutu',
            'kemasan',
            'bentuk',
            'tekstur',
            'aroma',
            'rasa',
            'deskripsi',
            'proses',
            'penyimpanan',
            'penyajian',
            'catatan_bahan',
        ];

        $clean = [];
        foreach ($allowed as $key) {
            $val = trim((string) ($raw[$key] ?? ''));
            if ($val !== '') {
                $clean[$key] = $val;
            }
        }

        return ! empty($clean) ? $clean : null;
    }
}
