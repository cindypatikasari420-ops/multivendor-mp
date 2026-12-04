<x-app-layout>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <a href="{{ route('admin.orders.index') }}"
           class="inline-flex text-sm font-bold text-navy-600 hover:underline">

            ← Kembali ke Pesanan

        </a>

        <section class="bg-gradient-to-br from-navy-950 to-navy-700 text-white rounded-[28px] p-8">

            <p class="text-xs font-bold uppercase tracking-widest text-navy-200">
                Detail Transaksi
            </p>

            <h1 class="text-3xl font-extrabold mt-3">
                {{ $order->invoice_number }}
            </h1>

            <p class="text-sm text-navy-200 mt-3">
                {{ $order->created_at?->format('d M Y, H:i') }}
            </p>

        </section>

        <div class="grid md:grid-cols-2 gap-5">

            <div class="foodora-card p-6 space-y-4">

                <h2 class="font-extrabold text-lg">
                    Informasi Pelanggan
                </h2>

                <p class="text-sm">
                    <strong>Nama:</strong>
                    {{ $order->user?->name ?? '-' }}
                </p>

                <p class="text-sm">
                    <strong>Penerima:</strong>
                    {{ $order->recipient_name }}
                </p>

                <p class="text-sm">
                    <strong>Nomor HP:</strong>
                    {{ $order->recipient_phone }}
                </p>

                <div class="text-sm leading-relaxed">

                    <strong>Alamat Pengiriman:</strong>

                    <p class="text-slate-500 mt-2">

                        {{ $order->shipping_address }},
                        {{ $order->shipping_village }},
                        {{ $order->shipping_district }},
                        {{ $order->shipping_city }},
                        {{ $order->shipping_province }},
                        {{ $order->shipping_postal_code }}

                    </p>

                </div>

            </div>

            <div class="foodora-card p-6 space-y-4">

                <h2 class="font-extrabold text-lg">
                    Informasi Pembayaran
                </h2>

                <div class="flex justify-between text-sm">

                    <span>Subtotal</span>

                    <strong>
                        Rp{{ number_format($order->total_price, 0, ',', '.') }}
                    </strong>

                </div>

                <div class="flex justify-between text-sm">

                    <span>Ongkos Kirim</span>

                    <strong>
                        Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}
                    </strong>

                </div>

                <div class="flex justify-between text-sm">

                    <span>Metode</span>

                    <strong class="uppercase">
                        {{ $order->payment_channel ?? $order->payment_method }}
                    </strong>

                </div>

                <div class="flex justify-between text-sm">

                    <span>Status Pembayaran</span>

                    <strong class="{{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">

                        {{ $order->payment_status === 'paid'
                            ? 'Lunas'
                            : $order->payment_status }}

                    </strong>

                </div>

                <div class="border-t border-slate-200 pt-4 flex justify-between items-center">

                    <span class="font-bold">Total</span>

                    <strong class="text-xl">

                        Rp{{ number_format($order->grand_total, 0, ',', '.') }}

                    </strong>

                </div>

            </div>

        </div>

        @foreach ($order->shopOrders as $shopOrder)

            <section class="foodora-card p-6 space-y-5">

                <div class="flex flex-wrap justify-between items-center gap-3">

                    <div>

                        <h2 class="font-extrabold text-lg">
                            {{ $shopOrder->shop?->name ?? 'Toko Seller' }}
                        </h2>

                        <p class="text-xs text-slate-500 mt-2">
                            {{ $shopOrder->sub_invoice ?? '-' }}
                        </p>

                    </div>

                    <span class="bg-navy-50 text-navy-800 px-4 py-2 rounded-xl text-xs font-bold">

                        {{ match ($shopOrder->status) {
                            'pending' => 'Menunggu Pembayaran',
                            'processing' => 'Sedang Dikemas',
                            'shipped' => 'Sedang Dikirim',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            default => $shopOrder->status
                        } }}

                    </span>

                </div>

                @foreach ($shopOrder->items as $item)

                    <div class="flex items-center justify-between gap-4 border-t border-slate-100 pt-4">

                        <div>

                            <p class="font-bold text-sm">
                                {{ $item->product_name ?? $item->product?->name ?? 'Produk' }}
                            </p>

                            <p class="text-xs text-slate-500 mt-1">
                                {{ $item->variant_label }}
                                · {{ $item->quantity }} item
                            </p>

                        </div>

                        <p class="font-extrabold text-sm">

                            Rp{{ number_format(
                                $item->subtotal ?? ($item->price * $item->quantity),
                                0, ',', '.'
                            ) }}

                        </p>

                    </div>

                @endforeach

                <div class="bg-navy-50 rounded-2xl p-4 grid sm:grid-cols-2 gap-3 text-sm">

                    <div>

                        <p class="text-xs text-slate-500">Kurir</p>

                        <p class="font-bold mt-1">
                            {{ $shopOrder->courier ?? 'Belum tersedia' }}
                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-slate-500">Nomor Resi</p>

                        <p class="font-bold mt-1">
                            {{ $shopOrder->tracking_number ?? 'Belum tersedia' }}
                        </p>

                    </div>

                </div>

            </section>

        @endforeach

    </div>

</x-app-layout>