<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::latest()->get();

        // If redirected with ?detail=id
        $detailId = $request->detail ?? null;

        return view('admin.orders.index', compact('orders', 'detailId'));
    }

    public function show($id)
    {
        $order = Order::with('items.product', 'user')->findOrFail($id);

//        return redirect()->route('admin.orders.index', ['show' => $id]);
        return view('admin.orders.detail', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'status' => $request->status
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Status berhasil diperbarui.');
    }
}
