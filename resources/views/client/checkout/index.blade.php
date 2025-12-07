<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Catering</title>

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

<!-- HEADER -->
<header class="sticky top-0 z-40 flex w-full p-4 items-center bg-primary px-6">
    <a href="{{ route('home') }}" class="hover:opacity-70">
        <img src="{{ asset('/icons/ic_close.svg') }}" alt="back" class="size-6">
    </a>
    <h2 class="ml-4 text-xl font-semibold text-secondary">Checkout</h2>
</header>

<main class="max-w-3xl mx-auto p-4">

    <!-- FORM -->
    <form action="{{ route('checkout.process') }}" method="POST" class="space-y-6">
        @csrf

        {{-- ===== ADDRESS SECTION ===== --}}
        <section class="bg-white p-4 rounded-xl shadow-sm">
            <h3 class="text-lg font-semibold mb-2">Alamat Pengiriman</h3>

            @if($address)
                <div class="text-sm">
                    <p class="font-medium">{{ $address->type }}</p>
                    <p>{{ $address->address }}</p>
                    @if($address->notes)
                        <p class="text-gray-500 text-xs mt-1">Catatan: {{ $address->notes }}</p>
                    @endif
                </div>
            @else
                <p class="text-red-500">Anda belum menambahkan alamat.</p>
                <a href="{{ route('dashboard.address.create') }}"
                   class="text-blue-600 underline text-sm">Tambah Alamat</a>
            @endif

            <input type="hidden" name="address_id" value="{{ $address->id ?? '' }}">
        </section>


        {{-- ===== ITEMS LIST ===== --}}
        <section class="bg-white p-4 rounded-xl shadow-sm">
            <h3 class="text-lg font-semibold mb-2">Barang yang Dibeli</h3>

            <div class="space-y-4">
                @foreach($selectedItems as $item)
                    <div class="flex gap-4 p-3 border rounded-lg">

                        <img src="{{ asset('storage/' . $item->product->image_uri) }}"
                             class="w-20 h-20 object-cover rounded-md">

                        <div class="flex-1">
                            <h4 class="font-medium">{{ $item->product->name }}</h4>
                            <p class="text-sm text-gray-500">
                                {{ $item->quantity }} × Rp{{ number_format($item->product->price, 0, ',', '.') }}
                            </p>
                            <p class="font-semibold mt-1">
                                Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                            </p>
                        </div>

                        <!-- Hidden input untuk ID item -->
                        <input type="hidden" name="items[]" value="{{ $item->id }}">
                    </div>
                @endforeach
            </div>
        </section>


        {{-- ===== ORDER NOTES ===== --}}
        <section class="bg-white p-4 rounded-xl shadow-sm">
            <h3 class="text-lg font-semibold mb-2">Catatan Pesanan (Opsional)</h3>

            <textarea
                name="notes"
                rows="3"
                class="w-full p-3 border rounded-lg focus:ring-secondary focus:border-secondary"
                placeholder="Tulis catatan khusus seperti tanpa sambal, level pedas, waktu pengantaran, dll."></textarea>
        </section>

        {{-- ===== SHIPPING METHOD ===== --}}
        <section class="bg-white p-4 rounded-xl shadow-sm">
            <h3 class="text-lg font-semibold mb-2">Metode Pengiriman</h3>

            <div class="space-y-2">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="shipping_method" value="direct" class="size-4" required>
                    <span>Diantar ke alamat</span>
                </label>

                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="shipping_method" value="pickup" class="size-4">
                    <span>Ambil sendiri di toko</span>
                </label>
            </div>
        </section>

        {{-- ===== PAYMENT METHOD ===== --}}
        <section class="bg-white p-4 rounded-xl shadow-sm">
            <h3 class="text-lg font-semibold mb-2">Metode Pembayaran</h3>

            <div class="space-y-2">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="payment_method" value="cash" class="size-4" required>
                    <span>Tunai</span>
                </label>

                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="payment_method" value="dana" class="size-4">
                    <span>Transfer Dana</span>
                </label>
            </div>
        </section>


        {{-- ===== PAYMENT SUMMARY ===== --}}
        <section class="bg-white p-4 rounded-xl shadow-sm space-y-2">
            <h3 class="text-lg font-semibold">Rincian Pembayaran</h3>

            <div class="flex justify-between text-sm">
                <span>Subtotal</span>
                <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between text-sm">
                <span>Ongkir</span>
                <span>Rp{{ number_format($shipping, 0, ',', '.') }}</span>
            </div>

            <hr class="my-2">

            <div class="flex justify-between text-lg font-semibold">
                <span>Total</span>
                <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <input type="hidden" name="total_price" value="{{ $total }}">
        </section>


        {{-- ===== SUBMIT BUTTON ===== --}}
        <button type="submit"
                class="w-full py-4 bg-secondary text-white font-semibold rounded-xl hover:opacity-90">
            Buat Pesanan
        </button>

    </form>

    <div class="h-10"></div>
</main>
</body>
</html>
