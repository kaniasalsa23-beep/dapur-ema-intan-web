<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PoSchedule;
use App\Support\ProductCatalogMeta;
use Carbon\Carbon;

class QuotaService
{
    public const MAX_CATERING = ProductCatalogMeta::MAX_CATERING_PER_DAY;
    public const MAX_JAJANAN = ProductCatalogMeta::MAX_JAJANAN_PER_DAY;

    public const MONTHS_ID = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    /**
     * Hitung pemakaian kuota harian dari orders aktif + pengaturan manual Admin di po_schedules.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getMonthQuota(int $year, int $month, ?string $selectedDate = null): array
    {
        $year = max(2024, min(2035, $year));
        $month = max(1, min(12, $month));

        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $todayStr = Carbon::today()->toDateString();

        $orders = Order::with(['items.product.category'])
            ->whereBetween('prod_date', [$start->toDateString(), $end->toDateString()])
            ->where('status', '!=', 'cancelled')
            ->get();

        $usageByDay = [];
        foreach ($orders as $order) {
            $day = (int) $order->prod_date->day;
            if (! isset($usageByDay[$day])) {
                $usageByDay[$day] = ['catering' => 0, 'jajanan' => 0, 'orders_count' => 0];
            }
            $usageByDay[$day]['orders_count']++;

            foreach ($order->items as $item) {
                $product = $item->product;
                if (! $product) {
                    continue;
                }
                if (in_array($product->code, ['LWT', 'TMP'], true)) {
                    $usageByDay[$day]['catering'] += $item->qty;
                } elseif ($product->code === 'TPH') {
                    $usageByDay[$day]['jajanan'] += $item->qty * 10;
                } elseif ($product->category?->slug_key === 'basah') {
                    $usageByDay[$day]['jajanan'] += $item->qty;
                }
            }
        }

        $schedules = PoSchedule::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (PoSchedule $s) => $s->date->toDateString());

        $monthName = self::MONTHS_ID[$month] ?? $start->format('F');
        $result = [];

        for ($d = 1; $d <= $end->day; $d++) {
            $dateObj = Carbon::create($year, $month, $d);
            $dateStr = $dateObj->toDateString();
            $schedule = $schedules->get($dateStr);

            $maxCat = $schedule ? (int) $schedule->max_catering_slot : self::MAX_CATERING;
            $maxJaj = $schedule ? (int) $schedule->max_snack_slot : self::MAX_JAJANAN;

            $catUsed = $usageByDay[$d]['catering'] ?? 0;
            $jajUsed = $usageByDay[$d]['jajanan'] ?? 0;
            $catLeft = max(0, $maxCat - $catUsed);
            $jajLeft = max(0, $maxJaj - $jajUsed);

            $isPast = $dateStr < $todayStr;
            $adminStatus = $schedule?->status ?? 'tersedia';
            $adminNotes = trim((string) ($schedule?->notes ?? ''));

            $slotsExhausted = ($catUsed >= $maxCat) || ($jajUsed >= $maxJaj);
            $slotsAlmostFull = ! $slotsExhausted && (
                ($maxCat > 0 && $catLeft <= 1 && $catUsed > 0)
                || ($maxJaj > 0 && ($jajUsed / max(1, $maxJaj)) >= 0.75)
            );

            if ($isPast) {
                $status = 'past';
                $statusLabel = 'Sudah Lewat';
                $note = $adminNotes !== '' ? $adminNotes : 'Tanggal ini sudah lewat dan tidak dapat dipilih untuk Pre-Order.';
            } elseif ($adminStatus === 'penuh' || $slotsExhausted) {
                $status = 'full';
                $statusLabel = 'Terkunci Penuh';
                $note = $adminNotes !== ''
                    ? $adminNotes
                    : ($adminStatus === 'penuh'
                        ? 'PO ditutup sementara oleh Admin pada tanggal ini.'
                        : 'Kuota penuh — ditutup otomatis untuk mencegah bentrok jadwal.');
            } elseif ($adminStatus === 'hampir_penuh' || $slotsAlmostFull) {
                $status = 'limited';
                $statusLabel = 'Hampir Penuh';
                $note = $adminNotes !== ''
                    ? $adminNotes
                    : "Hampir penuh — tersisa {$catLeft}/{$maxCat} slot catering & {$jajLeft}/{$maxJaj} potong jajanan basah.";
            } else {
                $status = 'available';
                $statusLabel = 'Tersedia';
                $note = $adminNotes !== ''
                    ? $adminNotes
                    : "Slot produksi terbuka ({$catLeft}/{$maxCat} catering & {$jajLeft}/{$maxJaj} jajanan basah).";
            }

            $result[$d] = [
                'day' => $d,
                'date' => $dateStr,
                'label' => $d . ' ' . $monthName . ' ' . $year,
                'dayOfWeek' => $dateObj->dayOfWeekIso, // 1=Sen .. 7=Min
                'cateringUsed' => $catUsed,
                'cateringMax' => $maxCat,
                'cateringLeft' => $catLeft,
                'jajananUsed' => $jajUsed,
                'jajananMax' => $maxJaj,
                'jajananLeft' => $jajLeft,
                'ordersCount' => $usageByDay[$d]['orders_count'] ?? 0,
                'status' => $status,
                'statusLabel' => $statusLabel,
                'adminStatus' => $adminStatus,
                'hasOverride' => $schedule !== null,
                'isPast' => $isPast,
                'isBlocked' => $isPast || $status === 'full',
                'isSelected' => $selectedDate !== null && $dateStr === $selectedDate,
                'notes' => $adminNotes,
                'note' => $note,
            ];
        }

        return $result;
    }

    /**
     * Ambil metadata lengkap satu tanggal tertentu (real-time dari DB).
     *
     * @return array<string, mixed>
     */
    public function getDateInfo(string $dateStr): array
    {
        $c = Carbon::parse($dateStr);
        $map = $this->getMonthQuota($c->year, $c->month, $c->toDateString());
        return $map[$c->day];
    }

