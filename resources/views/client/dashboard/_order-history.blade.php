@extends('client.dashboard.index')

@section('content')
    <div class="w-full px-24">

        <h3 class="text-xl font-semibold mb-4">Riwayat Pesanan</h3>

        @if ($orders->isEmpty())
            <p class="text-gray-500">Belum ada pesanan.</p>
        @else
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <div onclick="openDetailModal({{ $order->id }})" class="p-4 bg-white shadow-sm rounded-lg">
                        <div class="flex justify-between">
                            <p class="font-semibold">#{{ $order->order_number }}</p>
                            <p class="text-gray-500">{{ $order->created_at->format('d M Y') }}</p>
                        </div>
                        <p>Status: <span class="font-medium">{{ $order->status }}</span></p>
                        <p>Total: <span
                                class="font-bold text-secondary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </p>
                    </div>
                @endforeach
            </div>
        @endif

        <div id="detail-modal"
             class="fixed inset-0 bg-black/40 hidden items-center justify-center p-4">

            <div id="detail-box"
                 class="bg-white w-full max-w-xl p-6 rounded-xl shadow-lg relative">

                <button onclick="closeDetailModal()"
                        class="absolute top-3 right-3 text-gray-500 hover:text-black text-xl">
                    &times;
                </button>

                <h2 class="text-xl font-semibold mb-4">Detail Pesanan</h2>

                <div id="detail-content">
                    {{-- Dynamic by AJAX --}}
                    Loading...
                </div>

            </div>

        </div>

        {{-- SCRIPT --}}
        <script>
            function openDetailModal(orderId) {
                const modal = document.getElementById("detail-modal");
                const content = document.getElementById("detail-content");

                modal.classList.remove("hidden");
                modal.classList.add("flex");

                content.innerHTML = "Loading...";

                fetch(`/dashboard/orders/${orderId}`)
                    .then(res => res.text())
                    .then(html => content.innerHTML = html);
            }

            function closeDetailModal() {
                const modal = document.getElementById("detail-modal");
                modal.classList.add("hidden");
            }
        </script>
    </div>
@endsection
