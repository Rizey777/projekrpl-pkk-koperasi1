<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-emerald-100 min-h-screen text-gray-800 font-sans">

    <div class="max-w-3xl mx-auto px-6 py-12">
        <div class="bg-white shadow-xl rounded-2xl p-8">
            <h1 class="text-3xl font-bold text-emerald-700 text-center mb-8">🧾 Checkout Pesanan</h1>

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-300 text-green-700 p-3 rounded text-center shadow">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 p-3 rounded shadow">
                    <ul class="list-disc pl-6">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-8">
                <h2 class="text-xl font-semibold text-gray-700 mb-4">🧺 Ringkasan Pesanan</h2>
                <ul class="divide-y divide-gray-200">
                    @php
                        $cart = session('cart', []);
                        $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
                    @endphp

                    @foreach($cart as $item)
                        <li class="flex justify-between py-2">
                            <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                            <span class="font-medium">Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </li>
                    @endforeach

                    <li id="delivery-fee-row" class="flex justify-between py-2 hidden text-red-600 font-semibold">
                        <span>Biaya Antar</span>
                        <span>+ Rp2.000</span>
                    </li>
                </ul>

                <div class="text-right mt-4 text-lg font-bold text-emerald-700">
                    Total: <span id="total-price">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
            </div>

            <form action="{{ route('checkout.process') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="customer_name" class="block mb-1 font-medium">Nama Pemesan</label>
                    <input type="text" name="customer_name" id="customer_name" required class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="customer_class" class="block mb-1 font-medium">Kelas</label>
                    <select name="customer_class" id="customer_class" required class="w-full border border-gray-300 rounded px-4 py-2 bg-white focus:ring-2 focus:ring-emerald-500">
                        <option value="" disabled selected>Pilih Kelas</option>
                        <option value="X-AKL1">X AKL1</option>
                        <option value="X-RPL">X RPL</option>
                        <option value="XI-RPL">XI RPL</option>
                        <option value="XII-RPL">XII RPL</option>
                        <!-- Tambahkan kelas lain sesuai kebutuhan -->
                    </select>
                </div>

                <div>
                    <label for="contact" class="block mb-1 font-medium">Kontak (WA/HP)</label>
                    <input type="text" name="contact" id="contact" required class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Pengambilan</label>
                    <div class="flex gap-4">
                        <label class="inline-flex items-center">
                            <input type="radio" name="delivery_option" value="pickup" class="mr-2" checked onchange="updateTotal()"> Ambil Sendiri
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="delivery_option" value="delivery" class="mr-2" onchange="updateTotal()"> Diantar (Rp2.000)
                        </label>
                    </div>
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 rounded-lg shadow">
                    ✅ Konfirmasi & Bayar
                </button>
            </form>

            <div class="text-center mt-8">
                <a href="{{ route('cart.index') }}" class="text-emerald-600 hover:underline text-sm">← Kembali ke Keranjang</a>
            </div>
        </div>
    </div>

    <script>
        const deliveryRow = document.getElementById('delivery-fee-row');
        const totalText = document.getElementById('total-price');
        const subtotal = {{ $subtotal }};

        function updateTotal() {
            const delivery = document.querySelector('input[name="delivery_option"]:checked').value;
            if (delivery === 'delivery') {
                deliveryRow.classList.remove('hidden');
                totalText.textContent = "Rp" + (subtotal + 2000).toLocaleString('id-ID');
            } else {
                deliveryRow.classList.add('hidden');
                totalText.textContent = "Rp" + subtotal.toLocaleString('id-ID');
            }
        }

        updateTotal();
    </script>

</body>
</html>
