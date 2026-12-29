<?php

namespace App\Support;

use Carbon\Carbon;

class ProductCatalogMeta
{
    public const MAX_CATERING_PER_DAY = 4;
    public const MAX_JAJANAN_PER_DAY = 150;
    public const CONVERSION_COST_BASE = 223000;
    public const MARGIN_THRESHOLD = 25.0;

    public static function forCode(string $code): array
    {
        $map = [
            'OPK' => [
                'unit' => 'pack',
                'shelf_label' => '30 hari',
                'ingredients' => 'Beras ketan putih, kelapa parut, garam, daun bawang',
                'package_details' => 'Kerupuk opak ketan tipis panggang bara arang (tanpa minyak), berbumbu gurih kelapa parut segar, garam dapur, dan daun bawang harum. Berat, taburan bumbu, dan kemasan menyesuaikan varian pilihan Anda.',
                'variant_benefits' => [
                    'Original Gurih (200g)' => [
                        'Berat 200g (±12–15 keping tipis renyah)',
                        'Rasa gurih klasik kelapa parut & garam dapur',
                        'Kemasan pouch plastik tebal kedap udara',
                        'Awet hingga 30 hari di suhu ruang kering',
                    ],
                    'Daun Bawang Ekstra' => [
                        'Berat 220g dengan taburan daun bawang 2x lebih banyak',
                        'Aroma gurih wangi lebih terasa saat dikunyah',
                        'Kemasan kraft zip-lock praktis buka-tutup',
                        'Cocok untuk camilan harian maupun suguhan tamu',
                    ],
                    'Toples Rapat (400g)' => [
                        'Upgrade porsi keluarga 2x lipat (400g / ±28 keping)',
                        'Wadah toples tabung kedap udara (bisa dipakai ulang)',
                        'Lebih hemat Rp2.000 dibanding beli 2 pack reguler',
                        'Aman dikirim jarak jauh & tahan renyah lebih lama',
                    ],
                ],
                'variant_prices' => [
                    'Original Gurih (200g)' => 18000,
                    'Daun Bawang Ekstra' => 21000,
                    'Toples Rapat (400g)' => 34000,
                ],
                'emblem' => 'opak_asin',
                'variants' => ['Original Gurih (200g)', 'Daun Bawang Ekstra', 'Toples Rapat (400g)'],
                'default_supplier' => 'Poktan Sindangbarang',
                'secondary_supplier' => 'Petani Mandirancan',
                'packaging' => 'Kantong kraft food-grade kedap udara & label QR',
                'story_title' => 'Renyah Gurih Sang Penghangat Obrolan Sore',
                'story_body' => 'Di beranda rumah pedesaan Sunda, sepiring opak asin hangat selalu menjadi teman terbaik secangkir teh tawar. Proses pemanggangan di atas bara menjaga aroma khas beras ketan asli tanpa meninggalkan minyak berlebih. Dari sawah berundak Sindangbarang hingga stoples di meja keluarga Anda, setiap keping menyimpan kesederhanaan rasa yang dirawat turun-temurun.',
                'conversion_per_unit' => 3200,
            ],
            'OPA' => [
                'unit' => 'pack',
                'shelf_label' => '30 hari',
                'ingredients' => 'Beras ketan putih, gula merah aren, kelapa parut',
                'package_details' => 'Opak ketan panggang bara berlapis karamel gula merah aren asli Darma dan kelapa parut. Ketebalan gula aren dan jenis kemasan mengikuti varian yang Anda pilih.',
                'variant_benefits' => [
                    'Gula Aren Klasik' => [
                        'Berat 200g (±12 keping manis renyah)',
                        'Olesan tipis gula merah aren dengan rasa manis pas',
                        'Kemasan pouch kedap udara praktis',
                    ],
                    'Manis Legit Ekstra' => [
                        'Berat 220g dengan balutan karamel aren lebih tebal',
                        'Aroma gula aren Darma & kelapa panggang lebih kuat',
                        'Kemasan pouch kraft zip-lock tebal anti mlempem',
                    ],
                    'Kemasan Besek Gift' => [
                        'Upgrade isi 250g (±15 keping pilihan utuh)',
                        'Wadah besek anyaman bambu Kuningan + pita & kartu ucapan',
                        'Siap dijadikan oleh-oleh resmi atau hantaran keluarga',
                    ],
                ],
                'variant_prices' => [
                    'Gula Aren Klasik' => 18000,
                    'Manis Legit Ekstra' => 21000,
                    'Kemasan Besek Gift' => 28000,
                ],
                'emblem' => 'opak_amis',
                'variants' => ['Gula Aren Klasik', 'Manis Legit Ekstra', 'Kemasan Besek Gift'],
                'default_supplier' => 'Poktan Sindangbarang',
                'conversion_per_unit' => 3200,
            ],
            'RGT' => [
                'unit' => 'pack',
                'shelf_label' => '45 hari',
                'ingredients' => 'Beras ketan putih, terasi udang, bawang putih',
                'package_details' => 'Raginang bulat dari beras ketan putih pilihan Poktan Sindangbarang yang dijemur alami matahari pagi. Pilih kondisi matang siap santap, mentah tahan lama, atau bumbu bawang tanpa terasi.',
                'variant_benefits' => [
                    'Terasi Gurih (Matang)' => [
                        'Sudah digoreng mekar renyah (siap langsung disantap)',
                        'Isi ±8–10 keping besar dalam kemasan tebal tahan remuk',
                        'Bumbu terasi udang asli & bawang putih meresap',
                    ],
                    'Mentah Siap Goreng' => [
                        'Lebih hemat Rp3.000 • Isi ±12 keping kering padat',
                        'Awet disimpan hingga 45 hari sebelum digoreng',
                        'Bebas risiko hancur saat pengiriman jarak jauh',
                    ],
                    'Bawang Putih Ori' => [
                        'Rasa gurih bawang putih & garam (tanpa aroma terasi)',
                        'Isi ±9–10 keping matang siap santap',
                        'Ramah untuk anak-anak maupun yang alergi terasi/udang',
                    ],
                ],
                'variant_prices' => [
                    'Terasi Gurih (Matang)' => 22000,
                    'Mentah Siap Goreng' => 19000,
                    'Bawang Putih Ori' => 20000,
                ],
                'emblem' => 'raginang_terasi',
                'variants' => ['Terasi Gurih (Matang)', 'Mentah Siap Goreng', 'Bawang Putih Ori'],
                'default_supplier' => 'Poktan Sindangbarang',
                'conversion_per_unit' => 4200,
            ],
            'RKH' => [
                'unit' => 'pack',
                'shelf_label' => '45 hari',
                'ingredients' => 'Beras ketan hitam, bawang putih, garam, rempah',
                'package_details' => 'Raginang dari beras ketan hitam utuh pilihan dengan aroma kacang panggang khas Kuningan. Kondisi kematangan dan racikan rempah mengikuti varian yang dipilih.',
                'variant_benefits' => [
                    'Matang Renyah' => [
                        'Digoreng mekar sempurna, langsung siap disajikan',
                        'Isi ±8–10 keping besar dari ketan hitam utuh pilihan',
                        'Kemasan rapat menjaga kerenyahan hingga berminggu-minggu',
                    ],
                    'Mentah Siap Goreng' => [
                        'Lebih hemat Rp3.000 • Isi ±12 keping kering padat',
                        'Masa simpan terpanjang (hingga 45 hari)',
                        'Praktis digoreng hangat kapan saja untuk suguhan tamu',
                    ],
                    'Gurih Rempah' => [
                        'Upgrade bumbu rempah Sunda (ketumbar, daun jeruk & bawang)',
                        'Aroma lebih harum dan cita rasa gurih berlapis',
                        'Kemasan kraft zip-lock higienis isi ±10 keping matang',
                    ],
                ],
                'variant_prices' => [
                    'Matang Renyah' => 24000,
                    'Mentah Siap Goreng' => 21000,
                    'Gurih Rempah' => 26000,
                ],
                'emblem' => 'raginang_hitam',
                'variants' => ['Matang Renyah', 'Mentah Siap Goreng', 'Gurih Rempah'],
                'default_supplier' => 'Poktan Sindangbarang',
                'conversion_per_unit' => 4500,
            ],
            'KSB' => [
                'unit' => 'pack',
                'shelf_label' => '45 hari',
                'ingredients' => 'Singkong lokal, cabai merah, bawang putih, minyak goreng',
                'package_details' => 'Irisan tipis singkong panen segar petani Jalaksana yang digoreng keemasan renyah. Pilih tingkat bumbu & kepedasan sesuai selera.',
                'variant_benefits' => [
                    'Balado Pedas Manis' => [
                        'Berat 200g • Balutan bumbu balado cabai merah basah meresap',
                        'Perpaduan pedas ramah & manis gula aren halus',
                        'Kemasan zip-lock menjaga kerenyahan hingga 45 hari',
                    ],
                    'Original Gurih' => [
                        'Lebih hemat Rp1.000 • Berat 200g singkong garing tipis',
                        'Dibumbui garam & bawang putih halus tanpa cabai',
                        'Cocok untuk anak-anak maupun pencinta rasa klasik ringan',
                    ],
                    'Ekstra Pedas' => [
                        'Upgrade bumbu cabai rawit merah & daun jeruk segar',
                        'Berat 200g dengan sensasi pedas gurih nampol',
                        'Kemasan zip-lock tebal anti tumpah & anti bocor bumbu',
                    ],
                ],
                'variant_prices' => [
                    'Balado Pedas Manis' => 15000,
                    'Original Gurih' => 14000,
                    'Ekstra Pedas' => 17000,
                ],
                'emblem' => 'keripik_singkong',
                'variants' => ['Balado Pedas Manis', 'Original Gurih', 'Ekstra Pedas'],
                'default_supplier' => 'Petani Kebun Jalaksana',
                'conversion_per_unit' => 2800,
            ],
            'SLP' => [
                'unit' => 'pack',
                'shelf_label' => '30 hari',
                'ingredients' => 'Pisang kepok matang, tepung beras, gula pasir',
                'package_details' => 'Pisang kepok matang pohon yang dijemur alami hingga manis legit tanpa pemanis buatan. Pilih tekstur goreng renyah, basah legit, atau pouch kraft jumbo.',
                'variant_benefits' => [
                    'Sale Goreng Renyah' => [
                        'Berat 180g • Dibalut adonan tepung beras tipis garing',
                        'Tekstur luar renyah & bagian dalam manis harum pisang',
                        'Kemasan pouch praktis siap santap di perjalanan',
                    ],
                    'Sale Basah Legit' => [
                        'Berat 200g • Menggunakan pisang kepok matang penuh tanpa tepung',
                        'Tekstur kenyal lembut & manis alami lebih pekat',
                        'Cocok untuk penikmat rasa tradisional Sunda murni',
                    ],
                    'Kemasan Kraft 250g' => [
                        'Upgrade isi lebih banyak (250g) hemat per gram',
                        'Kemasan pouch kraft zip-lock tebal tampilan premium',
                        'Dilengkapi stiker label rapat cocok untuk buah tangan',
                    ],
                ],
                'variant_prices' => [
                    'Sale Goreng Renyah' => 20000,
                    'Sale Basah Legit' => 22000,
                    'Kemasan Kraft 250g' => 26000,
                ],
                'emblem' => 'sale_pisang',
                'variants' => ['Sale Goreng Renyah', 'Sale Basah Legit', 'Kemasan Kraft 250g'],
                'default_supplier' => 'Petani Kebun Jalaksana',
                'conversion_per_unit' => 3600,
            ],
            'CHC' => [
                'unit' => 'pcs',
                'shelf_label' => '2 hari',
                'ingredients' => 'Tepung beras, gula merah aren, daun pandan, minyak',
                'package_details' => 'Kue tradisional berserat manis dari tepung beras giling halus dan gula merah aren Darma. Tersedia satuan maupun paket hemat kotak mika.',
                'variant_benefits' => [
                    'Gula Aren Original' => [
                        '1 pcs ukuran sedang (±70g) berserat lembut',
                        'Manis karamel gula merah aren asli tanpa pemanis buatan',
                        'Tepian keriting renyah & bagian tengah empuk',
                    ],
                    'Pandan Wangi' => [
                        '1 pcs dengan tambahan ekstrak daun pandan segar asli',
                        'Warna hijau lembut alami & aroma harum menenangkan',
                        'Pilihan tepat untuk kombinasi tampah jajanan pasar',
                    ],
                    'Isi Mika 5 pcs' => [
                        'Upgrade paket isi 5 pcs sekaligus (hemat Rp1.000)',
                        'Sudah dikemas kotak mika bening higienis siap suguh',
                        'Bonus alas daun pisang segar di dalam mika',
                    ],
                ],
                'variant_prices' => [
                    'Gula Aren Original' => 3500,
                    'Pandan Wangi' => 4000,
                    'Isi Mika 5 pcs' => 16500,
                ],
                'emblem' => 'cuhcur',
                'variants' => ['Gula Aren Original', 'Pandan Wangi', 'Isi Mika 5 pcs'],
                'default_supplier' => 'Perajin Aren Darma',
                'conversion_per_unit' => 800,
            ],
            'JWD' => [
                'unit' => 'pack',
                'shelf_label' => '3 hari',
                'ingredients' => 'Beras ketan putih, santan kelapa tua, gula merah',
                'package_details' => 'Olahan ketan tradisional khas Sunda yang dimasak perlahan bersama santan kelapa tua dan gula merah aren asli hingga mengilap kenyal legit.',
                'variant_benefits' => [
                    'Potong Hantaran' => [
                        'Berat ±250g (dipotong rapi 8–10 bagian siap suguh)',
                        'Manis santan kelapa tua & gula aren seimbang',
                        'Wadah mika higienis beralas daun pisang',
                    ],
                    'Gula Aren Pekat' => [
                        'Berat ±275g dengan takaran gula aren Darma 30% lebih pekat',
                        'Warna cokelat tua mengilap & aroma karamel lebih kuat',
                        'Tekstur lebih kenyal legit & awet 3 hari',
                    ],
                    'Kemasan Besek' => [
                        'Upgrade isi ±350g untuk suguhan atau buah tangan keluarga',
                        'Wadah besek anyaman bambu Kuningan + alas daun pisang',
                        'Tampilan tradisional rapi siap untuk acara hantaran',
                    ],
                ],
                'variant_prices' => [
                    'Potong Hantaran' => 15000,
                    'Kemasan Besek' => 23000,
                    'Gula Aren Pekat' => 18000,
                ],
                'emblem' => 'jawadah',
                'variants' => ['Potong Hantaran', 'Kemasan Besek', 'Gula Aren Pekat'],
                'default_supplier' => 'Perajin Aren Darma',
                'conversion_per_unit' => 2900,
            ],
            'WJT' => [
                'unit' => 'pack',
                'shelf_label' => '5 hari',
                'ingredients' => 'Beras ketan putih, gula merah, santan kelapa, kulit jagung',
                'package_details' => 'Ketan pulen yang ditanak bersama santan kelapa tua & gula merah aren, dibungkus kulit jagung kering (klobot) sehingga harum alami & tahan hingga 5 hari.',
                'variant_benefits' => [
                    'Klobot Klasik (10 pcs)' => [
                        'Isi 10 bungkus klobot rapi (berat total ±280g)',
                        'Rasa manis legit klasik santan & gula merah',
                        'Kemasan plastik tebal higienis praktis',
                    ],
                    'Gula Aren Legit' => [
                        'Isi 10 bungkus dengan upgrade gula merah aren Darma murni',
                        'Aroma lebih wangi & rasa manis tidak bikin enek',
                        'Tambahan lapisan daun pandan saat penanakan',
                    ],
                    'Besek Oleh-oleh' => [
                        'Upgrade isi 12 bungkus klobot pilihan ukuran penuh',
                        'Dikemas dalam besek bambu anyaman lokal + pita cantik',
                        'Cocok langsung diserahkan sebagai hantaran atau oleh-oleh',
                    ],
                ],
                'variant_prices' => [
                    'Klobot Klasik (10 pcs)' => 18000,
                    'Gula Aren Legit' => 21000,
                    'Besek Oleh-oleh' => 27000,
                ],
                'emblem' => 'wajit',
                'variants' => ['Klobot Klasik (10 pcs)', 'Gula Aren Legit', 'Besek Oleh-oleh'],
                'default_supplier' => 'Poktan Sindangbarang',
                'baseline_margin' => 27.5,
                'conversion_per_unit' => 3710,
            ],
            'PKT' => [
                'unit' => 'pack',
                'shelf_label' => '7 hari',
                'ingredients' => 'Beras ketan putih, ragi tape, daun jambu air, daun pisang',
                'package_details' => 'Tape ketan khas Kuningan berbahan beras ketan putih pilihan Poktan Sindangbarang yang difermentasi alami dengan balutan daun jambu air segar tanpa pengawet.',
                'variant_benefits' => [
                    'Daun Jambu Ori (Ember/Besek)' => [
                        'Isi ±25 bungkus daun jambu segar dalam wadah rapat',
                        'Kuah manis alami & aroma daun jambu khas Kuningan',
                        'Cocok untuk konsumsi dalam kota & acara keluarga',
                    ],
                    'Manis Matang Siap Santap' => [
                        'Fermentasi matang penuh (100% siap langsung disantap)',
                        'Bonus ekstra kuah tape manis segar & sendok bersih',
                        'Porsi pilihan daun jambu kualitas terbaik tanpa hancur',
                    ],
                    'Fermentasi Ringan (Kirim)' => [
                        'Fermentasi 80% sehingga matang pas saat tiba di luar kota',
                        'Wadah double-seal anti bocor aman untuk perjalanan jauh',
                        'Bisa disimpan dingin lebih lama (hingga 7 hari)',
                    ],
                ],
                'variant_prices' => [
                    'Daun Jambu Ori (Ember/Besek)' => 22000,
                    'Manis Matang Siap Santap' => 24000,
                    'Fermentasi Ringan (Kirim)' => 22000,
                ],
                'emblem' => 'peuyeum_ketan',
                'variants' => ['Daun Jambu Ori (Ember/Besek)', 'Manis Matang Siap Santap', 'Fermentasi Ringan (Kirim)'],
                'default_supplier' => 'Poktan Sindangbarang',
                'secondary_supplier' => 'Petani Kebun Jalaksana',
                'packaging' => 'Besek anyaman bambu perajin lokal Kuningan',
                'story_title' => 'Manis Alami Daun Jambu dari Kaki Gunung Ciremai',
                'story_body' => 'Di Kabupaten Kuningan, peuyeum ketan bukan sekadar hidangan manis—ia adalah sapaan hangat saat sanak saudara berkumpul. Balutan daun jambu air segar dari kebun Jalaksana menjaga kelembapan alami selama proses fermentasi, menghasilkan perpaduan warna hijau lembut, aroma harum dedaunan, dan kuah manis yang menenangkan. Setiap besek yang Anda buka turut menjaga penghidupan petani ketan dan perajin anyaman lokal.',
                'baseline_margin' => 29.0,
                'conversion_per_unit' => 6318,
            ],
            'KBG' => [
                'unit' => 'pcs',
                'shelf_label' => '1 hari',
                'ingredients' => 'Tepung ketan, kelapa parut, gula merah, daun pisang',
                'package_details' => 'Kue basah ketan lembut berisi unti kelapa parut manis gula merah aren, dibungkus pincuk daun pisang segar dan dikukus hangat setiap pagi.',
                'variant_benefits' => [
                    'Pandan Unti Kelapa' => [
                        '1 pcs kulit hijau pandan alami lembut kenyal',
                        'Isian penuh unti kelapa tua & gula merah aren',
                        'Bungkus pincuk segitiga daun pisang klasik',
                    ],
                    'Ketan Hitam Unti' => [
                        'Upgrade bahan tepung ketan hitam aromatik & pulen',
                        'Rasa gurih kacang panggang berpadu manis unti kelapa',
                        'Lebih mengenyangkan & tampilan elegan untuk tamu',
                    ],
                    'Mandi Santan' => [
                        'Upgrade siraman saus santan kental gurih di bagian dalam',
                        'Tekstur super lembut creamy di setiap gigitan',
                        'Kemasan cup daun pisang / mika anti bocor santan',
                    ],
                ],
                'variant_prices' => [
                    'Pandan Unti Kelapa' => 3500,
                    'Ketan Hitam Unti' => 4000,
                    'Mandi Santan' => 4500,
                ],
                'emblem' => 'kue_bugis',
                'variants' => ['Pandan Unti Kelapa', 'Ketan Hitam Unti', 'Mandi Santan'],
                'default_supplier' => 'Petani Mandirancan',
                'conversion_per_unit' => 800,
            ],
            'NGS' => [
                'unit' => 'pcs',
                'shelf_label' => '1 hari',
                'ingredients' => 'Tepung beras, pisang kepok, santan kelapa, daun pisang',
                'package_details' => 'Adonan lembut tepung beras & santan kelapa tua segar berisi pisang kepok matang pohon, dibungkus daun pisang hijau dan dikukus hingga harum.',
                'variant_benefits' => [
                    'Pisang Kepok Original' => [
                        '1 pcs adonan putih santan gurih lembut',
                        'Potongan utuh pisang kepok manis matang pohon',
                        'Bungkus daun pisang segar rapi',
                    ],
                    'Pandan Santan' => [
                        'Upgrade ekstrak daun pandan segar alami pada adonan',
                        'Aroma lebih harum & warna hijau pastel menarik',
                        'Isian pisang kepok matang ekstra manis',
                    ],
                    'Bungkus Daun Pisang' => [
                        'Ukuran standar acara rapat/pengajian (daun pisang tebal)',
                        'Dikemas rapi tanpa sobek & tetap hangat lebih lama',
                        'Cocok untuk isian snack box maupun sajian tampah',
                    ],
                ],
                'variant_prices' => [
                    'Pisang Kepok Original' => 4000,
                    'Pandan Santan' => 4500,
                    'Bungkus Daun Pisang' => 4000,
                ],
                'emblem' => 'nagasari',
                'variants' => ['Pisang Kepok Original', 'Pandan Santan', 'Bungkus Daun Pisang'],
                'default_supplier' => 'Petani Kebun Jalaksana',
                'conversion_per_unit' => 850,
            ],
            'LMP' => [
                'unit' => 'pcs',
                'shelf_label' => '1 hari',
                'ingredients' => 'Beras ketan putih, daging ayam, santan, daun pisang',
                'package_details' => 'Gulungan ketan santan pulen padat berisi suwiran dada ayam berbumbu rempah kuning gurih, dibungkus rapi daun pisang segar.',
                'variant_benefits' => [
                    'Ayam Suwir Original' => [
                        '1 pcs ketan santan padat ±75g dengan isian ayam melimpah',
                        'Bumbu rempah kuning gurih manis ramah semua usia',
                        'Bungkus daun pisang hijau rapi siap santap',
                    ],
                    'Ayam Pedas Rempah' => [
                        'Upgrade isian ayam suwir cabai rawit & daun kemangi',
                        'Cita rasa pedas hangat aromatik khas Sunda',
                        'Cocok bagi penyuka camilan gurih bertenaga',
                    ],
                    'Bakar Aroma Daun' => [
                        'Proses tambahan pemanggangan di atas bara arang',
                        'Wangi daun pisang bakar smoky & tekstur ketan lebih legit',
                        'Paling favorit untuk suguhan pagi & acara spesial',
                    ],
                ],
                'variant_prices' => [
                    'Ayam Suwir Original' => 4500,
                    'Ayam Pedas Rempah' => 5000,
                    'Bakar Aroma Daun' => 5500,
                ],
                'emblem' => 'lemper_ayam',
                'variants' => ['Ayam Suwir Original', 'Ayam Pedas Rempah', 'Bakar Aroma Daun'],
                'default_supplier' => 'Poktan Sindangbarang',
                'conversion_per_unit' => 950,
            ],
            'LWT' => [
                'unit' => 'paket',
                'shelf_label' => '12 jam',
                'portions' => '5–10 porsi',
                'ingredients' => 'Beras lokal, sereh, daun salam, ikan asin, lalapan, sambal',
                'package_details' => 'Nasi liwet gurih daun salam & serai dari beras lokal Kuningan dengan aneka lauk khas Sunda, lalapan segar, dan sambal. Jumlah porsi, kelengkapan lauk, serta wadah penyajian menyesuaikan varian pilihan Anda.',
                'variant_benefits' => [
                    'Sambal Dadak Pedas (Hemat)' => [
                        'Porsi 5–6 orang (cocok untuk makan keluarga kecil)',
                        'Lauk ayam goreng, tahu & tempe goreng, lalapan, dan sambal dadak',
                        'Kemasan box praktis siap santap tanpa ribet',
                        'Pilihan paling hemat Rp30.000 dibanding paket standar',
                    ],
                    'Ikan Asin + Ayam Goreng' => [
                        'Upgrade porsi 6–8 orang (paling favorit untuk kumpul keluarga)',
                        'Tambahan ikan asin peda/jambal goreng + tumis daun singkong/jengkol',
                        'Lengkap ayam goreng kampung, tahu tempe, lalapan & sambal dadak',
                        'Penyajian beralas daun pisang segar wangi khas Sunda',
                    ],
                    'Komplit Kastrol' => [
                        'Upgrade porsi terbesar 8–10 orang (acara keluarga / syukuran)',
                        'Disajikan hangat langsung dengan panci kastrol tradisional',
                        'Lauk paling lengkap: ayam kampung, ikan asin jambal, pete bakar, tahu tempe & tumis oncom/daun singkong',
                        'Bonus lalapan komplit + 2 jenis sambal (dadak & terasi matang)',
                    ],
                ],
                'variant_prices' => [
                    'Ikan Asin + Ayam Goreng' => 250000,
                    'Komplit Kastrol' => 320000,
                    'Sambal Dadak Pedas (Hemat)' => 220000,
                ],
                'emblem' => 'nasi_liwet',
                'variants' => ['Sambal Dadak Pedas (Hemat)', 'Ikan Asin + Ayam Goreng', 'Komplit Kastrol'],
                'default_supplier' => 'Poktan Ciawigebang',
                'conversion_per_unit' => 45000,
            ],
            'TMP' => [
                'unit' => 'paket',
                'shelf_label' => '12 jam',
                'portions' => '10–15 porsi',
                'ingredients' => 'Beras lokal, kunyit, santan, ayam, telur, sayur urap',
                'package_details' => 'Hidangan syukuran di atas tampah bambu dengan pilihan nasi kuning atau nasi liwet gurih dan aneka lauk khas daerah. Ukuran porsi, lauk spesial, dan dekorasi mengikuti varian yang Anda pilih.',
                'variant_benefits' => [
                    'Nasi Kuning Klasik' => [
                        'Porsi standar 10–12 orang',
                        'Lauk klasik lengkap: ayam goreng rempah, telur balado/rawis, tempe orek, perkedel, urap & sambal terasi',
                        'Wadah tampah bambu standar beralas daun pisang rapi',
                    ],
                    'Nasi Liwet Tumpeng' => [
                        'Porsi 10–12 orang • Upgrade nasi liwet gurih daun salam & teri medan',
                        'Tambahan lauk ikan asin jambal goreng khas Sunda',
                        'Bonus lalapan segar & sambal dadak khas Sunda',
                    ],
                    'Hiasan Daun Pisang / Jumbo' => [
                        'Upgrade porsi jumbo 15 orang (paling hemat per porsi)',
                        'Tambahan lauk spesial: empal daging / sate lilit + kerupuk udang',
                        'Dekorasi lipatan daun pisang premium & garnish ukir untuk acara resmi',
                    ],
                ],
                'variant_prices' => [
                    'Nasi Kuning Klasik' => 350000,
                    'Nasi Liwet Tumpeng' => 375000,
                    'Hiasan Daun Pisang / Jumbo' => 420000,
                ],
                'emblem' => 'nasi_tumpeng',
                'variants' => ['Nasi Kuning Klasik', 'Nasi Liwet Tumpeng', 'Hiasan Daun Pisang / Jumbo'],
                'default_supplier' => 'Poktan Ciawigebang',
                'conversion_per_unit' => 58000,
            ],
            'NBX' => [
                'unit' => 'box',
                'shelf_label' => '12 jam',
                'portions' => '1 porsi/box',
                'ingredients' => 'Beras lokal, lauk pauk Sunda, tempe/tahu, sambal, sayuran',
                'package_details' => 'Nasi box praktis (1 porsi per box kraft rapi) berisi nasi putih pulen beras lokal Kuningan, tahu & tempe bacem/goreng, sayuran segar, lalapan timun, kerupuk, dan sambal. Lauk utama menyesuaikan varian pilihan.',
                'variant_benefits' => [
                    'Ikan Goreng & Lalapan' => [
                        'Paket hemat Rp3.000 • Lauk ikan goreng garing pilihan',
                        'Lengkap nasi pulen, tahu-tempe, tumis sayur, lalapan & sambal terasi',
                        'Bonus kerupuk & alat makan sendok tisu higienis',
                    ],
                    'Ayam Goreng Serundeng' => [
                        'Menu paling favorit rapat & pengajian (1 porsi mengenyangkan)',
                        'Lauk utama ayam goreng gurih bertabur serundeng kelapa renyah',
                        'Lengkap tahu-tempe bacem, urap/tumis sayur, lalapan, kerupuk & sambal',
                    ],
                    'Ayam Bakar Sunda' => [
                        'Upgrade lauk ayam bakar bumbu kecap manis rempah pilihan',
                        'Aroma bakaran sedap dengan bumbu meresap hingga tulang',
                        'Bonus ekstra lalapan segar, sambal dadak & box kraft premium',
                    ],
                ],
                'variant_prices' => [
                    'Ayam Goreng Serundeng' => 28000,
                    'Ayam Bakar Sunda' => 32000,
                    'Ikan Goreng & Lalapan' => 25000,
                ],
                'emblem' => 'nasi_box',
                'variants' => ['Ayam Goreng Serundeng', 'Ayam Bakar Sunda', 'Ikan Goreng & Lalapan'],
                'default_supplier' => 'Poktan Ciawigebang',
                'conversion_per_unit' => 4500,
            ],
            'TPH' => [
                'unit' => 'paket',
                'shelf_label' => '1 hari',
                'portions' => 'isi 50 potong',
                'ingredients' => 'Kombinasi jajanan basah khas Sunda, tampah bambu, daun pisang',
                'package_details' => 'Tampah bambu hias daun pisang berisi 50 potong aneka kue basah tradisional khas Kuningan. Komposisi kue manis atau gurih menyesuaikan varian yang dipilih.',
                'variant_benefits' => [
                    'Dominan Manis Tradisional' => [
                        'Total 50 pcs • Lebih hemat Rp10.000 dibanding paket campur',
                        'Isi utama: 15 Cuhcur, 15 Nagasari, 10 Kue Bugis, 10 Jawadah',
                        'Tampah bambu standar beralas daun pisang segar',
                    ],
                    'Campur 5 Macam (50 pcs)' => [
                        'Total 50 pcs dengan komposisi seimbang manis & gurih',
                        'Terdiri dari 10 Cuhcur, 10 Bugis, 10 Nagasari, 10 Lemper Ayam, 10 Wajit',
                        'Tampah bambu hias daun pisang rapi untuk arisan & pengajian',
                    ],
                    'Dominan Gurih & Lemper' => [
                        'Total 50 pcs • Upgrade porsi Lemper Ayam lebih banyak (20 pcs)',
                        'Dilengkapi 10 Bugis, 10 Nagasari & 10 Cuhcur/Wajit',
                        'Bonus hiasan lipatan daun pisang cantik untuk acara resmi/kantor',
                    ],
                ],
                'variant_prices' => [
                    'Campur 5 Macam (50 pcs)' => 210000,
                    'Dominan Manis Tradisional' => 200000,
                    'Dominan Gurih & Lemper' => 235000,
                ],
                'emblem' => 'tampah_pasar',
                'variants' => ['Campur 5 Macam (50 pcs)', 'Dominan Manis Tradisional', 'Dominan Gurih & Lemper'],
                'default_supplier' => 'Perajin Anyaman Lokal',
                'conversion_per_unit' => 38000,
            ],
        ];

        return $map[strtoupper($code)] ?? [
            'unit' => 'pack',
            'shelf_label' => '7 hari',
            'ingredients' => 'Bahan pilihan petani lokal Kabupaten Kuningan',
            'emblem' => 'opak_asin',
            'default_supplier' => 'Poktan Ciawigebang',
        ];
    }

