<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout Berhasil</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-gray-50">

<div class="max-w-xl mx-auto mt-16 bg-white p-6 rounded-2xl shadow-md">

    {{-- ICON SUCCESS --}}
    <div class="flex justify-center mb-4">
        <img src="{{ asset('/icons/ic_success.svg') }}" class="w-20" alt="">
    </div>

    <h1 class="text-2xl font-semibold text-center mb-2">Pesanan Berhasil!</h1>

    <p class="text-center text-gray-600">
        Terima kasih! Pesanan Anda sedang diproses.
    </p>

    {{-- Order Summary --}}
    <div class="mt-8 border-t pt-4">
        <h2 class="text-lg font-semibold mb-3">Ringkasan Pesanan</h2>

        <div class="space-y-2 text-sm text-gray-600">
            <p><strong>Kode Order:</strong> {{ $order->order_number }}</p>
            <p><strong>Total Pembayaran:</strong> Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
            <p><strong>Alamat Pengiriman:</strong> {{ $order->address->address }}</p>
            <p><strong>Tanggal Order:</strong> {{ $order->created_at }}</p>

            @if($order->notes)
                <p><strong>Catatan:</strong> {{ $order->notes }}</p>
            @endif
        </div>
    </div>

    {{-- SHIPPING METHOD --}}
    <div class="mt-8 border-t pt-4">
        <h2 class="text-lg font-semibold mb-3">Metode Pengiriman</h2>

        <div class="space-y-3">
            <div class="flex items-center gap-2">
                    <span class="p-2 rounded-lg bg-gray-100">
                        <img src="{{ asset('/icons/ic_delivery.svg') }}" class="w-7" alt="">
                    </span>
                <strong>
                    @if($order->delivery === 'direct')
                        Diantar
                    @elseif($order->delivery === 'pickup')
                        Ambil di toko
                    @else
                        -
                    @endif</strong>
            </div>
        </div>
    </div>

    {{-- Button back to home --}}
    <div class="mt-10">
        <a href="{{ route('home') }}"
           class="block w-full text-center bg-green-600 text-white py-3 rounded-xl hover:bg-green-700 transition">
            Kembali ke Beranda
        </a>
    </div>

</div>

</body>
</html>
