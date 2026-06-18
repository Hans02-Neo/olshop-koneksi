
# Project Brief
## Koneksi Store
### Platform Toko Online Self-Hosted untuk UMKM Indonesia

---

## 1. Informasi Umum Proyek

| Item | Keterangan |
|------|------------|
| Nama Produk | Koneksi Store |
| Tagline | Solusi toko online mandiri untuk UMKM Indonesia |
| Kategori Produk | E-Commerce Platform / Self-Hosted Online Store |
| Inisiator Proyek | Sandikodev |
| Organisasi | PT Koneksi Jaringan Indonesia (Koneksi Digital) |
| Product Manager | Sandikodev |
| Developer Trainee | Fathan Mubina |
| Teknologi Utama | Laravel, MySQL, Tailwind CSS, Alpine.js |
| Integrasi Pembayaran | Midtrans |
| Integrasi Ongkir | RajaOngkir / Biteship |
| Deployment Target | VPS Ubuntu / Shared Hosting / Cloud Hosting |
| Model Distribusi | Self-Hosted License + Future SaaS |
| Versi Awal | MVP 1.0 |
| Tanggal Penyusunan | 15 Mei 2026 |
| Status Dokumen | Draft Final |

---

## 2. Executive Summary

Koneksi Store adalah platform toko online self-hosted yang dirancang untuk membantu UMKM Indonesia memiliki website e-commerce sendiri tanpa bergantung sepenuhnya pada marketplace seperti Tokopedia, Shopee, atau Lazada.

Platform ini memungkinkan pelaku usaha menjual berbagai jenis produk heterogen seperti makanan ringan, pakaian bayi, sepatu, elektronik, aksesoris, kosmetik, produk digital, dan barang bermerek sendiri.

Koneksi Store dilengkapi dengan:

- Manajemen katalog produk
- Keranjang belanja
- Checkout
- Payment gateway Midtrans
- Perhitungan ongkir
- Dashboard admin
- Manajemen pesanan
- Manajemen pelanggan
- Laporan penjualan
- Sistem kupon diskon

Proyek ini juga berfungsi sebagai:

1. Showcase portfolio Agensi Koneksi Digital.
2. Produk template yang dapat dijual ke berbagai UMKM.
3. Sarana pelatihan end-to-end bagi Fathan Mubina.
4. Fondasi produk SaaS multi-tenant di masa depan.

---

## 3. Latar Belakang Masalah

Banyak pelaku UMKM di Indonesia masih sangat bergantung pada marketplace pihak ketiga untuk menjual produk mereka. Ketergantungan ini menyebabkan beberapa tantangan:

1. Persaingan harga yang sangat ketat.
2. Komisi dan biaya layanan.
3. Keterbatasan branding.
4. Ketergantungan pada algoritma platform.
5. Keterbatasan akses data pelanggan.
6. Sulit membangun aset digital yang dimiliki sendiri.

Di sisi lain, banyak UMKM membutuhkan platform toko online yang:

- Dapat di-host sendiri.
- Memiliki domain sendiri.
- Mendukung pembayaran online.
- Mudah digunakan.
- Fleksibel untuk berbagai kategori produk.
- Dapat dikustomisasi sesuai kebutuhan.

---

## 4. Problem Statement

Bagaimana membangun platform e-commerce self-hosted yang sederhana namun lengkap, sehingga UMKM dapat memiliki toko online sendiri dengan sistem pembayaran otomatis, pengelolaan produk, dan dashboard administrasi tanpa bergantung sepenuhnya pada marketplace besar?

---

## 5. Tujuan Proyek

### Tujuan Bisnis

1. Menciptakan produk digital yang dapat dijual berulang.
2. Menambah portofolio profesional Koneksi Digital.
3. Membuka peluang layanan implementasi dan maintenance.
4. Menjadi dasar pengembangan SaaS e-commerce.

### Tujuan Teknis

1. Membangun sistem e-commerce modular dengan Laravel.
2. Mengintegrasikan payment gateway Midtrans.
3. Menyediakan struktur kode yang mudah dikembangkan.
4. Mendukung deployment pada berbagai lingkungan hosting.

### Tujuan Pembelajaran

1. Melatih Fathan Mubina memahami SDLC.
2. Melatih analisis kebutuhan bisnis.
3. Melatih desain database.
4. Melatih integrasi API pihak ketiga.
5. Melatih deployment dan dokumentasi.

---

## 6. Sasaran Pengguna

### Pemilik Usaha UMKM
- Mengelola produk dan pesanan.
- Menerima pembayaran otomatis.
- Melihat laporan penjualan.

### Pelanggan
- Menjelajahi katalog produk.
- Melakukan pembelian online.
- Memantau status pesanan.

