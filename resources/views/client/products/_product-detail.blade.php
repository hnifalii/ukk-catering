{{-- Product detail popup --}}
<div
    id="product-detail"
    data-product-id="{{ $product->id }}"
    class="relative flex w-1/2 p-2 gap-2 bg-white rounded-md shadow-md">
    {{-- Close btn --}}
    <button type="button" id="popup-close" class="absolute top-3 right-3 w-6 text-gray-500 hover::text-black">
        <img src="{{ asset('/icons/ic_close.svg') }}" alt="">
    </button>

    <img src="{{ $product->image_uri ? asset('/storage/' . $product->image_uri) : 'image.jpg' }}" alt="product image"
         class="w-1/2 aspect-square object-cover rounded-md overflow-hidden">

    {{--    <h2 class="text-2xl">{{ $product->name }}</h2>--}}
    <div class="flex flex-col w-full max-w-1/2 p-2 justify-between">
        <div class="flex flex-col w-full text-start">
            <a href="{{ route('menus.index') . '?category_id=' . $product->category->id }}"
               class="w-fit text-base font-medium text-secondary">{{ $product->category->name }}</a>

            <h2 class="text-2xl font-medium">{{ $product->name }}</h2>

            <div class="flex w-full py-2 justify-between items-center">
                <h4 class="font-medium text-2xl text-secondary">Rp{{ number_format($product->price, 0, ',', '.') }}</h4>
                <p class="">4,7⭐</p>
            </div>

            <p class="w-full">
                {{ $product->description }}
            </p>
        </div>

        @if(auth()->user()->role != 'admin')

            <form action="{{ route('cart.add') }}" method="POST" class="flex w-full gap-2 justify-center">
                @csrf

                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="relative flex w-1/3 items-center justify-center rounded-full border-2 border-secondary">
                    <p id="error-qty" class="absolute -top-6 hidden w-max text-red-500 text-xs overflow-visible"></p>

                    <button type="button" id="qty-dec"
                            class="h-full rounded-l-full text-2xl pr-3 pl-2 hover:bg-gray-200">-
                    </button>

                    <input
                        type="number"
                        id="qty-input"
                        name="quantity"
                        value="1"
                        min="1"
                        max="100"
                        class="w-1/2 text-center h-full focus:outline-none [&::-webkit-inner-spin-button]:appearance-none
                hover:bg-gray-200"
                        required>

                    <button type="button" id="qty-inc"
                            class="h-full rounded-r-full text-2xl pr-2 pl-3 hover:bg-gray-200">+
                    </button>
                </div>

                <button
                    id="add-to-cart"
                    type="submit"
                    class="flex-1 py-3 rounded-full text-white bg-secondary hover:opacity-80">
                    Tambahkan ke keranjang
                </button>
            </form>
        @endif
    </div>

</div>
