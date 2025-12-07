@extends('layouts.admin')

@section('content')
    <div class="flex w-full mb-4 justify-between items-center">
        <h1 class="text-2xl font-bold">Daftar Kategori</h1>
        <a href="{{ route('admin.categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md">
            + Tambah Kategori Baru
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="w-full bg-white rounded-md border-2 border-accent2">
        <div class="w-full flex p-2 gap-4 border-b border-accent2">
            {{-- Search bar--}}
            <div class="relative w-1/3 items-center">
                <label for="keyword" class="absolute z-10 left-2.5 top-2.5 w-5">
                    <img src="{{ asset('/icons/ic_search.svg') }}" alt="Search" class="">
                </label>
                <input type="text" id="keyword" placeholder="Cari kategori..."
                       class="w-full border border-accent2 rounded-md pl-8 pr-4 py-2 outline-accent1 focus:outline-1">

                {{-- Loading spinner --}}
                <div id="loading-spinner" class="hidden absolute right-3 top-2.5">
                    <svg class="animate-spin h-5 w-5 text-accent1" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </div>
            </div>

            {{-- Filter --}}
            <select id="filter" class="border border-accent2 rounded-lg p-2 outline-accent1 focus:outline-1">
                <option value="">Semua</option>
                <option value="recent">Terbaru</option>
                <option value="oldest">Terlama</option>
            </select>
        </div>

        <table class="w-full rounded-b-md">
            <thead>
            <tr class="text-left">
                <th class="w-1/4 p-4">Nama</th>
                <th class="p-4">Deskripsi</th>
                <th class="w-1/8 p-4">Aksi</th>
            </tr>
            </thead>
            <tbody id="category-table-body">
            @include('admin.categories._tbody')
            </tbody>
        </table>


        <script>
            // Get elements
            const searchInput = document.getElementById('keyword');
            const tableBody = document.getElementById('category-table-body');
            const spinner = document.getElementById('loading-spinner');

            // Delay for search execute
            let debounceTimeout = null;

            searchInput.addEventListener('input', function () {
                const keyword = this.value

                clearTimeout(debounceTimeout);
                debounceTimeout = setTimeout(() => {
                    spinner.classList.remove('hidden'); // show the spinner

                    // Send keyword to PHP
                    fetch(`{{ route('admin.categories.search') }}?keyword=${encodeURIComponent(keyword)}`)
                        .then(res => res.text())
                        .then(html => {
                            tableBody.innerHTML = html
                        })
                        .catch(err => console.log(err))
                        .finally(() => {
                            spinner.classList.add('hidden'); // hide spinner
                        });
                }, 300); // delay 300ms
            });
        </script>

    </div>

    {{-- <div class="mt-4">
    {{ $products->links() }}
</div> --}}
@endsection
