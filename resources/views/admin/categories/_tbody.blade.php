@forelse ($categories as $category)
    <tr class="border-t">
        <td class="px-4 py-4">
            <div class="line-clamp-1">
                {{ $category->name }}
            </div>
        </td>
        <td class="px-4 py-4 line-clamp-2">
            <div class="line-clamp-2">
                {{ $category->description }}
            </div>
        </td>
        <td class="px-4 py-4">
            <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600">Edit</a>
            <form action="{{ route('admin.categories.destroy', parameters: $category->id) }}"
                  method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 ml-2"
                        onclick="return confirm('Yakin hapus kategori ini?')">Hapus
                </button>
            </form>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="3" class="py-24 text-center text-gray-500">
            Tidak ditemukan.
        </td>
    </tr>
@endforelse
