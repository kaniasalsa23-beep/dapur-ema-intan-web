# Dapur Ema Intan — Sistem *Smart Pre-Order* Berbasis AI, Kalkulasi BOM Otomatis, dan *Traceability* QR Code

**Dapur Ema Intan** adalah aplikasi web *Smart Pre-Order* berbasis **Artificial Intelligence (AI)** yang terintegrasi dengan sistem kalkulasi kebutuhan bahan baku otomatis (*Bill of Materials*/BOM & Harga Pokok Produksi/HPP), manajemen kalender kuota produksi, serta pelacakan keaslian bahan baku berbasis **QR Code (*Farm-to-Table*)** untuk UMKM kuliner tradisional Sunda di **Desa Karangkancana, Kecamatan Karangkancana, Kabupaten Kuningan, Jawa Barat**.

Aplikasi ini dikembangkan dan diimplementasikan sebagai bagian dari program **Pengabdian kepada Masyarakat** untuk mengenalkan serta menerapkan teknologi **Artificial Intelligence (AI)** secara nyata, aplikatif, dan mudah dipahami oleh pelaku UMKM kuliner maupun masyarakat luas. Melalui antarmuka yang ramah pengguna, pelaku UMKM dapat memanfaatkan AI untuk melayani konsultasi pelanggan secara instan dan menjaga ketahanan margin keuntungan di tengah fluktuasi harga bahan baku lokal.

---

## Keunggulan Utama Sistem

1. **Asisten Ema AI (Konsultasi Anggaran & Rekomendasi Paket Instan):**
   Membantu calon pelanggan menentukan paket *catering*, jajanan basah, atau oleh-oleh kering sesuai jumlah porsi, jenis acara, dan anggaran dalam waktu kurang dari 1 menit (`< 1 menit`), lengkap dengan tombol penambahan langsung ke Keranjang Pre-Order.
2. **AI Peringatan Margin & Estimator HPP *Real-Time*:**
   Mendeteksi secara otomatis penurunan margin keuntungan produk akibat kenaikan harga bahan baku lokal (seperti beras ketan putih atau gula merah), disertai kalkulator penyesuaian harga jual *real-time* serta rekomendasi strategi penetapan harga dan *bundling* produk.
3. **Kalkulasi *Bill of Materials* (BOM) Otomatis per Tanggal:**
   Menghitung kebutuhan total bahan baku, kemasan, biaya konversi, total HPP, dan estimasi laba kotor secara otomatis berdasarkan seluruh pesanan terjadwal pada tanggal produksi tertentu.
4. **Kalender Kuota PO Terkendali Admin:**
   Mengatur batas kapasitas produksi harian (kategori *catering* dan jajanan), status hari buka/tutup/penuh, serta memvalidasi tanggal pemesanan pelanggan agar tidak terjadi kelebihan kapasitas (*overbooking*).
5. **Harga Dinamis & Detail Benefit Varian Produk:**
   Menyediakan pilihan varian (ukuran, kemasan, atau tingkat rasa) dengan penyesuaian harga otomatis dan penjelasan manfaat tiap varian langsung pada modal katalog produk.
6. ***Traceability* QR Code (*Farm-to-Table*):**
   Menghubungkan setiap kemasan produk dengan kode *batch* dan stiker QR Code yang menampilkan jejak asal bahan tani dari kelompok tani lokal Kabupaten Kuningan, tanggal panen, proses pengolahan, hingga batas konsumsi terbaik.

---

## BAB I — Pendahuluan

### 1.1 Latar Belakang

Usaha Mikro, Kecil, dan Menengah (UMKM) kuliner tradisional di daerah, khususnya di Desa Karangkancana, Kabupaten Kuningan, memiliki potensi pasar yang kuat pada segmen *catering* acara dan oleh-oleh khas Sunda. Namun, dalam operasional sehari-hari, pelaku UMKM masih menghadapi beberapa kendala utama:

