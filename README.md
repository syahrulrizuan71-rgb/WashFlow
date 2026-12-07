<p align="center">
  <img src="public/images/logo-washflow.png" width="96" alt="WashFlow Logo">
</p>

# WASHFLOW — Sistem Manajemen Cucian Kendaraan & Auto Detailing

**WASHFLOW** adalah aplikasi web manajemen operasional layanan cuci mobil & motor hidrolik serta *auto detailing* terpadu. Aplikasi ini dibangun menggunakan arsitektur **Modular Monolith** (Laravel MVC + Service Layer + RBAC Middleware) yang menggabungkan *landing page* publik berfitur *live tracking* antrean, portal pelanggan, papan antrean & *job board* petugas lapangan, kasir *Point of Sale* (POS), sistem membership kuota digital, program loyalitas otomatis, serta pelaporan bisnis multi-peran yang responsif di desktop maupun smartphone (termasuk ukuran layar 6,78 inci).

---

## Fitur Utama

### Sisi Publik & Pelanggan (Landing Page & `role: customer`)
- **Landing Page Publik & Booking Online:** Halaman utama *single-page* yang responsif di desktop dan smartphone, menampilkan katalog paket mobil (*Paket Reguler*, *Paket Premium*, *Paket Super Clean*), layanan cuci motor & satuan, daftar add-ons, tabel tarif & *surcharge* kategori kendaraan, serta formulir reservasi daring dengan kalkulator estimasi harga & durasi otomatis (`/api/calculate-estimate`).
- **Live Tracking Antrean Real-Time (`/api/tracking-status`):** Pelanggan dapat melacak progres pencucian kendaraan secara langsung menggunakan plat nomor (dengan maupun tanpa spasi), kode booking (`WF-...`), atau nomor antrean melalui 7 tahap status (`BOOKED` → `WAITING` → `CALLED` → `WASHING` → `FINISHING` → `COMPLETED` → `PAID`) lengkap dengan pembaruan otomatis (*polling*).
- **Portal Member (`role: customer`):** Dashboard pelanggan untuk memantau status cucian aktif secara *live*, mengelola garasi kendaraan, melihat riwayat booking, memantau sisa kuota membership digital, melihat progres stamp loyalitas, serta mengunduh/melihat struk transaksi.

### Sisi Operasional & Manajemen (`role: admin`, `cashier`, `washer`, `owner`)
- **Dashboard Adaptif Multi-Role:** Tampilan dashboard menyesuaikan hak akses pengguna secara otomatis — ringkasan KPI & grafik omset 7 hari (**Admin**), antrean siap bayar & kasir (**Kasir**), papan tugas lapangan (**Petugas Cuci**), serta analisis omset & performa periode (**Owner**).
- **Papan Antrean & Jalur Prioritas VIP:** Verifikasi *check-in* booking daring menjadi nomor antrean harian otomatis, pemanggilan kendaraan ke *bay* cuci, serta penandaan prioritas otomatis **Member Sultan (VIP Fast-Track)**.
- **Job Board Petugas Cuci:** Papan kerja 3 tahap (*Siap Diambil* → *Sedang Dicuci* → *Tahap Finishing*) untuk pencatatan progres pencucian di lapangan secara *real-time*.
- **Kasir & Point of Sale (POS):** Perhitungan total biaya otomatis di backend (`BillingService`) mencakup layanan pokok, *surcharge* ukuran kendaraan, layanan tambahan (*add-ons*), pemotongan kuota membership (diskon 100% layanan pokok), klaim voucher hadiah loyalitas, dukungan pembayaran Tunai / QRIS / Transfer, kalkulasi kembalian, serta cetak nota/struk transaksi thermal.
- **Program Membership & Loyalty 5x+1:** Pengelolaan paket kuota (*Member Hemat*, *Member Super Hemat*, *Member Sultan*) dengan riwayat pemakaian kuota, serta pencatatan stamp otomatis setiap transaksi cuci berbayar yang menerbitkan voucher gratis cuci saat target stamp tercapai.
- **CRM, Master Data, Laporan & Audit Log:** Pengelolaan data pelanggan & kendaraan, CRUD paket/layanan/add-on/kategori, laporan analitik multi-jenis (Omset, Transaksi, Layanan, Kendaraan, Customer, Membership, Operasional) lengkap dengan mode cetak/PDF, manajemen User & RBAC, jejak aktivitas (*Audit Log*), serta pengaturan usaha dinamis.

