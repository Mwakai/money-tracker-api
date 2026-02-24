<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Traits\ApiResponses;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    use ApiResponses;

    // Add a transaction income or expense to a wallet
     
    public function store(Request $request, Wallet $wallet): JsonResponse
    {
        $validated = $request->validate([
            'type'        => 'required|in:income,expense',
            'amount'      => 'required|numeric|gt:0',
        ]);

        $transaction = $wallet->transactions()->create($validated);

        return $this->success('Transaction added successfully.', $transaction, 201);
    }
}
