<x-app-layout>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-9 space-y-7">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-400">

            <a href="{{ route('dashboard') }}"
               class="hover:text-navy-900">

                Dashboard

            </a>

            <span>/</span>

            <span class="text-navy-900">Pesanan Saya</span>

        </div>

        <div>

            <div class="text-[10px] uppercase tracking-[0.25em] text-navy-500 font-extrabold">

                Your Food Journey

            </div>

            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight mt-2">

                Pesanan Saya

            </h1>

            <p class="text-sm text-slate-500 mt-3">

                Pantau dan kelola semua pesanan makananmu.

            </p>

        </div>

        <!-- Banner -->
        <div class="relative overflow-hidden bg-gradient-to-br from-navy-950 to-navy-700 rounded-[28px] p-7 md:p-9 text-white">

            <div class="absolute -right-10 -top-20 w-72 h-72 border border-white/10 rounded-full"></div>

            <div class="relative flex items-center justify-between gap-6">

                <div>

                    <h2 class="text-xl md:text-2xl font-extrabold">

                        Pantau perjalanan makananmu.

                    </h2>

                    <p class="text-sm text-navy-200 mt-3 leading-relaxed">

                        Lihat status pesanan, pengiriman,
                        dan riwayat belanja dalam satu halaman.

                    </p>

                </div>

                <div class="hidden sm:flex w-24 h-24 rounded-3xl bg-white/10 items-center justify-center shrink-0">

                    <svg class="w-12 h-12" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-width="1.3"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 7l9-4 9 4v10l-9 4-9-4V7z M3 7l9 5 9-5 M12 12v9 M8 5l9 5"/>

                    </svg>

                </div>

            </div>

        </div>

        @if (session('status'))

            <div class="bg-navy-50 border border-navy-200 rounded-2xl p-4 text-sm font-semibold text-navy-900">

                {{ session('status') }}

            </div>

        @endif

        @if (session('error'))

            <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 text-sm font-semibold text-rose-700">

                {{ session('error') }}

            </div>

        @endif

        <!-- Filter Status -->
        @php
            $filters = [
                '' => 'Semua Pesanan',
                'processing' => 'Diproses',
                'shipped' => 'Sedang Diantar',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
        @endphp

        <div class="flex gap-2.5 overflow-x-auto pb-2">

            @foreach ($filters as $key => $label)

                <a href="{{ route('orders.index', $key ? ['status' => $key] : []) }}"
                   class="shrink-0 px-5 py-3 rounded-full text-xs font-bold border transition
                   {{ request('status', '') === $key
                       ? 'bg-navy-900 text-white border-navy-900'
                       : 'bg-white text-slate-600 border-slate-200 hover:border-navy-300' }}">

                    {{ $label }}

                </a>

            @endforeach

        </div>

        <!-- Daftar Pesanan -->
        <div class="space-y-5">

            @forelse ($orders as $order)

                <article class="foodora-card overflow-hidden">

                    <!-- Header Invoice -->
                    <div class="bg-navy-50/70 px-5 sm:px-6 py-5 border-b border-slate-200 flex flex-wrap items-center justify-between gap-4">

                        <div class="flex items-center gap-3">

                            <div class="w-11 h-11 bg-white rounded-xl border border-navy-100 flex items-center justify-center">

                                <svg class="w-5 h-5 text-navy-900"
                                     fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-width="1.7"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M6 3h12v18l-3-2-3 2-3-2-3 2V3z M9 8h6 M9 12h6"/>

                                </svg>

                            </div>

                            <div>

                                <p class="text-xs text-slate-400">
                                    Nomor Pesanan
                                </p>

                                <h3 class="text-sm font-extrabold mt-1">

                                    {{ $order->invoice_number }}

                                </h3>

                                <p class="text-[11px] text-slate-500 mt-1">

                                    {{ $order->created_at->format('d M Y, H:i') }}

                                </p>

                            </div>

                        </div>

                        <span class="px-4 py-2 rounded-full bg-white border border-navy-100 text-xs font-bold text-navy-900">

                            {{ $order->payment_status === 'paid' ? 'Pembayaran Lunas' : 'Bayar di Tempat (COD)' }}

                        </span>

                    </div>

                    <!-- Pesanan Per Toko -->
                    <div class="divide-y divide-slate-100">

                        @foreach ($order->shopOrders as $shopOrder)

                            @php
                                $statusLabels = [
                                    'processing' => 'Sedang Diproses',
                                    'shipped' => 'Sedang Diantar',
                                    'completed' => 'Pesanan Selesai',
                                    'cancelled' => 'Dibatalkan',
                                    'pending' => 'Menunggu',
                                ];

                                $statusLabel = $statusLabels[$shopOrder->status]
                                    ?? ucfirst($shopOrder->status);
                            @endphp

                            <div class="p-5 sm:p-6 space-y-5">

                                <div class="flex flex-wrap items-center justify-between gap-3">

                                    <div>

                                        <h4 class="text-sm font-extrabold">

                                            {{ $shopOrder->shop?->name ?? 'Toko' }}

                                        </h4>

                                        <p class="text-xs text-slate-400 mt-1">

                                            {{ $shopOrder->shop?->city }}

                                        </p>

                                    </div>

                                    <span class="px-3 py-2 rounded-full text-[10px] font-bold
                                        {{ $shopOrder->status === 'completed'
                                            ? 'bg-navy-900 text-white'
                                            : ($shopOrder->status === 'cancelled'
                                                ? 'bg-rose-50 text-rose-600'
                                                : 'bg-navy-50 text-navy-700') }}">

                                        {{ $statusLabel }}

                                    </span>

                                </div>

                                @foreach ($shopOrder->items as $item)

                                    <div class="flex items-center gap-4">

                                        <div class="w-20 h-20 rounded-xl bg-navy-50 overflow-hidden shrink-0">

                                            @if ($item->product?->image)

                                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                                     alt="{{ $item->product_name }}"
                                                     class="w-full h-full object-cover">

                                            @else

                                                <div class="w-full h-full flex items-center justify-center">

                                                    <svg class="w-8 h-8 text-navy-400"
                                                         fill="none" stroke="currentColor"
                                                         viewBox="0 0 24 24">

                                                        <path stroke-width="1.3"
                                                              stroke-linecap="round"
                                                              d="M3 2v7a3 3 0 003 3h2a3 3 0 003-3V2 M7 2v20 M21 2c-4 0-6 4-6 8v3h6 M21 2v20"/>

                                                    </svg>

                                                </div>

                                            @endif

                                        </div>

                                        <div class="flex-1 min-w-0">

                                            <div class="font-extrabold text-sm">

                                                {{ $item->product_name }}

                                            </div>

                                            @if ($item->variant_label)

                                                <p class="text-xs text-slate-500 mt-1">

                                                    {{ $item->variant_label }}

                                                </p>

                                            @endif

                                            <p class="text-xs text-slate-400 mt-1">

                                                {{ $item->quantity }} item

                                            </p>

                                        </div>

                                        <div class="font-extrabold text-xs sm:text-sm text-right">

                                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}

                                        </div>

                                    </div>

                                @endforeach

                                @if (in_array($shopOrder->status, ['processing', 'shipped', 'completed']))

                                    @php
                                        $currentStep = match ($shopOrder->status) {
                                            'processing' => 1,
                                            'shipped' => 2,
                                            'completed' => 3,
                                            default => 0,
                                        };

                                        $steps = [
                                            'Diproses',
                                            'Diantar',
                                            'Diterima',
                                        ];
                                    @endphp

                                    <div class="bg-slate-50 rounded-2xl p-4">

                                        <div class="flex items-center justify-between">

                                            @foreach ($steps as $index => $step)

                                                <div class="flex-1 flex flex-col items-center relative">

                                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold
                                                        {{ $currentStep >= $index + 1
                                                            ? 'bg-navy-900 text-white'
                                                            : 'bg-slate-200 text-slate-400' }}">

                                                        {{ $currentStep >= $index + 1 ? '✓' : $index + 1 }}

                                                    </div>

                                                    <span class="text-[10px] font-semibold text-slate-500 mt-2">

                                                        {{ $step }}

                                                    </span>

                                                </div>

                                            @endforeach

                                        </div>

                                    </div>

                                @endif

                                @if ($shopOrder->status === 'shipped')

                                    <div class="text-xs text-slate-500 bg-navy-50 rounded-xl p-4">

                                        Kurir:
                                        <strong class="text-navy-900">

                                            {{ $shopOrder->courier ?? 'Kurir Toko' }}

                                        </strong>

                                        <br>

                                        Nomor resi:

                                        <strong class="text-navy-900">

                                            {{ $shopOrder->tracking_number ?? '-' }}

                                        </strong>

                                    </div>

                                @endif

                            </div>

                        @endforeach

                    </div>

                    <!-- Total Pesanan -->
                    <div class="border-t border-slate-100 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                        <div>

                            <p class="text-xs text-slate-400">
                                Total Pembayaran
                            </p>

                            <p class="text-xl font-extrabold mt-1">

                                Rp{{ number_format($order->grand_total, 0, ',', '.') }}

                            </p>

                        </div>

                        <a href="{{ route('orders.show', $order) }}"
                           class="foodora-button px-6 py-3.5 text-xs text-center">

                            Lihat Detail & Lacak →

                        </a>

                    </div>

                </article>

            @empty

                <div class="foodora-card p-10 md:p-20 text-center">

                    <div class="w-24 h-24 rounded-[28px] bg-navy-50 mx-auto flex items-center justify-center">

                        <svg class="w-12 h-12 text-navy-800"
                             fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-width="1.3"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M6 3h12v18l-3-2-3 2-3-2-3 2V3z M9 8h6 M9 12h6"/>

                        </svg>

                    </div>

                    <h2 class="text-xl font-extrabold mt-6">

                        Belum ada pesanan

                    </h2>

                    <p class="text-sm text-slate-500 max-w-sm mx-auto mt-3 leading-relaxed">

                        {{ request()->filled('status')
                            ? 'Tidak ada pesanan dengan status yang dipilih.'
                            : 'Temukan makanan lezat dan mulai pesanan pertamamu bersama Foodora Market.' }}

                    </p>

                    <a href="{{ request()->filled('status') ? route('orders.index') : route('home') }}"
                       class="inline-block foodora-button px-6 py-4 text-xs mt-6">

                        {{ request()->filled('status') ? 'Lihat Semua Pesanan' : 'Jelajahi Menu Makanan' }} →

                    </a>

                </div>

            @endforelse

        </div>

        <div>

            {{ $orders->links() }}

        </div>

    </div>

</x-app-layout>