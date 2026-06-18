# Work Breakdown Structure (WBS)
## Koneksi Store
### Platform Toko Online Self-Hosted untuk UMKM Indonesia

---

## Document Control

| Item | Detail |
|------|--------|
| Document Name | Work Breakdown Structure (WBS) |
| Product Name | Koneksi Store |
| Version | 1.0 |
| Status | Draft Final |
| Prepared By | Sandikodev |
| Role | Product Manager |
| Organization | PT Koneksi Jaringan Indonesia (Koneksi Digital) |
| Intended Developer | Fathan Mubina |
| Development Methodology | Agile + Milestone Based Delivery |
| Technology Stack | Laravel Fullstack |
| Date | 15 Mei 2026 |

---

# 1. Purpose of This Document

Dokumen Work Breakdown Structure (WBS) memecah proyek Koneksi Store menjadi paket-paket pekerjaan yang terstruktur, terukur, dan dapat didelegasikan.

Tujuan utama dokumen ini:

- Mengubah kebutuhan bisnis menjadi tugas implementasi.
- Mempermudah estimasi waktu.
- Menentukan urutan pengerjaan.
- Menjadi dasar sprint planning.
- Memudahkan monitoring progres.
- Menjadi checklist delivery.

---

# 2. WBS Level Overview

```text
1. Project Management
2. Environment Setup
3. Authentication & Authorization
4. Database Design & Migrations
5. Storefront Development
6. Product Catalog Management
7. Shopping Cart
8. Checkout
9. Payment Gateway Integration
10. Order Management
11. Shipping Integration
12. Coupon System
13. Inventory Management
14. Customer Account
15. Reporting & Analytics
16. Store Settings
17. Notifications
18. Security & Audit
19. Testing & QA
20. Deployment
21. Documentation
22. Portfolio Preparation

```

----------

# 3. Detailed Work Breakdown Structure

----------

## 1. Project Management

### 1.1 Requirements Review

-   Study Project Brief
-   Study PRD
-   Study User Stories
-   Study Wireframes
-   Study ERD
-   Study Technical Design

### 1.2 Project Initialization

-   Create repository
-   Setup issue tracker
-   Define milestones
-   Create branch strategy

### 1.3 Progress Reporting

-   Weekly updates
-   Demo sessions
-   Review meetings

----------

## 2. Environment Setup

### 2.1 Local Development Environment

-   Install PHP
-   Install Composer
-   Install Node.js
-   Install MySQL
-   Install Redis (optional)

### 2.2 Laravel Project Setup

-   Create new Laravel project
-   Configure `.env`
-   Install dependencies
-   Configure storage link

### 2.3 Frontend Tooling

