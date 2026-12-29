<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminStoreSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.store_settings', [
            'setting' => StoreSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'min:2', 'max:120'],
            'address' => ['required', 'string', 'min:5', 'max:500'],
            'operating_hours' => ['required', 'string', 'min:3', 'max:180'],
            'whatsapp_number' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+\-\s]+$/'],
            'maps_query' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'maps_url' => ['nullable', 'url', 'max:1000'],
        ], [
            'store_name.required' => 'Nama toko/dapur wajib diisi.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'operating_hours.required' => 'Jam operasional wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp resmi wajib diisi.',
            'whatsapp_number.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, + atau -.',
            'latitude.between' => 'Latitude harus di antara -90 sampai 90.',
            'longitude.between' => 'Longitude harus di antara -180 sampai 180.',
            'maps_url.url' => 'Link Google Maps harus berupa URL yang valid (diawali https://).',
        ]);

        $mapsUrl = trim((string) ($validated['maps_url'] ?? ''));
        $lat = $validated['latitude'] ?? null;
        $lng = $validated['longitude'] ?? null;
        $mapsQuery = trim((string) ($validated['maps_query'] ?? ''));

        // Jika admin menempelkan link Google Maps berkoordinat namun lat/lng kosong, ekstrak otomatis
        if (($lat === null || $lng === null) && $mapsUrl !== '') {
            $parsed = StoreSetting::parseCoordsFromMapsUrl($mapsUrl);
            if ($parsed) {
                $lat = $parsed['lat'];
                $lng = $parsed['lng'];
            }
        }

        // Rapikan query default ke alamat jika kosong
        if ($mapsQuery === '') {
            $mapsQuery = trim($validated['address']);
        }

        // Rapikan link buka Google Maps jika kosong
        if ($mapsUrl === '') {
            $mapsUrl = ($lat !== null && $lng !== null)
                ? "https://www.google.com/maps/search/?api=1&query={$lat},{$lng}"
                : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapsQuery);
        }

        $digitsWa = preg_replace('/\D/', '', $validated['whatsapp_number']);
        if (str_starts_with($digitsWa, '62')) {
            $digitsWa = '0' . substr($digitsWa, 2);
        }

        $setting = StoreSetting::current();
        $payload = [
            'store_name' => trim($validated['store_name']),
            'address' => trim($validated['address']),
            'operating_hours' => trim($validated['operating_hours']),
            'whatsapp_number' => $digitsWa ?: StoreSetting::DEFAULT_WA,
            'maps_query' => $mapsQuery,
            'latitude' => $lat !== null ? (float) $lat : null,
            'longitude' => $lng !== null ? (float) $lng : null,
            'maps_url' => $mapsUrl,
        ];

        if ($setting->exists) {
            $setting->update($payload);
        } else {
            StoreSetting::create($payload);
        }

        StoreSetting::clearCache();

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Pengaturan alamat, jam operasional, WhatsApp, dan titik Google Maps berhasil disimpan dan langsung aktif di seluruh halaman.');
    }
}
