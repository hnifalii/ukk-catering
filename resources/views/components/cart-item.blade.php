{{-- Card item component --}}
<div class="card flex p-2 gap-2 rounded-md bg-gray-100">
    <div class="w-1/4 aspect-square rounded-md overflow-hidden">
        <img src="{{ $imageUri ? asset('/storage/' . $imageUri) : 'image.jpg'}}" alt="product image"
             class="w-full aspect-square object-cover hover:scale-[105%] transition duration-200">
    </div>
    <div class="flex flex-col gap-1">
        <h1>{{ $name }}</h1>
        <h1>{{ $price }}</h1>
        <p>{{ $quantity }}</p>
    </div>
</div>
