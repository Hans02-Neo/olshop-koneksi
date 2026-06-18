# Product Requirements Document (PRD)
## Koneksi Store
### Platform Toko Online Self-Hosted untuk UMKM Indonesia

---

## Document Control

| Item | Detail |
|------|--------|
| Document Name | Product Requirements Document (PRD) |
| Product Name | Koneksi Store |
| Version | 1.0 |
| Status | Draft Final |
| Prepared By | Sandikodev |
| Role | Product Manager |
| Organization | PT Koneksi Jaringan Indonesia (Koneksi Digital) |
| Reviewed By | Fathan Mubina |
| Target Technology | Laravel Fullstack |
| Date | 15 Mei 2026 |

---

# 1. Product Overview

## 1.1 Product Vision

Koneksi Store adalah platform e-commerce self-hosted yang memungkinkan pelaku UMKM Indonesia memiliki toko online profesional di domain mereka sendiri, lengkap dengan katalog produk, keranjang belanja, checkout, payment gateway, manajemen pesanan, dan dashboard administrasi.

## 1.2 Product Mission

Memberikan solusi toko online yang sederhana, fleksibel, dan dapat dimiliki sepenuhnya oleh UMKM tanpa ketergantungan terhadap marketplace pihak ketiga.

## 1.3 Product Positioning

Koneksi Store diposisikan sebagai alternatif self-hosted dari:

