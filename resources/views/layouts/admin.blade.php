<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Catering - Admin</title>

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex bg-primary font-sans">

{{-- Sidebar --}}
<aside class="fixed top-0 left-0 z-40 w-64 h-screen bg-accent1 text-white">
    <div class="relative w-full h-full">
        <div class="px-4 py-6">
            <a href="{{ route('admin.dashboard') }}">
                <h2 class="mb-4 text-xl text-center font-bold">Catering Dashboard</h2>
            </a>
            <nav class="flex flex-col gap-1">
                <div class="flex flex-col">
                    <a href="{{ route('admin.dashboard') }}"
                       class="hover:bg-gray-500 px-3 py-2 rounded {{ Route::is('admin.dashboard') ? 'bg-gray-500' : ''}}">Home</a>
                </div>

                <div class="flex flex-col gap-1">
                    <div class="flex gap-2 items-center">
                        <h2 class="text-xs text-gray-300">Kelola</h2>
                        <span class="w-full h-[1px] bg-gray-300"></span>
                    </div>

                    <a href="{{ route('admin.orders.index') }}"
                       class="hover:bg-gray-500 px-3 py-2 rounded {{ Route::is('admin.orders.*') ? 'bg-gray-500' : ''}}">Pesanan</a>
                    <a href="{{ route('admin.products.index') }}"
                       class="hover:bg-gray-500 px-3 py-2 rounded {{ Route::is('admin.products.*') ? 'bg-gray-500' : ''}}">Produk</a>
                    <a href="{{ route('admin.categories.index') }}"
                       class="hover:bg-gray-500 px-3 py-2 rounded {{ Route::is('admin.categories.*') ? 'bg-gray-500' : ''}}">Kategori</a>
                </div>
            </nav>
        </div>
        {{-- Profile --}}
        <div class="absolute left-0 bottom-0 flex w-full px-4 py-6 gap-3 bg-accent1 border-t items-center">
            <img src="{{ asset('/icons/ic_administrator.svg') }}" alt="profile photo"
                 class="size-10 p-2 bg-gray-300 aspect-square rounded-full border object-scale-up">
            <div class="flex flex-col w-full">
                <h2 class="line-clamp-1">{{ auth()->user()->name }}</h2>
                <p class="text-sm text-gray-300 line-clamp-1">{{ auth()->user()->role }}</p>
            </div>
            <a onclick="alert(`Anda yakin ingin logout?`)" href="{{ route('logout') }}" class="max-w-12 pl-2 hover:opacity-70">
                <img src="{{ asset('/icons/ic_logout.svg') }}" alt="logout" class="w-full">
            </a>
        </div>
    </div>
</aside>

{{-- Main content --}}
<main class="w-full ml-64 px-4 py-6">
    @yield(section: 'content')
</main>
</body>

</html>
