<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'amount',
        'payment_method',
        'proof_path',
        'payer_name',
        'status',
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
    ];
    
    /**
     * Order this payment belongs to
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