- **Respons Konsultasi Pemesanan yang Lambat:** Pertanyaan pelanggan mengenai kecocokan menu dengan anggaran atau jumlah tamu sering kali membutuhkan waktu balas manual yang cukup lama (hingga puluhan menit), sehingga berisiko menurunkan konversi pesanan.
- **Kesulitan Menghitung Kebutuhan Bahan Baku & HPP:** Ketika pesanan masuk dalam jumlah dan varian beragam untuk satu tanggal produksi, perhitungan manual kebutuhan bahan baku (BOM) rawan selisih dan memakan waktu.
- **Kerentanan Margin terhadap Fluktuasi Harga Pasar:** Kenaikan harga komoditas lokal seperti ketan putih dan gula merah sering tidak langsung disadari dampaknya terhadap margin keuntungan hingga produksi selesai dilakukan.
- **Kurangnya Transparansi Asal Bahan Baku:** Konsumen modern semakin peduli terhadap kualitas, higienitas, dan asal bahan pangan lokal yang digunakan.

Sebagai bagian dari program **Pengabdian kepada Masyarakat**, pengembangan aplikasi web **Dapur Ema Intan** hadir untuk menjembatani kesenjangan tersebut dengan menghadirkan implementasi **Artificial Intelligence (AI)** yang praktis, terukur, dan langsung menyentuh proses bisnis inti UMKM.

### 1.2 Rumusan Masalah

1. Bagaimana merancang sistem pemesanan *Pre-Order* (PO) yang mampu mengendalikan kapasitas produksi harian secara otomatis agar tidak terjadi bentrok jadwal?
2. Bagaimana mengimplementasikan **Asisten AI** untuk mempercepat proses konsultasi anggaran dan rekomendasi menu bagi pelanggan hingga terhubung langsung ke keranjang belanja?
3. Bagaimana membangun sistem kalkulasi **BOM & HPP otomatis** yang terintegrasi dengan **AI Peringatan Margin** ketika terjadi kenaikan harga bahan baku di pasar lokal?
4. Bagaimana menyediakan fitur **Traceability QR Code (*Farm-to-Table*)** guna meningkatkan kepercayaan konsumen terhadap kualitas dan asal bahan baku lokal Kabupaten Kuningan?

### 1.3 Tujuan Pengembangan

1. Mempermudah pelanggan dalam memesan kuliner khas Sunda melalui sistem *Smart Pre-Order* dengan informasi kuota tanggal produksi yang transparan.
2. Mengenalkan dan menerapkan teknologi **Artificial Intelligence (AI)** secara nyata kepada pelaku UMKM dan masyarakat melalui fitur **Asisten Ema AI** dan **AI Peringatan Margin**.
3. Membantu pengelola dapur merencanakan pengadaan bahan baku secara akurat melalui kalkulasi BOM otomatis per tanggal produksi serta menjaga profitabilitas usaha.
4. Memberikan nilai tambah produk melalui transparansi rantai pasok petani lokal Kuningan berbasis QR Code pada setiap kemasan.

### 1.4 Tabel Keunggulan Utama Sistem

| No | Fitur / Komponen | Permasalahan Sebelumnya | Solusi pada Sistem Dapur Ema Intan |
| :--- | :--- | :--- | :--- |
| 1 | **Asisten Ema AI** | Konsultasi menu & anggaran butuh waktu lama (~45 menit) | Rekomendasi paket instan `< 1 menit` yang langsung bisa masuk ke Keranjang PO |
| 2 | **AI Peringatan Margin** | Dampak kenaikan harga bahan baku baru terasa setelah produksi | Deteksi otomatis margin `< 25%`, estimator harga *real-time*, & opsi aksi cepat |
| 3 | **BOM & HPP Otomatis** | Rekap bahan baku manual rawan selisih perhitungan | Agregasi otomatis kebutuhan bahan, pemasok, total HPP, & laba kotor per tanggal |
| 4 | **Kalender Kuota PO** | Risiko *overbooking* saat pesanan menumpuk di satu tanggal | Kontrol kapasitas harian terpisah (*catering* & jajanan) dengan validasi otomatis |
| 5 | **Varian & Harga Dinamis** | Penjelasan isi paket & selisih harga kurang terstruktur | Pilihan varian interaktif dengan rincian benefit dan pembaruan harga otomatis |
| 6 | **Traceability QR Code** | Konsumen tidak mengetahui asal bahan & tanggal produksi | Pemindaian QR pada kemasan menampilkan jejak sawah-ke-meja dari petani Kuningan |

