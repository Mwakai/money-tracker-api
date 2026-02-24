<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name'];

    /**
     * Eloquent relationship
     * Each wallet belongs to a user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Eloquent relationship
     * Each wallet has many transactions.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Calculate the wallet's current balance
     */
    public function getBalanceAttribute(): float
    {
        $income  = $this->transactions->where('type', 'income')->sum('amount');
        $expense = $this->transactions->where('type', 'expense')->sum('amount');

        return (float) ($income - $expense);
    }
}
