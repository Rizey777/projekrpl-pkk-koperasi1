<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(to right, #f0fdf4, #d1fae5);
        }
    </style>
</head>
<body class="text-gray-800 font-sans">

    <div class="max-w-4xl mx-auto py-10 px-4">
        <h1 class="text-3xl font-bold text-green-700 mb-8 text-center">📜 Riwayat Pesanan Anda</h1>

        @if($orders->isEmpty())
            <div class="text-center text-gray-500 text-lg">Belum ada pesanan yang dilakukan.</div>
        @else
            @foreach($orders as $order)
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="mb-2">
                        <p><strong>🧑 Nama:</strong> {{ $order->customer_name }}</p>
                        <p><strong>🏫 Kelas:</strong> {{ $order->customer_class }}</p>
                        <p><strong>📱 Kontak:</strong> {{ $order->contact }}</p>
                        <p><strong>💰 Total Harga:</strong> Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
                    </div>

                    <div class="mt-4">
                        <h2 class="font-semibold mb-2">📦 Item Pesanan:</h2>
                        <ul class="list-disc ml-5 text-sm text-gray-700">
                            @foreach($order->items as $item)
                                <li>
                                    {{ $item->product->name }} x {{ $item->quantity }}
                                    - Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        @endif

        <div class="mt-8 text-center">
            <a href="{{ route('products.index') }}" class="inline-block bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">
                ← Kembali 
            </a>
        </div>
    </div>

</body>
</html>
