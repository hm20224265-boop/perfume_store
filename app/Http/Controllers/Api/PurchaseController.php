<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'name' => 'required',
            'phone' => 'required',
        ]);

        $purchase = Purchase::create($validated + [
            'apartment' => $request->apartment,
            'postal_code' => $request->postal_code,
        ]);

        return response()->json([
            'message' => 'Purchase saved successfully',
            'data' => $purchase
        ], 201);
    }
}
