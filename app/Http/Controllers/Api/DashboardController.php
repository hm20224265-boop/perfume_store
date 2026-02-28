<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Perfume;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    // عرض بيانات الداشبورد
    public function index()
    {
        $totalPerfumes = Perfume::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total');
        $cartItems = Cart::where('user_id', Auth::id())->sum('quantity');

        return response()->json([
            'success' => true,
            'data' => [
                'total_perfumes'   => $totalPerfumes,
                'total_categories' => $totalCategories,
                'total_orders'     => $totalOrders,
                'total_revenue'    => $totalRevenue,
                'cart_items'       => $cartItems
            ]
        ]);
    }
}
