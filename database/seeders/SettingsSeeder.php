<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'store_name',        'value' => 'Koneksi Store',                        'type' => 'string',  'group_name' => 'general', 'is_public' => true],
            ['key' => 'store_tagline',     'value' => 'Solusi toko online mandiri untuk UMKM', 'type' => 'string',  'group_name' => 'general', 'is_public' => true],
            ['key' => 'store_email',       'value' => 'info@koneksistore.id',                  'type' => 'string',  'group_name' => 'general', 'is_public' => true],
            ['key' => 'store_phone',       'value' => '+62 812-3456-7890',                     'type' => 'string',  'group_name' => 'general', 'is_public' => true],
            ['key' => 'store_address',     'value' => 'Jakarta, Indonesia',                    'type' => 'string',  'group_name' => 'general', 'is_public' => true],
            ['key' => 'store_currency',    'value' => 'IDR',                                   'type' => 'string',  'group_name' => 'general', 'is_public' => true],
            // Payment
            ['key' => 'bank_name',         'value' => 'BCA',                                   'type' => 'string',  'group_name' => 'payment', 'is_public' => true],
            ['key' => 'bank_account',      'value' => '1234567890',                            'type' => 'string',  'group_name' => 'payment', 'is_public' => true],
            ['key' => 'bank_holder',       'value' => 'PT Koneksi Jaringan Indonesia',         'type' => 'string',  'group_name' => 'payment', 'is_public' => true],
            ['key' => 'midtrans_enabled',  'value' => '0',                                     'type' => 'boolean', 'group_name' => 'payment', 'is_public' => false],
            // Shipping
            ['key' => 'shipping_origin',   'value' => 'Jakarta',                               'type' => 'string',  'group_name' => 'shipping', 'is_public' => false],
            ['key' => 'free_shipping',     'value' => '1',                                     'type' => 'boolean', 'group_name' => 'shipping', 'is_public' => true],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
