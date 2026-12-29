<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class StoreSetting extends Model
{
    public const CACHE_KEY = 'dei_store_setting_v1';

    public const DEFAULT_ADDRESS = 'Desa Karangkancana, Kecamatan Karangkancana, Kabupaten Kuningan, Jawa Barat';
    public const DEFAULT_HOURS = 'Senin – Minggu, 07.00 – 19.00 WIB (PO minimal H-1)';
    public const DEFAULT_WA = '081224831377';
    public const DEFAULT_LAT = -7.0878500;
    public const DEFAULT_LNG = 108.6657500;

    protected $fillable = [
        'store_name',
        'address',
        'operating_hours',
        'whatsapp_number',
        'maps_query',
        'latitude',
        'longitude',
        'maps_url',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public static function current(): self
    {
        try {
            if (! Schema::hasTable('store_settings')) {
                return static::makeFallback();
            }

            return Cache::remember(self::CACHE_KEY, 3600, function () {
                $row = static::query()->orderBy('id')->first();
                if (! $row) {
                    $row = static::create([
                        'store_name' => 'Dapur Ema Intan',
                        'address' => self::DEFAULT_ADDRESS,
                        'operating_hours' => self::DEFAULT_HOURS,
                        'whatsapp_number' => self::DEFAULT_WA,
                        'maps_query' => self::DEFAULT_ADDRESS,
                        'latitude' => self::DEFAULT_LAT,
                        'longitude' => self::DEFAULT_LNG,
                        'maps_url' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode(self::DEFAULT_ADDRESS),
                    ]);
                }

                return $row;
            });
        } catch (\Throwable $e) {
            return static::makeFallback();
        }
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function makeFallback(): self
    {
        $model = new static([
            'store_name' => 'Dapur Ema Intan',
            'address' => self::DEFAULT_ADDRESS,
            'operating_hours' => self::DEFAULT_HOURS,
            'whatsapp_number' => self::DEFAULT_WA,
            'maps_query' => self::DEFAULT_ADDRESS,
            'latitude' => self::DEFAULT_LAT,
            'longitude' => self::DEFAULT_LNG,
            'maps_url' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode(self::DEFAULT_ADDRESS),
        ]);
        $model->exists = false;

        return $model;
    }

    public function getWhatsappDisplayAttribute(): string
    {
        $digits = preg_replace('/\D/', '', (string) $this->whatsapp_number);
        if ($digits === '') {
            return self::DEFAULT_WA;
        }
        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        return $digits;
    }

    public function getWhatsappIntlAttribute(): string
    {
        $digits = preg_replace('/\D/', '', (string) $this->whatsapp_number);
        if ($digits === '') {
            return '6281224831377';
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }

    public function getMapsEmbedUrlAttribute(): string
    {
        $query = trim((string) ($this->maps_query ?: ''));
        if ($this->latitude !== null && $this->longitude !== null) {
            $q = $this->latitude . ',' . $this->longitude;

            return "https://maps.google.com/maps?q={$q}&t=&z=15&ie=UTF8&iwloc=&output=embed";
        }

        $search = $query !== '' ? $query : $this->address;

        return 'https://maps.google.com/maps?q=' . urlencode($search) . '&t=&z=14&ie=UTF8&iwloc=&output=embed';
    }

    public function getMapsOpenUrlAttribute(): string
    {
        $url = trim((string) ($this->maps_url ?? ''));
        if ($url !== '' && (str_starts_with($url, 'https://') || str_starts_with($url, 'http://'))) {
            return $url;
        }

        if ($this->latitude !== null && $this->longitude !== null) {
            return "https://www.google.com/maps/search/?api=1&query={$this->latitude},{$this->longitude}";
        }

        $search = trim((string) ($this->maps_query ?: $this->address));

        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($search);
    }

    public function getFooterAddressAttribute(): string
    {
        $addr = trim((string) $this->address);

        return $addr !== '' ? $addr : self::DEFAULT_ADDRESS;
    }

    /**
     * Ekstrak pasangan latitude & longitude dari tautan Google Maps jika tersedia.
     *
     * @return array{lat: float, lng: float}|null
     */
    public static function parseCoordsFromMapsUrl(?string $url): ?array
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        $patterns = [
            '/@(-?\d+\.\d+),(-?\d+\.\d+)/',
            '/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/',
            '/[?&](?:q|ll|query|center)=(-?\d+\.\d+)(?:%2C|,)\s*(-?\d+\.\d+)/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $m)) {
                $lat = (float) $m[1];
                $lng = (float) $m[2];
                if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
                    return ['lat' => $lat, 'lng' => $lng];
                }
            }
        }

        return null;
    }
}
