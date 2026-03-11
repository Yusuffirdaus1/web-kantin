<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'balance',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'balance' => 'decimal:2',
        ];
    }
    
    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    /**
     * Check if user is seller
     */
    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }
    
    /**
     * Check if user is buyer
     */
    public function isBuyer(): bool
    {
        return $this->role === 'buyer';
    }
    
    /**
     * Stores owned by seller (for flexibility, but 1 seller = 1 store in practice)
     */
    public function stores()
    {
        return $this->hasMany(Store::class, 'seller_id');
    }
    
    /**
     * Get seller's store (singular - 1 seller = 1 store)
     */
    public function store()
    {
        return $this->hasOne(Store::class, 'seller_id');
    }
    
    /**
     * Orders as buyer
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }
    
    /**
     * Cart items
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class, 'buyer_id');
    }
    
    /**
     * Balance topups received
     */
    public function balanceTopups()
    {
        return $this->hasMany(BalanceTopup::class, 'user_id');
    }
    
    /**
     * Balance transactions
     */
    public function balanceTransactions()
    {
        return $this->hasMany(BalanceTransaction::class);
    }
    
    /**
     * Withdrawal requests (for sellers)
     */
    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class, 'seller_id');
    }
    
    /**
     * User notifications
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
    
    /**
     * Check if user has sufficient balance
     */
    public function hasSufficientBalance(float $amount): bool
    {
        return $this->balance >= $amount;
    }
    
    /**
     * Deduct balance and create transaction
     */
    public function deductBalance(float $amount, string $description, $relatedModel = null): BalanceTransaction
    {
        $balanceBefore = $this->balance;
        $this->decrement('balance', $amount);
        $this->refresh();
        
        return BalanceTransaction::create([
            'user_id' => $this->id,
            'type' => 'PURCHASE',
            'amount' => -$amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $this->balance,
            'description' => $description,
            'related_id' => $relatedModel?->id,
            'related_type' => $relatedModel ? get_class($relatedModel) : null,
        ]);
    }
    
    /**
     * Add balance and create transaction
     */
    public function addBalance(float $amount, string $description, $relatedModel = null): BalanceTransaction
    {
        $balanceBefore = $this->balance;
        $this->increment('balance', $amount);
        $this->refresh();
        
        return BalanceTransaction::create([
            'user_id' => $this->id,
            'type' => $relatedModel instanceof BalanceTopup ? 'TOP_UP' : 'REFUND',
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $this->balance,
            'description' => $description,
            'related_id' => $relatedModel?->id,
            'related_type' => $relatedModel ? get_class($relatedModel) : null,
        ]);
    }
}