    /**
     * Cari tanggal PO tersedia terdekat (>= hari ini) untuk default pilihan pelanggan.
     */
    public function getFirstAvailableDate(): string
    {
        $cursor = Carbon::today();
        for ($i = 0; $i < 60; $i++) {
            $info = $this->getDateInfo($cursor->toDateString());
            if (! $info['isBlocked']) {
                return $info['date'];
            }
            $cursor->addDay();
        }
        return Carbon::today()->addDay()->toDateString();
    }

    /**
     * Data ringkasan bulan untuk response API / Blade.
     *
     * @return array<string, mixed>
     */
    public function getMonthPayload(int $year, int $month, ?string $selectedDate = null): array
    {
        $year = max(2024, min(2035, $year));
        $month = max(1, min(12, $month));
        $start = Carbon::create($year, $month, 1);

        return [
            'year' => $year,
            'month' => $month,
            'monthLabel' => (self::MONTHS_ID[$month] ?? $start->format('F')) . ' ' . $year,
            'firstDayOffset' => $start->dayOfWeekIso - 1, // 0=Sen .. 6=Min
            'daysInMonth' => $start->daysInMonth,
            'today' => Carbon::today()->toDateString(),
            'days' => array_values($this->getMonthQuota($year, $month, $selectedDate)),
        ];
    }

    /**
     * Validasi apakah tanggal & item keranjang masih dapat dipesan saat checkout.
     *
     * @param  array<int, array{product: \App\Models\Product, qty: int}>  $cartItems
     * @return array{ok: bool, message: string, catering_add: int, jajanan_add: int}
     */
    public function validateAvailability(string $prodDate, array $cartItems): array
    {
        try {
            $c = Carbon::parse($prodDate);
        } catch (\Throwable) {
            return [
                'ok' => false,
                'message' => 'Format tanggal Pre-Order tidak valid.',
                'catering_add' => 0,
                'jajanan_add' => 0,
            ];
        }

        $dayInfo = $this->getDateInfo($c->toDateString());

        $catAdd = 0;
        $jajAdd = 0;
        foreach ($cartItems as $row) {
            $product = $row['product'];
            $qty = (int) $row['qty'];
            if (in_array($product->code, ['LWT', 'TMP'], true)) {
                $catAdd += $qty;
            } elseif ($product->code === 'TPH') {
                $jajAdd += $qty * 10;
            } elseif ($product->category?->slug_key === 'basah') {
                $jajAdd += $qty;
            }
        }

        if ($dayInfo['isPast']) {
            return [
                'ok' => false,
                'message' => 'Tanggal ' . $dayInfo['label'] . ' sudah lewat dan tidak bisa dipilih. Silakan pilih tanggal hari ini atau mendatang.',
                'catering_add' => $catAdd,
                'jajanan_add' => $jajAdd,
            ];
        }

        if ($dayInfo['status'] === 'full') {
            $reason = $dayInfo['notes'] !== '' ? " ({$dayInfo['notes']})" : '';
            return [
                'ok' => false,
                'message' => 'Slot Pre-Order pada tanggal ' . $dayInfo['label'] . " sudah penuh / ditutup{$reason}. Silakan pilih tanggal lain yang tersedia.",
                'catering_add' => $catAdd,
                'jajanan_add' => $jajAdd,
            ];
        }

        if (($dayInfo['cateringUsed'] + $catAdd) > $dayInfo['cateringMax']) {
            return [
                'ok' => false,
                'message' => 'Slot paket catering pada ' . $dayInfo['label'] . " tidak mencukupi (tersisa {$dayInfo['cateringLeft']} dari {$dayInfo['cateringMax']} paket).",
                'catering_add' => $catAdd,
                'jajanan_add' => $jajAdd,
            ];
        }

        if (($dayInfo['jajananUsed'] + $jajAdd) > $dayInfo['jajananMax']) {
            return [
                'ok' => false,
                'message' => 'Slot jajanan basah pada ' . $dayInfo['label'] . " tidak mencukupi (tersisa {$dayInfo['jajananLeft']} dari {$dayInfo['jajananMax']} potong).",
                'catering_add' => $catAdd,
                'jajanan_add' => $jajAdd,
            ];
        }

        return ['ok' => true, 'message' => 'Tersedia', 'catering_add' => $catAdd, 'jajanan_add' => $jajAdd];
    }
}
