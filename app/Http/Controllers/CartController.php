<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    //

//    public function getCart()
//    {
//        $user = Auth::user();
//
//        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
//
//        $items = Cart::with('product')->where('cart_id', $cart->id)->get();
//
//        return response()->json([
//            'cart' => $cart,
//            'items' => $items
//        ]);
//
//
//    }

    public function add(Request $request)
    {
//        dd($request->all());
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $userId = Auth::id();

        // Create cart if none
        $cart = Cart::firstOrCreate(['user_id' => $userId]);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $validated['product_id'])
            ->first();

        if ($item) {
            $item->quantity += $validated['quantity'];
            $item->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $validated['product_id'],
                'quantity' => $validated['quantity'],
            ]);
        }

        return back()->with('success', 'Produk berhasil dimasukkan ke keranjang');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $item = CartItem::findOrFail($validated['item_id']);
        $item->update(['quantity' => $validated['quantity']]);

        return back()->with('success', 'Produk berhasil diupdate');
    }

    public function remove(Request $request) {
        $validated = $request->validate([
            'item_id' => 'required|exists:cart_items,id',
        ]);

        CartItem::findOrFail($validated['item_id'])->delete();

        return back()->with('success', 'Produk berhasil dihapus');
    }

}
