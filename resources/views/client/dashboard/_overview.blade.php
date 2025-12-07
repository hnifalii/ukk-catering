@extends('client.dashboard.index')

@section('content')
    <div class="w-full px-24 space-y-6">

        <h3 class="text-xl font-semibold">Selamat datang, {{ auth()->user()->name }} 👋</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Total Orders --}}
            <div class="p-4 bg-white rounded-lg shadow-sm">
                <p class="text-gray-600">Total Pesanan</p>
                <h2 class="text-3xl font-bold">{{ $totalOrders }}</h2>
            </div>

            {{-- Cart Items --}}
{{--            <div class="p-4 bg-white rounded-lg shadow-sm">--}}
{{--                <p class="text-gray-600">Keranjang Saat Ini</p>--}}
{{--                <h2 class="text-3xl font-bold">{{ $cartCount }}</h2>--}}
{{--            </div>--}}

            {{-- Address Count --}}
{{--            <div class="p-4 bg-white rounded-lg shadow-sm">--}}
{{--                <p class="text-gray-600">Alamat Pengiriman</p>--}}
{{--                <h2 class="text-3xl font-bold">{{ $defaultAddress }}</h2>--}}
{{--            </div>--}}

        </div>

    </div>
@endsection

