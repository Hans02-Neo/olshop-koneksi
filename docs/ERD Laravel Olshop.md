# Entity Relationship Diagram (ERD) Document
## Koneksi Store
### Platform Toko Online Self-Hosted untuk UMKM Indonesia

---

## Document Control

| Item | Detail |
|------|--------|
| Document Name | Entity Relationship Diagram (ERD) Document |
| Product Name | Koneksi Store |
| Version | 1.0 |
| Status | Draft Final |
| Prepared By | Sandikodev |
| Role | Product Manager |
| Organization | PT Koneksi Jaringan Indonesia (Koneksi Digital) |
| Intended Developer | Fathan Mubina |
| Technology Stack | Laravel Fullstack |
| Database Engine | MySQL 8+ / MariaDB 10.6+ |
| Date | 15 Mei 2026 |

---

# 1. Purpose of This Document

Dokumen ini mendeskripsikan desain basis data relasional untuk Koneksi Store. ERD menjadi fondasi utama dalam perancangan:

- Database migrations.
- Model Eloquent.
- Relasi antar entitas.
- Validasi integritas data.
- Query dan reporting.
- Strategi indexing.

Desain database ini berfokus pada:
- Normalisasi yang baik.
- Skalabilitas.
- Konsistensi transaksi.
- Kemudahan maintenance.
- Kompatibilitas dengan Laravel.

---

# 2. Design Principles

1. Single-store architecture.
2. Multi-role user support.
3. Soft delete support.
4. Auditability.
5. Referential integrity.
6. Reporting-friendly schema.
7. Future extensibility.

---

# 3. Core Business Domains

1. Identity & Access
2. Customer Management
3. Product Catalog
4. Shopping Cart
5. Order Management
6. Payment Processing
7. Shipping
8. Promotions
9. Reporting
10. Store Configuration
11. Audit Logging

---

# 4. High-Level Entity Map

```text
users ──────< addresses
  │
  ├──────< carts ──────< cart_items >────── products
  │
  ├──────< orders ─────< order_items >───── products
  │               │
  │               ├────< payments
  │               ├────< shipments
  │               └────< order_status_histories
  │
  └──────< coupon_usages >──── coupons

categories ─────< products
brands ─────────< products
products ───────< product_images
products ───────< inventory_movements

roles >────── role_user <────── users

settings
audit_logs

```

----------

# 5. Identity & Access Management

## users

Menyimpan seluruh akun sistem.

### Columns

-   id (bigint, PK)
-   name
-   email (unique)
-   email_verified_at
-   password
-   phone
-   avatar
-   is_active
-   last_login_at
-   remember_token
-   created_at
-   updated_at
-   deleted_at

----------

## roles

### Columns

-   id
-   name
-   slug
-   description

### Seed Data

-   super-admin
-   admin
-   merchant
-   customer

----------

## role_user

Pivot table many-to-many.

### Columns

-   user_id
-   role_id

----------

# 6. Customer Addresses

## addresses

### Columns

-   id
-   user_id
-   label
-   recipient_name
-   phone
-   province
-   city
-   district
-   subdistrict
-   postal_code
-   address_line
-   latitude
-   longitude
-   is_default

----------

# 7. Product Catalog

## categories

### Columns

-   id
-   parent_id (nullable)
-   name
-   slug
-   description
-   image
-   is_active
-   sort_order

----------

## brands

### Columns

-   id
-   name
-   slug
-   logo
-   description
-   is_active

----------

## products

### Columns

-   id
-   category_id
-   brand_id (nullable)
-   name
-   slug
-   sku (unique)
-   short_description
-   description
-   price
-   compare_at_price
-   cost_price
-   stock_quantity
-   low_stock_threshold
-   weight_grams
-   dimensions_json
-   is_active
-   is_featured
-   meta_title
-   meta_description
-   created_at
-   updated_at
-   deleted_at

----------

## product_images

### Columns

-   id
-   product_id
-   path
-   alt_text
-   sort_order
-   is_primary

----------

# 8. Shopping Cart

## carts

### Columns

-   id
-   user_id
-   session_id
-   expires_at

----------

## cart_items

### Columns

-   id
-   cart_id
-   product_id
-   quantity
-   unit_price
-   subtotal

----------

# 9. Order Management

## orders

### Columns

-   id
    
-   order_number (unique)
    
-   user_id
    
-   address_id
    
-   coupon_id (nullable)
    
-   subtotal
    
-   discount_total
    
-   shipping_total
    
-   tax_total
    
-   grand_total
    
-   total_weight_grams
    
-   currency (default IDR)
    
-   payment_status
    
-   order_status
    
-   fulfillment_status
    
-   customer_notes
    
-   internal_notes
    
-   placed_at
    
-   paid_at
    
-   shipped_at
    
-   delivered_at
    
-   completed_at
    
-   cancelled_at
    

----------

## order_items

### Columns

-   id
-   order_id
-   product_id
-   product_snapshot_json
-   sku
-   product_name
-   quantity
-   unit_price
-   discount_amount
-   subtotal
-   total_weight_grams

