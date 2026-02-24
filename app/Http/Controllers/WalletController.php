<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Traits\ApiResponses;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    use ApiResponses;

    // Create a new wallet for a user
    public function store(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
        ]);

        $wallet = $user->wallets()->create($validated);

        return $this->success('Wallet created successfully.', $wallet, 201);
    }

    /**
     * Display a wallet's details
     * The balance and all transactions 
     */
    public function show(Wallet $wallet): JsonResponse
    {
        
        /**
         * Eager-load transactions to avoid extra queries.
         * 
         * We use eager loading to load the transactions for the wallet in a single query 
         * This way, when we access $wallet->transactions to calculate the balance and return the transaction list, 
         * it does not trigger additional queries for each transaction
         * By calling $wallet->load('transactions'), we ensure that all transactions related to the wallet are loaded efficiently in one go
         */
        $wallet->load('transactions');

        return $this->ok('Wallet retrieved successfully.', [
            'id'           => $wallet->id,
            'name'         => $wallet->name,
            'balance'      => $wallet->balance,
            'transactions' => $wallet->transactions,
        ]);
    }
}