### Agensi Koneksi Digital
- Menjual template ke banyak klien.
- Menggunakan sebagai showcase.
- Menawarkan custom development.

---

## 7. Target Industri

- Snack dan makanan ringan
- Fashion dan pakaian bayi
- Sepatu dan sandal
- Elektronik
- Kosmetik
- Aksesoris
- Furniture
- Produk handmade
- Produk digital

---

## 8. Value Proposition

Koneksi Store memberikan kemampuan kepada UMKM untuk memiliki toko online profesional dengan kendali penuh atas branding, data pelanggan, dan proses bisnis, tanpa ketergantungan pada marketplace pihak ketiga.

---

## 9. Ruang Lingkup MVP

### Front Office
- Homepage
- Product Listing
- Product Detail
- Search & Filter
- Cart
- Checkout
- Payment
- Order Tracking

### Back Office
- Dashboard
- Product Management
- Category Management
- Inventory
- Order Management
- Customer Management
- Coupon Management
- Reports

### Integrasi
- Midtrans
- RajaOngkir/Biteship
- Email Notifications

---

## 10. Out of Scope (MVP)

- Multi-vendor marketplace
- Mobile application native
- Loyalty points
- AI recommendations
- Multi-language
- Accounting integration

---

## 11. Deliverables

1. Source code lengkap.
2. Database migrations.
3. Seeders.
4. Automated tests.
5. Documentation.
6. Deployment guide.
7. Demo environment.
8. Case study portfolio.

---

## 12. Teknologi yang Digunakan

### Backend
- Laravel

### Frontend
- Blade
- Tailwind CSS
- Alpine.js

### Database
- MySQL

### Integrasi
- Midtrans
- RajaOngkir/Biteship

### Deployment
- Nginx
- PHP-FPM
- Supervisor
- Redis (optional)

---

## 13. Timeline Estimasi

| Fase | Durasi |
|------|--------|
| Analysis & Planning | 1 minggu |
| UI/UX Design | 1 minggu |
| Database Design | 3 hari |
| Development | 4–6 minggu |
| Testing | 1 minggu |
| Deployment | 2 hari |
| Documentation | 3 hari |

Total estimasi: 8–10 minggu.

---

## 14. Success Metrics

### Teknis
- Payment callback berjalan sukses.
- Stok berkurang otomatis.
- Semua fitur utama berfungsi.
- Deployment berhasil.

### Bisnis
- Digunakan sebagai showcase.
- Siap dijual ke klien.
- Menjadi template reusable.

### Pembelajaran
- Fathan memahami proses end-to-end.

---

## 15. Risiko Utama

1. Kompleksitas integrasi payment gateway.
2. Kesalahan desain database.
3. Scope creep.
4. Keterbatasan pengalaman developer.
5. Bug pada proses checkout.

---

## 16. Strategi Mitigasi

- Memecah proyek menjadi modul kecil.
- Code review berkala.
- Menggunakan sandbox Midtrans.
- Menyusun test cases.
- Dokumentasi terstruktur.

---

## 17. Stakeholders

| Peran | Nama | Tanggung Jawab |
|------|------|----------------|
| Product Manager | Sandikodev | Visi produk, review, delegasi |
| Developer Trainee | Fathan Mubina | Implementasi teknis |
| Organization Sponsor | PT Koneksi Jaringan Indonesia | Dukungan bisnis dan branding |
| Future Clients | UMKM Indonesia | Pengguna akhir |

---

## 18. Asumsi Dasar

- Developer memiliki pengetahuan dasar PHP dan Laravel.
- Midtrans sandbox tersedia.
- Server VPS Ubuntu tersedia.
- Domain dan SSL dapat disiapkan.

---

## 19. Strategi Komersialisasi

1. Menjual lisensi self-hosted.
2. Menawarkan jasa implementasi.
3. Menawarkan maintenance.
4. Mengembangkan versi SaaS.
5. Menawarkan custom modules.

---

## 20. Portfolio Positioning

Koneksi Store akan diposisikan sebagai:

- Showcase teknis fullstack Laravel.
- Bukti kemampuan integrasi payment gateway.
- Produk reusable untuk UMKM.
- Fondasi SaaS e-commerce.
- Aset intelektual Agensi Koneksi Digital.

---

## 21. Pernyataan Penutup

Koneksi Store bukan sekadar proyek latihan, melainkan investasi strategis untuk membangun aset digital yang dapat digunakan sebagai produk komersial, portofolio profesional, dan sarana pelatihan engineering di lingkungan PT Koneksi Jaringan Indonesia.

Dengan proyek ini, tim memperoleh pengalaman nyata dalam analisis bisnis, desain sistem, pengembangan fullstack, integrasi API, pengujian, deployment, dan dokumentasi profesional.
