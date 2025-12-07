<div id="mobile-menu"
     class="fixed inset-0 z-50 bg-black/40 backdrop-blur-sm hidden opacity-0 transition duration-300">

    <div class="absolute top-0 left-0 w-full bg-primary text-secondary rounded-b-3xl shadow-xl
                transform -translate-y-10 opacity-0 transition duration-300"
         id="mobile-menu-content">

        <div class="flex justify-between items-center px-6 py-4">
            <div class="text-2xl font-bold">Mbok Tomblok</div>

            <!-- Close button -->
            <button id="mobile-menu-close" class="p-2 rounded-full bg-accent2/20">
                <img src="{{ asset('icons/ic_close.svg') }}" alt="" class="w-5">
            </button>
        </div>

        <div class="px-6 pb-6 flex flex-col gap-3 text-lg font-medium">

            <a href="{{ route('home') }}"
               class="py-2 px-3 rounded-xl hover:bg-accent2 hover:text-white transition">
                Beranda
            </a>

            <a href="{{ route('home') }}#about"
               class="py-2 px-3 rounded-xl hover:bg-accent2 hover:text-white transition">
                Profil
            </a>

            <a href="{{ route('menus.index') }}"
               class="py-2 px-3 rounded-xl hover:bg-accent2 hover:text-white transition">
                Menu
            </a>

            <a href="{{ route('home') }}#contact"
               class="py-2 px-3 rounded-xl hover:bg-accent2 hover:text-white transition">
                Kontak
            </a>

            @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard.index') }}"
                   class="py-2 mt-2 px-3 rounded-xl border border-secondary text-secondary hover:bg-secondary hover:text-white transition">
                    Dashboard
                </a>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="py-2 mt-2 px-3 rounded-xl border border-secondary text-secondary hover:bg-secondary hover:text-white transition">
                    Login
                </a>
            @endguest

        </div>
    </div>

</div>
