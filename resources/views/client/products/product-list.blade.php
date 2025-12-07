@extends('layouts.app')

@section('content')
    <div class="relative w-full min-h-screen px-24 text-center bg-white">
        {{-- Heading --}}
        <div class="py-10">
            <h1 class="font-display text-6xl text">Menu Kami</h1>
            <p class="py-4 font-sans text-accent1">We consider all the drivers of change gives you the components you
                need to
                change to create a truly happens.</p>
        </div>

        <div class="flex flex-col w-full px-48 gap-2 items-center">
            {{-- Search bar and sort--}}
            <div class="flex w-full gap-2 justify-center">
                {{-- Search bar--}}
                <div class="relative w-64 items-center">
                    <label for="keyword" class="absolute z-10 left-2.5 top-2.5 w-5">
                        <img src="{{ asset('/icons/ic_search.svg') }}" alt="Search" class="">
                    </label>
                    <input type="text" id="keyword" placeholder="Cari produk..."
                           class="w-full border border-accent2 rounded-full px-8 py-2 focus:outline-accent1">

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
                {{-- Sort filter --}}
                <select id="sort" class="border border-accent2 rounded-full p-2 outline-accent1 focus:outline-1">
                    <option value="">Urutan default</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah
                    </option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi
                    </option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama (A-Z)</option>
                    <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama (Z-A)</option>
                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Rating</option>
                </select>
            </div>

            {{-- Category filter chip --}}
            <div class="flex w-full gap-2 justify-center items-center">

                <a href="{{ route('menus.index') }}"
                   class="px-5 py-2 rounded-full font-medium border border-accent2 hover:opacity-80
               {{ request('category_id') == '' ? 'bg-secondary text-white' : 'text-black' }}
               ">
                    Semua
                </a>
                {{-- Looping categories --}}
                @foreach ($categories as $category)
                    <a href="{{ route('menus.index', ['category_id' => $category['id']]) }}"
                       class="px-5 py-2 rounded-full font-medium border border-accent2 hover:opacity-80
                    {{ request('category_id') == $category['id'] ? 'bg-secondary text-white' : 'text-black' }}
                    ">
                        <p>{{ $category['name'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Filtered menu list --}}
        <div id="product-list" class="flex flex-col w-full gap-4 pt-6">
            @include('client.products._product-list')
        </div>

        {{-- Contact --}}
        <div class="w-full flex justify-center px-24 py-12">
            <div class="max-w-1/2 w-full flex flex-col p-16 gap-2 items-center bg-primary shadow-sm rounded-lg">
                <h2 class="text-4xl font-medium text-secondary">Tidak menemukan menu yang Anda inginkan?</h2>
                <h6 class="text-xl">Sampaikan permintaan kustom Anda.</h6>
                <a href="https://wa.me/628997108614?text=Halo,%20saya%20ingin%20memesan..." target="_blank"
                   class="flex w-fit mt-8 pr-8 pl-4 py-4 gap-2 items-center bg-secondary text-white font-medium rounded-full">
                    <img src="{{ asset('/icons/ic_whatsapp.svg') }}" alt="contact us" class="size-8">
                    Hubungi Kami
                </a>
            </div>
        </div>

        {{-- Menu detail popup --}}
        <div
            id="product-popup"
            class="fixed inset-0 z-50 hidden size-full items-center justify-center opacity-0 backdrop-brightness-75 transition duration-100"
        >
            {{-- @include('client.products._product-detail') --}}
        </div>

        <script>
            // Loading search spinner effect
            // Get elements
            const searchInput = document.getElementById('keyword');
            const spinner = document.getElementById('loading-spinner');
            const sortSelect = document.getElementById('sort');
            const productList = document.getElementById('product-list');

            // Delay for execute
            let debounceTimeout = null;

            // Fetch specified products
            function fetchProducts() {
                const keyword = searchInput.value;
                const sort = sortSelect.value
                const categoryId = "{{ request('category_id') }}"

                spinner.classList.add('hidden');

                const params = new URLSearchParams();
                if (keyword) params.append('keyword', keyword);
                if (sort) params.append('sort', sort);
                if (categoryId) params.append('category_id', categoryId);

                fetch(`{{ route('menus.search') }}?` + params.toString())
                    .then(res => res.text())
                    .then(html => {
                        productList.innerHTML = html;
                    })
                    .finally(() => {
                        spinner.classList.add('hidden'); // hide spinner
                    })
            }

            // Live search
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimeout);
                debounceTimeout = setTimeout(fetchProducts, 300);
            });

            // Live sort
            sortSelect.addEventListener('change', function () {
                fetchProducts();
            })

            // Product detail popup
            const popup = document.getElementById('product-popup');
            const productCard = document.getElementById('product-card');

            // Script for product detail
            function initProductDetailEvents() {
                const qtyInput = document.getElementById("qty-input");
                const btnInc = document.getElementById("qty-inc");
                const btnDec = document.getElementById("qty-dec");
                const errQty = document.getElementById("error-qty");
                const btnClose = document.getElementById("popup-close");

                if (!qtyInput) return; // if failed to load

                // Close popup
                btnClose.addEventListener("click", () => closeProductDetail());

                // Increment
                btnInc.addEventListener("click", () => {
                    qtyInput.value = Number(qtyInput.value) + 1;
                    qtyInput.dispatchEvent(new Event("change"));
                });

                // Decrement
                btnDec.addEventListener("click", () => {
                    if (qtyInput.value > 1) {
                        qtyInput.value = Number(qtyInput.value) - 1;
                        qtyInput.dispatchEvent(new Event("change"));
                    }
                });

                // Validate
                qtyInput.addEventListener("change", () => {
                    if (qtyInput.value > 100) {
                        qtyInput.value = 100;
                        errQty.textContent = `Tidak bisa lebih dari 100`;
                        errQty.classList.remove("hidden");
                    } else {
                        errQty.classList.add("hidden");
                    }
                });
            }

            // Open product detail popup
            function openProductDetail(id) {
                fetch(`/menus/${id}`)
                    .then(res => res.text())
                    .then(html => {
                        popup.innerHTML = html;

                        popup.classList.remove('hidden');
                        popup.classList.add('flex');
                        document.body.classList.add('overflow-hidden');
                        setTimeout(() => {
                            popup.classList.remove('opacity-0');
                            popup.classList.add('opacity-100');
                        }, 10)

                        initProductDetailEvents()
                    })
            }

            // Card listener
            document.addEventListener('click', function (e) {
                const card = e.target.closest('.product-card');
                if (!card) return;

                const productId = card.id;

                openProductDetail(productId);
            });

            // Close product detail popup
            function closeProductDetail() {
                popup.classList.remove('opacity-100');
                popup.classList.add('opacity-0');
                document.body.classList.remove('overflow-hidden');

                setTimeout(() => {
                    popup.classList.remove('flex');
                    popup.classList.add('hidden');
                }, 100)
            }

            // Close when clicked outside modal
            popup.addEventListener('click', function (e) {
                if (!popup.classList.contains('hidden') && e.target === popup) {
                    closeProductDetail()
                }
            })

            // Add to cart
            function addToCart(productId, qty) {
                fetch(`/cart/add/${productId}`, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        "Accept": "application/json",
                    }
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert("Produk berhasil ditambahkan ke keranjang")
                        }
                    })
            }

            // const addToCartBtn = document.getElementById("add-to-cart-btn");
            // const qtyInput = document.getElementById("qty-input");
            //
            // addToCartBtn.addEventListener("click", () => {
            //     const productId = addToCartBtn.getAttribute("data-product-id");
            //     const qty = qtyInput.value
            //
            //     fetch("/cart/add", {
            //         method: "POST",
            //         headers: {
            //             "Content-Type": "application/json",
            //             "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            //         },
            //         body: JSON.stringify({
            //             product_id: productId,
            //             quantity: qty
            //         })
            //     })
            //         .then(res => res.json())
            //         .then(data => {
            //             if (data.success) {
            //                 console.log(data)
            //                 alert("Produk berhasil ditambahkan ke keranjang")
            //             }
            //         })
            // })

        </script>

    </div>
@endsection
