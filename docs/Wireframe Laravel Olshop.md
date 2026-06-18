# Wireframe Document
## Koneksi Store
### Platform Toko Online Self-Hosted untuk UMKM Indonesia

---

## Document Control

| Item | Detail |
|------|--------|
| Document Name | Wireframe Document |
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

# 1. Purpose of This Document

Dokumen ini berisi rancangan wireframe konseptual untuk seluruh halaman utama Koneksi Store, baik sisi pelanggan (storefront) maupun sisi administrator (back office).

Wireframe digunakan untuk:
- Menyelaraskan pemahaman antar stakeholder.
- Menentukan struktur layout.
- Menjadi acuan implementasi Blade templates.
- Menjadi dasar UI/UX design.
- Menjadi referensi pembuatan komponen frontend.

Dokumen ini berfokus pada:
- Struktur informasi.
- Penempatan komponen.
- Alur interaksi.
- Prioritas konten.

---

# 2. Design Principles

1. Mobile-first responsive design.
2. Clean and minimal interface.
3. Fast loading pages.
4. Accessible navigation.
5. Conversion-oriented layout.
6. Reusable components.
7. White-label customization.

---

# 3. Global Layout Components

## Storefront Components
- Header
- Top Announcement Bar
- Search Bar
- Navigation Menu
- Breadcrumb
- Sidebar Filters
- Product Grid
- Pagination
- Footer

## Admin Components
- Sidebar Navigation
- Top Navbar
- Breadcrumb
- Statistics Cards
- Tables
- Forms
- Charts
- Notifications

---

# 4. Storefront Wireframes

---

## 4.1 Homepage

### Purpose
Menampilkan identitas toko dan produk unggulan.

### Layout Structure

```text
+--------------------------------------------------+
| Announcement Bar                                 |
+--------------------------------------------------+
| Logo | Search Bar | Cart | Account               |
+--------------------------------------------------+
| Navigation Menu                                  |
+--------------------------------------------------+
| Hero Banner                                      |
| [Promo Text] [CTA Button]                        |
+--------------------------------------------------+
| Featured Categories                              |
+--------------------------------------------------+
| Best Selling Products Grid                       |
+--------------------------------------------------+
| Promotional Banner                               |
+--------------------------------------------------+
| New Arrivals                                     |
+--------------------------------------------------+
| Testimonials                                     |
+--------------------------------------------------+
| Newsletter Subscription                          |
+--------------------------------------------------+
| Footer                                           |
+--------------------------------------------------+

```

### Components

-   Store logo
-   Search input
-   Cart icon with badge
-   Login/Register links
-   Category cards
-   Product cards
-   CTA buttons

----------

## 4.2 Product Listing Page

```text
+--------------------------------------------------+
| Header                                           |
+--------------------------------------------------+
| Breadcrumb                                       |
+--------------------------------------------------+
| Sidebar Filters | Product Grid                   |
| - Category      | [Product Card]                 |
| - Brand         | [Product Card]                 |
| - Price Range   | [Product Card]                 |
| - Stock Status  | [Product Card]                 |
+--------------------------------------------------+
| Pagination                                        |
+--------------------------------------------------+

```

### Filters

-   Categories
-   Brands
-   Minimum and maximum price
-   In stock only
-   Sort options

----------

## 4.3 Product Card Component

```text
+----------------------+
| Product Image        |
| Discount Badge       |
+----------------------+
| Product Name         |
| Price                |
| Rating (future)      |
| Stock Indicator      |
| Add to Cart Button   |
+----------------------+

```

----------

## 4.4 Product Detail Page

```text
+--------------------------------------------------+
| Breadcrumb                                       |
+--------------------------------------------------+
| Gallery         | Product Information            |
| Main Image      | Name                           |
| Thumbnail List  | SKU                            |
|                 | Price                          |
|                 | Stock                          |
|                 | Quantity Selector              |
|                 | Add to Cart                    |
|                 | Buy Now                        |
+--------------------------------------------------+
| Description Tabs                                 |
| - Description                                    |
| - Specifications                                 |
+--------------------------------------------------+
| Related Products                                 |
+--------------------------------------------------+

```

----------

## 4.5 Shopping Cart Page

```text
+--------------------------------------------------+
| Cart Items Table                                 |
| Product | Qty | Price | Subtotal | Remove        |
+--------------------------------------------------+
| Coupon Input                                     |
+--------------------------------------------------+
| Cart Summary                                     |
| Subtotal                                         |
| Discount                                         |
| Estimated Shipping                               |
| Total                                            |
| Proceed to Checkout                              |
+--------------------------------------------------+

```

----------

## 4.6 Checkout Page

```text
+--------------------------------------------------+
| Shipping Address Form                            |
+--------------------------------------------------+
| Courier Selection                                |
+--------------------------------------------------+
| Payment Method Info                              |
+--------------------------------------------------+
| Order Summary                                    |
+--------------------------------------------------+
| Place Order Button                               |
+--------------------------------------------------+

```

### Fields

-   Recipient name
-   Phone number
-   Province/city
-   Address detail
-   Postal code

----------

## 4.7 Payment Page

```text
+--------------------------------------------------+
| Order Information                                |
+--------------------------------------------------+
| Midtrans Snap Payment Widget                     |
+--------------------------------------------------+

```

----------

## 4.8 Order Success Page

