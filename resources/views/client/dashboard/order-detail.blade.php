<div class="space-y-3 text-sm">

    <p><strong>Kode Order:</strong> {{ $order->order_code }}</p>
    <p><strong>Pelanggan:</strong> {{ $order->user->name }}</p>
    <p><strong>Alamat:</strong> {{ $order->address->address }}</p>

    @if ($order->notes)
        <p><strong>Catatan:</strong> {{ $order->notes }}</p>
    @endif

    <p><strong>Metode Pengiriman:</strong> {{ $order->shipping_method }}</p>
    <p><strong>Metode Pembayaran:</strong> {{ ucfirst($order->payment_method) }}</p>

    <p><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>

    {{-- ITEM LIST --}}
    <h3 class="font-semibold mt-4">Daftar Produk:</h3>

    <div class="space-y-3">
        @foreach ($order->items as $item)
            <div class="border rounded-lg p-3 flex gap-3">
                <img
                    src="{{ $item->product->image_uri ? asset( '/storage/' . $item->product->image_uri) : '/image.jpg' }}"
                    class="w-16 h-16 rounded object-cover" alt="product image">
                <div>
                    <p class="font-semibold">{{ $item->product->name }}</p>
                    <p>Qty: {{ $item->quantity }}</p>
                    <p>Harga: Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
