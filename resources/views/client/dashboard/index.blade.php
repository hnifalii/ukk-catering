<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard - Pawon Mbok Tomblok</title>

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="sticky top-0 z-40 flex w-full pr-24 pl-12 py-6 items-center justify-between bg-primary">
    <div class="flex gap-6 items-center">
        <a href="{{ route('home') }}" class="hover:opacity-70">
            <img src="{{ asset('/icons/ic_close.svg') }}" alt="back" class="size-6">
        </a>
        <h2 class="text-xl font-semibold text-secondary">Dashboard</h2>
    </div>
    <div class="flex gap-2 items-center">
        <img src="{{ asset('/icons/ic_user.svg') }}" alt="user profile photo"
             class="size-10 p-2 bg-gray-200 rounded-full">
        {{ auth()->user()->name }}
    </div>
</header>

<div class="w-fit px-24 py-4">
    <nav class="flex w-fit p-1 gap-2 items-center rounded-lg bg-gray-100">
        <a href="{{ route('dashboard.index') }}"
           class="{{ Route::is('dashboard.index') ? 'bg-white' : '' }}  rounded-lg px-4 py-1">Overview</a>
        <a href="{{ route('dashboard.orders.index') }}"
           class="{{ Route::is('dashboard.orders.*') ? 'bg-white' : '' }}  rounded-lg px-4 py-1">Riwayat</a>
        <a href="{{ route('dashboard.address.index') }}"
           class="{{ Route::is('dashboard.address.*') ? 'bg-white' : '' }}  rounded-lg px-4 py-1">Alamat</a>
    </nav>
</div>

<main class="">
    @yield(section: 'content')
</main>


</body>
</html>
