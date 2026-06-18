# User Stories Document
## Koneksi Store
### Platform Toko Online Self-Hosted untuk UMKM Indonesia

---

## Document Control

| Item | Detail |
|------|--------|
| Document Name | User Stories Document |
| Product Name | Koneksi Store |
| Version | 1.0 |
| Status | Draft Final |
| Prepared By | Sandikodev |
| Role | Product Manager |
| Organization | PT Koneksi Jaringan Indonesia (Koneksi Digital) |
| Intended Developer | Fathan Mubina |
| Technology Stack | Laravel Fullstack |
| Date | 15 Mei 2026 |

---

# 1. Introduction

Dokumen ini berisi kumpulan user stories yang menggambarkan kebutuhan pengguna Koneksi Store dari sudut pandang bisnis dan operasional. Setiap user story ditulis dalam format standar Agile:

> Sebagai [role], saya ingin [goal], sehingga [benefit].

Dokumen ini digunakan sebagai dasar:
- Penyusunan backlog.
- Perencanaan sprint.
- Pembuatan acceptance criteria.
- Implementasi fitur.
- Pengujian.
- Demonstrasi kepada stakeholder.

---

# 2. User Roles

| Role | Description |
|------|-------------|
| Guest | Pengunjung yang belum login |
| Customer | Pelanggan yang melakukan pembelian |
| Merchant | Pemilik toko |
| Admin | Administrator sistem |
| Super Admin | Pengembang/agensi yang melakukan setup dan maintenance |

---

# 3. Epic Overview

1. Authentication & Authorization
2. Storefront Navigation
3. Product Catalog
4. Shopping Cart
5. Checkout
6. Payment Gateway
7. Order Management
8. Shipping & Delivery
9. Customer Account
10. Product Administration
11. Inventory Management
12. Coupon & Promotions
13. Reporting & Analytics
14. Store Settings
15. Notifications
16. Security & Audit

---

# 4. Authentication & Authorization

## AUTH-001 Registration

**As a** Guest  
**I want to** create an account  
**So that** I can place orders and track my purchases.

### Acceptance Criteria
- Nama, email, dan password dapat diinput.
- Email harus unik.
- Password disimpan dalam bentuk hash.
- Verifikasi email dapat diaktifkan (opsional).

---

## AUTH-002 Login

**As a** Registered User  
**I want to** log in securely  
**So that** I can access my account.

### Acceptance Criteria
- Login menggunakan email dan password.
- Session dibuat setelah autentikasi berhasil.
- Login gagal jika kredensial salah.

---

## AUTH-003 Password Reset

**As a** Registered User  
**I want to** reset my password  
**So that** I can regain access if I forget it.

---

## AUTH-004 Role-Based Access Control

**As a** System  
**I want to** restrict access based on roles  
**So that** each user only accesses permitted features.

---

# 5. Storefront Navigation

## NAV-001 Browse Homepage

**As a** Guest  
**I want to** see the homepage  
**So that** I can discover products and promotions.

## NAV-002 Search Products

**As a** Guest  
**I want to** search products by keyword  
**So that** I can quickly find desired items.

## NAV-003 Filter Products

**As a** Guest  
**I want to** filter by category, price, and brand  
**So that** I can narrow down results.

---

# 6. Product Catalog

## PROD-001 View Product Listing

**As a** Guest  
**I want to** view a list of products  
**So that** I can browse available items.

## PROD-002 View Product Detail

**As a** Guest  
**I want to** see detailed product information  
**So that** I can evaluate the product before buying.

### Product Detail Includes
- Name
- Slug
- SKU
- Description
- Images
- Price
- Stock
- Weight
- Category
- Brand
- Variants (future)

---

# 7. Shopping Cart

## CART-001 Add to Cart

**As a** Customer  
**I want to** add products to my cart  
**So that** I can purchase multiple items.

## CART-002 Update Quantity

**As a** Customer  
**I want to** change quantities  
**So that** I can adjust my order.

## CART-003 Remove Item

**As a** Customer  
**I want to** remove items from my cart  
**So that** I can manage my selection.

## CART-004 Persistent Cart

**As a** Customer  
**I want to** keep my cart after logging in again  
**So that** I do not lose selected items.

---

# 8. Checkout

## CHECKOUT-001 Enter Shipping Address

**As a** Customer  
**I want to** provide a shipping address  
**So that** my order can be delivered.

## CHECKOUT-002 Select Courier Service

**As a** Customer  
**I want to** choose a shipping service  
**So that** I can compare cost and delivery time.

## CHECKOUT-003 Apply Coupon

**As a** Customer  
**I want to** apply a coupon code  
**So that** I can receive discounts.

## CHECKOUT-004 Review Order Summary

**As a** Customer  
**I want to** review all costs  
**So that** I can confirm my purchase.

## CHECKOUT-005 Create Order

**As a** Customer  
**I want to** submit my order  
**So that** payment can be initiated.

---

# 9. Payment Gateway

## PAY-001 Generate Payment Token

**As a** System  
**I want to** request a payment token from Midtrans  
**So that** customers can complete payment.

## PAY-002 Display Payment Options

**As a** Customer  
**I want to** pay using QRIS, VA, e-wallet, or cards  
**So that** I can choose my preferred method.

## PAY-003 Receive Callback

**As a** System  
**I want to** receive payment notifications  
**So that** order status updates automatically.

