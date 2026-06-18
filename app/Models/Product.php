<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable([
    'category_id', 'brand_id', 'name', 'slug', 'sku', 
    'short_description', 'description', 'price', 
    'compare_at_price', 'cost_price', 'stock_quantity', 
    'low_stock_threshold', 'weight_grams', 'dimensions_json', 
    'is_active', 'is_featured', 'meta_title', 'meta_description'
])]
class Product extends Model implements HasMedia
{
    use SoftDeletes, InteractsWithMedia;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'low_stock_threshold' => 'integer',
            'weight_grams' => 'integer',
            'dimensions_json' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }
}