---

## Teknologi & Persyaratan Sistem

- **PHP:** 8.2+ (teruji pada PHP 8.4) dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`
- **Framework:** Laravel 12.x
- **Database:** MySQL 8.0+ / MariaDB (`utf8mb4_unicode_ci`)
- **Frontend:**
  - *Landing Page & Auth:* Blade, Bootstrap 5.3.8, Bootstrap Icons, AOS, tema Hopewell + ekstensi responsif mobile (`washflow-public.css`)
  - *Dashboard Admin & Portal Customer:* Blade, Tailwind CSS v4, Lucide Icons, Vite
- **Tooling:** Composer 2.x, Node.js 20+ & NPM, PHPUnit 11.x, Laravel Pint

---

## Panduan Instalasi Lokal

1. **Clone repository dan masuk ke direktori proyek:**
   ```bash
   git clone https://github.com/syahrulrizuan71-rgb/WashFlow.git
   cd WashFlow
   ```

2. **Instal dependensi PHP dan frontend:**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file `.env` dan kunci aplikasi:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Sesuaikan konfigurasi `.env` lokal Anda:**
   ```env
   APP_NAME=WashFlow
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=en
   APP_FAKER_LOCALE=id_ID

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=washflow
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=database
   SESSION_DOMAIN=null
   ```

5. **Buat database MySQL `washflow`, lalu jalankan migrasi & seeder:**
   ```bash
   php artisan migrate --seed
   ```

6. **Kompilasi aset frontend dan jalankan server lokal:**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser (atau akses `/login` untuk masuk ke Dashboard / Portal Member).

> **Akses dari HP via Ngrok:** Jalankan `ngrok http 8000` (atau `ngrok http --host-header=washflow.test 80` jika memakai Virtual Host Laragon). Dukungan *reverse proxy* HTTPS (`trustProxies` dan `URL::forceScheme('https')`) sudah dikonfigurasi agar aset, sesi login, dan *live polling* tetap berjalan di perangkat mobile.

---

## Akun Default & Data Demo (`DatabaseSeeder`)

Perintah `php artisan migrate --seed` menjalankan seluruh seeder (Role, Kategori Kendaraan, Paket & Layanan, Paket Membership, Pengaturan Sistem, Akun Demo, dan Data Operasional). Seluruh akun default di `UserAndCustomerSeeder` menggunakan password **`password`**:

### Akun Internal & Manajemen (`/admin/dashboard`)
| Peran | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| Administrator | Administrator Utama | `admin@washflow.test` | `password` |
| Kasir / Operator | Rina - Kasir Front Office | `kasir@washflow.test` | `password` |
| Petugas Cuci | Budi Santoso (Bay 1) | `budi.petugas@washflow.test` | `password` |
| Petugas Cuci | Agus Pratama (Bay 2) | `agus.petugas@washflow.test` | `password` |
| Owner / Pimpinan | H. Hartono | `owner@washflow.test` | `password` |

### Akun Pelanggan Demo (`/customer/dashboard`)
| Nama | Email | No. HP | Keterangan |
| :--- | :--- | :--- | :--- |
| Hendra Wijaya | `hendra.customer@washflow.test` | `081288881111` | Member Sultan Aktif (VIP Fast-Track) |
| Siti Rahma | `siti.customer@washflow.test` | `081299992222` | Member Super Hemat + 1 Kupon Reward |
| Dani Kusuma | `dani.customer@washflow.test` | `081377773333` | Pelanggan Reguler (4/5 Stamp Loyalitas) |

> Segera ubah kata sandi akun Administrator dan staff sebelum aplikasi digunakan di lingkungan produksi.

---

## Pengujian Otomatis & Standar Kode

Jalankan seluruh suite pengujian Feature & Unit (`PublicTrackingTest`, `WashFlowSystemIntegrityTest`, dan lainnya):

```bash
php artisan test --testdox
```

> **Catatan Pengujian:** Konfigurasi `phpunit.xml` mengarah ke database MySQL `washflow` dengan `DatabaseTransactions` pada pengujian tracking agar data tetap bersih. Pastikan skema dan seeder tersedia di database uji.

Periksa konsistensi gaya kode Laravel menggunakan Pint:

```bash
php vendor/bin/pint --test
```
