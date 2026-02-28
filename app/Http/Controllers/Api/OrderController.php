<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // عرض الطلبات الخاصة بالمستخدم الحالي
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders);
    }

    // إنشاء طلب جديد
public function store(Request $request)
{
    $request->validate([
        'items' => 'required|array',
        'items.*.perfume_id' => 'required|exists:perfumes,id',
        'items.*.quantity' => 'required|integer|min:1',
        'total' => 'required|numeric',
    ]);

    $order = Order::create([
       'user_id' => Auth::id(),
        'items'   => $request->items, // ✅ بدون json_encode
        'total'   => $request->total,
        'status'  => 'pending',
    ]);

    return response()->json([
        'message' => 'Order created successfully',
        'order_id' => $order->id,
        'data' => $order
    ], 201);
}


    // عرض طلب واحد (لصاحبه فقط)
    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$order) {
            return response()->json([
                'message' => 'Order not found or access denied'
            ], 404);
        }

        return response()->json($order);
    }

    // إلغاء الطلب
    public function cancel($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($order->status !== 'pending') {
            return response()->json([
                'message' => 'Cannot cancel order at this stage'
            ], 400);
        }

        $order->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Order cancelled successfully'
        ]);
    }

    // تحديث حالة الطلب (Admin Only)
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => 'required|string'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Order updated successfully',
            'order' => $order
        ]);
    }
}

