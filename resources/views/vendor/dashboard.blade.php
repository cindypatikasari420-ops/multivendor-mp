<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-6">
        <div class="bg-white border rounded-xl p-4 flex flex-wrap gap-3 items-center justify-between">
            <div><p class="font-bold">Tren Penjualan Toko</p><p class="text-sm text-gray-500">Lihat grafik penjualan 7, 30 atau 90 hari.</p></div>
            <a href="{{ route('vendor.analytics.index') }}" class="bg-[#0B1930] text-white rounded-lg px-4 py-2 text-sm">Lihat tren penjualan</a>
        </div>

        <div class="bg-[#0B1930] text-white rounded-2xl p-6">
            <p class="text-sm text-blue-200">Foodora Seller Center</p>
            <h1 class="text-2xl font-bold mt-2">
                Selamat datang, {{ $shop->name }}
            </h1>
            <p class="text-sm mt-2">
                Kelola produk, pesanan, dan perkembangan toko Anda.
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([
                ['Total Produk', $totalProducts],
                ['Jumlah Pesanan', $incomingOrdersCount],
                ['Perlu Dikirim', $toShipCount],
                ['Rating Toko', $totalReviews ? $shopRating . '/5' : 'Belum ada']
            ] as [$label, $value])
                <div class="bg-white border rounded-xl p-5">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <h2 class="text-2xl font-bold text-[#0B1930] mt-2">
                        {{ $value }}
                    </h2>
                </div>
            @endforeach
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div class="bg-white border rounded-xl p-5">
    <h2 class="font-bold text-[#0B1930]">
        Total Persediaan
    </h2>

    <p class="text-3xl font-bold mt-2">
        {{ number_format($totalStock, 0, ',', '.') }} pcs
    </p>

    <p class="text-sm text-gray-500 mt-1">
        Jumlah stok seluruh produk
    </p>
</div>

<div class="bg-green-50 border border-green-200 rounded-xl p-5">
    <h2 class="font-bold text-green-700">
        Stok Aman
    </h2>

    <p class="text-3xl font-bold mt-2">
        {{ $safeStockCount }}
    </p>

    <a href="{{ route('vendor.stocks.index', ['status' => 'safe']) }}"
       class="text-sm underline">
        Lihat produk
    </a>
</div>

<div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5">
                <h2 class="font-bold text-yellow-700">Stok Menipis</h2>
                <p class="text-3xl font-bold mt-2">{{ $lowStockCount }}</p>
                <a href="{{ route('vendor.stocks.index') }}"
                   class="text-sm underline">Kelola produk</a>
            </div>

            <div class="bg-red-50 border border-red-200 rounded-xl p-5">
                <h2 class="font-bold text-red-700">Stok Habis</h2>
                <p class="text-3xl font-bold mt-2">{{ $outOfStockCount }}</p>
                <a href="{{ route('vendor.stocks.index') }}"
                   class="text-sm underline">Perbarui stok</a>
            </div>
        </div>

        <div class="bg-white border rounded-xl p-5">
            <h2 class="text-lg font-bold mb-4">
                Ringkasan Penjualan Bulan Ini
            </h2>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-sm text-gray-500">Subtotal Pesanan</p>
                    <p class="text-xl font-bold mt-2">
                        Rp{{ number_format($monthGrossSales, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-sm text-gray-500">Komisi Tercatat</p>
                    <p class="text-xl font-bold mt-2">
                        Rp{{ number_format($monthCommission, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <p class="text-xs text-gray-500 mt-3">
                Termasuk pesanan COD. Nilai ini bukan saldo siap dicairkan.
            </p>
        </div>

        <div class="bg-white border rounded-xl p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold">Pesanan Terbaru</h2>
                <a href="{{ route('vendor.orders.index') }}"
                   class="text-sm font-semibold text-blue-700">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-3">Invoice</th>
                            <th class="p-3">Pelanggan</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr class="border-b">
                                <td class="p-3">{{ $order->sub_invoice }}</td>
                                <td class="p-3">{{ $order->order?->user?->name ?? '-' }}</td>
                                <td class="p-3">
                                    Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                                </td>
                                <td class="p-3">{{ ucfirst($order->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-gray-500">
                                    Belum ada pesanan masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>