
<x-app-layout>

    <div class="py-10 bg-slate-50 min-h-screen">

        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 md:p-8 space-y-6">

                {{-- HEADER --}}

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b pb-5">

                    <div>

                        @if ($order->payment_status === 'paid')

                            <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-extrabold rounded-full">
                                ✓ PEMBAYARAN LUNAS
                            </span>

                        @else

                            <span class="px-3 py-1 bg-amber-100 text-amber-800 text-xs font-extrabold rounded-full">
                                MENUNGGU PEMBAYARAN
                            </span>

                        @endif

                        <h1 class="text-xl font-extrabold text-slate-900 mt-3">

                            {{ $order->payment_status === 'paid'
                                ? 'Pembayaran Berhasil!'
                                : 'Selesaikan Pembayaran' }}

                        </h1>

                        <p class="text-xs text-slate-500 mt-1">
                            Invoice #{{ $order->invoice_number }}
                        </p>

                    </div>

                    <div class="sm:text-right">

                        <div class="text-xs text-slate-400 font-bold uppercase">
                            Total Tagihan
                        </div>

                        <div class="text-2xl font-extrabold text-emerald-600">

                            Rp {{ number_format(
                                $order->grand_total,
                                0,
                                ',',
                                '.'
                            ) }}

                        </div>

                    </div>

                </div>

                {{-- PESAN ERROR --}}

                @if (session('error'))

                    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm">
                        {{ session('error') }}
                    </div>

                @endif

                {{-- STATUS PEMBAYARAN --}}

                @if ($order->payment_status === 'paid')

                    <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-center space-y-3">

                        <div class="text-4xl">🎉</div>

                        <h2 class="font-extrabold text-emerald-900">
                            Pembayaran Diterima!
                        </h2>

                        <p class="text-sm text-emerald-700">
                            Pembayaran berhasil diverifikasi oleh Midtrans.
                            Pesanan telah diteruskan kepada penjual.
                        </p>

                    </div>

                @elseif (
                    in_array(
                        $order->payment_status,
                        ['failed', 'expire', 'cancel', 'deny']
                    )
                )

                    <div class="p-6 rounded-2xl bg-rose-50 border border-rose-200 text-center space-y-3">

                        <div class="text-4xl">⚠️</div>

                        <h2 class="font-extrabold text-rose-900">
                            Pembayaran Tidak Berhasil
                        </h2>

                        <p class="text-sm text-rose-700">
                            Status pembayaran:
                            {{ $order->payment_status_label }}
                        </p>

                        <p class="text-xs text-rose-600">
                            Silakan hubungi administrator untuk pemeriksaan transaksi.
                        </p>

                    </div>

                @else

                    {{-- INFORMASI PEMBAYARAN --}}

                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">

                        <div class="flex items-center justify-between gap-3">

                            <div>

                                <div class="text-xs text-slate-400 font-bold uppercase">
                                    Metode Pembayaran
                                </div>

                                <div class="font-extrabold text-slate-900 mt-1">
                                    {{ $order->payment_method_label }}
                                </div>

                            </div>

                            <span class="px-3 py-1.5 bg-emerald-100 text-emerald-800 rounded-xl text-xs font-bold">
                                MIDTRANS
                            </span>

                        </div>

                        <div class="border-t border-slate-200 pt-4">

                            <div class="text-xs text-slate-500 leading-relaxed">

                                Silakan tekan tombol pembayaran di bawah.
                                Kamu akan diarahkan ke halaman pembayaran
                                resmi Midtrans untuk memilih metode pembayaran
                                dan menyelesaikan transaksi.

                            </div>

                        </div>

                        {{-- TOMBOL BAYAR MIDTRANS --}}

                        @if ($order->snap_token)

                            <button
                                type="button"
                                id="pay-button"
                                class="w-full py-4 px-5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm rounded-xl shadow-md transition">

                                💳 BAYAR SEKARANG

                            </button>

                        @else

                            <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-800 text-sm">

                                Token pembayaran belum tersedia.
                                Silakan muat ulang halaman atau hubungi administrator.

                            </div>

                        @endif

                        <div class="text-center text-xs text-slate-400">

                            Pembayaran diamankan oleh Midtrans.

                        </div>

                    </div>

                @endif

                {{-- RINCIAN PESANAN --}}

                <div class="space-y-4 border-t pt-5">

                    <h3 class="text-sm font-extrabold text-slate-800 uppercase">
                        📦 Rincian Pesanan
                    </h3>

                    @foreach ($order->shopOrders as $shopOrder)

                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 space-y-3">

                            <div class="font-extrabold text-sm text-slate-900">

                                🏪 {{ $shopOrder->shop->name }}

                            </div>

                            @foreach ($shopOrder->items as $item)

                                <div class="flex justify-between gap-3 text-xs">

                                    <span class="text-slate-600">

                                        {{ $item->product_name }}

                                        @if ($item->variant_label)
                                            ({{ $item->variant_label }})
                                        @endif

                                        x{{ $item->quantity }}

                                    </span>

                                    <span class="font-bold text-slate-900">

                                        Rp {{ number_format(
                                            $item->subtotal,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </span>

                                </div>

                            @endforeach

                            <div class="flex justify-between text-xs border-t pt-2">

                                <span class="text-slate-500">
                                    Ongkos Kirim
                                </span>

                                <span class="font-bold">

                                    Rp {{ number_format(
                                        $shopOrder->shipping_cost,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </span>

                            </div>

                        </div>

                    @endforeach

                    <div class="flex justify-between text-sm font-extrabold pt-2">

                        <span>Total Pembayaran</span>

                        <span class="text-emerald-600">

                            Rp {{ number_format(
                                $order->grand_total,
                                0,
                                ',',
                                '.'
                            ) }}

                        </span>

                    </div>

                </div>

                {{-- TOMBOL KEMBALI --}}

                <div class="border-t pt-5">

                    @if ($order->payment_status === 'paid')

                        <a
                            href="{{ route('orders.show', $order) }}"
                            class="block text-center w-full py-3 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm rounded-xl">

                            Lihat Detail Pesanan

                        </a>

                    @else

                        <a
                            href="{{ route('orders.index') }}"
                            class="block text-center w-full py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm rounded-xl">

                            ← Kembali ke Pesanan Saya

                        </a>

                    @endif

                </div>

            </div>

        </div>

    </div>

    {{-- MIDTRANS SNAP JAVASCRIPT --}}

    @if (
        $order->payment_status !== 'paid' &&
        $order->snap_token
    )

        <script
            src="{{ config('services.midtrans.snap_url') }}"
            data-client-key="{{ config('services.midtrans.client_key') }}">
        </script>

        <script>

            document.addEventListener('DOMContentLoaded', function () {

                const payButton = document.getElementById('pay-button');

                const snapToken = @json($order->snap_token);

                const statusUrl = @json(
                    route('orders.payment-status', $order)
                );

                const syncStatusUrl = @json(
                    route('orders.sync-payment-status', $order)
                );

                let checkingStatus = false;

                async function checkPaymentStatus() {

                    if (checkingStatus) return;

                    checkingStatus = true;

                    try {

                        const response = await fetch(statusUrl, {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });

                        if (!response.ok) return;

                        const data = await response.json();

                        if (data.payment_status === 'paid') {

                            window.location.href = data.redirect_url;

                        }

                    } catch (error) {

                        console.error(
                            'Gagal memeriksa status pembayaran:',
                            error
                        );

                    } finally {

                        checkingStatus = false;

                    }

                }

                async function syncWithMidtrans() {

                    try {

                        const response = await fetch(syncStatusUrl, {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });

                        if (!response.ok) {
                            throw new Error(
                                'Pemeriksaan status Midtrans gagal: HTTP ' +
                                response.status
                            );
                        }

                        const data = await response.json();

                        if (data.payment_status === 'paid') {
                            window.location.href = data.redirect_url;
                        } else if (['failed', 'deny', 'cancel', 'expire'].includes(data.payment_status)) {
                            window.location.reload();
                        }

                    } catch (error) {

                        console.error(
                            'Gagal menyinkronkan status pembayaran:',
                            error
                        );

                    }

                }

                // Pemeriksaan status otomatis.

                setInterval(checkPaymentStatus, 4000);

                syncWithMidtrans();

                // Tombol pembayaran.

                if (payButton) {

                    payButton.addEventListener('click', function () {

                        payButton.disabled = true;

                        payButton.innerText = 'Membuka Pembayaran...';

                        window.snap.pay(snapToken, {

                            onSuccess: function (result) {

                                syncWithMidtrans();

                                payButton.innerText =
                                    'Pembayaran Berhasil Diproses';

                            },

                            onPending: function (result) {

                                payButton.disabled = false;

                                payButton.innerText =
                                    '💳 LANJUTKAN PEMBAYARAN';

                                syncWithMidtrans();

                                alert(
                                    'Pembayaran sedang menunggu penyelesaian.'
                                );

                            },

                            onError: function (result) {

                                payButton.disabled = false;

                                payButton.innerText =
                                    '💳 COBA BAYAR KEMBALI';

                                alert(
                                    'Pembayaran gagal diproses. Silakan coba kembali.'
                                );

                                syncWithMidtrans();

                            },

                            onClose: function () {

                                payButton.disabled = false;

                                payButton.innerText =
                                    '💳 BAYAR SEKARANG';

                                syncWithMidtrans();

                            }

                        });

                    });

                }

            });

        </script>

    @endif

</x-app-layout>
