<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'buyer_id',
        'store_id',
        'product_id',
        'qty',
    ];
    
    protected $casts = [
        'qty' => 'integer',
    ];
    
    /**
     * Buyer who owns this cart item
     */
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
    
    /**
     * Store of the product
     */
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    
    /**
     * Product in the cart
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
