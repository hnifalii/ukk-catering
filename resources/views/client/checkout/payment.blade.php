<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Transfer Dana</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<header class="p-4 bg-primary text-white flex items-center">
    <a href="{{ route('home') }}" class="mr-3">
        <img src="{{ asset('/icons/ic_close.svg') }}" class="size-6">
    </a>
    <h2 class="text-lg font-semibold">Pembayaran</h2>
</header>

<main class="max-w-xl mx-auto p-4 space-y-4">

    <!-- INSTRUKSI -->
    <section class="bg-white p-4 rounded-xl shadow">
        <h3 class="font-semibold text-lg mb-2">Transfer Dana</h3>

        <p class="text-sm text-gray-700">
            Silakan transfer total pembayaran ke nomor berikut:
        </p>

        <div class="mt-3 p-3 border rounded-xl bg-gray-50">
            <p class="font-semibold">No. Dana:</p>
            <p class="text-lg font-bold text-secondary">0899-7108-614<span class="ml-4 text-gray-500 font-normal">a.n. Ana Widiastuti</span></p>
        </div>

        <p class="text-sm mt-3">
            Total Pembayaran:
            <span class="font-bold text-secondary">
                Rp{{ number_format($order->total_price, 0, ',', '.') }}
            </span>
        </p>

        <p class="text-xs text-gray-500 mt-2">
            Setelah transfer, klik tombol di bawah untuk melanjutkan.
        </p>
    </section>

    <!-- BUTTON -->
    <a href="{{ route('checkout.success', $order->id) }}"
       class="block w-full py-3 text-center text-white font-semibold bg-secondary rounded-xl hover:opacity-90">
        Saya Sudah Transfer
    </a>

</main>

</body>
</html>
