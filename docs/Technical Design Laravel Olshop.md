# Technical Design Document (TDD)
## Koneksi Store
### Platform Toko Online Self-Hosted untuk UMKM Indonesia

---

## Document Control

| Item | Detail |
|------|--------|
| Document Name | Technical Design Document (TDD) |
| Product Name | Koneksi Store |
| Version | 1.0 |
| Status | Draft Final |
| Prepared By | Sandikodev |
| Role | Product Manager |
| Organization | PT Koneksi Jaringan Indonesia (Koneksi Digital) |
| Intended Developer | Fathan Mubina |
| Primary Stack | Laravel Fullstack |
| Deployment Target | VPS Ubuntu / Cloud Hosting |
| Date | 15 Mei 2026 |

---

# 1. Purpose of This Document

Dokumen ini menjelaskan desain teknis dan arsitektur sistem Koneksi Store secara menyeluruh, meliputi:

- Arsitektur aplikasi
- Struktur backend
- Struktur frontend
- Database architecture
- Payment integration
- Shipping integration
- Security architecture
- Deployment strategy
- Scalability considerations
- Coding standards
- Infrastructure requirements

Dokumen ini menjadi referensi utama engineering selama proses implementasi.

---

# 2. Technical Objectives

## Primary Objectives

1. Membangun platform e-commerce modular.
2. Mendukung deployment self-hosted.
3. Mendukung integrasi payment gateway Indonesia.
4. Menjaga maintainability kode.
5. Mendukung scalability jangka panjang.

## Engineering Goals

- Clean architecture
- Modular services
- Separation of concerns
- Reusable components
- Extensible codebase
- Queue-ready architecture

---

# 3. High-Level Architecture

```text
+--------------------------------------------------+
|                  Client Browser                  |
+--------------------------------------------------+
                    ↓ HTTPS
+--------------------------------------------------+
|                    Nginx                         |
+--------------------------------------------------+
                    ↓
+--------------------------------------------------+
|                 Laravel App                      |
|--------------------------------------------------|
| Controllers                                      |
| Services                                         |
| Repositories                                     |
| Policies                                         |
| Jobs                                             |
| Events                                           |
| Notifications                                    |
+--------------------------------------------------+
        ↓                ↓               ↓
+---------------+ +---------------+ +--------------+
|    MySQL      | |     Redis     | |   Midtrans   |
+---------------+ +---------------+ +--------------+
                                      ↓
                                RajaOngkir/Biteship

```

----------

# 4. System Architecture Style

## Architecture Pattern

Menggunakan pendekatan:

-   MVC (Laravel default)
-   Service Layer
-   Repository Pattern (opsional)
-   Event-driven integrations
-   Queue-based asynchronous processing

----------

# 5. Technology Stack

## Backend

-   Laravel
-   PHP 8.3+
-   Laravel Queue
-   Laravel Notifications
-   Laravel Policies
-   Laravel Events

----------

## Frontend

