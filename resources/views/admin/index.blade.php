@extends('layouts.admin')

@section('content')

    <div class="w-full px-6 py-6">

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

            <!-- Total Orders -->
            <div class="p-5 bg-white shadow rounded-xl flex items-center gap-4">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <img src="{{ asset('/icons/ic_dish.svg') }}" class="size-6 opacity-80">
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Pesanan</p>
                    <h2 class="text-2xl font-semibold">{{ $totalOrders ?? 0 }}</h2>
                </div>
            </div>

            <!-- Orders Pending -->
            <div class="p-5 bg-white shadow rounded-xl flex items-center gap-4">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <img src="{{ asset('/icons/ic_close.svg') }}" class="size-5 opacity-80">
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Perlu Diproses</p>
                    <h2 class="text-2xl font-semibold">{{ $pendingOrders ?? 0 }}</h2>
                </div>
            </div>

            <!-- Completed Orders -->
            <div class="p-5 bg-white shadow rounded-xl flex items-center gap-4">
                <div class="p-3 bg-green-100 rounded-lg">
                    <img src="{{ asset('/icons/ic_checked.svg') }}" class="size-5 opacity-80">
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Selesai</p>
                    <h2 class="text-2xl font-semibold">{{ $completedOrders ?? 0 }}</h2>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="p-5 bg-white shadow rounded-xl flex items-center gap-4">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <img src="{{ asset('/icons/ic_wallet.svg') }}" class="size-5 opacity-80">
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Pendapatan</p>
                    <h2 class="text-2xl font-semibold">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h2>
                </div>
            </div>

        </div>

        <!-- Recent Orders -->
        <div class="mt-10 bg-white shadow rounded-xl p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-secondary hover:underline">Lihat semua</a>
            </div>

            <table class="w-full text-left">
                <thead>
                <tr class="border-b text-gray-600">
                    <th class="py-2">Order</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Waktu</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($recentOrders ?? [] as $order)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 font-semibold">#{{ $order->order_number }}</td>
                        <td>
                        <span class="text-sm px-2 py-1 rounded
                            @if($order->status === 'pending') bg-yellow-100 text-yellow-700
                            @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                            @elseif($order->status === 'done') bg-green-100 text-green-700
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                        </td>
                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.index', ['detail' => $order->id]) }}"
                               class="text-blue-600 hover:underline">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-400">
                            Belum ada pesanan.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection
