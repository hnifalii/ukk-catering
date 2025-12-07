{{-- Product card --}}
<div
    id="{{ $id }}"
    class="product-card card w-full text-center rounded-xl bg-white shadow-xs border-2 border-gray-200 object-cover overflow-hidden">
    <div class="w-full aspect-[5/4] overflow-hidden">
        <img src="{{ $imageUri ? asset('storage/' . $imageUri) : "/image.jpg" }}"
             class="w-full aspect-[5/4] object-cover hover:scale-105 transition duration-200" alt=""/>
    </div>
    <div class="flex flex-col px-4 py-6 gap-3 bg-white">
        <h3 class="font-medium text-xl text-secondary">
            Rp{{ number_format($price, 0, ',', '.') }}
        </h3>
        <h3 class="font-medium text-lg">{{ $name }}</h3>
        <p class="text-sm line-clamp-2">{{ $description }}</p>
    </div>
</div>
