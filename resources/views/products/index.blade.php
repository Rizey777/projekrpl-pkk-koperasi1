<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Website PKK</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(to bottom right, #f0fdfa, #e0f2fe);
        }
        .card:hover {
            transform: scale(1.02);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="text-gray-800 font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-3xl md:text-4xl font-bold text-center text-teal-700 mb-10">🌿 Produk PKK & Koperasi 🌊</h1>

        <!-- Tombol Tambah Produk & Keranjang -->
        <div class="flex justify-between items-center flex-wrap gap-4 mb-10">
            <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full font-semibold transition shadow">
                ➕ Tambah Produk
            </a>

            <div class="relative">
                <a href="{{ route('cart.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full font-semibold transition shadow flex items-center gap-2">
                    🛒 <span>Keranjang Saya</span>
                </a>

                @if(session('cart') && count(session('cart')) > 0)
                    <span class="absolute top-0 right-0 -mt-2 -mr-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">
                        {{ count(session('cart')) }}
                    </span>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 px-4 py-2 bg-green-100 border border-green-300 text-green-700 rounded shadow text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- Loop Kategori -->
        @foreach (['Makanan' => $makanan, 'Minuman' => $minuman, 'Kerajinan' => $kerajinan] as $kategori => $items)
            <div class="mb-16">
                <h2 class="text-2xl font-bold text-center text-cyan-700 mb-6">🛍️ {{ $kategori }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @forelse ($items as $item)
                        <div class="card bg-white rounded-xl overflow-hidden shadow-md">
                            <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-48 object-cover" alt="{{ $item->name }}">
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-800 mb-1 truncate">{{ $item->name }}</h3>
                                <p class="text-sm text-gray-600 mb-1">{{ $item->description }}</p>
                                <p class="text-sm text-gray-500 mb-1">Stok: {{ $item->stock }}</p>
                                <p class="text-lg font-bold text-teal-700 mb-3">Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                                
                                <form action="{{ route('cart.add', $item->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded">
                                        🛒 Tambah ke Keranjang
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 col-span-3">Belum ada produk di kategori ini.</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>
