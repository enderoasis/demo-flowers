<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'tenant_id',
        'product_id',
        'status',
        'customer_name',
        'customer_phone',
        'delivery_method',
        'payment_method',
        'delivery_address',
        'coupon_code',
        'quantity',
        'unit_price',
        'total_price',
        'discount_amount',
        'final_total',
        'notes',
        'ordered_at',
    ];

    protected $casts = [
        'ordered_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
