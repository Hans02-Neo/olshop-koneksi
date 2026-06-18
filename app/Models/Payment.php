<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_method',
        'status',
        'amount',
        'proof_image',
        'confirmed_at',
        'snap_token',
        'transaction_id',
        'payment_type',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
