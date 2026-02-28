<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\Validator;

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
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $method = PaymentMethod::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Payment method added successfully!',
            'data' => $method
        ]);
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

