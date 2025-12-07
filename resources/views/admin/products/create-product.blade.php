@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-8">
        <h1 class="text-2xl font-bold mb-6">Tambah Produk Baru</h1>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
              class="space-y-6">
            @csrf

            {{-- Upload Image --}}
            <div class="w-fit max-h-48 overflow-hidden">
                <div
                    id="upload-container"
                    class="w-full flex flex-col items-center justify-center rounded-md border-2 border-accent2 border-dashed hover:bg-gray-100">
                    <label for="image_uri"
                           class="flex flex-col p-12 gap-2 items-center text-gray-500 hover:cursor-pointer">
                        <img src="{{ asset('/icons/ic_img-upload.svg') }}" alt="Upload gambar" class="w-12 opacity-20">
                        <span class="opacity-70">Upload gambar</span>
                    </label>

                    <input type="file" id="image_uri" name="image_uri" accept=".jpg, .jpeg, .png" class="hidden">
                    @error('image_uri')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div id="preview-container"
                     class="relative hidden max-h-48 rounded-md overflow-hidden hover:cursor-pointer ">
                    <div id="preview-hover"
                         class="absolute right-0 top-0 z-10 hidden size-full backdrop-brightness-75 text-center">
                        <p class="flex size-full text-center items-center text-accent2">Klik untuk mengganti gambar.</p>
                    </div>
                    <img id="preview-img" src="{{ asset('/image.jpg') }}" alt="Product image"
                         class="max-h-48 object-contain">
                </div>

            </div>

            {{-- Product name --}}
            <div>
                <label class="block font-medium mb-2" for="name">Nama Produk<span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full border border-accent2 rounded-lg px-4 py-2 focus:outline-accent1">
                @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Price --}}
            <div>
                <label class="block font-medium mb-2" for="price">Harga<span class="text-red-500">*</span></label>
                <input type="number" id="price" name="price" value="{{ old('price') }}" required
                       class="w-full border border-accent2 rounded-lg px-4 py-2 focus:outline-accent1">
                @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="block font-medium mb-2" for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full border border-accent2 rounded-lg px-4 py-2 focus:outline-accent1">{{ old('description') }}</textarea>
                @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- Category --}}
            <div>
                <label class="block font-medium mb-2" for="category_id">Kategori<span
                        class="text-red-500">*</span></label>
                <select id="category_id" name="category_id" required
                        class="w-full border border-accent2 rounded-lg px-4 py-2 focus:outline-accent1">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Button group --}}
            <div class="flex justify-end gap-3">
                {{-- Cancel --}}
                <a href="{{ route('admin.products.index') }}"
                   class="px-4 py-2 rounded bg-gray-300 text-gray-700">Batal</a>
                {{-- Submit --}}
                <button type="submit" id="submit-btn"
                        class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 disabled:bg-blue-300">Simpan
                </button>
            </div>
        </form>

        <script>

            document.querySelector("form").addEventListener("submit", function () {
                document.getElementById("submit-btn").textContent = "Memproses...";
                document.getElementById("submit-btn").disabled = true;
            })

            const fileInput = document.getElementById("image_uri");
            const uploadContainer = document.getElementById("upload-container");
            const previewContainer = document.getElementById("preview-container");
            const previewImg = document.getElementById("preview-img");
            const previewHover = document.getElementById("preview-hover");

            previewContainer.addEventListener("mouseover", () => previewHover.classList.remove("hidden"));
            previewContainer.addEventListener("mouseout", () => previewHover.classList.add("hidden"));

            previewHover.addEventListener("click", () => fileInput.click())

            fileInput.addEventListener("change", (e) => {
                const file = e.target.files[0];

                if (!file) return;

                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target.result;
                    previewContainer.classList.remove("hidden");
                }
                reader.readAsDataURL(file);

                uploadContainer.classList.add("hidden");
            })
        </script>
    </div>
@endsection
