<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = [
        'seller_id',
        'name',
        'address',
        'is_active',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    /**
     * Seller of the store
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
    
    /**
     * Products in the store
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    
    /**
     * Orders for this store
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    
    /**
     * Active products scope
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
