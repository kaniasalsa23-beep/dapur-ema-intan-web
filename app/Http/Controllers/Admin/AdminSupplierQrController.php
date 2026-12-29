<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
    public function index(Request $request): View
    {
        $suppliers = Supplier::withCount('productionBatches')->orderBy('id')->get();
        $products = Product::with('category')->orderBy('id')->get();
        $batches = ProductionBatch::with(['product', 'supplier'])
            ->orderByDesc('prod_date')
            ->orderByDesc('id')
            ->get();

        $previewCode = strtoupper(trim((string) $request->query('preview', '')));
        $previewBatch = $previewCode !== ''
            ? $batches->firstWhere('batch_code', $previewCode)
            : ($batches->firstWhere('batch_code', 'PKT-260620-01') ?? $batches->first());

        $previewQrSvg = '';
        if ($previewBatch) {
            $url = route('trace.show', ['batch_code' => $previewBatch->batch_code]);
            $previewQrSvg = (string) QrCode::format('svg')
                ->size(112)
                ->margin(1)
                ->color(30, 58, 42)
                ->backgroundColor(255, 255, 255)
                ->generate($url);
        }

        return view('admin.suppliers_qr', [
            'suppliers' => $suppliers,
            'products' => $products,
            'batches' => $batches,
            'previewBatch' => $previewBatch,
            'previewQrSvg' => $previewQrSvg,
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

        $batch = ProductionBatch::create([
            'product_id' => $product->id,
            'supplier_id' => $supplierId,
            'batch_code' => $batchCode,
            'prod_date' => $prodDate->toDateString(),
            'exp_date' => $expDate->toDateString(),
            'qr_token' => $qrToken,
        ]);

        return redirect()
            ->route('admin.suppliers_qr', ['preview' => $batch->batch_code])
            ->with(
                'success',
                "Batch {$batch->batch_code} berhasil dibuat! Kedaluwarsa otomatis: " . ProductCatalogMeta::tanggalIndo($expDate) . '.'
            );
    }
}
