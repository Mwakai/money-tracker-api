<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    use HasFactory;


    protected $fillable = ['name', 'email'];


    /**
     * Eloquent relationship 
     * A user has many wallets.
     */
    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    /**
     * Calculate the user's total balance across all wallets.
     * Each wallets balance = income - expense
     */
    public function getTotalBalanceAttribute(): float
    {
        return $this->wallets->sum(fn (Wallet $wallet) => $wallet->balance);
    }
    
}
