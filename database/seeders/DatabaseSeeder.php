<?php

namespace Database\Seeders;

use App\Models\BomRecipe;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\MarginAlert;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PoSchedule;
use App\Models\Product;
use App\Models\ProductionBatch;
use App\Models\StoreSetting;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeder idempoten Dapur Ema Intan — sinkron 100% dengan artikel PKM-AI & prototipe.
     */
    public function run(): void
    {
        // 1. Aktor Login (password hash Bcrypt)
        User::updateOrCreate(
            ['email' => 'emaintan@gmail.com'],
            [
                'name' => 'Dapur Ema Intan',
                'password' => Hash::make('Dapuremaintan11'),
                'role' => 'admin',
                'phone' => '081224831377',
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@dapuremaintan.id'],
            [
                'name' => 'Kania Salsabila Aprilianti',
                'password' => Hash::make('AdminEma2026!'),
                'role' => 'admin',
                'phone' => '081224831377',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'pelanggan@dapuremaintan.id'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('Pelanggan2026!'),
                'role' => 'pelanggan',
                'phone' => '081298765432',
            ]
        );

        // 2. Kategori (3 kategori)
        $catKering = Category::updateOrCreate(
            ['name' => 'Oleh-oleh Kering'],
            ['order_method' => 'ready_stock']
        );
        $catBasah = Category::updateOrCreate(
            ['name' => 'Jajanan Basah & Hantaran'],
            ['order_method' => 'pre_order']
        );
        $catCatering = Category::updateOrCreate(
            ['name' => 'Catering Khas Sunda'],
            ['order_method' => 'pre_order']
        );

        // 3. Produk (17 SKU sesuai spesifikasi prompt)
        $productsData = [
            // Oleh-oleh Kering (ready_stock)
            ['category_id' => $catKering->id, 'code' => 'OPK', 'name' => 'Opak Asin', 'price' => 18000, 'shelf_days' => 30],
            ['category_id' => $catKering->id, 'code' => 'OPA', 'name' => 'Opak Amis', 'price' => 18000, 'shelf_days' => 30],
            ['category_id' => $catKering->id, 'code' => 'RGT', 'name' => 'Raginang Terasi', 'price' => 22000, 'shelf_days' => 45],
            ['category_id' => $catKering->id, 'code' => 'RKH', 'name' => 'Raginang Ketan Hitam', 'price' => 24000, 'shelf_days' => 45],
            ['category_id' => $catKering->id, 'code' => 'KSB', 'name' => 'Keripik Singkong Balado/Original', 'price' => 15000, 'shelf_days' => 45],
            ['category_id' => $catKering->id, 'code' => 'SLP', 'name' => 'Sale Pisang', 'price' => 20000, 'shelf_days' => 30],

            // Jajanan Basah & Hantaran (pre_order)
            ['category_id' => $catBasah->id, 'code' => 'CHC', 'name' => 'Cuhcur', 'price' => 3500, 'shelf_days' => 2],
            ['category_id' => $catBasah->id, 'code' => 'JWD', 'name' => 'Jawadah', 'price' => 15000, 'shelf_days' => 3],
            ['category_id' => $catBasah->id, 'code' => 'WJT', 'name' => 'Wajit Tradisional', 'price' => 18000, 'shelf_days' => 5],
            ['category_id' => $catBasah->id, 'code' => 'PKT', 'name' => 'Peuyeum Ketan Daun Jambu', 'price' => 22000, 'shelf_days' => 7],
            ['category_id' => $catBasah->id, 'code' => 'KBG', 'name' => 'Kue Bugis', 'price' => 3500, 'shelf_days' => 1],
            ['category_id' => $catBasah->id, 'code' => 'NGS', 'name' => 'Nagasari', 'price' => 4000, 'shelf_days' => 1],
            ['category_id' => $catBasah->id, 'code' => 'LMP', 'name' => 'Lemper Ayam', 'price' => 4500, 'shelf_days' => 1],

            // Catering Khas Sunda (pre_order)
            ['category_id' => $catCatering->id, 'code' => 'LWT', 'name' => 'Paket Nasi Liwet Sunda', 'price' => 250000, 'shelf_days' => 1],
            ['category_id' => $catCatering->id, 'code' => 'TMP', 'name' => 'Nasi Tumpeng Tradisional', 'price' => 350000, 'shelf_days' => 1],
            ['category_id' => $catCatering->id, 'code' => 'NBX', 'name' => 'Nasi Box Lauk Khas Daerah', 'price' => 28000, 'shelf_days' => 1],
            ['category_id' => $catCatering->id, 'code' => 'TPH', 'name' => 'Paket Tampah Jajanan Pasar', 'price' => 210000, 'shelf_days' => 1],
        ];

        $products = [];
        foreach ($productsData as $row) {
            $products[$row['code']] = Product::updateOrCreate(
                ['code' => $row['code']],
                $row
            );
        }

        // 4. 9 Pemasok Petani Lokal Kuningan (data master non-login)
        $suppliersData = [
            ['name' => 'Poktan Ciawigebang', 'village' => 'Desa Ciawigebang, Kab. Kuningan', 'commodity' => 'Beras lokal Kuningan', 'phone' => '0812-2311-4401'],
            ['name' => 'Poktan Sindangbarang', 'village' => 'Desa Sindangbarang, Kab. Kuningan', 'commodity' => 'Beras ketan putih & ketan hitam', 'phone' => '0813-2204-7712'],
            ['name' => 'Perajin Aren Darma', 'village' => 'Kec. Darma, Kab. Kuningan', 'commodity' => 'Gula merah aren cetak asli', 'phone' => '0821-1890-3320'],
            ['name' => 'Petani Mandirancan', 'village' => 'Kec. Mandirancan, Kab. Kuningan', 'commodity' => 'Kelapa tua & santan segar', 'phone' => '0852-9410-5521'],
            ['name' => 'Gilingan Lokal Kuningan', 'village' => 'Kel. Purwawinangun, Kuningan', 'commodity' => 'Tepung beras & ketan giling halus', 'phone' => '0853-2100-6634'],
            ['name' => 'Petani Kebun Jalaksana', 'village' => 'Kec. Jalaksana, Kab. Kuningan', 'commodity' => 'Pisang kepok, singkong, daun pisang & jambu', 'phone' => '0812-8744-1098'],
            ['name' => 'Pasar Kepuh Kuningan', 'village' => 'Kel. Purwawinangun, Kuningan', 'commodity' => 'Ikan asin, ayam segar & bumbu dapur', 'phone' => '0813-9421-5502'],
            ['name' => 'Distributor Lokal', 'village' => 'Kec. Kuningan, Kab. Kuningan', 'commodity' => 'Minyak goreng & ragi tape pilihan', 'phone' => '0852-7703-4119'],
            ['name' => 'Perajin Anyaman Lokal', 'village' => 'Desa Sukamaju, Kab. Kuningan', 'commodity' => 'Tampah bambu & besek kemasan', 'phone' => '0878-2911-8840'],
        ];

        $suppliers = [];
        foreach ($suppliersData as $row) {
            $suppliers[$row['name']] = Supplier::updateOrCreate(
                ['name' => $row['name']],
                $row
            );
        }

        // 5. 10 Bahan Baku (ingredients)
        $ingredientsData = [
            'beras' => ['name' => 'Beras lokal Kuningan', 'unit' => 'kg', 'unit_price' => 14000],
            'ketan' => ['name' => 'Beras ketan putih', 'unit' => 'kg', 'unit_price' => 22000],
            'aren' => ['name' => 'Gula merah aren', 'unit' => 'kg', 'unit_price' => 28000],
            'kelapa' => ['name' => 'Kelapa tua/santan', 'unit' => 'butir', 'unit_price' => 9000],
            'tepung' => ['name' => 'Tepung beras & ketan', 'unit' => 'kg', 'unit_price' => 16000],
            'pisang' => ['name' => 'Pisang kepok matang', 'unit' => 'sisir', 'unit_price' => 18000],
            'lauk' => ['name' => 'Ikan asin/ayam/bumbu', 'unit' => 'paket', 'unit_price' => 115000],
            'daun' => ['name' => 'Daun pisang/jambu/salam', 'unit' => 'ikat', 'unit_price' => 5000],
            'minyak' => ['name' => 'Minyak goreng & ragi tape', 'unit' => 'L', 'unit_price' => 20000],
            'kemasan' => ['name' => 'Kemasan tampah/besek/QR', 'unit' => 'paket', 'unit_price' => 92000],
        ];

        $ingredients = [];
        foreach ($ingredientsData as $key => $row) {
            $ingredients[$key] = Ingredient::updateOrCreate(
                ['name' => $row['name']],
                [
                    'unit' => $row['unit'],
                    'unit_price' => $row['unit_price'],
                    'updated_at' => '2026-06-14 08:00:00',
                ]
            );
        }

        // 6. Resep BOM (bom_recipes)
        // Komposisi LWT (x2) + TPH (x2) + PKT (x25) pada pesanan 20 Juni 2026
        // MENGHASILKAN SUBTOTAL BAHAN TEPAT Rp829.400:
        // beras=4kg, ketan=7.5kg, aren=2.8kg, kelapa=6 butir, tepung=2.5kg,
        // pisang=3 sisir, lauk=2 paket, daun=6 ikat, minyak=1.5L, kemasan=1 paket
        $bomMatrix = [
            'LWT' => [
                'beras' => 2.000,
                'kelapa' => 1.000,
                'lauk' => 1.000,
                'daun' => 0.500,
                'kemasan' => 0.150,
            ],
            'TPH' => [
                'ketan' => 0.500,
                'aren' => 0.600,
                'kelapa' => 2.000,
                'tepung' => 1.250,
                'pisang' => 1.500,
                'daun' => 1.250,
                'minyak' => 0.250,
                'kemasan' => 0.225,
            ],
            'PKT' => [
                'ketan' => 0.260,
                'aren' => 0.064,
                'daun' => 0.100,
                'minyak' => 0.040,
                'kemasan' => 0.010,
            ],
            // Resep tambahan untuk produk lain agar analisis harga bahan berjalan lintas SKU
            'WJT' => [
                'ketan' => 0.250,
                'aren' => 0.140,
                'kelapa' => 0.200,
                'daun' => 0.050,
                'kemasan' => 0.008,
            ],
            'OPK' => [
                'ketan' => 0.300,
                'kelapa' => 0.250,
                'kemasan' => 0.010,
            ],
            'OPA' => [
                'ketan' => 0.280,
                'aren' => 0.080,
                'kelapa' => 0.200,
                'kemasan' => 0.010,
            ],
            'RGT' => [
                'ketan' => 0.350,
                'minyak' => 0.080,
                'kemasan' => 0.010,
            ],
            'RKH' => [
                'ketan' => 0.350,
                'minyak' => 0.080,
                'kemasan' => 0.012,
            ],
            'KSB' => [
                'minyak' => 0.120,
                'kemasan' => 0.010,
            ],
            'SLP' => [
                'pisang' => 0.300,
                'tepung' => 0.120,
                'minyak' => 0.080,
                'kemasan' => 0.010,
            ],
            'CHC' => [
                'tepung' => 0.045,
                'aren' => 0.030,
                'minyak' => 0.015,
            ],
            'JWD' => [
                'ketan' => 0.240,
                'aren' => 0.120,
                'kelapa' => 0.220,
            ],
            'KBG' => [
                'tepung' => 0.035,
                'kelapa' => 0.040,
                'aren' => 0.020,
                'daun' => 0.020,
            ],
            'NGS' => [
                'tepung' => 0.040,
                'pisang' => 0.040,
                'kelapa' => 0.030,
                'daun' => 0.020,
            ],
            'LMP' => [
                'ketan' => 0.045,
                'lauk' => 0.008,
                'kelapa' => 0.025,
                'daun' => 0.020,
            ],
            'TMP' => [
                'beras' => 2.500,
                'kelapa' => 2.000,
                'lauk' => 1.250,
                'daun' => 0.800,
                'kemasan' => 0.200,
            ],
            'NBX' => [
                'beras' => 0.200,
                'lauk' => 0.080,
                'daun' => 0.050,
                'kemasan' => 0.020,
            ],
        ];

        foreach ($bomMatrix as $prodCode => $recipeItems) {
            $product = $products[$prodCode];
            foreach ($recipeItems as $ingKey => $qty) {
                BomRecipe::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'ingredient_id' => $ingredients[$ingKey]->id,
                    ],
                    ['qty_per_unit' => $qty]
                );
            }
        }

        // 7. Data Pesanan Operasional (orders + order_items) — Idempoten
        // Pesanan 20 Juni 2026: 2 LWT (500.000) + 2 TPH (420.000) + 25 PKT (550.000) = Rp1.470.000
        $order20 = Order::firstOrCreate(
            [
                'user_id' => $customer->id,
                'prod_date' => '2026-06-20',
                'total_price' => 1470000,
            ],
            [
                'order_date' => '2026-06-14',
                'status' => 'confirmed',
            ]
        );
        $this->syncOrderItems($order20, [
            [$products['LWT'], 2],
            [$products['TPH'], 2],
            [$products['PKT'], 25],
        ]);

        // Pesanan Pengisi Kuota PENUH — 21 Juni 2026 (4 paket catering & 150 jajanan basah)
        $order21 = Order::firstOrCreate(
            [
                'user_id' => $customer->id,
                'prod_date' => '2026-06-21',
                'total_price' => 1750000,
            ],
            [
                'order_date' => '2026-06-12',
                'status' => 'in_production',
            ]
        );
        $this->syncOrderItems($order21, [
            [$products['LWT'], 2],
            [$products['TMP'], 2],
            [$products['CHC'], 50],
            [$products['KBG'], 50],
            [$products['NGS'], 50],
        ]);

        // Pesanan Pengisi Kuota PENUH — 27 Juni 2026 (4 paket catering & 150 jajanan basah)
        $order27 = Order::firstOrCreate(
            [
                'user_id' => $customer->id,
                'prod_date' => '2026-06-27',
                'total_price' => 1800000,
            ],
            [
                'order_date' => '2026-06-13',
                'status' => 'confirmed',
            ]
        );
        $this->syncOrderItems($order27, [
            [$products['LWT'], 2],
            [$products['TMP'], 2],
            [$products['NGS'], 50],
            [$products['LMP'], 50],
            [$products['KBG'], 50],
        ]);

        // Pesanan tambahan ringan agar kalender Juni 2026 kaya variasi (Hampir Penuh tgl 6 & 13, tersedia di tanggal lain)
        $sampleSchedule = [
            ['prod_date' => '2026-06-06', 'order_date' => '2026-06-01', 'status' => 'completed', 'items' => [[$products['LWT'], 2], [$products['TMP'], 1], [$products['KBG'], 60], [$products['NGS'], 60]]],
            ['prod_date' => '2026-06-13', 'order_date' => '2026-06-05', 'status' => 'completed', 'items' => [[$products['LWT'], 2], [$products['TMP'], 1], [$products['LMP'], 65], [$products['CHC'], 60]]],
            ['prod_date' => '2026-06-22', 'order_date' => '2026-06-14', 'status' => 'pending', 'items' => [[$products['LWT'], 1], [$products['PKT'], 15], [$products['WJT'], 10]]],
            ['prod_date' => '2026-06-24', 'order_date' => '2026-06-14', 'status' => 'confirmed', 'items' => [[$products['LWT'], 1], [$products['TMP'], 1], [$products['NGS'], 40], [$products['CHC'], 30]]],
        ];

        foreach ($sampleSchedule as $sch) {
            $total = 0;
            foreach ($sch['items'] as [$p, $qty]) {
                $total += ((float) $p->price) * $qty;
            }
            $ord = Order::firstOrCreate(
                [
                    'user_id' => $customer->id,
                    'prod_date' => $sch['prod_date'],
                    'total_price' => $total,
                ],
                [
                    'order_date' => $sch['order_date'],
                    'status' => $sch['status'],
                ]
            );
            $this->syncOrderItems($ord, $sch['items']);
        }

        // 8. Peringatan Margin AI (margin_alerts — 14 Juni 2026)
        MarginAlert::updateOrCreate(
            [
                'product_id' => $products['PKT']->id,
                'detected_at' => '2026-06-14 09:00:00',
            ],
            [
                'old_margin' => 29.0,
                'new_margin' => 19.8,
                'ai_recommendation' => 'Opsi (a) Sesuaikan harga jual Peuyeum Ketan Daun Jambu ke Rp22.000/pack (margin pulih ke 27,0%) atau Opsi (b) Paket Oleh-oleh Kuningan Rp55.000 bersama Opak Amis/Raginang (margin gabungan 28,2%).',
            ]
        );

        MarginAlert::updateOrCreate(
            [
                'product_id' => $products['WJT']->id,
                'detected_at' => '2026-06-14 09:05:00',
            ],
            [
                'old_margin' => 27.5,
                'new_margin' => 18.0,
                'ai_recommendation' => 'Opsi (a) Sesuaikan harga jual Wajit Tradisional ke Rp18.000/pack (margin pulih ke 27,1%) atau Opsi (b) Bundling 1 Wajit + 1 Opak Asin Rp35.000 (margin gabungan 28,8%).',
            ]
        );

        // 9. Batch QR Code (production_batches) — Lengkap untuk seluruh 17 produk katalog
        $batchSpecs = [
            ['code' => 'PKT', 'batch_code' => 'PKT-260620-01', 'supplier' => 'Poktan Sindangbarang', 'prod_date' => '2026-06-20'],
            ['code' => 'OPK', 'batch_code' => 'OPK-260620-01', 'supplier' => 'Poktan Sindangbarang', 'prod_date' => '2026-06-20'],
            ['code' => 'OPA', 'batch_code' => 'OPA-260620-01', 'supplier' => 'Poktan Sindangbarang', 'prod_date' => '2026-06-20'],
            ['code' => 'RGT', 'batch_code' => 'RGT-260620-01', 'supplier' => 'Poktan Sindangbarang', 'prod_date' => '2026-06-20'],
            ['code' => 'RKH', 'batch_code' => 'RKH-260620-01', 'supplier' => 'Poktan Sindangbarang', 'prod_date' => '2026-06-20'],
            ['code' => 'KSB', 'batch_code' => 'KSB-260620-01', 'supplier' => 'Petani Kebun Jalaksana', 'prod_date' => '2026-06-20'],
            ['code' => 'SLP', 'batch_code' => 'SLP-260620-01', 'supplier' => 'Petani Kebun Jalaksana', 'prod_date' => '2026-06-20'],
            ['code' => 'CHC', 'batch_code' => 'CHC-260620-01', 'supplier' => 'Perajin Aren Darma', 'prod_date' => '2026-06-20'],
            ['code' => 'JWD', 'batch_code' => 'JWD-260620-01', 'supplier' => 'Perajin Aren Darma', 'prod_date' => '2026-06-20'],
            ['code' => 'WJT', 'batch_code' => 'WJT-260620-01', 'supplier' => 'Perajin Aren Darma', 'prod_date' => '2026-06-20'],
            ['code' => 'KBG', 'batch_code' => 'KBG-260620-01', 'supplier' => 'Petani Mandirancan', 'prod_date' => '2026-06-20'],
            ['code' => 'NGS', 'batch_code' => 'NGS-260620-01', 'supplier' => 'Petani Kebun Jalaksana', 'prod_date' => '2026-06-20'],
            ['code' => 'LMP', 'batch_code' => 'LMP-260620-01', 'supplier' => 'Pasar Kepuh Kuningan', 'prod_date' => '2026-06-20'],
            ['code' => 'LWT', 'batch_code' => 'LWT-260620-01', 'supplier' => 'Poktan Ciawigebang', 'prod_date' => '2026-06-20'],
            ['code' => 'TMP', 'batch_code' => 'TMP-260620-01', 'supplier' => 'Poktan Ciawigebang', 'prod_date' => '2026-06-20'],
            ['code' => 'NBX', 'batch_code' => 'NBX-260620-01', 'supplier' => 'Pasar Kepuh Kuningan', 'prod_date' => '2026-06-20'],
            ['code' => 'TPH', 'batch_code' => 'TPH-260620-01', 'supplier' => 'Perajin Anyaman Lokal', 'prod_date' => '2026-06-20'],
        ];

        foreach ($batchSpecs as $spec) {
            $prod = $products[$spec['code']] ?? null;
            $sup = $suppliers[$spec['supplier']] ?? null;
            if (! $prod || ! $sup) {
                continue;
            }
            $expDate = \Carbon\Carbon::parse($spec['prod_date'])
                ->addDays(max(1, (int) $prod->shelf_days))
                ->toDateString();

            ProductionBatch::updateOrCreate(
                ['batch_code' => $spec['batch_code']],
                [
                    'product_id' => $prod->id,
                    'supplier_id' => $sup->id,
                    'prod_date' => $spec['prod_date'],
                    'exp_date' => $expDate,
                    'qr_token' => 'dei-' . strtolower($spec['batch_code']) . '-kuningan',
                ]
            );
        }

        // 10. Pengaturan Toko & Lokasi Google Maps (store_settings)
        if (! StoreSetting::query()->exists()) {
            StoreSetting::create([
                'store_name' => 'Dapur Ema Intan',
                'address' => StoreSetting::DEFAULT_ADDRESS,
                'operating_hours' => StoreSetting::DEFAULT_HOURS,
                'whatsapp_number' => StoreSetting::DEFAULT_WA,
                'maps_query' => StoreSetting::DEFAULT_ADDRESS,
                'latitude' => StoreSetting::DEFAULT_LAT,
                'longitude' => StoreSetting::DEFAULT_LNG,
                'maps_url' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode(StoreSetting::DEFAULT_ADDRESS),
            ]);
            StoreSetting::clearCache();
        }

        // 11. Jadwal & Kuota Kalender PO (po_schedules)
        $schedules = [
            ['date' => '2026-06-21', 'max_catering_slot' => 4, 'max_snack_slot' => 150, 'status' => 'penuh', 'notes' => 'Kuota penuh — ditutup untuk mencegah bentrok jadwal.'],
            ['date' => '2026-06-27', 'max_catering_slot' => 4, 'max_snack_slot' => 150, 'status' => 'penuh', 'notes' => 'Kuota penuh — ditutup untuk mencegah bentrok jadwal.'],
            ['date' => '2026-12-31', 'max_catering_slot' => 4, 'max_snack_slot' => 150, 'status' => 'hampir_penuh', 'notes' => 'Persiapan pesanan malam tahun baru'],
            ['date' => '2027-01-01', 'max_catering_slot' => 4, 'max_snack_slot' => 150, 'status' => 'penuh', 'notes' => 'Libur Tahun Baru — PO ditutup sementara'],
        ];
        foreach ($schedules as $sch) {
            PoSchedule::updateOrCreate(['date' => $sch['date']], $sch);
        }
    }

    /**
     * @param  array<int, array{0: Product, 1: int}>  $pairs
     */
    private function syncOrderItems(Order $order, array $pairs): void
    {
        foreach ($pairs as [$product, $qty]) {
            OrderItem::updateOrCreate(
                [
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                ],
                [
                    'qty' => $qty,
                    'subtotal' => ((float) $product->price) * $qty,
                ]
            );
        }
    }
}
