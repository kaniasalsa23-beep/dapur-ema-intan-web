<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_phone',
        'order_date',
        'prod_date',
        'status',
        'total_price',
        'payment_method',
        'payment_status',
        'payment_proof',
        'paid_at',
        'order_notes',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'prod_date' => 'date',
            'paid_at' => 'datetime',
            'total_price' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'confirmed' => 'Dikonfirmasi',
            'in_production' => 'Sedang Diproduksi',
            'ready' => 'Siap Diambil / Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'paid' => 'Lunas',
            'waiting_verification' => 'Menunggu Verifikasi',
            default => 'Belum Dibayar',
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'qris' => 'QRIS',
            'transfer' => 'Transfer Bank',
            'ewallet' => 'E-Wallet (DANA/GoPay)',
            default => 'Belum Dipilih',
        };
    }

    public function getDisplayCustomerNameAttribute(): string
    {
        return $this->customer_name ?: ($this->user?->name ?? 'Pelanggan');
    }

    public function getDisplayCustomerPhoneAttribute(): string
    {
        return $this->customer_phone ?: ($this->user?->phone ?? '');
    }

    public function getOrderCodeAttribute(): string
    {
        return 'PO-' . ($this->prod_date?->format('ymd') ?? '000000') . '-' . str_pad((string) $this->id, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Format rincian lengkap item pesanan (produk, jumlah, varian, catatan dapur) untuk pesan WhatsApp.
     */
    public function getWhatsappItemsSummaryAttribute(): string
    {
        $items = $this->relationLoaded('items')
            ? $this->items
            : $this->items()->with('product')->get();

        $parts = [];
        foreach ($items as $item) {
            $name = $item->product?->name ?? 'Produk';
            $entry = "{$item->qty}x {$name}";
            $details = [];
            if (! empty($item->variant)) {
                $details[] = "Varian: {$item->variant}";
            }
            if (! empty($item->note)) {
                $details[] = "Catatan: {$item->note}";
            }
            if (! empty($details)) {
                $entry .= ' (' . implode(', ', $details) . ')';
            }
            $parts[] = $entry;
        }

        return implode('; ', $parts);
    }

    public function buildWhatsappMessage(string $purpose = 'status'): string
    {
        $setting = StoreSetting::current();
        $waDisplay = $setting->whatsapp_display;
        $total = 'Rp' . number_format((float) $this->total_price, 0, ',', '.');
        $summary = $this->whatsapp_items_summary ?: 'Lihat detail di sistem';
        $poDate = $this->prod_date
            ? \App\Support\ProductCatalogMeta::tanggalIndo($this->prod_date)
            : '-';

        return match ($purpose) {
            'payment' => "Halo Dapur Ema Intan ({$waDisplay}), saya ingin konfirmasi pembayaran pesanan {$this->order_code} atas nama {$this->display_customer_name} (Tanggal PO: {$poDate}). Rincian: {$summary} - Metode: {$this->payment_method_label} - Status: {$this->payment_status_label} - Total {$total}.",
            'admin_update' => "Halo {$this->display_customer_name}, update pesanan {$this->order_code} Dapur Ema Intan ({$waDisplay}) untuk Tanggal PO {$poDate}: status saat ini {$this->status_label}. Rincian: {$summary} - Total {$total}.",
            default => "Halo Dapur Ema Intan ({$waDisplay}), saya ingin menanyakan status pesanan {$this->order_code} atas nama {$this->display_customer_name} (Tanggal PO: {$poDate}). Rincian: {$summary} - Total {$total}.",
        };
    }

    public function buildWhatsappUrl(string $purpose = 'status', ?string $toPhone = null): string
    {
        $setting = StoreSetting::current();
        $digits = preg_replace('/\D/', '', (string) ($toPhone ?: $setting->whatsapp_intl));
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        if ($digits === '') {
            $digits = $setting->whatsapp_intl;
        }

        return 'https://wa.me/' . $digits . '?text=' . urlencode($this->buildWhatsappMessage($purpose));
    }
}
