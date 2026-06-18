<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $adminRole = Role::where('slug', 'admin')->first();
        $admin = User::updateOrCreate(
            ['email' => 'admin@koneksistore.id'],
            [
                'name'     => 'Admin Koneksi',
                'password' => Hash::make('password'),
            ]
        );
        if ($adminRole && !$admin->roles()->where('slug', 'admin')->exists()) {
            $admin->roles()->attach($adminRole->id);
        }

        // Demo customer
        $customerRole = Role::where('slug', 'customer')->first();
        $customer = User::updateOrCreate(
            ['email' => 'customer@koneksistore.id'],
            [
                'name'     => 'Demo Customer',
                'password' => Hash::make('password'),
            ]
        );
        if ($customerRole && !$customer->roles()->where('slug', 'customer')->exists()) {
            $customer->roles()->attach($customerRole->id);
        }

        // Categories
        $categories = [
            ['name' => 'Makanan & Snack',   'slug' => 'makanan-snack',   'sort_order' => 1],
            ['name' => 'Fashion & Pakaian',  'slug' => 'fashion-pakaian', 'sort_order' => 2],
            ['name' => 'Elektronik',         'slug' => 'elektronik',      'sort_order' => 3],
            ['name' => 'Kosmetik',           'slug' => 'kosmetik',        'sort_order' => 4],
            ['name' => 'Aksesoris',          'slug' => 'aksesoris',       'sort_order' => 5],
            ['name' => 'Perlengkapan Rumah', 'slug' => 'perlengkapan-rumah', 'sort_order' => 6],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }

        // Brands
        $brands = [
            ['name' => 'Koneksi Brand',  'slug' => 'koneksi-brand'],
            ['name' => 'Lokal Pride',    'slug' => 'lokal-pride'],
            ['name' => 'Nusantara Co.',  'slug' => 'nusantara-co'],
        ];

        $brandModels = [];
        foreach ($brands as $brand) {
            $brandModels[$brand['slug']] = Brand::updateOrCreate(
                ['slug' => $brand['slug']],
                array_merge($brand, ['is_active' => true])
            );
        }

        // Demo products
        $products = [
            [
                'name'             => 'Keripik Singkong Premium',
                'slug'             => 'keripik-singkong-premium',
                'sku'              => 'KSP-001',
                'category_slug'    => 'makanan-snack',
                'brand_slug'       => 'koneksi-brand',
                'short_description' => 'Keripik singkong renyah dengan berbagai rasa pilihan',
                'description'      => 'Keripik singkong premium dibuat dari singkong pilihan terbaik. Renyah, gurih, dan tersedia dalam berbagai rasa: original, pedas, keju, dan balado.',
                'price'            => 25000,
                'compare_at_price' => 35000,
                'stock_quantity'   => 100,
                'weight_grams'     => 250,
                'is_active'        => true,
                'is_featured'      => true,
            ],
            [
                'name'             => 'Kaos Polos Cotton Combed 30s',
                'slug'             => 'kaos-polos-cotton-combed-30s',
                'sku'              => 'KPC-001',
                'category_slug'    => 'fashion-pakaian',
                'brand_slug'       => 'lokal-pride',
                'short_description' => 'Kaos polos berkualitas tinggi bahan cotton combed 30s',
                'description'      => 'Kaos polos premium berbahan cotton combed 30s yang lembut dan nyaman dipakai. Tersedia dalam berbagai warna dan ukuran S, M, L, XL, XXL.',
                'price'            => 75000,
                'compare_at_price' => 100000,
                'stock_quantity'   => 50,
                'weight_grams'     => 200,
                'is_active'        => true,
                'is_featured'      => true,
            ],
            [
                'name'             => 'Powerbank 10000mAh Fast Charge',
                'slug'             => 'powerbank-10000mah-fast-charge',
                'sku'              => 'PB-001',
                'category_slug'    => 'elektronik',
                'brand_slug'       => 'koneksi-brand',
                'short_description' => 'Powerbank kapasitas 10000mAh dengan teknologi fast charge',
                'description'      => 'Powerbank dengan kapasitas 10000mAh yang cukup untuk mengisi baterai smartphone 2-3 kali. Dilengkapi teknologi fast charge 18W dan dual USB output.',
                'price'            => 150000,
                'compare_at_price' => 200000,
                'stock_quantity'   => 30,
                'weight_grams'     => 350,
                'is_active'        => true,
                'is_featured'      => true,
            ],
            [
                'name'             => 'Serum Wajah Vitamin C',
                'slug'             => 'serum-wajah-vitamin-c',
                'sku'              => 'SWC-001',
                'category_slug'    => 'kosmetik',
                'brand_slug'       => 'nusantara-co',
                'short_description' => 'Serum wajah vitamin C mencerahkan dan anti aging',
                'description'      => 'Serum wajah dengan kandungan Vitamin C 20% yang efektif mencerahkan kulit, mengurangi bekas jerawat, dan mencegah penuaan dini. Cocok untuk semua jenis kulit.',
                'price'            => 89000,
                'compare_at_price' => 120000,
                'stock_quantity'   => 75,
                'weight_grams'     => 100,
                'is_active'        => true,
                'is_featured'      => true,
            ],
            [
                'name'             => 'Tote Bag Canvas Custom',
                'slug'             => 'tote-bag-canvas-custom',
                'sku'              => 'TBC-001',
                'category_slug'    => 'aksesoris',
                'brand_slug'       => 'lokal-pride',
                'short_description' => 'Tote bag canvas ramah lingkungan, bisa custom desain',
                'description'      => 'Tote bag berbahan canvas tebal yang ramah lingkungan. Bisa digunaakn sebagai tas belanja, tas kuliah, atau tas kerja. Tersedia dalam berbagai desain.',
                'price'            => 45000,
                'compare_at_price' => null,
                'stock_quantity'   => 60,
                'weight_grams'     => 300,
                'is_active'        => true,
                'is_featured'      => false,
            ],
            [
                'name'             => 'Tumbler Stainless 500ml',
                'slug'             => 'tumbler-stainless-500ml',
                'sku'              => 'TS-001',
                'category_slug'    => 'perlengkapan-rumah',
                'brand_slug'       => 'nusantara-co',
                'short_description' => 'Tumbler stainless steel 500ml, tetap dingin 24 jam',
                'description'      => 'Tumbler stainless steel premium 500ml dengan teknologi double wall vacuum yang dapat menjaga minuman tetap dingin hingga 24 jam atau panas hingga 12 jam.',
                'price'            => 85000,
                'compare_at_price' => 110000,
                'stock_quantity'   => 40,
                'weight_grams'     => 400,
                'is_active'        => true,
                'is_featured'      => true,
            ],
        ];

        foreach ($products as $productData) {
            $catSlug   = $productData['category_slug'];
            $brandSlug = $productData['brand_slug'];
            unset($productData['category_slug'], $productData['brand_slug']);

            $product = Product::updateOrCreate(
                ['sku' => $productData['sku']],
                array_merge($productData, [
                    'category_id' => $catModels[$catSlug]->id,
                    'brand_id'    => $brandModels[$brandSlug]->id,
                    'low_stock_threshold' => 10,
                ])
            );

            if ($product->getMedia('products')->count() === 0) {
                try {
                    $imageUrl = 'https://placehold.co/800x800/eeeeee/333333/png?text=' . urlencode($product->name);
                    $product->addMediaFromUrl($imageUrl)->toMediaCollection('products');
                } catch (\Exception $e) {
                    $this->command->error("Failed to add image for {$product->name}: " . $e->getMessage());
                }
            }
        }

        $this->command->info('Demo data seeded: 1 admin, 1 customer, 6 categories, 3 brands, 6 products.');
    }
}