---

## BAB II — Landasan Teori & Kerangka Pemikiran

### 2.1 Konsep Dasar

1. ***Smart Pre-Order* (PO Terkendali):**
   Model pemesanan berbasis jadwal produksi di masa mendatang yang dilengkapi validasi kuota kapasitas harian, manajemen status produksi (`Menunggu Pembayaran`, `Dikonfirmasi`, `Diproduksi`, `Siap Diambil/Dikirim`, `Selesai`), serta verifikasi pembayaran (QRIS, Transfer Bank, dan E-Wallet).
2. ***Bill of Materials* (BOM) & Harga Pokok Produksi (HPP):**
   Daftar terstruktur seluruh komponen bahan baku dan kemasan yang diperlukan untuk memproduksi satu unit produk. Dengan mengalikan resep BOM terhadap total kuantitas pesanan pada suatu tanggal, sistem menghasilkan total kebutuhan bahan baku, biaya bahan, biaya tenaga kerja/bahan bakar, dan persentase margin kotor.
3. **Artificial Intelligence (AI) untuk UMKM:**
   Penerapan kecerdasan buatan yang berfokus pada dua sisi: *front-office* melalui **Asisten Ema AI** untuk pemrosesan kebutuhan pelanggan berbasis teks alami (anggaran, jumlah orang, jenis acara), dan *back-office* melalui **AI Peringatan Margin** untuk pemantauan kesehatan profitabilitas dan rekomendasi penyesuaian harga.
4. ***Traceability* QR Code (*Farm-to-Table*):**
   Sistem ketertelusuran pangan yang menghubungkan kode *batch* produksi pada stiker QR kemasan dengan data pemasok tani lokal, tanggal panen, pengolahan higienis, pengemasan, dan panduan masa simpan produk.

### 2.2 Diagram Kerangka Pemikiran

```mermaid
flowchart TD
    A["Permasalahan UMKM Kuliner Tradisional<br/>(Respons Lambat, BOM Manual, Fluktuasi Harga, Minim Traceability)"] --> B["Implementasi Program Pengabdian kepada Masyarakat"]
    B --> C["Aplikasi Web Dapur Ema Intan"]

    C --> D["Sisi Pelanggan (Front-Office)"]
    C --> E["Sisi Pengelola (Back-Office AI & Operasional)"]

    D --> D1["Asisten Ema AI<br/>(Konsultasi Anggaran & Paket Instan)"]
    D --> D2["Smart Pre-Order & Kalender Kuota<br/>(Varian Dinamis, Pembayaran, Pelacakan)"]
    D --> D3["Traceability QR Code<br/>(Jejak Petani Lokal Kuningan)"]

    E --> E1["Kalkulasi BOM & HPP Otomatis<br/>(Agregasi Bahan Baku per Tanggal)"]
    E --> E2["AI Peringatan Margin<br/>(Deteksi Margin < 25% & Opsi Penyesuaian)"]
    E --> E3["Manajemen Pesanan, Kuota, & Batch QR"]

    D1 & D2 & D3 & E1 & E2 & E3 --> F["Tujuan Akhir:<br/>Efisiensi Operasional UMKM, Adopsi AI Nyata,<br/>Margin Terjaga, & Kepercayaan Konsumen"]
```

---

## BAB III — Analisis & Perancangan Sistem

### 3.1 Identifikasi Aktor & Hak Akses

