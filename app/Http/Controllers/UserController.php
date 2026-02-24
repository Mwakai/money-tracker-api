<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use ApiResponses;

    // Create a new user account
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);

        $user = User::create($validated);

        return $this->success('User created successfully.', $user, 201);
    }

    // Shows a user's profile wallets, each wallet's balance, and overall balance.
     
    public function show(User $user): JsonResponse
    {
        // Eager-load transactions for each wallet so balance calculations
        $user->load('wallets.transactions');

        $wallets = $user->wallets->map(function ($wallet) {
            return [
                'id'          => $wallet->id,
                'name'        => $wallet->name,
                'balance'     => $wallet->balance,
                'created_at'  => $wallet->created_at,
            ];
        });

        return $this->ok('User profile retrieved successfully.', [
            'id'            => $user->id,
            'name'          => $user->name,
            'email'         => $user->email,
            'total_balance' => $user->total_balance,
            'wallets'       => $wallets,
        ]);
    }

    
}
