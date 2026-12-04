<x-app-layout>
    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">
                    ✓ {{ session('status') }}
                </div>
            @endif

            <!-- Header Invoice & Status Pembayaran -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 md:p-8 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800' }}">
                                {{ $order->payment_status === 'paid' ? '✓ Lunas' : '💵 Bayar di Tempat (COD)' }}
                            </span>
                            @if ($order->payment_channel)
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold uppercase">
                                    {{ $order->payment_channel }}
                                </span>
                            @endif
                        </div>
                        <h1 class="text-xl font-extrabold text-slate-900 mt-2">Invoice #{{ $order->invoice_number }}</h1>
                        <p class="text-xs text-slate-500">Dipesan pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                    </div>

                    <div class="sm:text-right">
                        <div class="text-[11px] font-bold text-slate-400 uppercase">Total Pembayaran</div>
                        <div class="text-2xl font-extrabold text-emerald-600">
                            Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                        </div>
                        <a href="{{ route('orders.index') }}" class="inline-block mt-2 text-xs font-bold text-slate-500 hover:text-slate-800">
                            ← Kembali ke Daftar Pesanan
                        </a>
                    </div>
                </div>

                <!-- Alamat Penerima -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-1">
                    <div class="text-xs font-extrabold text-slate-800 uppercase">📍 Alamat Pengiriman</div>
                    <div class="text-sm font-bold text-slate-900">{{ $order->recipient_name }} ({{ $order->recipient_phone }})</div>
                    <div class="text-xs text-slate-600 leading-relaxed">
                        {{ $order->shipping_address }}, {{ $order->shipping_village }}, {{ $order->shipping_district }}, {{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
                    </div>
                </div>
            </div>

            <!-- Daftar Paket Per Toko & Tahap Pengiriman -->
            @foreach ($order->shopOrders as $shopOrder)
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 md:p-8 space-y-5">

                    <!-- Header Toko + Status Pengiriman -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="font-extrabold text-base text-slate-900">🏪 {{ $shopOrder->shop->name }}</span>
                            <a href="{{ route('chats.vendor', $shopOrder->shop) }}"
                               class="px-3 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold rounded-xl transition">
                                💬 Chat Toko
                            </a>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if ($shopOrder->status === 'pending')
                                <span class="px-3 py-1.5 text-xs font-bold rounded-xl bg-amber-50 text-amber-700">⏳ Menunggu Konfirmasi</span>
                            @elseif ($shopOrder->status === 'processing')
                                <span class="px-3 py-1.5 text-xs font-bold rounded-xl bg-blue-50 text-blue-700">📦 Sedang Dikemas Penjual</span>
                            @elseif ($shopOrder->status === 'shipped')
                                <span class="px-3 py-1.5 text-xs font-bold rounded-xl bg-indigo-50 text-indigo-700">
                                    🚚 Sedang Diantar ({{ $shopOrder->courier ?? 'Kurir Toko' }}) • Resi: {{ $shopOrder->tracking_number }}
                                </span>
                            @elseif ($shopOrder->status === 'completed')
                                <span class="px-3 py-1.5 text-xs font-extrabold rounded-xl bg-emerald-100 text-emerald-800">
                                    🎉 Pengiriman Selesai • Resi: {{ $shopOrder->tracking_number ?? '-' }}
                                </span>
                            @elseif ($shopOrder->status === 'cancelled')
                                <span class="px-3 py-1.5 text-xs font-bold rounded-xl bg-rose-100 text-rose-700">❌ Dibatalkan</span>
                            @endif
                        </div>
                    </div>

                    <!-- Progress Bar Tahap Pengiriman -->
                    @php
                        $step = match($shopOrder->status) {
                            'processing' => 1,
                            'shipped'    => 2,
                            'completed'  => 3,
                            default      => 0,
                        };
                    @endphp
                    <div class="grid grid-cols-3 gap-2 text-center text-[11px] font-bold">
                        <div class="p-2.5 rounded-xl {{ $step >= 1 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-50 text-slate-400' }}">
                            1. Dikemas Penjual
                        </div>
                        <div class="p-2.5 rounded-xl {{ $step >= 2 ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-slate-50 text-slate-400' }}">
                            2. Sedang Diantar
                        </div>
                        <div class="p-2.5 rounded-xl {{ $step >= 3 ? 'bg-emerald-600 text-white' : 'bg-slate-50 text-slate-400' }}">
                            3. Pesanan Selesai
                        </div>
                    </div>

                    <!-- Banner Konfirmasi Selesai Pengiriman Saat Barang Sudah Diantar -->
                    @if ($shopOrder->status === 'shipped')
                        <div class="p-5 rounded-2xl bg-indigo-50 border border-indigo-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <div class="text-sm font-extrabold text-indigo-950">📦 Paket sedang dalam perjalanan menuju alamatmu!</div>
                                <div class="text-xs text-indigo-700 mt-0.5">
                                    Kurir: <strong>{{ $shopOrder->courier ?? 'Kurir Toko' }}</strong> • No. Resi: <strong>{{ $shopOrder->tracking_number }}</strong>. Jika paket sudah sampai di tanganmu, klik tombol di samping untuk menyelesaikan pesanan.
                                </div>
                            </div>
                            <form action="{{ route('orders.receive', $shopOrder) }}" method="POST" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        onclick="return confirm('Konfirmasi bahwa paket dari {{ $shopOrder->shop->name }} sudah kamu terima dengan baik?')"
                                        class="w-full sm:w-auto px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold rounded-2xl shadow-md shadow-emerald-200 transition">
                                    ✅ Pesanan Diterima & Selesai
                                </button>
                            </form>
                        </div>
                    @endif

                    <!-- Daftar Item Produk dalam Paket Toko -->
                    <div class="divide-y divide-slate-100">
                        @foreach ($shopOrder->items as $item)
                            <div class="py-4 space-y-3">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-14 h-14 rounded-2xl bg-slate-100 overflow-hidden shrink-0">
                                            @if ($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-sm text-slate-900">{{ $item->product_name }}</div>
                                            @if ($item->variant_label)
                                                <div class="text-xs text-slate-500">Varian: {{ $item->variant_label }}</div>
                                            @endif
                                            <div class="text-xs text-slate-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                                        </div>
                                    </div>
                                    <div class="font-extrabold text-sm text-slate-900">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </div>
                                </div>

                                <!-- Form Ulasan Otomatis Muncul Setelah Pengiriman Selesai -->
                                @if ($shopOrder->status === 'completed')
                                    @if ($item->review)
                                        <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200/80 text-xs">
                                            <div class="font-extrabold text-amber-800">
                                                ⭐ Ulasanmu: {{ str_repeat('★', $item->review->rating) }}
                                            </div>
                                            @if ($item->review->comment)
                                                <p class="text-slate-700 mt-1">{{ $item->review->comment }}</p>
                                            @endif
                                        </div>
                                    @else
                                        <form action="{{ route('reviews.store', [$order, $item]) }}" method="POST"
                                              class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                                            @csrf
                                            <select name="rating" required class="rounded-xl border-slate-300 text-xs font-bold focus:border-emerald-500 focus:ring-emerald-500">
                                                <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Puas)</option>
                                                <option value="4">⭐⭐⭐⭐ (4 - Puas)</option>
                                                <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                                                <option value="2">⭐⭐ (2 - Kurang)</option>
                                                <option value="1">⭐ (1 - Kecewa)</option>
                                            </select>
                                            <input type="text" name="comment" placeholder="Tulis ulasan kualitas produk & kecepatan pengiriman..."
                                                   class="flex-1 rounded-xl border-slate-300 text-xs focus:border-emerald-500 focus:ring-emerald-500">
                                            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition shrink-0">
                                                Kirim Ulasan
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Ringkasan Biaya Paket Toko -->
                    <div class="border-t border-slate-100 pt-3 flex justify-between text-xs text-slate-600">
                        <span>Ongkos Kirim Toko</span>
                        <span class="font-bold text-slate-800">Rp {{ number_format($shopOrder->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>

@if ($order->payment_method === 'midtrans' && in_array($order->payment_status, ['unpaid', 'pending'], true))
    <script>
        document.addEventListener('DOMContentLoaded', async function () {
            try {
                const response = await fetch(@json(route('orders.sync-payment-status', $order)), {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Pemeriksaan status Midtrans gagal: HTTP ' + response.status);
                }

                const data = await response.json();

                if (data.payment_status === 'paid') {
                    window.location.reload();
                }
            } catch (error) {
                console.error('Gagal menyinkronkan status pembayaran:', error);
            }
        });
    </script>
@endif