## PAY-004 Synchronize Payment Status

**As a** System  
**I want to** map gateway statuses to internal statuses  
**So that** payment records remain accurate.

---

# 10. Order Management

## ORDER-001 View Orders

**As a** Customer  
**I want to** see my order history  
**So that** I can track purchases.

## ORDER-002 View Order Detail

**As a** Customer  
**I want to** inspect order details  
**So that** I understand payment and shipping status.

## ORDER-003 Admin Update Status

**As a** Merchant  
**I want to** update order processing stages  
**So that** operational progress is recorded.

## ORDER-004 Generate Invoice

**As a** System  
**I want to** generate invoices  
**So that** customers receive formal transaction records.

---

# 11. Shipping & Delivery

## SHIP-001 Calculate Shipping Cost

**As a** System  
**I want to** retrieve shipping rates  
**So that** total checkout cost is accurate.

## SHIP-002 Store Tracking Number

**As a** Merchant  
**I want to** input a tracking number  
**So that** customers can monitor deliveries.

---

# 12. Customer Account

## ACC-001 Manage Profile

**As a** Customer  
**I want to** update my profile  
**So that** my information remains current.

## ACC-002 Manage Addresses

**As a** Customer  
**I want to** save multiple addresses  
**So that** checkout becomes faster.

---

# 13. Product Administration

## ADM-PROD-001 Create Product

**As a** Merchant  
**I want to** add a new product  
**So that** it becomes available for sale.

## ADM-PROD-002 Update Product

**As a** Merchant  
**I want to** edit product details  
**So that** catalog information stays accurate.

## ADM-PROD-003 Delete Product

**As a** Merchant  
**I want to** remove products  
**So that** discontinued items are hidden.

## ADM-PROD-004 Upload Product Images

**As a** Merchant  
**I want to** upload multiple images  
**So that** products are presented professionally.

---

# 14. Category Management

## CAT-001 Manage Categories

**As a** Merchant  
**I want to** create and organize categories  
**So that** products are grouped logically.

---

# 15. Inventory Management

## INV-001 Track Stock

**As a** Merchant  
**I want to** monitor inventory levels  
**So that** I know product availability.

## INV-002 Automatic Stock Reduction

**As a** System  
**I want to** decrease stock after successful payment  
**So that** inventory remains accurate.

## INV-003 Low Stock Alerts

**As a** Merchant  
**I want to** see products with low stock  
**So that** I can restock promptly.

---

# 16. Coupon & Promotions

## COUPON-001 Create Coupon

**As a** Merchant  
**I want to** create discount codes  
**So that** I can run promotions.

## COUPON-002 Limit Coupon Usage

**As a** Merchant  
**I want to** define usage limits and expiry dates  
**So that** promotions remain controlled.

---

# 17. Reporting & Analytics

## REPORT-001 Sales Summary

**As a** Merchant  
**I want to** see total revenue and order counts  
**So that** I can monitor business performance.

## REPORT-002 Best-Selling Products

**As a** Merchant  
**I want to** identify top products  
**So that** I can optimize inventory and marketing.

## REPORT-003 Revenue Trends

**As a** Merchant  
**I want to** view sales over time  
**So that** I can analyze growth patterns.

---

# 18. Store Settings

## SETTINGS-001 Store Profile

**As a** Merchant  
**I want to** configure store name, logo, and contact details  
**So that** branding is customized.

## SETTINGS-002 Payment Configuration

**As a** Merchant  
**I want to** configure Midtrans credentials  
**So that** transactions can be processed.

## SETTINGS-003 Shipping Configuration

**As a** Merchant  
**I want to** configure courier settings  
**So that** shipping calculations work properly.

---

# 19. Notifications

## NOTIF-001 Order Confirmation Email

**As a** Customer  
**I want to** receive order confirmation  
**So that** I know my purchase was recorded.

## NOTIF-002 Payment Success Notification

**As a** Merchant  
**I want to** receive payment notifications  
**So that** I can process orders immediately.

---

# 20. Security & Audit

## SEC-001 Audit Logs

**As a** Merchant  
**I want to** track important administrative actions  
**So that** system changes are traceable.

## SEC-002 Protected Admin Routes

**As a** System  
**I want to** secure administrative routes  
**So that** unauthorized users cannot access them.

---

# 21. Prioritization

## Must Have (MVP)
- Authentication
- Product Catalog
- Cart
- Checkout
- Payment Gateway
- Orders
- Admin Product Management
- Inventory
- Reports

## Should Have
- Coupons
- Notifications
- Customer Addresses

## Could Have
- Wishlist
- Product Reviews

## Won't Have (Current Release)
- Multi-vendor
- Mobile apps
- Loyalty system

---

# 22. Definition of Done

A story is considered complete when:
1. Functional requirements are implemented.
2. Acceptance criteria are satisfied.
3. Tests pass.
4. Code is reviewed.
5. Documentation is updated.
6. Feature is demonstrated successfully.

---

# 23. Final Statement

Dokumen User Stories ini menjadi fondasi backlog pengembangan Koneksi Store. Setiap story merepresentasikan kebutuhan bisnis nyata dan akan diterjemahkan menjadi tugas teknis, acceptance criteria, test cases, dan milestone implementasi agar pengembangan berlangsung terstruktur, terukur, dan profesional.
