@extends('layouts.app')

@section('content')
    {{-- Hero section --}}
    <section id="hero"
             class="flex w-full h-screen px-6 sm:px-12 lg:px-24 py-4 bg-[url('../../public/hero-bg.jpg')] bg-cover">
        <div class="max-w-lg flex flex-col m-auto p-2 gap-2 text-center backdrop-blur-xs md:backdrop-blur-none">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-display text-black">Hidangan terbaik untuk selera
                Anda.</h1>
            <p class="text-accent1">
                Temukan menu yang sesuai dengan kebutuhan dan keinginan Anda.
                Agenda makan bersama, event, atau paket makan kelompok, kami melayani semuanya.
            </p>
            <div class="w-full flex mt-12 gap-4 justify-center flex-wrap">
                <a href="#menu-types"
                   class="px-6 py-3 rounded-full bg-secondary text-white font-semibold border-2 border-secondary">
                    Jelajahi
                </a>
                <a href="{{ route('menus.index') }}"
                   class="px-6 py-3 rounded-full bg-transparent text-accent1 font-semibold border-2 border-accent1">
                    Lihat Daftar Menu
                </a>
            </div>
        </div>
    </section>

    {{-- Browse menu section --}}
    <section id="menu-types" class="w-full flex flex-col px-6 sm:px-12 lg:px-24 py-16 gap-12 bg-white">
        {{-- Heading --}}
        <div class="w-full text-center">
            <h2 class="text-3xl sm:text-4xl font-display">Yang kami tawarkan</h2>
        </div>

        {{-- Card Container --}}
        <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 px-4 sm:px-12 lg:px-32 gap-8 justify-between">
            {{-- Card --}}
            @foreach($categories as $category)
                <div
                    class="min-h-full flex flex-col p-4 pt-8 pb-6 gap-2 items-center text-center border border-gray-300 rounded-lg">
                    <div class="w-16 mb-4 p-3 bg-gray-300 rounded-full">
                        <img src="{{ asset($category->image_uri ?? '/icons/ic_close.svg') }}" alt="">
                    </div>

                    <h4 class="font-medium text-lg">{{ $category->name }}</h4>
                    <p class="h-full font-light text-sm text-accent1 line-clamp-2">{{ $category->description }}</p>
                    {{-- Link --}}
                    <a href="{{ route('menus.index') }}" class="mt-2 font-medium text-sm text-secondary">Eksplor
                        Menu</a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Best seller --}}
    <section id="best-seller" class="w-full flex flex-col px-6 sm:px-12 lg:px-24 py-24 bg-primary">
        {{-- Heading --}}
        <div class="w-full text-center">
            <h2 class="text-3xl sm:text-4xl font-display">Menu teratas kami</h2>
        </div>

        {{-- Top menus --}}
        <div class="grid grid-cols-4">

        </div>
    </section>

    {{-- About us section --}}
    <section id="about-us"
             class="w-full flex flex-col lg:flex-row px-6 sm:px-12 lg:px-48 py-24 gap-8 items-center bg-white">
        {{-- Card --}}
        <div class="w-full lg:w-1/2">
            <img class="w-full bg-gray-400 aspect-square rounded-2xl" src="{{ asset('/hero-bg.jpg') }}" alt="About us"/>
        </div>

        {{-- Text content --}}
        <div class="w-full lg:w-1/2 flex flex-col gap-4">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-display">Kami menyediakan hidangan terbaik untuk kebutuhan
                Anda.</h2>
            <p class="">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet, harum labore laborum nisi
                porro voluptatum! Accusantium consectetur, dolor, expedita inventore iusto natus nemo neque numquam
                praesentium sit ullam, ut vel.</p>
        </div>
    </section>

    {{-- Reviews section --}}
    <section class="w-full flex flex-col px-6 sm:px-12 lg:px-24 py-12 gap-12 bg-primary">

        <h2 class="text-3xl sm:text-4xl font-display text-center text-black">
            Apa kata pelanggan kami
        </h2>

        <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">

            {{-- Review card 1 --}}
            <div class="flex flex-col p-4 gap-2 bg-white rounded-md shadow-md">
                <h4 class="text-lg text-secondary font-semibold">
                    “Makanannya enak banget! Fresh dan porsinya pas.”
                </h4>
                <p class="text-gray-600">
                    Sudah pesan beberapa kali dan selalu puas. Pelayanan cepat dan ramah. Recommended banget untuk acara kantor!
                </p>
                <p class="text-sm text-gray-400 mt-2">— Rina Pratiwi</p>
            </div>

            {{-- Review card 2 --}}
            <div class="flex flex-col p-4 gap-2 bg-white rounded-md shadow-md">
                <h4 class="text-lg text-secondary font-semibold">
                    “Harga terjangkau dan rasa juara.”
                </h4>
                <p class="text-gray-600">
                    Cocok untuk konsumsi harian. Bumbunya mantap dan selalu hangat pas sampai. Definitely akan order lagi.
                </p>
                <p class="text-sm text-gray-400 mt-2">— Farhan Nugraha</p>
            </div>

            {{-- Review card 3 --}}
            <div class="flex flex-col p-4 gap-2 bg-white rounded-md shadow-md">
                <h4 class="text-lg text-secondary font-semibold">
                    “Layanan cepat, makanan bersih dan higienis.”
                </h4>
                <p class="text-gray-600">
                    Tim kurirnya sopan dan tepat waktu. Makanannya pun aman dan rasanya tetap konsisten. Suka banget!
                </p>
                <p class="text-sm text-gray-400 mt-2">— Siti Aminah</p>
            </div>

        </div>
    </section>


@endsection
