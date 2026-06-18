Listed directory docs
Viewed PRD%20Laravel%20Olshop.md:1-453
Viewed User%20Stories%20Laravel%20Olshop.md:1-515
Viewed ERD%20Laravel%20Olshop.md:1-668
Viewed Technical%20Design%20Laravel%20Olshop.md:1-800
Viewed Technical%20Design%20Laravel%20Olshop.md:801-894
Viewed WBS%20Laravel%20Olshop.md:1-621
Viewed Testing%20Laravel%20Olshop.md:1-446
Viewed Wireframe%20Laravel%20Olshop.md:1-546

Saya telah meninjau seluruh dokumen di folder `docs`, mulai dari PRD, ERD, hingga WBS dan Rencana Pengujian. Proyek **Koneksi Store** ini dirancang secara sangat terstruktur sebagai platform e-commerce profesional untuk UMKM.

Berdasarkan dokumen-dokumen tersebut, berikut adalah **Roadmap Pengembangan MVP** yang komprehensif untuk membawa proyek ini dari status *fresh install* saat ini hingga menjadi produk yang siap rilis.

# Roadmap Pengembangan Koneksi Store (MVP)

Roadmap ini dibagi menjadi 7 fase utama dengan estimasi waktu total 8-10 minggu (sesuai *Project Brief*).

## Fase 1: Fondasi & Infrastruktur (Minggu 1)
**Tujuan**: Menyiapkan kerangka sistem dan basis data inti.
*   **Setup Environment**: Konfigurasi `.env` dan tools frontend (Vite, Tailwind, Alpine.js).
*   **Implementasi ERD**: Pembuatan migrasi untuk tabel `users`, `roles`, `addresses`, `categories`, `brands`, dan `products`.
*   **Autentikasi & RBAC**: Implementasi Login/Register dengan Laravel Breeze/Fortify dan sistem Role (Admin, Merchant, Customer) menggunakan Middleware/Policy.
*   **Seeders**: Menyiapkan data awal (Roles, Settings, Demo Categories).

## Fase 2: Manajemen Katalog (Minggu 2)
**Tujuan**: Memberikan kemampuan bagi Merchant untuk mengelola inventaris.
*   **CRUD Kategori & Brand**: Dashboard sederhana untuk mengelola hirarki kategori.
*   **CRUD Produk**: Form input produk dengan *slug generation*, SKU unik, dan upload gambar (Spatie Media Library disarankan).
*   **SEO Metadata**: Penambahan field meta title & description pada produk.

## Fase 3: Pengalaman Belanja Storefront (Minggu 3-4)
**Tujuan**: Membangun antarmuka pelanggan sesuai *Wireframe*.
*   **Homepage & Listing**: Halaman utama dengan *hero banner* dan grid produk.
*   **Search & Filter**: Pencarian kata kunci dan filter kategori/harga/brand.
*   **Halaman Detail Produk**: Galeri gambar, info stok, dan tombol *Add to Cart*.
*   **Sistem Keranjang (Cart)**: Implementasi keranjang belanja yang persisten (Session untuk Guest, DB untuk Login).

## Fase 4: Checkout & Logistik (Minggu 5)
**Tujuan**: Menangani alur transaksi dan perhitungan ongkir.
*   **Alur Checkout**: Form alamat pengiriman (integrasi API wilayah Indonesia).
*   **Integrasi RajaOngkir/Biteship**: Perhitungan ongkir real-time berdasarkan berat produk dan tujuan.
*   **Sistem Kupon**: Validasi kode diskon (persentase/nominal) dan batasan penggunaan.
*   **Pembuatan Order**: Transaksi database untuk menyimpan pesanan dan *snapshot* harga produk.

## Fase 5: Integrasi Pembayaran (Minggu 6)
**Tujuan**: Otomatisasi transaksi dengan payment gateway.
*   **Midtrans Snap Integration**: Menampilkan popup pembayaran di frontend.
*   **Webhook Callback**: Menangani notifikasi dari Midtrans untuk mengubah status order (Paid, Expired, Failed).
*   **Auto-Stock Reduction**: Pengurangan stok otomatis hanya setelah status pembayaran menjadi `settlement`.

## Fase 6: Dashboard Admin & Operasional (Minggu 7)
**Tujuan**: Memberikan alat bagi Merchant untuk memproses pesanan.
*   **Order Management**: List pesanan, update status (Processing, Shipped, Delivered), dan input nomor resi.
*   **Laporan Penjualan**: Dashboard dengan ringkasan *revenue*, pesanan terbaru, dan produk terlaris.
*   **Sistem Notifikasi**: Email konfirmasi pesanan dan update pengiriman ke pelanggan.

## Fase 7: QA, Polish & Deployment (Minggu 8)
**Tujuan**: Stabilitasi dan rilis.
*   **Testing & Bug Fixing**: Menjalankan *Feature Tests* (Pest/PHPUnit) sesuai dokumen *Testing QA*.
*   **UAT (User Acceptance Testing)**: Simulasi pembelian dari awal sampai akhir.
*   **Deployment**: Setup VPS (Nginx, MySQL, Redis), konfigurasi SSL, dan aktivasi Queue Worker (Supervisor).
*   **Dokumentasi**: Finalisasi panduan penggunaan untuk klien UMKM.

---

### Langkah Pertama yang Disarankan:
Sesuai dengan **WBS Level 4**, saya menyarankan kita mulai dengan **Fase 1: Implementasi ERD & Database**. 

Apakah Anda ingin saya mulai membuat **Migrations** untuk tabel-tabel inti seperti `categories`, `brands`, dan `products` sekarang?