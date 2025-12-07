<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - Pawon Mbok Tomblok</title>

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
<div class="flex flex-col w-full h-screen justify-center items-center bg-primary">
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
    <div
        class="flex flex-col min-w-1/4 px-2 py-10 text-center items-center rounded-md bg-white shadow-sm">
        <h1 class="mb-6 text-4xl font-display text-secondary">Mbok Tomblok</h1>
        <h2 class="mb-2 text-2xl font-medium">Selamat datang kembali</h2>
        <p class="mb-4">Masuk untuk melanjutkan

        <form action="{{ route('login.process') }}" method="POST" class="w-full px-12 text-start space-y-2">
            @csrf

            <div class="flex flex-col w-full gap-1">
                <label for="email">Email</label>
                <input id="email" name="email" type="email"
                       class="w-full p-2 focus:outline-secondary border border-accent1 rounded-md"
                       placeholder="john.doe@example.com" required autofocus autocomplete="email">
            </div>

            <div class="flex flex-col w-full gap-1">
                <label for="password">Password</label>
                <div class="relative w-full">
                    <input id="password" name="password" type="password"
                           class="w-full p-2 pr-8 focus:outline-secondary border border-accent1 rounded-md"
                           placeholder="••••••••" required minlength="8">
                    <img id="toggle-password" src="{{ asset('/icons/ic_eye-open.svg') }}" alt="toggle password"
                         class="absolute right-2 inset-y-2.5 w-6 opacity-70 hover:cursor-pointer hover:opacity-50">
                </div>
            </div>

            <div class="flex gap-2">
                <input id="remember" name="remember" type="checkbox" class="accent-secondary">
                <label for="remember">Ingat saya</label>
            </div>

            <button class="w-full py-2 mt-4 bg-secondary text-white rounded-md">Masuk</button>

            <p class="text-sm text-gray-500 text-center">
                Belum memiliki akun? <span><a href="{{ route('register') }}" class="font-medium text-secondary">Daftar</a></span>
            </p>
        </form>
    </div>
</div>

<script>
    const passwordInput = document.getElementById("password");
    const togglePasswordBtn = document.getElementById("toggle-password");

    let isShowed = false

    togglePasswordBtn.addEventListener("click", () => {
        if (!isShowed) {
            passwordInput.type = "text"
            togglePasswordBtn.src = "{{ asset('/icons/ic_eye-closed.svg') }}"
            isShowed = true
        } else {
            passwordInput.type = "password";
            togglePasswordBtn.src = "{{ asset('/icons/ic_eye-open.svg') }}"
            isShowed = false
        }

    })


</script>
</body>
</html>
