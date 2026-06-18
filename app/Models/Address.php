<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'user_id', 'label', 'recipient_name', 'phone', 'province', 'province_id', 'city', 'city_id', 
    'district', 'subdistrict', 'postal_code', 'address_line', 
    'latitude', 'longitude', 'is_default'
])]
class Address extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }
}