- [Shopify](https://www.shopify.com?utm_source=chatgpt.com)
- [WooCommerce](https://woocommerce.com?utm_source=chatgpt.com)
- [Tokopedia](https://www.tokopedia.com?utm_source=chatgpt.com)
- [Shopee](https://shopee.co.id?utm_source=chatgpt.com)

## 1.4 Product Type

- B2B Software Product
- Self-Hosted Web Application
- White Label Solution
- Reusable Agency Template
- Future SaaS Platform

---

# 2. Problem Statement

Banyak UMKM ingin memiliki toko online sendiri, namun:
- Bergantung pada marketplace.
- Sulit membangun branding.
- Tidak memiliki kontrol penuh atas data pelanggan.
- Harus membayar komisi.
- Tidak memiliki aset digital yang dimiliki sendiri.

---

# 3. Goals and Objectives

## 3.1 Business Goals

1. Membuat template e-commerce reusable.
2. Menambah portofolio profesional agensi.
3. Menawarkan jasa implementasi dan maintenance.
4. Menjadi fondasi produk SaaS multi-tenant.

## 3.2 Product Goals

1. Menyediakan katalog produk heterogen.
2. Menyediakan proses checkout lengkap.
3. Mendukung pembayaran online otomatis.
4. Menyediakan dashboard admin.
5. Mendukung deployment mandiri.

## 3.3 Learning Goals

1. Melatih Fathan Mubina memahami SDLC.
2. Melatih desain database dan arsitektur.
3. Melatih integrasi API pihak ketiga.
4. Melatih testing dan deployment.

---

# 4. Target Users

## 4.1 Primary Users

### Merchant / Store Owner
Pemilik usaha yang mengelola toko.

### Customers
Pembeli yang melakukan transaksi.

### Agency Internal Team
Tim yang menggunakan produk sebagai template dan showcase.

---

# 5. User Personas

## Persona 1 – Pemilik UMKM
- Menjual snack, fashion, kosmetik, atau produk lain.
- Ingin memiliki domain sendiri.
- Ingin menerima pembayaran otomatis.
- Tidak ingin tergantung pada marketplace.

## Persona 2 – Pelanggan
- Ingin membeli produk dengan proses sederhana.
- Membutuhkan metode pembayaran yang familiar.

---

# 6. Product Scope

## In Scope (MVP)

### Storefront
- Homepage
- Product Catalog
- Product Detail
- Search and Filter
- Cart
- Checkout
- Payment
- Order Tracking

### Admin Panel
- Dashboard
- Product Management
- Category Management
- Inventory
- Orders
- Customers
- Coupons
- Reports
- Settings

### Integrations
- Midtrans
- RajaOngkir/Biteship
- Email Notifications

## Out of Scope (MVP)

- Multi-vendor
- Mobile apps
- Loyalty program
- Multi-language
- Accounting integration

---

# 7. Functional Requirements

## Authentication
- Register
- Login
- Password reset
- Role-based access

## Product Management
- CRUD produk
- SKU
- Slug
- Multiple images
- Stock quantity
- Product status

## Category Management
- Hierarchical categories

## Inventory Management
- Stock increase/decrease
- Low stock alerts

## Shopping Cart
- Add/update/remove items

## Checkout
- Address
- Shipping
- Payment method

## Payment Gateway
- Midtrans Snap integration
- Webhook callback
- Payment status sync

## Order Management
- Order timeline
- Status transitions
- Invoice

## Coupon System
- Percentage/fixed discount
- Expiry date
- Usage limit

## Customer Management
- Order history
- Addresses

## Reporting
- Sales summary
- Best-selling products
- Revenue trends

---

# 8. Non-Functional Requirements

## Performance
- Page load < 3 detik
- Dashboard response < 1 detik (normal load)

## Security
- CSRF protection
- XSS protection
- SQL injection prevention
- Role authorization

## Scalability
- Modular codebase
- Queue-ready

## Maintainability
- PSR-12 coding standard
- Service classes
- Automated tests

## Availability
- Compatible with VPS and cloud hosting

---

# 9. User Stories

## Customer
- Sebagai pelanggan, saya ingin mencari produk berdasarkan kategori.
- Sebagai pelanggan, saya ingin menambahkan produk ke keranjang.
- Sebagai pelanggan, saya ingin membayar melalui QRIS, VA, dan e-wallet.
- Sebagai pelanggan, saya ingin melihat status pesanan.

## Merchant
- Sebagai pemilik toko, saya ingin menambah produk.
- Sebagai pemilik toko, saya ingin menerima notifikasi pembayaran.
- Sebagai pemilik toko, saya ingin melihat laporan penjualan.

---

# 10. Acceptance Criteria (Ringkasan)

### Checkout
- Order terbentuk.
- Midtrans token dihasilkan.
- Callback memperbarui status.
- Invoice tersedia.

### Inventory
- Stok berkurang setelah pembayaran berhasil.

### Coupons
- Diskon dihitung dengan benar.

---

# 11. Data Entities

- users
- roles
- addresses
- categories
- brands
- products
- product_images
- carts
- cart_items
- orders
- order_items
- payments
- shipments
- coupons
- coupon_usages
- settings

---

# 12. Order Status Lifecycle

```text
draft → pending_payment → paid → processing → shipped → delivered → completed
                           ↘ expired
                           ↘ cancelled
                           ↘ failed

```

----------

# 13. Payment Status Mapping

-   pending
-   settlement
-   capture
-   deny
-   cancel
-   expire
-   refund

----------

# 14. Shipping Flow

1.  Customer memilih alamat.
2.  Sistem menghitung ongkir.
3.  Customer memilih layanan.
4.  Data ongkir disimpan pada order.

----------

# 15. Admin Dashboard Metrics

-   Total revenue
-   Total orders
-   Pending payments
-   Low stock products
-   Best-selling products
-   New customers

----------

# 16. Technical Stack

## Backend

-   Laravel

## Database

-   MySQL

## Frontend

-   [Tailwind CSS](https://tailwindcss.com?utm_source=chatgpt.com)
-   [Alpine.js](https://alpinejs.dev?utm_source=chatgpt.com)

## Payments

-   [Midtrans](https://midtrans.com?utm_source=chatgpt.com)

## Shipping

-   [RajaOngkir](https://rajaongkir.com?utm_source=chatgpt.com) atau [Biteship](https://biteship.com?utm_source=chatgpt.com)

----------

# 17. Constraints

-   Fokus pada single-store.
-   Bahasa Indonesia sebagai default.
-   Metode pembayaran utama Indonesia.
-   Harus dapat dijalankan di shared hosting (fitur tertentu dapat dibatasi).

----------

# 18. Assumptions

-   Merchant memiliki rekening bank.
-   Merchant memiliki domain dan hosting.
-   Midtrans sandbox dan production tersedia.

----------

# 19. Risks

-   Integrasi callback gagal.
-   Perhitungan stok tidak konsisten.
-   Scope creep.
-   Kompleksitas ongkir.

----------

# 20. Milestones

1.  Requirements Complete
2.  Design Complete
3.  Database Ready
4.  Core Development
5.  Payment Integration
6.  Testing
7.  Deployment
8.  Documentation

----------

# 21. Success Metrics

## Technical

-   Checkout success rate > 95%
-   Payment callback success > 99%

## Business

-   Template siap dijual.
-   Minimal 1 demo live.

## Learning

-   Fathan mampu menjelaskan arsitektur dan implementasi.

----------

# 22. Future Enhancements

-   Multi-tenant SaaS
-   Subscription billing
-   Multi-language
-   Mobile apps
-   Analytics dashboard
-   Marketplace connectors

----------

# 23. Appendix: Recommended Folder Structure

```text
docs/
├── 01-project-brief.md
├── 02-prd.md
├── 03-user-stories.md
├── 04-wireframes/
├── 05-erd.md
├── 06-technical-design.md
├── 07-wbs.md
├── 08-test-cases.md
├── 09-deployment-guide.md
└── 10-readme.md

```

----------

# 24. Final Statement

PRD ini menjadi sumber kebenaran utama (single source of truth) untuk pengembangan Koneksi Store. Seluruh keputusan desain, implementasi, pengujian, dan deployment harus mengacu pada dokumen ini agar produk yang dihasilkan konsisten dengan tujuan bisnis, kebutuhan pengguna, dan standar engineering profesional.
