<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Catering</title>

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex flex-col bg-primary font-sans">

@php
    $cart = null;
    $items = [];

    if(auth()->check()) {
        $cart = \App\Models\Cart::firstOrCreate(['user_id' => auth()->id()]);
        $items = \App\Models\CartItem::with('product')->where('cart_id', $cart->id)->get();
    }

@endphp

{{-- Header --}}
<header class="w-full sticky top-0 z-40">
    <div class="w-full flex px-4 lg:px-24 py-2 justify-between items-center bg-accent1 text-white">
        <div class="flex flex-1">
            <a href="https://maps.app.goo.gl/3LFW5Ew9exooHHrS9" target="_blank" class="text-sm line-clamp-1">
                Jl. Kaligawe Raya No.97, Gayamsari, Kota Semarang
            </a>
        </div>
        <div class="flex flex-1 justify-end">
            <a href="https://wa.me/628997108614" target="_blank" class="flex gap-1 items-center">
                <img src="{{ asset('icons/ic_phone.svg') }}" alt="" class="w-6 p-1 rounded-full bg-accent2">
                <p class="text-sm">+62 899 7108 614</p>
            </a>
        </div>
    </div>

    {{-- Navbar --}}
    <div class="w-full flex px-4 lg:px-24 py-6 justify-between items-center bg-primary">
        <div class="text-secondary text-3xl font-bold font-display">
            Mbok Tomblok
        </div>
        <nav class="hidden lg:flex gap-4 justify-between items-center align-middle">
            <a href="{{ route('home') }}"
               class="@if (Route::is('home')) bg-accent2 @endif rounded-full px-3 py-1 hover:underline">
                Beranda
            </a>
            <a href="{{ route('home') }}#about"
               class="@if (Route::is('home')) bg-accent2 @endif rounded-full px-3 py-1 hover:underline">
                Profil
            </a>
            <a href="{{ route('menus.index') }}"
               class="@if (Route::is('menus.index')) bg-accent2 @endif rounded-full px-3 py-1 hover:underline">
                Menu
            </a>
            <a href="{{ route('home') }}#contact" class="rounded-full px-3 py-1 hover:underline">Kontak</a>
        </nav>
        @auth
            <div class="hidden lg:flex gap-4 items-center">
                @if(auth()->user()->role === 'user')
                    <button id="cart-btn" class="size-12 rounded-full hover:opacity-60 hover:cursor-pointer">
                        <img src="{{ asset('/icons/ic_cart.svg') }}" alt="" class="size-12 p-2">
                    </button>
                @endif
                <a
                    href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard.index') }}"
                    class="px-5 py-2 rounded-full bg-transparent hover:bg-secondary text-secondary hover:text-white font-medium border-2 border-secondary transition-color duration-200 active:scale-95">
                    Dashboard
                </a>
            </div>
        @endauth

        @guest
            <a
                href="{{ route('login') }}"
                class="hidden lg:block px-5 py-2 rounded-full bg-transparent hover:bg-secondary text-secondary hover:text-white font-medium border-2 border-secondary transition-color duration-200 active:scale-95">
                Login
            </a>
        @endguest

        <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-lg bg-accent2/20">
            <img src="{{ asset('/icons/ic_menu.svg') }}" class="w-6" alt="">
        </button>
    </div>
</header>

@include('layouts._mobile-nav')

{{-- Main content --}}
<main class="min-h-screen">
    @if (session('success'))
        <div class="fixed top-50 bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    @yield(section: 'content')
</main>

<div id="cart-backdrop"
     class="fixed inset-0 z-50 hidden h-full backdrop-brightness-75 opacity-0 transition duration-200">
    @include('layouts._cart')
</div>

