<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    /**
     * Tampil halaman checkout
     */
    public function show(Request $request)
    {
        $user = Auth::user();
        $selected = $request->items;

        if (!$selected || count($selected) == 0) {
            return redirect()->back()->with('error', 'Tidak ada item yang dipilih.');
        }

        $selectedItems = CartItem::whereIn('id', $selected)
            ->whereHas('cart', fn($q) => $q->where('user_id', $user->id))
            ->get();

        if ($selectedItems->count() == 0) {
            return redirect()->back()->with('error', 'Item tidak valid.');
        }

        $subtotal = $selectedItems->sum(fn($item) => $item->product->price * $item->quantity);
        $shipping = 0;
        $total = $subtotal + $shipping;

        $address = Address::where('user_id', $user->id)->first();

        return view('client.checkout.index', [
            'selectedItems' => $selectedItems,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'address' => $address,
        ]);
    }

    /**
     * Proses checkout → buat order & order_items
     */
    public function process(Request $request)
    {
        $user = Auth::user();

        // ===== VALIDASI =====
        $request->validate([
            'items' => 'required|array',
            'notes' => 'nullable|string|max:500',
            'shipping_method' => 'required|string',
            'payment_method' => 'required|string|in:cash,dana',
        ]);

        // ===== CEK ITEM CART =====
        $selectedItems = CartItem::whereIn('id', $request->items)
            ->whereHas('cart', fn($q) => $q->where('user_id', $user->id))
            ->get();

        if ($selectedItems->count() === 0) {
            return redirect()->route('cart')->with('error', 'Item tidak valid.');
        }

        // ===== HITUNG TOTAL =====
        $subtotal = $selectedItems->sum(fn($item) => $item->product->price * $item->quantity);
        $shipping = 0; // masih free ongkir
        $total = $subtotal + $shipping;

        // ===== CEK ALAMAT =====
        $address = Address::where('user_id', $user->id)->first();
        if (!$address) {
            return back()->with('error', 'Silakan tambahkan alamat terlebih dahulu.');
        }

//        dd($request->all());

        // ===== BUAT ORDER =====
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'status' => 'pending',
            'done_time' => Carbon::now()->addHour(),
            'delivery' => $request->shipping_method,
            'payment' => $request->payment_method, // cash / dana
            'address_id' => $address->id,
            'notes' => $request->notes,
            'total_price' => $total,
        ]);

        // ===== SIMPAN ITEM ORDER =====
        foreach ($selectedItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
            ]);
        }

        // Hapus cart item yg sudah di-checkout
        CartItem::whereIn('id', $request->items)->delete();


        // ===== REDIRECT SESUAI PAYMENT =====

        // Jika pembayaran transfer DANA → redirect ke page pembayaran
        if ($request->payment_method === 'dana') {
            return redirect()->route('checkout.payment', ['order' => $order->id]);
        }

        // Jika tunai → langsung success
        return redirect()->route('checkout.success', ['order' => $order->id]);
    }

    public function payment($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);

        // Cegah user membuka halaman order orang lain
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('client.checkout.payment', compact('order'));
    }



    /**
     * Halaman sukses
     */
    public function success($orderId)
    {
        $order = Order::where('id', $orderId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('client.checkout.checkout-success', compact('order'));
    }
}