-   Configure [Tailwind CSS](https://tailwindcss.com?utm_source=chatgpt.com)
-   Configure [Alpine.js](https://alpinejs.dev?utm_source=chatgpt.com)
-   Setup Vite

### 2.4 Git Initialization

-   Initialize Git
-   Connect to [GitHub](https://github.com?utm_source=chatgpt.com)
-   Configure `.gitignore`

----------

## 3. Authentication & Authorization

### 3.1 Authentication

-   Registration
-   Login
-   Logout
-   Forgot password
-   Reset password

### 3.2 Roles & Permissions

-   Seed roles
-   Assign roles
-   Middleware protection

### 3.3 Authorization Policies

-   ProductPolicy
-   OrderPolicy
-   UserPolicy

----------

## 4. Database Design & Migrations

### 4.1 Core Tables

-   users
-   roles
-   role_user
-   addresses

### 4.2 Catalog Tables

-   categories
-   brands
-   products
-   product_images

### 4.3 Commerce Tables

-   carts
-   cart_items
-   orders
-   order_items
-   payments
-   shipments

### 4.4 Support Tables

-   coupons
-   coupon_usages
-   inventory_movements
-   settings
-   audit_logs

### 4.5 Seeders

-   RolesSeeder
-   SettingsSeeder
-   DemoDataSeeder

----------

## 5. Storefront Development

### 5.1 Layout Components

-   Header
-   Footer
-   Navigation
-   Breadcrumb

### 5.2 Homepage

-   Hero banner
-   Featured categories
-   Best-selling products

### 5.3 Catalog Pages

-   Product listing
-   Search
-   Filters
-   Pagination

### 5.4 Product Detail

-   Image gallery
-   Product info
-   Add to cart

----------

## 6. Product Catalog Management

### 6.1 Category Management

-   CRUD categories

### 6.2 Brand Management

-   CRUD brands

### 6.3 Product Management

-   CRUD products
-   Image uploads
-   SEO fields

----------

## 7. Shopping Cart

### 7.1 Cart Service

-   Add item
-   Update quantity
-   Remove item
-   Recalculate totals

### 7.2 Cart UI

-   Cart page
-   Mini cart badge

----------

## 8. Checkout

### 8.1 Address Selection

-   Saved addresses
-   New address form

### 8.2 Shipping Calculation

-   Retrieve courier options

### 8.3 Coupon Application

-   Validate and apply discounts

### 8.4 Order Creation

-   Persist order and order items

----------

## 9. Payment Gateway Integration

### 9.1 [Midtrans](https://midtrans.com?utm_source=chatgpt.com) Setup

-   Install SDK
-   Configure sandbox credentials

### 9.2 Snap Integration

-   Generate payment token
-   Display payment popup

### 9.3 Callback Endpoint

-   Verify signature
-   Update payment and order status

### 9.4 Payment Reconciliation

-   Manual sync command (optional)

----------

## 10. Order Management

### 10.1 Admin Order List

-   Filters and search

### 10.2 Order Detail

-   Timeline
-   Items
-   Payment info
-   Shipping info

### 10.3 Status Updates

-   Processing
-   Shipped
-   Delivered
-   Completed

### 10.4 Invoice Generation

-   Printable invoice

----------

## 11. Shipping Integration

### 11.1 Shipping Provider Setup

-   [RajaOngkir](https://rajaongkir.com?utm_source=chatgpt.com) or [Biteship](https://biteship.com?utm_source=chatgpt.com) configuration

### 11.2 Rate Calculation

-   Origin and destination handling

### 11.3 Tracking Management

-   Store tracking number

----------

## 12. Coupon System

### 12.1 Coupon CRUD

-   Create, update, deactivate coupons

### 12.2 Validation Rules

-   Expiry, usage limits, minimum order

### 12.3 Usage Logging

-   Record coupon usage

----------

## 13. Inventory Management

### 13.1 Stock Tracking

-   Current stock display

### 13.2 Automatic Reduction

-   Reduce stock after successful payment

### 13.3 Inventory Movements

-   Log all adjustments

### 13.4 Low Stock Alerts

-   Dashboard indicators

----------

## 14. Customer Account

### 14.1 Profile Management

-   Update personal information

### 14.2 Address Book

-   Manage multiple addresses

### 14.3 Order History

-   View past orders

----------

## 15. Reporting & Analytics

### 15.1 Sales Summary

-   Revenue and order counts

### 15.2 Best Sellers

-   Top products by quantity

### 15.3 Customer Metrics

-   New and returning customers

### 15.4 Export Reports

-   CSV/XLSX (optional)

----------

## 16. Store Settings

### 16.1 General Settings

-   Store name, logo, contact info

### 16.2 Payment Settings

-   Midtrans credentials

### 16.3 Shipping Settings

-   Provider and origin settings

### 16.4 Email Settings

-   SMTP configuration

----------

## 17. Notifications

### 17.1 Customer Notifications

-   Order confirmation
-   Payment success
-   Shipping update

### 17.2 Merchant Notifications

-   New order alerts
-   Payment alerts

----------

## 18. Security & Audit

### 18.1 Audit Logging

-   Track administrative actions

### 18.2 Security Hardening

-   Rate limiting
-   Authorization review

----------

## 19. Testing & QA

### 19.1 Unit Tests

-   Services and helpers

### 19.2 Feature Tests

-   Checkout
-   Payment callback
-   Authentication

### 19.3 UAT

-   End-to-end scenarios

### 19.4 Bug Fixing

-   Regression testing

----------

## 20. Deployment

### 20.1 Server Preparation

-   Ubuntu, Nginx, PHP-FPM

### 20.2 Application Deployment

-   Clone repository
-   Install dependencies
-   Run migrations
-   Build assets

### 20.3 Queue & Scheduler

-   Supervisor
-   Cron

### 20.4 SSL Setup

-   [Let's Encrypt](https://letsencrypt.org?utm_source=chatgpt.com)

----------

## 21. Documentation

### 21.1 Technical Documentation

-   README
-   Deployment guide

### 21.2 User Documentation

-   Admin manual
-   User manual

----------

## 22. Portfolio Preparation

### 22.1 Demo Environment

-   Live demo deployment

### 22.2 Case Study

-   Problem, solution, architecture, outcomes

### 22.3 Marketing Assets

-   Screenshots
-   Video demo

----------

# 4. Milestone Plan

Milestone

Modules Included

Milestone 1

Project Setup, Authentication, Database

Milestone 2

Storefront, Catalog Management

Milestone 3

Cart, Checkout

Milestone 4

Payment Integration

Milestone 5

Orders, Shipping, Inventory

Milestone 6

Reports, Settings, Notifications

Milestone 7

Testing, Deployment, Documentation

----------

# 5. Priority Classification

## Critical

-   Authentication
-   Products
-   Cart
-   Checkout
-   Payment
-   Orders

## Important

-   Inventory
-   Shipping
-   Reports

## Nice to Have

-   Coupons
-   Notifications
-   Export reports

----------

# 6. Definition of Complete Project

Proyek dianggap selesai ketika:

1.  Semua fitur MVP berjalan.
2.  Payment gateway berfungsi.
3.  Stok otomatis berkurang.
4.  Pengujian utama lulus.
5.  Dokumentasi lengkap.
6.  Demo online tersedia.
7.  Case study siap dipublikasikan.

----------

# 7. Final Statement

Dokumen WBS ini menerjemahkan seluruh kebutuhan bisnis dan teknis Koneksi Store ke dalam paket pekerjaan yang jelas dan terukur. Dokumen ini menjadi panduan utama bagi Fathan Mubina dalam mengimplementasikan proyek secara bertahap, serta alat bagi Product Manager untuk memantau progres, mengelola risiko, dan memastikan kualitas delivery sesuai standar profesional Agensi Koneksi Digital.
