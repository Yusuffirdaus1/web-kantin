<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'qty',
        'price',
        'line_total',
    ];
    
    protected $casts = [
        'qty' => 'integer',
        'price' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];
    
    /**
     * Order this item belongs to
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    /**
     * Product this item references
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