| Aktor | Portal Masuk | Hak Akses & Fungsionalitas Utama |
| :--- | :--- | :--- |
| **Tamu / Pengunjung** | Halaman Publik (`/`, `/kuota-ai`, `/lacak-qr`) | Melihat katalog produk beserta varian & harga, mengecek ketersediaan kalender kuota PO, berkonsultasi dengan Asisten Ema AI, serta melacak informasi kemasan melalui kode *batch* QR (`/trace/{batch_code}`). Tidak dapat melakukan *checkout* sebelum masuk ke akun pelanggan. |
| **Pelanggan Terdaftar** | Portal Pelanggan (`/login`, `/register`) | Seluruh akses Tamu ditambah kemampuan menambahkan produk ke Keranjang PO, melakukan *checkout* Pre-Order, mengunggah bukti pembayaran (`/pembayaran/{order}`), serta memantau riwayat dan progres status pesanan pribadi di halaman Lacak Pesanan (`/lacak-qr`). |
| **Administrator** | Portal Admin (`/admin/login`) | Mengelola seluruh modul operasional di Dashboard Admin (KPI/BOM, AI Peringatan Margin, Pesanan PO, Kalender Kuota, Pemasok & Batch QR, Pengaturan Toko, dan Profil). Saat mengakses halaman depan toko melalui tombol **Lihat Toko**, sistem mengaktifkan **Mode Pratinjau Toko** (pemesanan pelanggan dinonaktifkan sementara untuk akun admin). |

### 3.2 Arsitektur Alur Sistem

#### A. Pemisahan Sesi Autentikasi Admin dan Pelanggan
Sistem memisahkan alur masuk dan otorisasi peran secara ketat melalui `CustomerAuthController`, `AdminAuthController`, dan middleware `EnsureAdminRole`:
- Akun dengan peran `admin` ditolak pada halaman `/login` pelanggan, dan akun `pelanggan` ditolak pada halaman `/admin/login`.
- Setiap proses login (`/login`, `/register`, `/admin/login`) terlebih dahulu membersihkan sesi aktif sebelumnya, menjalankan `invalidate()` dan `regenerateToken()`, lalu melakukan `Auth::login()` dan `$request->session()->regenerate()` untuk mencegah tumpang tindih sesi.
- Proses logout (`/logout` maupun `/admin/logout`) menjalankan `Auth::logout()`, `$request->session()->invalidate()`, dan `$request->session()->regenerateToken()` secara menyeluruh.
- Pengecekan **Mode Pratinjau Toko** pada halaman depan murni memeriksa status autentikasi aktif (`auth()->check() && auth()->user()->role === 'admin'`).

#### B. Alur *Smart Pre-Order* & Asisten Ema AI
1. Pelanggan memilih produk dari Katalog (atau meminta rekomendasi paket kepada **Asisten Ema AI** di `/kuota-ai` maupun widget asisten).
2. Pelanggan memilih tanggal produksi yang berstatus tersedia pada Kalender Kuota PO.
3. Saat menekan *Checkout*, sistem memvalidasi autentikasi pelanggan, memeriksa kecukupan kuota kategori (`catering` / `jajanan`) pada tanggal produksi melalui `QuotaService`, mencatat pesanan beserta detail item, lalu mengarahkan pelanggan ke halaman pembayaran (`/pembayaran/{order}`).
4. Pelanggan memilih metode pembayaran (QRIS, Transfer Bank, atau E-Wallet) dan mengunggah bukti pembayaran untuk diverifikasi oleh Admin.

#### C. Alur AI Peringatan Margin & Kalkulasi BOM
1. Setiap kali Admin memperbarui harga satuan bahan baku pada modul **KPI, BOM & HPP**, `MarginMonitorService` otomatis menghitung ulang HPP seluruh produk yang menggunakan bahan tersebut.
2. Apabila persentase margin produk turun di bawah ambang batas aman (`25%`), sistem mencatat peringatan baru pada tabel `margin_alerts` untuk ditampilkan di halaman **AI Peringatan Margin**.
3. Admin dapat meninjau perbandingan kondisi saat ini, menguji perubahan harga melalui estimator *real-time*, atau langsung menerapkan rekomendasi penyesuaian harga / paket *bundling* dari AI.

### 3.3 Spesifikasi Teknologi (*Tech Stack*)

