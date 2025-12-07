<div id="cart"
     class="fixed right-0 flex flex-col w-full max-w-9/10 md:max-w-2/3 xl:max-w-2/5 h-full p-4 bg-white rounded-l-2xl">

    {{-- Header --}}
    <div class="flex pb-4 gap-2 items-center justify-between">
        <div class="flex gap-2 items-center">
            <button id="cart-btn" class="size-6 hover:opacity-70 hover:cursor-pointer">
                <img src="{{ asset('/icons/ic_close.svg') }}" alt="" class="size-6">
            </button>
            <h2 class="text-xl font-semibold">Keranjang Belanja</h2>
        </div>

        {{-- Select All --}}
        <label class="flex items-center gap-2 text-sm select-none cursor-pointer">
            <input type="checkbox" id="select-all" class="size-4">
            Pilih Semua
        </label>
    </div>

    {{-- Items --}}
    @php $cart = auth()->user()->cart ?? null; @endphp

    @if($cart && $cart->items->count() != 0)
        <form id="checkout-form" action="{{ route('checkout.show') }}" method="GET"
              class="flex flex-col justify-between h-full">

            <div id="cart-item-list" class="space-y-2 overflow-y-auto pr-2">


                @foreach($cart->items as $item)
                    <div class="flex gap-2 items-start border-b pb-3">

                        {{-- Checkbox pilih item --}}
                        <input type="checkbox" name="items[]" value="{{ $item->id }}"
                               class="cart-item-checkbox mt-2 size-4">

                        {{-- Component cart item --}}
                        <x-cart-item
                            id="{{ $item->id }}"
                            name="{{ $item->product->name }}"
                            price="{{ $item->product->price }}"
                            description="{{ $item->product->description }}"
                            imageUri="{{ $item->product->image_uri }}"
                            quantity="{{ $item->quantity }}" />
                    </div>
                @endforeach

            </div>

            {{-- Checkout Summary --}}
            <div class="mt-4 border-t pt-4">
                <div class="flex justify-between text-lg font-semibold mb-3">
                    <span>Total</span>
                    <span id="checkout-total">Rp 0</span>
                </div>

                <button type="submit"
                        id="checkout-btn"
                        class="w-full py-3 bg-secondary text-white text-center rounded-xl text-lg disabled:opacity-40 disabled:cursor-not-allowed"
                        disabled>
                    Checkout
                </button>
            </div>

        </form>
    @else
        <div class="flex flex-col items-center justify-center h-full">
            <h1 class="text-center text-gray-400 py-10">Keranjang Kosong</h1>
        </div>
    @endif

</div>