-   Blade Templates
-   [Tailwind CSS](https://tailwindcss.com?utm_source=chatgpt.com)
-   [Alpine.js](https://alpinejs.dev?utm_source=chatgpt.com)

----------

## Database

-   MySQL atau
-   MariaDB 10.6+

----------

## Cache & Queue

-   Redis

----------

## Web Server

-   Nginx

----------

## Process Manager

-   Supervisor

----------

## Payment Gateway

-   [Midtrans](https://midtrans.com?utm_source=chatgpt.com)

----------

## Shipping API

-   [RajaOngkir](https://rajaongkir.com?utm_source=chatgpt.com) atau
-   [Biteship](https://biteship.com?utm_source=chatgpt.com)

----------

# 6. Application Layers

## Presentation Layer

### Responsibilities

-   Rendering views
-   Form validation
-   UI interaction
-   HTTP responses

### Components

-   Blade
-   Components
-   Layouts
-   Alpine.js interactions

----------

## Application Layer

### Responsibilities

-   Business logic orchestration
-   Transaction handling
-   Service coordination

### Components

-   Services
-   Actions
-   Use Cases

----------

## Domain Layer

### Responsibilities

-   Business rules
-   Domain validation
-   State transitions

### Components

-   Entities
-   Policies
-   DTOs
-   Domain Services

----------

## Infrastructure Layer

### Responsibilities

-   Database access
-   External APIs
-   Queues
-   File storage

----------

# 7. Suggested Project Structure

```text
app/
├── Actions/
├── Console/
├── DTOs/
├── Enums/
├── Events/
├── Exceptions/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   ├── Requests/
│   └── Resources/
├── Jobs/
├── Listeners/
├── Models/
├── Notifications/
├── Policies/
├── Providers/
├── Repositories/
├── Services/
├── Support/
└── Traits/

```

----------

# 8. Module Breakdown

## Core Modules

1.  Authentication
2.  Product Catalog
3.  Cart
4.  Checkout
5.  Payment
6.  Orders
7.  Shipping
8.  Inventory
9.  Coupons
10.  Reporting
11.  Settings

----------

# 9. Authentication Design

## Authentication Flow

```text
User → Login Form → Auth Controller → Laravel Auth
         ↓
      Session Created
         ↓
   Redirect Dashboard

```

## Features

-   Session-based auth
-   Password hashing
-   CSRF protection
-   Role-based access

----------

# 10. Authorization Strategy

## Laravel Policies

Digunakan untuk:

-   ProductPolicy
-   OrderPolicy
-   CouponPolicy
-   UserPolicy

----------

# 11. Product Catalog Architecture

## Product Service Responsibilities

-   CRUD products
-   Slug generation
-   SKU validation
-   Product image handling
-   Stock management
-   SEO metadata

----------

# 12. Shopping Cart Design

## Guest Cart

-   Session-based cart.

## Authenticated Cart

-   Database-persisted cart.

## Cart Merge Strategy

Saat login:

-   Session cart digabung ke user cart.

----------

# 13. Checkout Architecture

## Checkout Flow

```text
Cart Validation
    ↓
Address Validation
    ↓
Shipping Calculation
    ↓
Coupon Validation
    ↓
Order Creation
    ↓
Payment Token Generation
    ↓
Redirect to Midtrans

```

----------

# 14. Payment Integration Design

## Midtrans Integration Strategy

Menggunakan:

-   Snap API
-   Server-side callback

----------

## Payment Flow

```text
Customer Checkout
       ↓
Generate Snap Token
       ↓
Midtrans Payment Popup
       ↓
Customer Pays
       ↓
Midtrans Callback
       ↓
Webhook Verification
       ↓
Payment Status Updated
       ↓
Order Updated
       ↓
Inventory Reduced

```

----------

## Callback Validation

Validasi:

-   Signature key
-   Order ID
-   Gross amount
-   Transaction status

----------

# 15. Order Processing Design

## Order Status State Machine

```text
draft
  ↓
pending_payment
  ↓
paid
  ↓
processing
  ↓
shipped
  ↓
delivered
  ↓
completed

```

### Exceptional States

-   cancelled
-   expired
-   refunded

----------

# 16. Inventory Architecture

## Inventory Reduction Strategy

Stok dikurangi:

-   Setelah payment settlement sukses.

Bukan:

-   Saat cart dibuat.

----------

## Inventory Movement Logging

Setiap perubahan stok dicatat pada:

-   inventory_movements

----------

# 17. Shipping Architecture

## Shipping Flow

```text
Customer Selects Address
        ↓
Courier API Request
        ↓
Shipping Options Returned
        ↓
Customer Selects Service
        ↓
Shipping Stored in Order

```

----------

# 18. Coupon Architecture

## Coupon Types

### Percentage

Contoh:

-   10% off

### Fixed

Contoh:

-   Rp50.000 off

----------

## Coupon Validation

-   Expiry check
-   Usage limit
-   Minimum order
-   Active status

----------

# 19. Reporting Architecture

## Metrics

-   Revenue
-   Orders
-   Best sellers
-   Customer growth
-   Low stock products

----------

## Query Strategy

Gunakan:

-   Aggregation queries
-   Indexes
-   Cached reports (future)

----------

# 20. File Storage Strategy

## Storage Disk

-   local
-   public

## Stored Assets

-   Product images
-   Store logo
-   Banners

----------

# 21. Notification Architecture

## Notification Channels

-   Email
-   Database notifications

### Future

-   WhatsApp
-   Telegram

----------

# 22. Queue Architecture

## Queueable Jobs

-   Send emails
-   Generate reports
-   Payment reconciliation
-   Image optimization

----------

# 23. Security Architecture

## Security Controls

### Authentication

-   Password hashing
-   Session regeneration

### Authorization

-   Policies
-   Middleware

### HTTP Security

-   CSRF protection
-   XSS sanitization
-   Validation layer

### Payment Security

-   Callback verification
-   Environment separation

----------

# 24. Validation Strategy

## Validation Layers

### Request Validation

-   Laravel Form Requests

### Business Validation

-   Service layer validation

----------

# 25. Error Handling Strategy

## Exception Handling

Custom exceptions:

-   PaymentException
-   InventoryException
-   CouponException
-   ShippingException

----------

# 26. Logging Strategy

## Log Channels

-   application.log
-   payment.log
-   queue.log

----------

# 27. API Design Considerations

## Internal API Standards

-   RESTful naming
-   JSON responses
-   Consistent error structure

----------

# 28. SEO Considerations

## Product SEO

-   Meta title
-   Meta description
-   Slugs
-   Structured URLs

----------

# 29. Performance Optimization

## Strategies

-   Eager loading
-   Database indexing
-   Query optimization
-   Lazy image loading
-   Redis caching

----------

# 30. Scalability Considerations

## Future Scalability

-   Queue workers
-   Horizontal scaling
-   CDN support
-   External object storage

----------

# 31. Deployment Architecture

## Recommended Infrastructure

```text
Ubuntu VPS
   ↓
Nginx
   ↓
PHP-FPM
   ↓
Laravel
   ↓
MySQL
   ↓
Redis

```

----------

# 32. Deployment Requirements

## Minimum VPS

Component

Minimum

CPU

2 Core

RAM

2 GB

Storage

40 GB SSD

OS

Ubuntu 22.04

----------

# 33. Environment Variables

## Required ENV

```env
APP_NAME=
APP_ENV=
APP_KEY=
APP_URL=

DB_CONNECTION=
DB_HOST=
DB_PORT=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=

RAJAONGKIR_API_KEY=

MAIL_MAILER=
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=

```

----------

# 34. CI/CD Recommendations

## Suggested Pipeline

```text
Git Push
   ↓
GitHub Actions
   ↓
Run Tests
   ↓
Build Assets
   ↓
Deploy to VPS

```

----------

# 35. Testing Strategy

## Test Types

### Unit Tests

-   Services
-   Helpers

### Feature Tests

-   Checkout
-   Payment callback
-   Authentication

### Integration Tests

-   Midtrans API
-   Shipping API

----------

# 36. Monitoring Recommendations

## Metrics

-   Queue failures
-   Payment failures
-   Error rate
-   Response times

----------

# 37. Backup Strategy

## Database

-   Daily backups

## Uploaded Files

-   Weekly backups

----------

# 38. Coding Standards

## PHP Standards

-   PSR-12

## Naming

-   PascalCase for classes
-   camelCase for methods
-   snake_case for DB columns

----------

# 39. Git Workflow

## Branching Strategy

```text
main
develop
feature/*
hotfix/*

```

----------

# 40. Recommended Packages

## Laravel Ecosystem

### Admin

-   [Filament](https://filamentphp.com?utm_source=chatgpt.com) (optional)

### Media

-   [Spatie Laravel Media Library](https://spatie.be/open-source/laravel-medialibrary?utm_source=chatgpt.com)

### Permissions

-   [Spatie Laravel Permission](https://spatie.be/open-source/laravel-permission?utm_source=chatgpt.com)

### Backup

-   [Spatie Laravel Backup](https://spatie.be/open-source/laravel-backup?utm_source=chatgpt.com)

----------

# 41. Future Architecture Enhancements

-   Microservices
-   Multi-tenant SaaS
-   Event sourcing
-   GraphQL API
-   Mobile API Gateway

----------

# 42. Final Statement

Dokumen Technical Design ini menjadi acuan engineering utama dalam pembangunan Koneksi Store. Seluruh implementasi backend, frontend, integrasi API, deployment, keamanan, dan optimisasi harus mengikuti rancangan ini agar sistem tetap maintainable, scalable, dan siap digunakan sebagai produk komersial profesional untuk UMKM Indonesia.
