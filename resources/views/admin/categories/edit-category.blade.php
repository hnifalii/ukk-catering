@extends('layouts.admin')

@section('content')
    <div class="p-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-semibold mb-6">Edit Kategori</h2>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.categories.update', $categories->id) }}" method="POST"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @method('PUT')

            {{-- Category name --}}
            <div>
                <label class="block text-sm font-medium">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $categories->name) }}"
                       class="w-full p-2 border rounded-lg focus:ring focus:ring-indigo-200">
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-medium">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full p-2 border rounded-lg focus:ring focus:ring-indigo-200">{{ old('description', $categories->description) }}</textarea>
            </div>

            <button type="submit" id="submit-btn" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Simpan Perubahan
            </button>
        </form>

        <script>

            document.querySelector("form").addEventListener("submit", function () {
                document.getElementById("submit-btn").disabled = true;
                document.getElementById("submit-btn").textContent = "Memproses...";
            })
        </script>
    </div>
@endsection
