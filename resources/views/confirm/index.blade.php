<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Pesanan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-100 via-emerald-50 to-white min-h-screen flex items-center justify-center px-4 py-10 font-sans text-gray-800">

    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-xl p-8 border border-emerald-200">
        <h1 class="text-3xl font-bold text-center text-emerald-700 mb-6">✅ Konfirmasi & Pembayaran</h1>

        {{-- ID Pemesanan --}}
        <div class="flex justify-between items-center bg-emerald-100 border border-emerald-300 rounded-lg px-4 py-3 mb-6 shadow-sm">
            <p class="text-sm font-semibold text-emerald-900">
                🆔 ID Pemesanan: <span id="orderId" class="font-mono">{{ $order->formatted_id }}</span>
            </p>
            <button onclick="copyOrderId()" class="text-xs bg-white text-emerald-700 border border-emerald-400 px-3 py-1 rounded hover:bg-emerald-100 transition">
                📋 Salin
            </button>
        </div>

        {{-- Data Pelanggan --}}
        <div class="mb-6 text-sm space-y-1 leading-relaxed">
            <p><strong>👤 Nama:</strong> {{ $order->customer_name }}</p>
            <p><strong>🏫 Kelas:</strong> {{ $order->customer_class }}</p>
            <p><strong>📱 Kontak:</strong> {{ $order->contact }}</p>
        </div>

        {{-- Daftar Pesanan --}}
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-2">🧺 Daftar Pesanan:</h2>
            <ul class="text-sm divide-y divide-gray-200">
                @foreach($order->items as $item)
                    <li class="flex justify-between py-2">
                        <span>{{ $item->product->name }} <span class="text-xs text-gray-500">x{{ $item->quantity }}</span></span>
                        <span class="font-medium">Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Total Harga --}}
        <div class="bg-gray-50 border rounded-lg p-4 mb-6">
            <p class="text-sm text-gray-700 mb-1">💰 <strong>Total Harga:</strong> Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
        </div>

        {{-- QRIS --}}
        <div class="text-center mb-6">
            <p class="mb-3 text-sm text-gray-600">Silakan lakukan pembayaran ke QRIS berikut:</p>
            <img src="{{ asset('images/qrispkk.jpg') }}" alt="QRIS" class="mx-auto w-56 h-56 object-cover rounded-xl border border-gray-300 shadow-md">
            <p class="mt-4 text-xs text-gray-500">Setelah membayar, tunjukkan bukti ke panitia dan sebutkan ID pemesanan Anda.</p>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-between">
            <a href="{{ route('products.index') }}" class="inline-block bg-gray-100 text-gray-800 text-sm px-6 py-2 rounded-lg border border-gray-300 shadow hover:bg-gray-200 transition">
                ← Kembali ke Beranda
            </a>

            <a href="{{ route('success.index', ['id' => $order->id]) }}" class="inline-block bg-emerald-600 text-white text-sm px-6 py-2 rounded-lg shadow hover:bg-emerald-700 transition">
                ✅ Pesanan Sukses
            </a>
        </div>
    </div>

    <script>
        function copyOrderId() {
            const orderId = document.getElementById('orderId').textContent;
            navigator.clipboard.writeText(orderId).then(() => {
                alert('✅ ID Pemesanan berhasil disalin!');
            });
        }
    </script>

</body>
</html>
