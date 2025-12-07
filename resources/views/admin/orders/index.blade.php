@extends('layouts.admin')

@section('content')

    <div class="p-6">

        <h1 class="text-2xl font-semibold mb-6">Daftar Pesanan</h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- TABLE --}}
        <div class="bg-white p-4 rounded-xl shadow">
            <table class="min-w-full border-collapse">
                <thead>
                <tr class="border-b bg-gray-100 text-left">
                    <th class="p-3">Kode Order</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
                </thead>

                <tbody>
                @foreach ($orders as $order)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">#{{ $order->order_number }}</td>
                        <td class="p-3">{{ $order->user->name }}</td>
                        <td class="p-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>

                        <td class="p-3">
                            <span class="px-3 py-1 rounded-lg text-sm
                                @if($order->status=='pending') bg-yellow-100 text-yellow-700
                                @elseif($order->status=='processing') bg-blue-100 text-blue-700
                                @elseif($order->status=='shipping') bg-purple-100 text-purple-700
                                @elseif($order->status=='completed') bg-green-100 text-green-700
                                @else bg-red-100 text-red-700
                                @endif
                            ">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td class="p-3 flex items-center gap-2">

                            {{-- DETAIL BUTTON --}}
                            <button
                                onclick="openDetailModal({{ $order->id }})"
                                class="text-blue-600 hover:underline">
                                Detail
                            </button>

                            {{-- UPDATE STATUS FORM --}}
                            <form method="POST" action="{{ route('admin.orders.update', $order->id) }}">
                                @csrf
                                @method('PUT')

                                <select name="status"
                                        onchange="this.form.submit()"
                                        class="border rounded-lg text-sm px-2 py-1">
                                    <option value="pending" {{ $order->status=='pending' ? 'selected':'' }}>Pending
                                    </option>
                                    <option value="processing" {{ $order->status=='processing' ? 'selected':'' }}>
                                        Diproses
                                    </option>
                                    <option value="shipping" {{ $order->status=='shipping' ? 'selected':'' }}>Dikirim
                                    </option>
                                    <option value="completed" {{ $order->status=='completed' ? 'selected':'' }}>
                                        Selesai
                                    </option>
                                    <option value="cancelled" {{ $order->status=='cancelled' ? 'selected':'' }}>
                                        Dibatalkan
                                    </option>
                                </select>
                            </form>

                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>

    </div>

    {{-- DETAIL MODAL --}}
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

            fetch(`/admin/orders/${orderId}`)
                .then(res => res.text())
                .then(html => content.innerHTML = html);
        }

        function closeDetailModal() {
            const modal = document.getElementById("detail-modal");
            modal.classList.add("hidden");
        }

    </script>

    @if(isset($detailId))
        <script>
            openDetailModal({{ $detailId }})
        </script>
    @endif

@endsection

