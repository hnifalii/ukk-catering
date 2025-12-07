@forelse ($products as $product)
    <tr class="border-t">
        <td class="px-4 py-2">
            <div class="max-w-16 aspect-square rounded-md overflow-hidden">
                <img src="{{ $product->image_uri ? asset('storage/' . $product->image_uri) : "/image.jpg" }}"
                     alt="Product image" class="size-full object-cover">
            </div>
        </td>

        <td class="px-4 py-4">
            <div class="line-clamp-2">
                {{ $product->name }}
            </div>
        </td>

        <td class="px-4 py-4">
            <div class="line-clamp-2">
                {{ $product->category->name ?? '-' }}
            </div>
        </td>

        <td class="px-4 py-4">
            <div class="line-clamp-2">
                {{ $product->description ?? '-' }}
            </div>
        </td>

        <td class="px-4 py-4">
            <div class="line-clamp-1">
                Rp{{ number_format($product->price, 0, ',', '.') }}
            </div>
        </td>

        <td class="px-4 py-4">
            <div class="line-clamp-1">
                -
            </div>
        </td>

        <td class="px-4 py-4">
            <div class="w-fit px-2 py-1 rounded-md line-clamp-1 {{ $product->status == 'active' ? 'bg-green-300' : 'bg-red-300' }}">
                {{ $product->status == 'active' ? 'Aktif' : 'Nonaktif'}}
            </div>
        </td>

        <td class="px-4 py-2">
            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600">Edit</a>
            <form action="{{ route('admin.products.destroy', parameters: $product->id) }}"
                  method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 ml-2 hover:cursor-pointer"
                        onclick="return confirm('Yakin hapus produk ini?')">Hapus
                </button>
            </form>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="100" class="py-24 text-center text-gray-500">
            Tidak ditemukan.
        </td>
    </tr>
@endforelse
