<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{

    public function index()
    {
        return Cart::with('perfume')->where('user_id', Auth::id())->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'perfume_id'=>'required|exists:perfumes,id',
            'quantity'=>'required|integer|min:1'
        ]);

        $cart = Cart::firstOrCreate(
            ['user_id'=>Auth::id(),'perfume_id'=>$data['perfume_id']],
            ['quantity'=>0]
        );

        $cart->quantity += $data['quantity'];
        $cart->save();

        return $cart;
    }

    public function update(Request $request, $id)
    {
        $cart = Cart::where('id',$id)->where('user_id',Auth::id())->firstOrFail();
        $data = $request->validate(['quantity'=>'required|integer|min:1']);
        $cart->update($data);
        return $cart;
    }

    public function destroy($id)
    {
        $cart = Cart::where('id',$id)->where('user_id',Auth::id())->firstOrFail();
        $cart->delete();
        return response()->json(['message'=>'Removed']);
    }
}