| Lapisan | Teknologi / Pustaka | Keterangan |
| :--- | :--- | :--- |
| **Bahasa Pemrograman** | PHP `^8.2` | Bahasa *backend* utama |
| **Framework Web** | Laravel `^11.0` | Arsitektur MVC, Routing, Eloquent ORM, Session & Auth |
| **Antarmuka (Frontend)** | Blade Template, Tailwind CSS (CDN), Vanilla JS | Desain responsif bernuansa hijau padi (`#1E3A2A`), krem beras (`#FAF6EE`), dan emas (`#D99B26`) |
| **Basis Data** | MySQL / MariaDB / SQLite | Penyimpanan relasional pesanan, produk, resep BOM, kuota, pemasok, dan *batch* QR |
| **QR Code Generator** | `simplesoftwareio/simple-qrcode` | Pembuatan QR Code SVG untuk pembayaran QRIS dan stiker *traceability* kemasan |
| **Keamanan & Proteksi** | SVG CAPTCHA Lokal Offline, Rate Limiter, Middleware `EnsureAdminRole`, `SecurityHeadersMiddleware` | Proteksi *brute-force* login, CAPTCHA tanpa ketergantungan pihak ketiga, dan *security headers* |

### 3.4 Daftar Modul Dashboard Admin

Seluruh modul administrasi berada di bawah prefix `/admin` dan dilindungi oleh middleware `admin`:

| No | Nama Modul | Rute | Fungsi Utama |
| :--- | :--- | :--- | :--- |
| 1 | **KPI, BOM & HPP** | `/admin/dashboard` (`/admin/kpi`) | Ringkasan KPI operasional, agregasi produk terjadwal per tanggal, kalkulasi BOM bahan baku otomatis, estimasi HPP & margin kotor, serta pembaruan harga 10 bahan baku lokal. |
| 2 | **AI Peringatan Margin** | `/admin/peringatan-margin` | Menampilkan peringatan penurunan margin akibat fluktuasi harga bahan baku, estimator dampak harga *real-time*, serta penerapan rekomendasi penyesuaian harga/*bundling*. |
| 3 | **Pesanan PO** | `/admin/pesanan` | Daftar pesanan Pre-Order dengan filter status, filter tanggal PO, pencarian cepat (Kode PO, Nama, No. HP, Produk), verifikasi bukti bayar, pembaruan status produksi, & tautan WhatsApp pelanggan. |
| 4 | **Kelola Kalender & Kuota PO** | `/admin/kalender-po` | Mengatur kuota maksimal harian untuk kategori *catering* dan *jajanan*, serta mengubah status hari (`Tersedia`, `Terbatas`, `Penuh`, `Tutup`). |
| 5 | **Master Pemasok & QR** | `/admin/pemasok-qr` | Mengelola data kelompok tani/pemasok lokal Kuningan dan mendaftarkan/mengubah *batch* produksi beserta kode QR kemasan. |
| 6 | **Pratinjau Lacak QR** | `/admin/pratinjau-qr` | Filter kategori/tanggal/pencarian *batch* QR, kartu ringkasan *batch* aktif, pratinjau halaman publik *Farm-to-Table*, dan cetak stiker label QR. |
| 7 | **Pengaturan Toko & Maps** | `/admin/pengaturan-toko` | Mengatur nama toko, nomor WhatsApp resmi, alamat operasional, dan tautan sematan Google Maps. |
| 8 | **Profil Admin** | `/admin/profil` | Mengelola informasi profil, foto avatar, dan pembaruan kata sandi akun administrator. |

---

## Panduan Instalasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan aplikasi **Dapur Ema Intan** di lingkungan lokal:

1. **Kloning Repositori**
   ```bash
   git clone <url-repositori-anda> dapur-ema-intan-web
   cd dapur-ema-intan-web
   ```

2. **Instal Dependensi PHP**
   ```bash
   composer install
   ```

3. **Konfigurasi File Environment (`.env`)**
   Salin file `.env.example` menjadi `.env`, lalu sesuaikan pengaturan koneksi basis data (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Migrasi & Seeder Basis Data**
   ```bash
   php artisan migrate --seed
   ```

6. **Tautkan Penyimpanan Publik (*Storage Link*)**
   Diperlukan agar file unggahan bukti pembayaran dan foto profil admin dapat diakses secara publik:
   ```bash
   php artisan storage:link
   ```

7. **Jalankan Server Pengembangan Lokal**
   ```bash
   php artisan serve
   ```
   Setelah server aktif, akses aplikasi melalui peramban di:
   - **Halaman Toko (Pelanggan):** `http://127.0.0.1:8000`
   - **Login Pelanggan:** `http://127.0.0.1:8000/login`
   - **Login Admin:** `http://127.0.0.1:8000/admin/login`