    /**
     * Ambil harga resmi server-side berdasarkan kode produk & varian yang dipilih.
     */
    public static function resolveVariantPrice(string $code, ?string $variant, float $fallbackPrice): float
    {
        $meta = self::forCode($code);
        $prices = $meta['variant_prices'] ?? [];
        if ($variant !== null && isset($prices[$variant])) {
            return (float) $prices[$variant];
        }
        return $fallbackPrice;
    }

    /**
     * Mapping nama bahan baku ke pemasok petani lokal Kuningan (Tabel 4 PKM-AI).
     */
    public static function supplierForIngredient(string $ingredientName): string
    {
        $lower = strtolower($ingredientName);
        return match (true) {
            str_contains($lower, 'ketan') && ! str_contains($lower, 'tepung') => 'Poktan Sindangbarang',
            str_contains($lower, 'beras lokal') => 'Poktan Ciawigebang',
            str_contains($lower, 'gula merah') || str_contains($lower, 'aren') => 'Perajin Aren Darma',
            str_contains($lower, 'kelapa') || str_contains($lower, 'santan') => 'Petani Mandirancan',
            str_contains($lower, 'tepung') => 'Gilingan Lokal Kuningan',
            str_contains($lower, 'pisang') || str_contains($lower, 'daun') => 'Petani Kebun Jalaksana',
            str_contains($lower, 'ikan asin') || str_contains($lower, 'ayam') || str_contains($lower, 'bumbu') => 'Pasar Kepuh Kuningan',
            str_contains($lower, 'minyak') || str_contains($lower, 'ragi') => 'Distributor Lokal',
            str_contains($lower, 'kemasan') || str_contains($lower, 'tampah') || str_contains($lower, 'besek') => 'Perajin Anyaman Lokal',
            default => 'Mitra Tani Kuningan',
        };
    }

