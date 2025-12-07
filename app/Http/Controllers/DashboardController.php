<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function Laravel\Prompts\error;

class DashboardController extends Controller
{
    // User
    public function index()
    {
        $user = Auth::user();

        // Ambil data ringkas
        $totalOrders = Order::where('user_id', $user->id)->count();
        $latestOrders = Order::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $defaultAddress = Address::where('user_id', $user->id)
            ->orderBy('id', 'asc')
            ->first();

        return view('client.dashboard._overview', compact('user', 'totalOrders', 'latestOrders', 'defaultAddress'));
    }

    public function orders()
    {
        $orders = Order::with('items.product', 'address')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('client.dashboard._order-history', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Order::with('items.product', 'user')->findOrFail($id);

        return view('client.dashboard.order-detail', compact('order'));
    }


    // Address methods
    public function addresses()
    {
        $addresses = Address::where('user_id', Auth::id())->orderBy('id', 'desc')->get();
        $default = Address::where('user_id', Auth::id())->where('type', 'default')->first();

        return view('client.dashboard._address-list', compact('addresses', 'default'));
    }

    public function createAddress(Request $request)
    {
        return view('client.dashboard.address.create', compact('request'));
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'notes' => 'nullable|string|max:255'
        ]);

        Address::create([
            'user_id' => Auth::id(),
            'address' => $request->address,
            'type' => 'other',
            'notes' => $request->notes ?? ''
        ]);

        return redirect()->route('dashboard.address.index')->with('success', 'Alamat berhasil ditambahkan!');
    }

    public function setDefaultAddress($id)
    {
        $userId = Auth::id();

        // set everything to other
        Address::where('user_id', $userId)->update(['type' => 'other']);

        // set default
        Address::where('user_id', $userId)
            ->where('id', $id)
            ->update(['type' => 'default']);

        return redirect()->route('dashboard.address.index')->with('success', 'Alamat utama berhasil diubah!');
    }


    // Admin
    public function adminIndex()
    {
        $user = Auth::user();

        return view('admin.index', [
            'user' => $user,
            'totalOrders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'completedOrders' => Order::where('status', 'done')->count(),
            'totalRevenue' => Order::sum('total_price'),
            'recentOrders' => Order::latest()->take(5)->get(),
        ]);
    }
}
