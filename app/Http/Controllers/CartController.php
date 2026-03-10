<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id',Auth::id())
        ->with('product')
        ->get();

        $total = $cartItems->sum(function($item){

            return $item->product->price * $item->quantity;
        }
        );
        return view ('customer.cart',compact('cartItems','total'));

    }

    public function add(Request $request,$productId)
    {
        $product = Product::findOrFail($productId);
        $cartItems = Cart::where('user_id',Auth::id())
        ->with('product_id',$productId)
        ->first();

        if($cartItems){
            $cartItems->quantity += $request->input('quantity,1');
            $cartItems->save();
        }else {
            Cart::create([
                'user_id'=>Auth::id(),
                'product_id'=>$productId,
                'quantity'=>$request->input('quantity',1)
            ]);
        }
        return redirect()->back()->with('succes','Product Added To Cart');
    }
    public function update(Request $request,$cartId)
    {
        $cartItems = Cart::where('id',$cartId)
        ->where('user_id',Auth::id())
        ->firstOrFail();
        $cartItems->quantity = $request->input('quantity');
        $cartItems->save();
        return redirect()->back()->with('succes','Cart Update');

    }
    public function remove($cartId)
    {
        $cartItems = Cart::where('id',$cartId)
        ->where('user_id',Auth::id())
        ->delete();
        return redirect()->back()->with('succes','Item Removed From Cart');
    }
}
