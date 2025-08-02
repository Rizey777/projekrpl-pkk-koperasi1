<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Saya</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
        }
    </style>
</head>
<body class="text-gray-800 font-sans">
    <div class="max-w-4xl mx-auto px-4 py-10">
        <h1 class="text-3xl font-bold text-green-700 mb-8 text-center">🛒 Keranjang Belanja</h1>

        @if(session('success'))
            <div class="mb-6 px-4 py-2 bg-green-100 border border-green-300 text-green-700 rounded shadow text-center">
                {{ session('success') }}
            </div>
        @endif

        @if(count($cartItems) > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-green-700 border-b">
                            <th class="pb-3">Produk</th>
                            <th class="pb-3">Harga</th>
                            <th class="pb-3">Jumlah</th>
                            <th class="pb-3">Total</th>
                            <th class="pb-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                            <tr class="border-b hover:bg-green-50 transition">
                                <td class="py-4 flex items-center gap-3">
                                    <img src="{{ $item['image'] ? asset('storage/' . $item['image']) : 'https://via.placeholder.com/64' }}"
                                         alt="{{ $item['name'] }}"
                                         class="w-16 h-16 object-cover rounded">
                                    <span>{{ $item['name'] }}</span>
                                </td>
                                <td>Rp{{ number_format($item['price'], 0, ',', '.') }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-6 text-right font-bold text-lg text-green-700">
                    Total: Rp{{ number_format($totalPrice, 0, ',', '.') }}
                </div>

                <div class="mt-6 text-right">
                   <a href="{{ route('checkout') }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow inline-block">
    ✅ Checkout Sekarang
</a>

                </div>
            </div>
        @else
            <p class="text-center text-gray-500">Keranjang kamu masih kosong. Yuk belanja dulu!</p>
        @endif

        <div class="mt-10 text-center">
            <a href="{{ route('products.index') }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded-full">
                ← Kembali ke Daftar Produk
            </a>
        </div>
    </div>
</body>
</html>
