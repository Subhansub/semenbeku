<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Shipping;
use App\Models\Cart;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
        'status',
        'shipping_address',
        'notes',

        // PAYMENT
        'payment_method',
        'payment_proof',
        'payment_status',

        // TRACKING
        'tracking_code',

        'shipped_at',
        'completed_at',
        'reject_reason',
    ];

    // RELATION PRODUCT
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // RELATION SHIPPING
    public function shipping()
    {
        return $this->hasOne(Shipping::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}