{{--  Footer  --}}
<footer class="bottom-0 w-full px-4 lg:px-24 pt-12 bg-accent1">
    <div class="w-full flex mb-12 gap-8 justify-between text-accent2">
        {{-- Logo and address --}}
        <div class="flex flex-col flex-1 gap-4">
            <div class="text-secondary text-3xl font-bold font-display">
                LOGO
            </div>
            <a href="https://maps.app.goo.gl/3LFW5Ew9exooHHrS9" target="_blank" class="">
                Jl. Kaligawe Raya No.97, Tambakrejo, Kec. Gayamsari, Kota Semarang, Jawa Tengah 50174
            </a>

            {{-- Contact number (WhatsApp) --}}
            <a href="https://wa.me/628997108614" target="_blank" class="flex gap-2 items-center">
                <img src="{{ asset('icons/ic_phone.svg') }}" alt="" class="w-8 p-1.5 rounded-full bg-accent2">
                <p>+62 899 7108 614</p>
            </a>
        </div>

        {{-- Link groups --}}
        <div class="flex flex-1 gap-4 justify-end">
            {{-- Page Links --}}
            <div class="flex flex-col gap-2">
                <h4 class="text-lg font-semibold">Links</h4>
                <div class="flex flex-col gap-1 text-sm">
                    <a href="">Beranda</a>
                    <a href="">Profil</a>
                    <a href="">Menu</a>
                    <a href="">Kontak</a>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <h4 class="text-lg font-semibold">Quick Action</h4>
                <div class="flex flex-col gap-1 text-sm">
                    <a href="">Beranda</a>
                    <a href="">Profil</a>
                    <a href="">Menu</a>
                    <a href="">Kontak</a>
                </div>
            </div>
        </div>

        {{--        <div>--}}
        {{--            <h4>Test</h4>--}}
        {{--            --}}
        {{--        </div>--}}


    </div>
    {{-- Copyright --}}
    <div class="w-full py-8 text-center text-accent2 border-t border-t-accent2">
        &copy;2025. Pawon Mbok Tomblok.
    </div>

</footer>

<script>
    // Header
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileContent = document.getElementById('mobile-menu-content');
    const mobileClose = document.getElementById('mobile-menu-close');

    function openMobileMenu() {
        mobileMenu.classList.remove('hidden');
        setTimeout(() => {
            mobileMenu.classList.remove('opacity-0');
            mobileContent.classList.remove('-translate-y-10', 'opacity-0');
        }, 10);
    }

    function closeMobileMenu() {
        mobileMenu.classList.add('opacity-0');
        mobileContent.classList.add('-translate-y-10', 'opacity-0');
        setTimeout(() => mobileMenu.classList.add('hidden'), 300);
    }

    mobileBtn?.addEventListener('click', openMobileMenu);
    mobileClose?.addEventListener('click', closeMobileMenu);

    mobileMenu?.addEventListener('click', (e) => {
        if (e.target === mobileMenu) closeMobileMenu();
    });


    // cart logics
    const cartBtn = document.querySelectorAll('#cart-btn')
    const cartPopup = document.getElementById('cart-backdrop')
    let cartOpened = false

    function toggleCart() {
        if (!cartOpened) {
            cartOpened = true
            cartPopup.classList.remove('hidden')
            cartPopup.classList.remove('opacity-0')
            cartPopup.classList.remove('opacity-100')
        } else {
            cartOpened = false
            cartPopup.classList.add('hidden')
            cartPopup.classList.remove('opacity-100')
            cartPopup.classList.add('opacity-0')
        }
        // cartOpened ? cartPopup.classList.remove('hidden') : cartPopup.classList.add('hidden')
        console.log(`Cart state:  ${cartOpened}`)
    }

    cartBtn.forEach((btn) => {
        btn.onclick = () => {
            toggleCart()
        }
    })

    // Close when clicked outside modal
    cartPopup.addEventListener('click', function (e) {
        if (!cartPopup.classList.contains('hidden') && e.target === cartPopup) {
            closeProductDetail()
        }
    })

    document.addEventListener("DOMContentLoaded", () => {
        const selectAll = document.getElementById("select-all");
        const itemCheckboxes = document.querySelectorAll(".cart-item-checkbox");
        const checkoutBtn = document.getElementById("checkout-btn");
        const totalText = document.getElementById("checkout-total");

        const products = @json($cart ? $cart->items->map(fn($i)=>[
        'id'=>$i->id,
        'price'=>$i->product->price,
        'qty'=>$i->quantity
    ]) : []);

        function updateTotal() {
            let total = 0;
            let hasSelected = false;

            itemCheckboxes.forEach(cb => {
                if (cb.checked) {
                    hasSelected = true;
                    const p = products.find(x => x.id == cb.value);
                    total += p.price * p.qty;
                }
            });

            checkoutBtn.disabled = !hasSelected;
            totalText.textContent = "Rp " + total.toLocaleString('id-ID');
        }

        selectAll.addEventListener("change", () => {
            itemCheckboxes.forEach(cb => cb.checked = selectAll.checked);
            updateTotal();
        });

        itemCheckboxes.forEach(cb => cb.addEventListener("change", updateTotal));
    });

</script>
</body>

</html>
