<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;

class PaymentMethodController extends Controller
{
    // عرض كل طرق الدفع
    public function index()
    {
        $methods = PaymentMethod::all();

        return response()->json([
            'status' => true,
            'data' => $methods
        ]);
    }

    // إضافة طريقة دفع جديدة
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:payment_methods,name',
            'description' => 'nullable|string',
        ]);

        $method = PaymentMethod::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Payment method added successfully!',
            'data' => $method
        ], 201);
    }

    // حذف طريقة دفع
    public function destroy($id)
    {
        $method = PaymentMethod::find($id);

        if (!$method) {
            return response()->json([
                'status' => false,
                'message' => 'Payment method not found'
            ], 404);
        }

        $method->delete();

        return response()->json([
            'status' => true,
            'message' => 'Payment method deleted successfully'
        ]);
    }
}

