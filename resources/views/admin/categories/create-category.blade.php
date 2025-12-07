@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-8">
        <h1 class="text-2xl font-bold mb-6">Tambah Kategori Baru</h1>

        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data"
              class="space-y-6">
            @csrf

            {{-- Category name --}}
            <div>
                <label class="block font-medium mb-2" for="name">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full border border-accent2 rounded-lg px-4 py-2 focus:outline-accent1">
                @error('name')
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

            {{-- Button group --}}
            <div class="flex justify-end gap-3">
                {{-- Cancel --}}
                <a href="{{ route('admin.categories.index') }}"
                   class="px-4 py-2 rounded bg-gray-300 text-gray-700">Batal</a>
                {{-- Submit --}}
                <button type="submit" id="submit-btn" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 disabled:bg-blue-300">Simpan</button>
            </div>
        </form>

        <script>
            document.querySelector("form").addEventListener("submit", function () {
                document.getElementById("submit-btn").disabled = true;
                document.getElementById("submit-btn").textContent = "Memproses...";
            })
        </script>
    </div>
@endsection