    public static function rupiah(float|int $amount): string
    {
        return 'Rp' . number_format((float) round($amount), 0, ',', '.');
    }

    public static function percent(float $val): string
    {
        return number_format($val, 1, ',', '.') . '%';
    }

    public static function tanggalIndo(string|Carbon $date): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $c = $date instanceof Carbon ? $date : Carbon::parse($date);
        return $c->day . ' ' . ($months[$c->month] ?? $c->format('F')) . ' ' . $c->year;
    }

    /**
     * Render emblem produk inline SVG identik 100% dengan prototipe data.js.
     */
    public static function productEmblemSvg(string $emblemKey, string $categoryKey): string
    {
        $bgMap = [
            'kering'   => ['bg1' => '#F8F0DA', 'bg2' => '#EDE0C0', 'ring' => '#5E8C54'],
            'basah'    => ['bg1' => '#F5E7D8', 'bg2' => '#E9D4BE', 'ring' => '#8C4A27'],
            'catering' => ['bg1' => '#E4ECE0', 'bg2' => '#D1DEC9', 'ring' => '#2D4F38'],
        ];
        $c = $bgMap[$categoryKey] ?? $bgMap['kering'];

        $shapes = [
            'opak_asin' => '<ellipse cx="76" cy="64" rx="34" ry="15" fill="#EDE2C7" stroke="#A6824B" stroke-width="2"/><ellipse cx="76" cy="54" rx="34" ry="15" fill="#F9F1DC" stroke="#A6824B" stroke-width="2"/><circle cx="62" cy="52" r="2.2" fill="#5E8C54"/><circle cx="76" cy="56" r="2" fill="#5E8C54"/><circle cx="88" cy="50" r="2.2" fill="#8C6D46"/><circle cx="69" cy="49" r="1.8" fill="#8C6D46"/><circle cx="82" cy="58" r="1.8" fill="#5E8C54"/>',
            'opak_amis' => '<ellipse cx="76" cy="64" rx="34" ry="15" fill="#C99252" stroke="#8C4A27" stroke-width="2"/><ellipse cx="76" cy="54" rx="34" ry="15" fill="#DFAA68" stroke="#8C4A27" stroke-width="2"/><path d="M52 54 Q68 48 98 54" stroke="#8C4A27" stroke-width="2" fill="none" stroke-linecap="round" opacity="0.65"/><circle cx="66" cy="51" r="2.2" fill="#6D381B"/><circle cx="84" cy="56" r="2" fill="#6D381B"/>',
            'raginang_terasi' => '<circle cx="64" cy="58" r="22" fill="#E8C99B" stroke="#9B6232" stroke-width="1.8"/><circle cx="88" cy="52" r="22" fill="#F2D8AE" stroke="#9B6232" stroke-width="1.8"/><g fill="#B67A45"><circle cx="80" cy="46" r="2.5"/><circle cx="89" cy="44" r="2.5"/><circle cx="96" cy="50" r="2.5"/><circle cx="84" cy="55" r="2.5"/><circle cx="93" cy="59" r="2.5"/><circle cx="79" cy="59" r="2.2"/><circle cx="62" cy="58" r="2.2"/></g>',
            'raginang_hitam' => '<circle cx="64" cy="58" r="22" fill="#3E3238" stroke="#1E181B" stroke-width="1.8"/><circle cx="88" cy="52" r="22" fill="#4D3D46" stroke="#1E181B" stroke-width="1.8"/><g fill="#7A626E"><circle cx="80" cy="46" r="2.5"/><circle cx="90" cy="44" r="2.5"/><circle cx="96" cy="51" r="2.5"/><circle cx="84" cy="56" r="2.5"/><circle cx="92" cy="60" r="2.5"/></g><circle cx="86" cy="49" r="1.4" fill="#D99B26"/>',
            'keripik_singkong' => '<ellipse cx="62" cy="58" rx="22" ry="13" transform="rotate(-18 62 58)" fill="#E4B14A" stroke="#A65E1E" stroke-width="1.8"/><ellipse cx="88" cy="56" rx="22" ry="13" transform="rotate(14 88 56)" fill="#DA6A34" stroke="#8C3119" stroke-width="1.8"/><ellipse cx="76" cy="48" rx="20" ry="11" transform="rotate(-6 76 48)" fill="#EFA844" stroke="#8C4A27" stroke-width="1.8"/><circle cx="71" cy="47" r="1.8" fill="#B91C1C"/><circle cx="82" cy="49" r="1.8" fill="#B91C1C"/>',
            'sale_pisang' => '<rect x="46" y="42" width="60" height="14" rx="7" transform="rotate(-14 76 49)" fill="#C67D30" stroke="#7A4414" stroke-width="1.8"/><rect x="48" y="54" width="60" height="14" rx="7" transform="rotate(8 78 61)" fill="#D8923E" stroke="#7A4414" stroke-width="1.8"/><path d="M56 59 L94 64" stroke="#F8E2B0" stroke-width="2" stroke-linecap="round" opacity="0.65"/>',
            'cuhcur' => '<path d="M40 60 Q48 44 62 50 Q76 34 90 50 Q104 44 112 60 Q98 76 76 74 Q54 76 40 60 Z" fill="#9C5427" stroke="#5E2D12" stroke-width="2"/><ellipse cx="76" cy="57" rx="18" ry="11" fill="#C27138"/><path d="M68 57 Q76 52 84 57" stroke="#5E2D12" stroke-width="1.6" fill="none" stroke-linecap="round"/>',
            'jawadah' => '<polygon points="48,58 76,42 104,58 76,74" fill="#8C4A27" stroke="#552811" stroke-width="2"/><polygon points="48,58 76,74 76,82 48,66" fill="#6D381B"/><polygon points="104,58 76,74 76,82 104,66" fill="#5A2D15"/><ellipse cx="76" cy="56" rx="14" ry="5" fill="#C68B55" opacity="0.45"/>',
            'wajit' => '<polygon points="76,30 106,56 76,82 46,56" fill="#E3C993" stroke="#9B7740" stroke-width="1.8"/><polygon points="76,38 96,56 76,74 56,56" fill="#8C4A27"/><path d="M56 56 L96 56" stroke="#C99B66" stroke-width="1.2" opacity="0.55"/><path d="M76 38 L76 74" stroke="#E3C993" stroke-width="1.2" opacity="0.45"/>',
            'peuyeum_ketan' => '<path d="M40 58 Q56 32 76 32 Q96 32 112 58 Q96 80 76 80 Q56 80 40 58 Z" fill="#5E8C54" stroke="#2D4F38" stroke-width="2"/><path d="M50 56 Q76 42 102 56 Q90 70 76 70 Q62 70 50 56 Z" fill="#A9C98E"/><ellipse cx="76" cy="56" rx="16" ry="8" fill="#E3ECD0"/><circle cx="71" cy="55" r="1.7" fill="#7DA86B"/><circle cx="79" cy="57" r="1.7" fill="#7DA86B"/><circle cx="83" cy="53" r="1.4" fill="#7DA86B"/>',
            'kue_bugis' => '<polygon points="76,30 106,72 46,72" fill="#4E7B48" stroke="#1E3A2A" stroke-width="2" stroke-linejoin="round"/><path d="M76 30 L76 72" stroke="#2D4F38" stroke-width="1.6"/><circle cx="76" cy="56" r="10" fill="#7DA86B" opacity="0.45"/><path d="M62 72 L90 72" stroke="#D99B26" stroke-width="2.4" stroke-linecap="round"/>',
            'nagasari' => '<rect x="44" y="44" width="64" height="28" rx="6" fill="#5E8C54" stroke="#1E3A2A" stroke-width="2"/><rect x="52" y="48" width="48" height="20" rx="3" fill="#FAF6EE"/><ellipse cx="76" cy="58" rx="11" ry="6" fill="#D99B26"/><line x1="44" y1="58" x2="52" y2="58" stroke="#1E3A2A" stroke-width="1.8"/><line x1="100" y1="58" x2="108" y2="58" stroke="#1E3A2A" stroke-width="1.8"/>',
            'lemper_ayam' => '<rect x="40" y="46" width="72" height="24" rx="10" fill="#4E7B48" stroke="#1E3A2A" stroke-width="2"/><path d="M56 46 L56 70 M96 46 L96 70" stroke="#2D4F38" stroke-width="1.8"/><ellipse cx="76" cy="58" rx="14" ry="7" fill="#FAF6EE" stroke="#D99B26" stroke-width="1.2"/><ellipse cx="76" cy="58" rx="7" ry="3.5" fill="#C6861C"/>',
            'nasi_liwet' => '<ellipse cx="76" cy="64" rx="38" ry="16" fill="#4A3422"/><path d="M38 64 A38 18 0 0 0 114 64 L110 78 Q76 88 42 78 Z" fill="#8C4A27" stroke="#4A2713" stroke-width="1.8"/><ellipse cx="76" cy="61" rx="31" ry="12" fill="#FAF6EE"/><circle cx="66" cy="59" r="3.5" fill="#5E8C54"/><circle cx="86" cy="61" r="4" fill="#B91C1C"/><rect x="70" y="54" width="12" height="5" rx="2.5" fill="#C6861C"/>',
            'nasi_tumpeng' => '<ellipse cx="76" cy="74" rx="40" ry="10" fill="#5E8C54" stroke="#1E3A2A" stroke-width="1.8"/><polygon points="76,26 102,72 50,72" fill="#E4B13A" stroke="#A66D14" stroke-width="2" stroke-linejoin="round"/><circle cx="52" cy="72" r="5" fill="#8C4A27"/><circle cx="98" cy="71" r="5" fill="#B91C1C"/><circle cx="64" cy="75" r="4" fill="#FAF6EE"/><circle cx="87" cy="75" r="4" fill="#5E8C54"/>',
            'nasi_box' => '<rect x="40" y="38" width="72" height="42" rx="6" fill="#FAF6EE" stroke="#1E3A2A" stroke-width="2"/><line x1="76" y1="38" x2="76" y2="80" stroke="#1E3A2A" stroke-width="1.5"/><line x1="76" y1="59" x2="112" y2="59" stroke="#1E3A2A" stroke-width="1.5"/><circle cx="58" cy="59" r="11" fill="#F3ECDE" stroke="#D99B26" stroke-width="1.5"/><rect x="83" y="44" width="22" height="10" rx="4" fill="#8C4A27"/><circle cx="88" cy="69" r="5" fill="#5E8C54"/><circle cx="100" cy="69" r="4.5" fill="#D99B26"/>',
            'tampah_pasar' => '<ellipse cx="76" cy="58" rx="40" ry="22" fill="#C99A5B" stroke="#7A4C22" stroke-width="2.2"/><ellipse cx="76" cy="58" rx="34" ry="17" fill="#5E8C54"/><circle cx="62" cy="54" r="7" fill="#9C5427"/><circle cx="80" cy="49" r="7" fill="#D99B26"/><circle cx="91" cy="58" r="6.5" fill="#FAF6EE"/><circle cx="71" cy="64" r="6.5" fill="#7DA86B"/><circle cx="85" cy="65" r="5.5" fill="#8C4A27"/>',
        ];

        $shape = $shapes[$emblemKey] ?? $shapes['opak_asin'];
        $id = 'bg_' . preg_replace('/[^a-z0-9_]/i', '', $emblemKey);

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 152 108" class="w-full h-full block" aria-hidden="true">'
            . '<defs><linearGradient id="' . $id . '" x1="0" y1="0" x2="1" y2="1">'
            . '<stop offset="0%" stop-color="' . $c['bg1'] . '"/><stop offset="100%" stop-color="' . $c['bg2'] . '"/>'
            . '</linearGradient></defs>'
            . '<rect width="152" height="108" rx="14" fill="url(#' . $id . ')"/>'
            . '<path d="M0 82 Q52 64 104 82 T 152 78" fill="none" stroke="' . $c['ring'] . '" stroke-width="1" opacity="0.16"/>'
            . '<path d="M0 94 Q58 76 116 94 T 152 90" fill="none" stroke="' . $c['ring'] . '" stroke-width="1" opacity="0.12"/>'
            . '<circle cx="76" cy="56" r="40" fill="#FFFFFF" opacity="0.45"/>'
            . $shape
            . '</svg>';
    }
}
