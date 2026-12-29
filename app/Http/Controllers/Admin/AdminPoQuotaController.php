<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PoSchedule;
use App\Services\QuotaService;
use App\Support\ProductCatalogMeta;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPoQuotaController extends Controller
{
    public function index(Request $request, QuotaService $quotaService): View
    {
        $today = Carbon::today();
        $year = (int) $request->query('year', $today->year);
        $month = (int) $request->query('month', $today->month);
        $year = max(2024, min(2035, $year));
        $month = max(1, min(12, $month));

        $selectedDate = (string) $request->query('date', '');
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate)) {
            $selectedDate = ($year === $today->year && $month === $today->month)
                ? $today->toDateString()
                : Carbon::create($year, $month, 1)->toDateString();
        }

        $payload = $quotaService->getMonthPayload($year, $month, $selectedDate);
        $selectedInfo = $quotaService->getDateInfo($selectedDate);

        $selectedOrders = Order::with(['user', 'items.product'])
            ->where('prod_date', $selectedDate)
            ->orderByDesc('id')
            ->get();

        $overrides = PoSchedule::orderByDesc('date')->take(30)->get();

        return view('admin.po_quotas', [
            'payload' => $payload,
            'year' => $year,
            'month' => $month,
            'monthsId' => QuotaService::MONTHS_ID,
            'selectedDate' => $selectedDate,
            'selectedInfo' => $selectedInfo,
            'selectedOrders' => $selectedOrders,
            'overrides' => $overrides,
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'max_catering_slot' => ['required', 'integer', 'min:0', 'max:50'],
            'max_snack_slot' => ['required', 'integer', 'min:0', 'max:2000'],
            'status' => ['required', 'in:tersedia,hampir_penuh,penuh'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'date.required' => 'Tanggal jadwal wajib dipilih.',
            'max_catering_slot.required' => 'Maksimal slot catering wajib diisi.',
            'max_snack_slot.required' => 'Maksimal slot jajanan basah wajib diisi.',
            'status.required' => 'Status tanggal wajib dipilih.',
        ]);

        $date = Carbon::parse($validated['date']);
        $schedule = PoSchedule::updateOrCreate(
            ['date' => $date->toDateString()],
            [
                'max_catering_slot' => (int) $validated['max_catering_slot'],
                'max_snack_slot' => (int) $validated['max_snack_slot'],
                'status' => $validated['status'],
                'notes' => trim((string) ($validated['notes'] ?? '')) ?: null,
            ]
        );

        return redirect()
            ->route('admin.po_quotas', [
                'year' => $date->year,
                'month' => $date->month,
                'date' => $date->toDateString(),
            ])
            ->with(
                'success',
                'Jadwal PO tanggal ' . ProductCatalogMeta::tanggalIndo($date)
                . " berhasil diperbarui menjadi \"{$schedule->status_label}\" (Catering maks. {$schedule->max_catering_slot}, Jajanan maks. {$schedule->max_snack_slot})."
            );
    }

    public function quickStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'status' => ['required', 'in:tersedia,hampir_penuh,penuh'],
        ]);

        $date = Carbon::parse($validated['date']);
        $existing = PoSchedule::where('date', $date->toDateString())->first();

        $schedule = PoSchedule::updateOrCreate(
            ['date' => $date->toDateString()],
            [
                'max_catering_slot' => $existing?->max_catering_slot ?? QuotaService::MAX_CATERING,
                'max_snack_slot' => $existing?->max_snack_slot ?? QuotaService::MAX_JAJANAN,
                'status' => $validated['status'],
                'notes' => $existing?->notes,
            ]
        );

        return redirect()
            ->route('admin.po_quotas', [
                'year' => $date->year,
                'month' => $date->month,
                'date' => $date->toDateString(),
            ])
            ->with('success', 'Status tanggal ' . ProductCatalogMeta::tanggalIndo($date) . " diubah ke \"{$schedule->status_label}\" dan langsung aktif di kalender pelanggan.");
    }

    public function destroy(PoSchedule $schedule): RedirectResponse
    {
        $date = $schedule->date->copy();
        $schedule->delete();

        return redirect()
            ->route('admin.po_quotas', [
                'year' => $date->year,
                'month' => $date->month,
                'date' => $date->toDateString(),
            ])
            ->with('success', 'Pengaturan khusus tanggal ' . ProductCatalogMeta::tanggalIndo($date) . ' direset ke kapasitas default (4 catering & 150 jajanan basah).');
    }
}
