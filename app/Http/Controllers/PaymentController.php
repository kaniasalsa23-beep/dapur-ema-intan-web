<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PaymentController extends Controller
{
    public const WA_DISPLAY = '081224831377';
    public const WA_INTL = '6281224831377';

    public const BANK_ACCOUNTS = [
        [
            'bank' => 'BRI',
            'account_number' => '425801018892531',
            'account_display' => '4258-0101-8892-531',
            'holder' => 'Dapur Ema Intan',
        ],
        [
            'bank' => 'BCA',
            'account_number' => '2980445177',
            'account_display' => '2980-4451-77',
            'holder' => 'Kania Salsabila Aprilianti',
        ],
    ];

    public function show(Order $order): View
    {
        $this->authorizeOrder($order);
        $order->load(['items.product', 'user']);

        $qrisPayload = sprintf(
            '00020101021226590014ID.DAPUREMAINTAN0215ID202606200000152045499530336054%02d%s5802ID5915DAPUR EMA INTAN6008KUNINGAN62150111%s6304',
            strlen((string) ((int) round($order->total_price))),
            (int) round($order->total_price),
            $order->order_code
        );

        $qrisSvg = (string) QrCode::format('svg')
            ->size(210)
            ->margin(1)
            ->color(30, 58, 42)
            ->backgroundColor(255, 255, 255)
            ->generate($qrisPayload);

        $waUrl = $order->buildWhatsappUrl('payment');
        $setting = StoreSetting::current();

        return view('payment.show', [
            'order' => $order,
            'qrisSvg' => $qrisSvg,
            'bankAccounts' => self::BANK_ACCOUNTS,
            'ewalletNumber' => $setting->whatsapp_display,
            'waDisplay' => $setting->whatsapp_display,
            'waUrl' => $waUrl,
        ]);
    }

    public function confirm(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrder($order);

        $validated = $request->validate([
            'payment_method' => ['required', 'in:qris,transfer,ewallet'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'payment_method.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'payment_proof.required' => 'Mohon unggah foto bukti pembayaran.',
            'payment_proof.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.',
            'payment_proof.max' => 'Ukuran file maksimal 3 MB.',
        ]);

        // Hapus bukti lama jika mengganti bukti pembayaran
        if ($order->payment_proof && Storage::disk('public')->exists($order->payment_proof)) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        $order->update([
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'waiting_verification',
            'payment_proof' => $path,
        ]);

        $waDisplay = StoreSetting::current()->whatsapp_display;

        return back()->with(
            'success',
            "Bukti pembayaran untuk {$order->order_code} berhasil dikirim! Tim Dapur Ema Intan akan memverifikasi segera. Anda juga dapat konfirmasi langsung ke WhatsApp {$waDisplay}."
        );
    }

    private function authorizeOrder(Order $order): void
    {
        $user = Auth::user();
        if (! $user) {
            abort(403, 'Silakan login terlebih dahulu.');
        }
        if ($user->role !== 'admin' && (int) $order->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki akses ke halaman pembayaran pesanan ini.');
        }
    }
}
