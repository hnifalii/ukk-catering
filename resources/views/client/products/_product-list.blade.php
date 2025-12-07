{{-- Handle if empty or not found --}}
@if($filteredProducts->isEmpty())
    <div class="w-full py-16">
        <h4 class="w-full text-lg font-semibold text-accent1">Mohon maaf, menu tidak ditemukan.</h4>
        <a href="{{ route('menus.index') }}" class="text-sm text-secondary font-medium hover:underline">Lihat
            menu lainnya.</a>
    </div>
@else
    {{-- Show menus grouped by category --}}
    @foreach ($filteredProducts as $categoryId => $groupedProduct)
        <div class="flex flex-col w-full text-start">
            {{-- Category name --}}
            <h6 class="text-xl font-semibold text-secondary">{{ $categories->firstWhere('id', $categoryId)->name }}</h6>

            {{-- Menu list --}}
            <div class="w-full grid grid-cols-5 py-2 gap-6">
                @foreach($groupedProduct as $product)
                    {{-- Product card --}}
                    <x-product-card
                        id="{{ $product->id }}"
                        name="{{ $product->name }}"
                        price="{{ $product->price }}"
                        description="{{ $product->description }}"
                        imageUri="{{ $product->image_uri }}"
                    />
                @endforeach
            </div>
        </div>
    @endforeach
@endif
