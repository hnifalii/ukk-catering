@extends('layouts.admin')

@section('content')
    <div class="p-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-semibold mb-6">Edit Produk</h2>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @method('PUT')

            {{-- Upload Image --}}
            <div class="w-fit max-h-48 overflow-hidden">
                <div id="img-container"
                     class="relative max-h-48 rounded-md overflow-hidden hover:cursor-pointer ">
                    <div id="preview-hover"
                         class="absolute right-0 top-0 z-10 hidden size-full backdrop-brightness-75 text-center">
                        <p class="flex size-full text-center items-center text-accent2">Klik untuk mengganti gambar.</p>
                    </div>
                    <img id="preview-img" src="{{ asset('storage/' . $product->image_uri) }}" alt="Product image"
                         class="max-h-48 object-contain">
                </div>
                <input type="file" id="image_uri" name="image_uri" accept=".jpg, .jpeg, .png" class="hidden">
            </div>

            <div>
                <label class="block text-sm font-medium">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                       class="w-full p-2 border rounded-lg focus:ring focus:ring-indigo-200">
            </div>

            <div>
                <label class="block text-sm font-medium">Harga</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}"
                       class="w-full p-2 border rounded-lg focus:ring focus:ring-indigo-200">
            </div>

            <div>
                <label class="block text-sm font-medium">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full p-2 border rounded-lg focus:ring focus:ring-indigo-200">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium">Kategori</label>
                <select name="category_id" class="w-full p-2 border rounded-lg focus:ring focus:ring-indigo-200">
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Status</label>
                <select name="status" class="w-full p-2 border rounded-lg focus:ring focus:ring-indigo-200">
                    <option value="active" {{ $product->status === 'active' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="inactive" {{ $product->status === 'inactive' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="flex gap-2 justify-end">
                <a href="{{ route('admin.products.index') }}"
                   class="px-4 py-2 rounded bg-gray-300 text-gray-700">Batal</a>
                <button type="submit" id="submit-btn"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>

        <script>

            document.querySelector("form").addEventListener("submit", function () {
                document.getElementById("submit-btn").textContent = "Memproses...";
                document.getElementById("submit-btn").disabled = true;
            })

            const imageContainer = document.getElementById("img-container");
            const previewHover = document.getElementById("preview-hover");
            const previewImg = document.getElementById("preview-img");
            const fileInput = document.getElementById("image_uri");

            imageContainer.addEventListener("mouseover", () => previewHover.classList.remove("hidden"));
            imageContainer.addEventListener("mouseout", () => previewHover.classList.add("hidden"));

            previewHover.addEventListener("click", () => fileInput.click())

            fileInput.addEventListener("change", (e) => {
                const file = e.target.files[0];

                if (!file) return;

                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target.result;
                }
                reader.readAsDataURL(file);
            })
        </script>
    </div>
@endsection