----------

## order_status_histories

### Columns

-   id
-   order_id
-   old_status
-   new_status
-   notes
-   changed_by
-   changed_at

----------

# 10. Payment Domain

## payments

### Columns

-   id
-   order_id
-   provider
-   provider_transaction_id
-   provider_order_id
-   payment_method
-   payment_channel
-   amount
-   currency
-   status
-   raw_payload_json
-   paid_at
-   expired_at

----------

# 11. Shipping Domain

## shipments

### Columns

-   id
-   order_id
-   courier
-   service
-   etd
-   tracking_number
-   tracking_url
-   shipping_cost
-   status
-   shipped_at
-   delivered_at

----------

# 12. Promotions

## coupons

### Columns

-   id
-   code (unique)
-   type (percentage/fixed)
-   value
-   minimum_order
-   maximum_discount
-   usage_limit
-   used_count
-   starts_at
-   expires_at
-   is_active

----------

## coupon_usages

### Columns

-   id
-   coupon_id
-   user_id
-   order_id
-   used_at

----------

# 13. Inventory Management

## inventory_movements

### Columns

-   id
-   product_id
-   type (in/out/adjustment)
-   quantity
-   reference_type
-   reference_id
-   notes
-   created_by

----------

# 14. Store Settings

## settings

### Columns

-   id
-   key (unique)
-   value (longtext)
-   type
-   group_name
-   description
-   is_public

----------

# 15. Audit Logging

## audit_logs

### Columns

-   id
-   user_id
-   action
-   auditable_type
-   auditable_id
-   old_values_json
-   new_values_json
-   ip_address
-   user_agent
-   created_at

----------

# 16. Optional Content Tables

## pages

## banners

## testimonials

## newsletters

(Tables ini opsional untuk CMS dan marketing.)

----------

# 17. Relationship Summary

## One-to-Many

-   users → addresses
-   users → orders
-   categories → products
-   brands → products
-   products → product_images
-   orders → order_items
-   orders → payments
-   orders → shipments

## Many-to-Many

-   users ↔ roles
-   users ↔ coupons (through coupon_usages)

## Self-Referencing

-   categories.parent_id → categories.id

----------

# 18. Suggested Indexes

## products

-   sku
-   slug
-   category_id
-   is_active
-   is_featured

## orders

-   order_number
-   user_id
-   payment_status
-   order_status
-   placed_at

## payments

-   provider_transaction_id
-   status

## coupons

-   code

----------

# 19. Order Status Enumeration

-   draft
-   pending_payment
-   paid
-   processing
-   shipped
-   delivered
-   completed
-   cancelled
-   expired
-   refunded

----------

# 20. Payment Status Enumeration

-   pending
-   paid
-   failed
-   expired
-   refunded

----------

# 21. Inventory Movement Types

-   in
-   out
-   adjustment

----------

# 22. Data Retention Strategy

-   Soft deletes untuk data penting.
-   Snapshot data produk di order_items.
-   Audit logs tidak dihapus.
-   Payment payload disimpan untuk debugging.

----------

# 23. Future Schema Extensions

-   product_variants
-   attributes
-   reviews
-   wishlists
-   multi-store
-   subscriptions
-   digital downloads

----------

# 24. Recommended Migration Order

1.  users
2.  roles
3.  role_user
4.  addresses
5.  categories
6.  brands
7.  products
8.  product_images
9.  carts
10.  cart_items
11.  coupons
12.  orders
13.  order_items
14.  payments
15.  shipments
16.  inventory_movements
17.  settings
18.  audit_logs

----------

# 25. Mermaid ER Diagram (Simplified)

```mermaid
erDiagram
    USERS ||--o{ ADDRESSES : has
    USERS ||--o{ ORDERS : places
    USERS ||--o{ CARTS : owns

    CATEGORIES ||--o{ PRODUCTS : contains
    BRANDS ||--o{ PRODUCTS : brands

    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    PRODUCTS ||--o{ ORDER_ITEMS : sold_as
    PRODUCTS ||--o{ CART_ITEMS : added_to
    PRODUCTS ||--o{ INVENTORY_MOVEMENTS : tracked_by

    CARTS ||--o{ CART_ITEMS : contains

    ORDERS ||--o{ ORDER_ITEMS : contains
    ORDERS ||--o{ PAYMENTS : paid_by
    ORDERS ||--o{ SHIPMENTS : shipped_by
    ORDERS ||--o{ ORDER_STATUS_HISTORIES : tracks

    COUPONS ||--o{ ORDERS : applied_to
    COUPONS ||--o{ COUPON_USAGES : used_in

    USERS ||--o{ COUPON_USAGES : consumes

```

----------

# 26. Final Statement

Dokumen ERD ini menjadi landasan struktural seluruh sistem Koneksi Store. Semua migration, model Eloquent, relasi, service layer, dan query reporting harus mengacu pada desain ini agar sistem tetap konsisten, scalable, dan siap digunakan sebagai produk komersial untuk UMKM Indonesia.
