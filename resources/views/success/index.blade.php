<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Berhasil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex items-center justify-center px-4 py-10 text-gray-800">

    <div class="max-w-md w-full bg-white shadow-2xl rounded-3xl p-10 border border-blue-200 text-center">
        <h1 class="text-3xl font-bold text-blue-700 mb-4">🎉 Pesanan Berhasil!</h1>

        <p class="text-gray-600 mb-2 text-sm">
            Terima kasih, <span class="font-semibold text-blue-700">{{ $order->customer_name }}</span>!
        </p>
        <p class="text-gray-600 mb-6 text-sm">
            Pesanan kamu dengan ID <span class="font-mono text-sm font-bold bg-blue-100 text-blue-700 px-2 py-1 rounded">{{ $order->formatted_id }}</span> telah berhasil dikonfirmasi.
        </p>

        <a href="{{ route('products.index') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-2 rounded-lg shadow transition duration-200">
            ← Kembali ke Beranda
        </a>
    </div>

</body>
</html>
