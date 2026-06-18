<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Str;

class ProductService
{
    public function getAllProducts($perPage = 20)
    {
        return Product::with(['category', 'brand'])->latest()->paginate($perPage);
    }

    public function createProduct(array $data, array $images = [])
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        $product = Product::create($data);

        foreach ($images as $image) {
            $product->addMedia($image)->toMediaCollection('products');
        }

        return $product;
    }

    public function updateProduct(Product $product, array $data, array $images = [])
    {
        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        $product->update($data);

        if (!empty($images)) {
            foreach ($images as $image) {
                $product->addMedia($image)->toMediaCollection('products');
            }
        }

        return $product;
    }

    public function deleteProduct(Product $product)
    {
        return $product->delete();
    }
}
