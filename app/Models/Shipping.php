<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    protected $fillable = [
        'order_id', 
        'courier', 
        'service',
        'tracking_number',
        'origin_address', 
        'destination_address',
        'status', 
        'estimated_delivery', 
        'delivered_at', 
        'tracking_history',
    ];

    protected $casts = [
        'tracking_history'   => 'array',
        'estimated_delivery' => 'datetime',
        'delivered_at'       => 'datetime',
    ];

        public function order()
    {
        return $this->belongsTo(\App\Models\Order::class);
    }
}