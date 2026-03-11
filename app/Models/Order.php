<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_no',
        'pickup_token',
        'buyer_id',
        'store_id',
        'break_time',
        'status',
        'subtotal',
        'grand_total',
    ];
    
    protected $casts = [
        'subtotal' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];
    
    /**
     * Buyer of the order
     */
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
    
    /**
     * Store of the order
     */
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    
    /**
     * Order items
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    /**
     * Payment proof
     */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    
    /**
     * Status scopes
     */
    public function scopePending($query)
    {
        return $query->where('status', 'PENDING');
    }
    
    public function scopeCompleted($query)
    {
        return $query->where('status', 'COMPLETED');
    }
    
    public function scopeWaitingConfirmation($query)
    {
        return $query->where('status', 'WAITING_SELLER_CONFIRMATION');
    }
    
    /**
     * Check if order can be canceled
     */
    public function canBeCanceled(): bool
    {
        return in_array($this->status, ['PENDING', 'WAITING_SELLER_CONFIRMATION']);
    }
    
    /**
     * Check if order can be confirmed by seller
     */
    public function canBeConfirmedBySeller(): bool
    {
        return $this->status === 'WAITING_SELLER_CONFIRMATION';
    }
    
    /**
     * Get break time label
     */
    public function getBreakTimeLabel()
    {
        return match($this->break_time) {
            'istirahat_1' => 'Istirahat Ke-1 (09:30 - 10:00)',
            'istirahat_2' => 'Istirahat Ke-2 (12:00 - 12:30)',
            default => '-'
        };
    }
    
    /**
     * Generate unique pickup token
     */
    public static function generatePickupToken(): string
    {
        do {
            // Generate 6-digit alphanumeric token
            $token = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6));
        } while (self::where('pickup_token', $token)->exists());
        
        return $token;
    }
}