```text
+--------------------------------------------------+
| Success Icon                                     |
| Thank You Message                                |
| Order Number                                     |
| Payment Status                                   |
| View Order Details                               |
+--------------------------------------------------+

```

----------

## 4.9 Customer Dashboard

```text
+--------------------------------------------------+
| Sidebar Account Menu                             |
| - Profile                                        |
| - Addresses                                      |
| - Orders                                         |
| - Logout                                         |
+--------------------------------------------------+
| Main Content                                     |
+--------------------------------------------------+

```

----------

# 5. Admin Panel Wireframes

----------

## 5.1 Admin Dashboard

```text
+--------------------------------------------------+
| Sidebar Navigation                               |
+--------------------------------------------------+
| Top Navbar                                       |
+--------------------------------------------------+
| KPI Cards                                        |
| Revenue | Orders | Customers | Low Stock         |
+--------------------------------------------------+
| Sales Chart                                      |
+--------------------------------------------------+
| Recent Orders                                    |
+--------------------------------------------------+
| Low Stock Products                               |
+--------------------------------------------------+

```

----------

## 5.2 Product Management Page

```text
+--------------------------------------------------+
| Header + Add Product Button                      |
+--------------------------------------------------+
| Filters/Search                                   |
+--------------------------------------------------+
| Products Table                                   |
| Image | Name | SKU | Price | Stock | Status      |
| Actions: Edit | Delete                           |
+--------------------------------------------------+

```

----------

## 5.3 Product Form

```text
+--------------------------------------------------+
| Basic Information                                |
| Name                                             |
| Slug                                             |
| SKU                                              |
| Description                                      |
+--------------------------------------------------+
| Pricing                                          |
| Price                                            |
| Compare At Price                                 |
+--------------------------------------------------+
| Inventory                                        |
| Stock Quantity                                   |
| Low Stock Threshold                              |
+--------------------------------------------------+
| Shipping                                         |
| Weight                                           |
+--------------------------------------------------+
| Images Upload                                    |
+--------------------------------------------------+
| Publish Settings                                 |
+--------------------------------------------------+
| Save Button                                      |
+--------------------------------------------------+

```

----------

## 5.4 Category Management

```text
+--------------------------------------------------+
| Categories Table                                 |
| Name | Slug | Parent Category | Status           |
+--------------------------------------------------+

```

----------

## 5.5 Orders Management

```text
+--------------------------------------------------+
| Orders Table                                     |
| Order No | Customer | Total | Payment | Status   |
+--------------------------------------------------+
| Order Detail                                     |
| Timeline                                         |
| Items                                            |
| Payment Info                                     |
| Shipping Info                                    |
+--------------------------------------------------+

```

----------

## 5.6 Customer Management

```text
+--------------------------------------------------+
| Customers Table                                  |
| Name | Email | Phone | Total Orders              |
+--------------------------------------------------+

```

----------

## 5.7 Coupon Management

```text
+--------------------------------------------------+
| Coupons Table                                    |
| Code | Type | Value | Usage | Expiry             |
+--------------------------------------------------+

```

----------

## 5.8 Reports Page

```text
+--------------------------------------------------+
| Date Range Filter                                |
+--------------------------------------------------+
| KPI Cards                                        |
+--------------------------------------------------+
| Charts                                           |
+--------------------------------------------------+
| Export Buttons                                   |
+--------------------------------------------------+

```

----------

## 5.9 Settings Page

```text
+--------------------------------------------------+
| Tabs                                             |
| General | Payment | Shipping | Email             |
+--------------------------------------------------+
| Configuration Forms                              |
+--------------------------------------------------+

```

----------

# 6. Navigation Structure

## Storefront Navigation

-   Home
-   Shop
-   Categories
-   Promotions
-   Track Order
-   Login

## Admin Navigation

-   Dashboard
-   Products
-   Categories
-   Orders
-   Customers
-   Coupons
-   Reports
-   Settings

----------

# 7. Responsive Behavior

## Mobile

-   Collapsible menu
-   Bottom sticky cart button
-   Single-column forms

## Tablet

-   Two-column layout where appropriate

## Desktop

-   Full sidebar and multi-column layout

----------

# 8. Reusable UI Components

-   ProductCard
-   PriceBadge
-   StatusBadge
-   Pagination
-   Breadcrumb
-   DataTable
-   Modal
-   Drawer
-   Toast Notification
-   Confirm Dialog

----------

# 9. Design Tokens (Conceptual)

-   Primary Color: Brand-defined
-   Border Radius: 12px
-   Spacing Scale: 4px system
-   Typography: Inter / System Fonts

----------

# 10. Accessibility Considerations

-   Keyboard navigation
-   ARIA labels
-   Focus indicators
-   Sufficient contrast
-   Responsive touch targets

----------

# 11. Future UI Enhancements

-   Dark mode
-   Product reviews
-   Wishlist
-   Recently viewed products
-   Live search suggestions

----------

# 12. Final Statement

Dokumen Wireframe ini menjadi panduan struktur antarmuka untuk Koneksi Store. Implementasi visual akhir dapat disesuaikan dengan identitas brand masing-masing klien, namun tata letak, komponen, dan alur interaksi harus mengikuti rancangan ini agar pengalaman pengguna tetap konsisten, efisien, dan siap digunakan secara komersial.
