<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout Pesanan - FecerMart</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
@php
    $primaryAddr = $addresses->first();
    $defaultChannel = $availableChannels[0] ?? 'cod';
    $defaultMethod = match ($defaultChannel) {
        'dana', 'gopay', 'ovo' => 'ewallet',
        'bca', 'bri', 'bni'    => 'bank_transfer',
        'qris'                 => 'qris',
        default                => 'cod',
    };
    $hasEwallet = !empty(array_intersect(['dana', 'gopay', 'ovo'], $availableChannels));
    $hasBank    = !empty(array_intersect(['bca', 'bri', 'bni'], $availableChannels));
    $hasInstant = !empty(array_intersect(['qris', 'cod'], $availableChannels));
@endphp
<body class="bg-slate-50 text-slate-800 antialiased"
      x-data="{
          paymentMethod: '{{ $defaultMethod }}',
          paymentChannel: '{{ $defaultChannel }}',
          selectedAddrId: {{ $primaryAddr ? $primaryAddr->id : 'null' }},
          recipientName: @js($primaryAddr ? $primaryAddr->recipient_name : Auth::user()->name),
          recipientPhone: @js($primaryAddr ? $primaryAddr->recipient_phone : ''),
          shippingAddress: @js($primaryAddr ? $primaryAddr->full_address : ''),
          selectPayment(method, channel) {
              this.paymentMethod = method;
              this.paymentChannel = channel;
          },
          getPaymentLabel() {
              const labels = {
                  dana: 'E-Wallet DANA',
                  gopay: 'E-Wallet GoPay',
                  ovo: 'E-Wallet OVO',
                  bca: 'Transfer Bank BCA (VA)',
                  bri: 'Transfer Bank BRI (VA)',
                  bni: 'Transfer Bank BNI (VA)',
                  qris: 'QRIS Instan',
                  cod: 'COD (Bayar di Tempat)'
              };
              return labels[this.paymentChannel] || 'Pilih Pembayaran';
          },
          async selectSavedAddress(addr) {
              this.selectedAddrId = addr.id;
              this.recipientName = addr.recipient_name;
              this.recipientPhone = addr.recipient_phone;
              this.shippingAddress = addr.full_address || '';
              if (window.applyRegionCascade) {
                  await window.applyRegionCascade(addr.province, addr.city, addr.district, addr.village, addr.postal_code);
              }
              if (addr.latitude && addr.longitude && window.setCheckoutPin) {
                  window.setCheckoutPin(parseFloat(addr.latitude), parseFloat(addr.longitude), 16, true);
              }
          }
      }">

    <header class="sticky top-0 z-50 bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('cart.index') }}" class="flex items-center gap-2 font-extrabold text-lg text-slate-900">
                <span class="text-emerald-600">←</span> Kembali ke Keranjang
            </a>
            <span class="text-xl font-extrabold text-slate-900">Fecer<span class="text-emerald-600">Mart</span> Checkout</span>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($errors->any())
            <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm font-semibold">
                ⚠️ {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('checkout.process') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @csrf

            <input type="hidden" name="payment_method" :value="paymentMethod">
            <input type="hidden" name="payment_channel" :value="paymentChannel">

            <!-- Kolom Kiri -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Alamat & Titik Pin Pengantaran -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h2 class="text-lg font-extrabold text-slate-900">📍 Alamat & Titik Pin Pengantaran</h2>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('profile.edit') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                                + Kelola Buku Alamat
                            </a>
                            <button type="button" id="btn-gps" class="px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold rounded-xl transition">
                                🎯 GPS Saya
                            </button>
                        </div>
                    </div>

                    @if ($addresses->isNotEmpty())
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase">Pilih dari Alamat Tersimpan:</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach ($addresses as $addr)
                                    <button type="button"
                                        @click="selectSavedAddress({{ $addr->toJson() }})"
                                        :class="selectedAddrId === {{ $addr->id }} ? 'border-emerald-600 bg-emerald-50/70 ring-2 ring-emerald-500/20' : 'border-slate-200 hover:border-emerald-400 bg-white'"
                                        class="text-left p-3.5 rounded-2xl border transition space-y-1">
                                        <div class="flex items-center justify-between">
                                            <span class="px-2 py-0.5 bg-slate-900 text-white text-[10px] font-bold rounded">{{ $addr->label }}</span>
                                            @if ($addr->is_primary)
                                                <span class="text-[10px] font-extrabold text-emerald-700">UTAMA</span>
                                            @endif
                                        </div>
                                        <div class="font-bold text-xs text-slate-900">{{ $addr->recipient_name }} ({{ $addr->recipient_phone }})</div>
                                        <div class="text-[11px] text-slate-600 line-clamp-1">{{ $addr->full_address }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $addr->region_summary }}</div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Penerima</label>
                            <input type="text" name="recipient_name" x-model="recipientName" required
                                class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor HP / WhatsApp</label>
                            <input type="text" name="recipient_phone" x-model="recipientPhone" placeholder="0812xxxxxxxx" required
                                class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">1. Provinsi</label>
                            <select name="shipping_province" id="chk-province" required
                                class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm capitalize">
                                <option value="">-- Pilih Provinsi --</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">2. Kota / Kabupaten</label>
                            <select name="shipping_city" id="chk-city" required disabled
                                class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm capitalize disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="">-- Pilih Provinsi Dulu --</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">3. Kecamatan</label>
                            <select name="shipping_district" id="chk-district" required disabled
                                class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm capitalize disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="">-- Pilih Kota/Kabupaten Dulu --</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">4. Kelurahan / Desa</label>
                            <select name="shipping_village" id="chk-village" required disabled
                                class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm capitalize disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="">-- Pilih Kecamatan Dulu --</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase">Titik Pin Lokasi Peta</label>
                            <span id="chk-map-status" class="text-[11px] font-semibold text-emerald-600"></span>
                        </div>
                        <div id="checkout-map" class="w-full h-72 rounded-2xl border border-slate-300 z-10"></div>
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                            <span id="chk-poi-count-text">🛒 Memuat patokan sekitar...</span>
                            <span id="coord-display" class="font-mono font-semibold text-emerald-700">
                                {{ $primaryAddr && $primaryAddr->latitude ? number_format($primaryAddr->latitude, 4) . ', ' . number_format($primaryAddr->longitude, 4) : '3.5113, 98.6378' }}
                            </span>
                        </div>
                        <input type="hidden" name="latitude" id="lat-input" value="{{ $primaryAddr?->latitude ?? '3.5113000' }}">
                        <input type="hidden" name="longitude" id="lng-input" value="{{ $primaryAddr?->longitude ?? '98.6378000' }}">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                        <div class="sm:col-span-4">
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kode Pos</label>
                            <input type="text" name="shipping_postal_code" id="chk-postal" value="{{ $primaryAddr?->postal_code ?? '' }}" placeholder="Otomatis / Ketik" required
                                class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm font-semibold">
                        </div>
                        <div class="sm:col-span-8">
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Detail Nama Jalan, Gang, Blok, Nomor Rumah & Patokan</label>
                            <input type="text" name="shipping_address" x-model="shippingAddress" required placeholder="Contoh: Jl. Tembakau Raya No. 35, Perumnas Simalingkar"
                                class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        </div>
                    </div>
                </div>

                <!-- Metode Pembayaran (Otomatis hanya menampilkan yang diaktifkan Vendor/Toko) -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-slate-900">💳 Metode Pembayaran</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Menampilkan metode pembayaran yang disediakan oleh toko di keranjangmu.</p>
                        </div>
                        <span class="px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-extrabold rounded-xl" x-text="getPaymentLabel()"></span>
                    </div>

                    @if ($hasEwallet)
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">📱 E-Wallet / Dompet Digital</span>
                                <span class="text-[11px] font-semibold text-emerald-600">Langsung Buka Aplikasi / QR</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                @if (in_array('dana', $availableChannels))
                                    <button type="button" @click="selectPayment('ewallet', 'dana')"
                                        :class="paymentChannel === 'dana' ? 'border-sky-500 bg-sky-50/70 ring-2 ring-sky-500/20' : 'border-slate-200 hover:border-sky-300 bg-white'"
                                        class="p-3.5 rounded-2xl border transition flex items-center justify-between text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="w-10 h-10 rounded-xl bg-sky-500 text-white font-black text-xs flex items-center justify-center shadow-sm">DANA</span>
                                            <div>
                                                <div class="font-extrabold text-slate-900 text-sm">DANA</div>
                                                <div class="text-[11px] text-slate-500">Buka aplikasi DANA</div>
                                            </div>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border flex items-center justify-center"
                                              :class="paymentChannel === 'dana' ? 'border-sky-600 bg-sky-600' : 'border-slate-300'">
                                            <span x-show="paymentChannel === 'dana'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                        </span>
                                    </button>
                                @endif

                                @if (in_array('gopay', $availableChannels))
                                    <button type="button" @click="selectPayment('ewallet', 'gopay')"
                                        :class="paymentChannel === 'gopay' ? 'border-emerald-500 bg-emerald-50/70 ring-2 ring-emerald-500/20' : 'border-slate-200 hover:border-emerald-300 bg-white'"
                                        class="p-3.5 rounded-2xl border transition flex items-center justify-between text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="w-10 h-10 rounded-xl bg-emerald-500 text-white font-black text-[11px] flex items-center justify-center shadow-sm">gopay</span>
                                            <div>
                                                <div class="font-extrabold text-slate-900 text-sm">GoPay</div>
                                                <div class="text-[11px] text-slate-500">Buka aplikasi Gojek</div>
                                            </div>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border flex items-center justify-center"
                                              :class="paymentChannel === 'gopay' ? 'border-emerald-600 bg-emerald-600' : 'border-slate-300'">
                                            <span x-show="paymentChannel === 'gopay'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                        </span>
                                    </button>
                                @endif

                                @if (in_array('ovo', $availableChannels))
                                    <button type="button" @click="selectPayment('ewallet', 'ovo')"
                                        :class="paymentChannel === 'ovo' ? 'border-purple-500 bg-purple-50/70 ring-2 ring-purple-500/20' : 'border-slate-200 hover:border-purple-300 bg-white'"
                                        class="p-3.5 rounded-2xl border transition flex items-center justify-between text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="w-10 h-10 rounded-xl bg-purple-600 text-white font-black text-xs flex items-center justify-center shadow-sm">OVO</span>
                                            <div>
                                                <div class="font-extrabold text-slate-900 text-sm">OVO</div>
                                                <div class="text-[11px] text-slate-500">Salin nomor bayar</div>
                                            </div>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border flex items-center justify-center"
                                              :class="paymentChannel === 'ovo' ? 'border-purple-600 bg-purple-600' : 'border-slate-300'">
                                            <span x-show="paymentChannel === 'ovo'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                        </span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($hasBank)
                        <div class="space-y-2.5 pt-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">🏦 Transfer Bank (Virtual Account)</span>
                                <span class="text-[11px] font-semibold text-slate-400">Salin Nomor VA • Dicek Otomatis</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                @if (in_array('bca', $availableChannels))
                                    <button type="button" @click="selectPayment('bank_transfer', 'bca')"
                                        :class="paymentChannel === 'bca' ? 'border-blue-600 bg-blue-50/70 ring-2 ring-blue-500/20' : 'border-slate-200 hover:border-blue-300 bg-white'"
                                        class="p-3.5 rounded-2xl border transition flex items-center justify-between text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="w-10 h-10 rounded-xl bg-blue-700 text-white font-black text-xs flex items-center justify-center shadow-sm">BCA</span>
                                            <div>
                                                <div class="font-extrabold text-slate-900 text-sm">Bank BCA</div>
                                                <div class="text-[11px] text-slate-500">Virtual Account</div>
                                            </div>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border flex items-center justify-center"
                                              :class="paymentChannel === 'bca' ? 'border-blue-600 bg-blue-600' : 'border-slate-300'">
                                            <span x-show="paymentChannel === 'bca'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                        </span>
                                    </button>
                                @endif

                                @if (in_array('bri', $availableChannels))
                                    <button type="button" @click="selectPayment('bank_transfer', 'bri')"
                                        :class="paymentChannel === 'bri' ? 'border-indigo-600 bg-indigo-50/70 ring-2 ring-indigo-500/20' : 'border-slate-200 hover:border-indigo-300 bg-white'"
                                        class="p-3.5 rounded-2xl border transition flex items-center justify-between text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="w-10 h-10 rounded-xl bg-indigo-700 text-white font-black text-xs flex items-center justify-center shadow-sm">BRI</span>
                                            <div>
                                                <div class="font-extrabold text-slate-900 text-sm">Bank BRI</div>
                                                <div class="text-[11px] text-slate-500">BRIVA Otomatis</div>
                                            </div>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border flex items-center justify-center"
                                              :class="paymentChannel === 'bri' ? 'border-indigo-600 bg-indigo-600' : 'border-slate-300'">
                                            <span x-show="paymentChannel === 'bri'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                        </span>
                                    </button>
                                @endif

                                @if (in_array('bni', $availableChannels))
                                    <button type="button" @click="selectPayment('bank_transfer', 'bni')"
                                        :class="paymentChannel === 'bni' ? 'border-orange-500 bg-orange-50/70 ring-2 ring-orange-500/20' : 'border-slate-200 hover:border-orange-300 bg-white'"
                                        class="p-3.5 rounded-2xl border transition flex items-center justify-between text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="w-10 h-10 rounded-xl bg-orange-600 text-white font-black text-xs flex items-center justify-center shadow-sm">BNI</span>
                                            <div>
                                                <div class="font-extrabold text-slate-900 text-sm">Bank BNI</div>
                                                <div class="text-[11px] text-slate-500">Virtual Account</div>
                                            </div>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border flex items-center justify-center"
                                              :class="paymentChannel === 'bni' ? 'border-orange-600 bg-orange-600' : 'border-slate-300'">
                                            <span x-show="paymentChannel === 'bni'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                        </span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($hasInstant)
                        <div class="space-y-2.5 pt-2">
                            <span class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">⚡ Pembayaran Instan & Tunai</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @if (in_array('qris', $availableChannels))
                                    <button type="button" @click="selectPayment('qris', 'qris')"
                                        :class="paymentChannel === 'qris' ? 'border-rose-500 bg-rose-50/70 ring-2 ring-rose-500/20' : 'border-slate-200 hover:border-rose-300 bg-white'"
                                        class="p-4 rounded-2xl border transition flex items-center justify-between text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="w-10 h-10 rounded-xl bg-rose-600 text-white font-black text-xs flex items-center justify-center shadow-sm">QRIS</span>
                                            <div>
                                                <div class="font-extrabold text-slate-900 text-sm">QRIS (Semua E-Wallet & M-Banking)</div>
                                                <div class="text-[11px] text-slate-500">Scan kode QR langsung terkonfirmasi</div>
                                            </div>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border flex items-center justify-center shrink-0"
                                              :class="paymentChannel === 'qris' ? 'border-rose-600 bg-rose-600' : 'border-slate-300'">
                                            <span x-show="paymentChannel === 'qris'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                        </span>
                                    </button>
                                @endif

                                @if (in_array('cod', $availableChannels))
                                    <button type="button" @click="selectPayment('cod', 'cod')"
                                        :class="paymentChannel === 'cod' ? 'border-emerald-600 bg-emerald-50/70 ring-2 ring-emerald-500/20' : 'border-slate-200 hover:border-emerald-400 bg-white'"
                                        class="p-4 rounded-2xl border transition flex items-center justify-between text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="w-10 h-10 rounded-xl bg-slate-900 text-white font-black text-xs flex items-center justify-center shadow-sm">COD</span>
                                            <div>
                                                <div class="font-extrabold text-slate-900 text-sm">COD (Bayar di Tempat)</div>
                                                <div class="text-[11px] text-slate-500">Bayar tunai ke kurir saat paket tiba</div>
                                            </div>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border flex items-center justify-center shrink-0"
                                              :class="paymentChannel === 'cod' ? 'border-emerald-600 bg-emerald-600' : 'border-slate-300'">
                                            <span x-show="paymentChannel === 'cod'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                        </span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Rincian Pengiriman per Toko -->
                <div class="space-y-4">
                    <h2 class="text-lg font-extrabold text-slate-900">📦 Rincian Pengiriman per Toko</h2>
                    @foreach ($groupedCarts as $shopId => $items)
                        @php $shop = $items->first()->product->shop; @endphp
                        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                            <div class="flex items-center justify-between border-b pb-3">
                                <div class="font-bold text-slate-900">🏪 {{ $shop->name }} <span class="text-xs font-normal text-slate-500">({{ $shop->city }})</span></div>
                                <span class="text-xs font-bold px-3 py-1 bg-emerald-50 text-emerald-700 rounded-lg">Ongkir • Rp 15.000</span>
                            </div>

                            <div class="space-y-3">
                                @foreach ($items as $item)
                                    <div class="flex justify-between items-center text-sm">
                                        <div>
                                            <span class="font-semibold text-slate-800">{{ $item->product->name }}</span>
                                            @if ($item->variant)
                                                <span class="text-xs px-2 py-0.5 bg-slate-100 text-slate-600 rounded ml-1">{{ $item->variant->label }}</span>
                                            @endif
                                            <span class="text-slate-500 ml-1">x{{ $item->quantity }}</span>
                                        </div>
                                        <span class="font-bold text-slate-900">Rp {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Kolom Kanan: Total Pembayaran -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5 sticky top-24">
                <h3 class="text-lg font-extrabold text-slate-900 border-b pb-3">Ringkasan Pembayaran</h3>

                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Total Harga Produk</span>
                        <span class="font-semibold text-slate-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Total Ongkos Kirim ({{ $groupedCarts->count() }} toko)</span>
                        <span class="font-semibold text-slate-900">Rp {{ number_format($totalShipping, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600 items-center">
                        <span>Metode Bayar</span>
                        <span class="font-extrabold text-emerald-700" x-text="getPaymentLabel()"></span>
                    </div>
                </div>

                <div class="border-t pt-4 flex justify-between items-center">
                    <span class="font-bold text-slate-900">Total Tagihan</span>
                    <span class="text-2xl font-extrabold text-emerald-600">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>

                <button type="submit" class="w-full py-3.5 px-6 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-md shadow-emerald-200 transition">
                    <span x-text="paymentChannel === 'cod' ? '🚚 Buat Pesanan COD Sekarang' : '💳 Buat Pesanan & Lanjut Bayar'"></span>
                </button>
            </div>
        </form>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', async function () {
            const API_WILAYAH = 'https://www.emsifa.com/api-wilayah-indonesia/api';
            const provSelect = document.getElementById('chk-province');
            const citySelect = document.getElementById('chk-city');
            const distSelect = document.getElementById('chk-district');
            const villSelect = document.getElementById('chk-village');
            const postalInput = document.getElementById('chk-postal');

            const MEDAN_TUNTUNGAN_EXACT = {
                'tanjung selamat':    { postal: '20134', lat: 3.5326, lng: 98.6094, label: 'Jl. Flamboyan Raya, Tanjung Selamat' },
                'simalingkar b':      { postal: '20135', lat: 3.4988, lng: 98.6348, label: 'Simalingkar B, Medan Tuntungan' },
                'simpang selayang':   { postal: '20135', lat: 3.5288, lng: 98.6258, label: 'Jl. Jamin Ginting, Simpang Selayang' },
                'kemenangan tani':    { postal: '20136', lat: 3.5212, lng: 98.6214, label: 'Jl. Bunga Lau, Kemenangan Tani' },
                'lau cih':            { postal: '20136', lat: 3.5052, lng: 98.6138, label: 'Lau Cih, Medan Tuntungan' },
                'laucih':             { postal: '20136', lat: 3.5052, lng: 98.6138, label: 'Lau Cih, Medan Tuntungan' },
                'namo gajah':         { postal: '20136', lat: 3.4968, lng: 98.6192, label: 'Namo Gajah, Medan Tuntungan' },
                'namu gajah':         { postal: '20136', lat: 3.4968, lng: 98.6192, label: 'Namo Gajah, Medan Tuntungan' },
                'sidomulyo':          { postal: '20137', lat: 3.5138, lng: 98.6188, label: 'Sidomulyo, Medan Tuntungan' },
                'ladang bambu':       { postal: '20138', lat: 3.4918, lng: 98.6278, label: 'Ladang Bambu, Medan Tuntungan' },
                'baru ladang bambu':  { postal: '20138', lat: 3.4918, lng: 98.6278, label: 'Ladang Bambu, Medan Tuntungan' },
                'mangga':             { postal: '20141', lat: 3.5113, lng: 98.6378, label: 'Jl. Tembakau Raya, Perumnas Simalingkar' }
            };

            const initLat = {{ $primaryAddr?->latitude ?? 3.5113000 }};
            const initLng = {{ $primaryAddr?->longitude ?? 98.6378000 }};

            const map = L.map('checkout-map').setView([initLat, initLng], 16);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            const mainPinIcon = L.divIcon({
                className: 'custom-main-pin',
                html: `<div style="background:#e11d48;width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid white;box-shadow:0 3px 8px rgba(0,0,0,0.4);"></div>`,
                iconSize: [30, 30],
                iconAnchor: [15, 30]
            });

            const marker = L.marker([initLat, initLng], { draggable: true, icon: mainPinIcon, zIndexOffset: 1000 }).addTo(map);
            const poiLayerGroup = L.layerGroup().addTo(map);

            function formatLabel(str) {
                return String(str || '')
                    .trim()
                    .toLowerCase()
                    .split(/\s+/)
                    .map(w => w.charAt(0).toUpperCase() + w.slice(1))
                    .join(' ');
            }

            async function loadNearbyLandmarks(lat, lng) {
                poiLayerGroup.clearLayers();
                const poiStatusEl = document.getElementById('chk-poi-count-text');
                poiStatusEl.textContent = '🛒 Memuat patokan sekitar...';

                const query = `[out:json][timeout:12];(
                    node["shop"](around:2000,${lat},${lng});
                    way["shop"](around:2000,${lat},${lng});
                    node["amenity"~"bank|pharmacy|fuel|place_of_worship|school|hospital|clinic|marketplace"](around:2000,${lat},${lng});
                    way["amenity"~"bank|pharmacy|fuel|place_of_worship|school|hospital|clinic|marketplace"](around:2000,${lat},${lng});
                );out center 50;`;

                try {
                    const res = await fetch('https://overpass-api.de/api/interpreter', {
                        method: 'POST',
                        body: 'data=' + encodeURIComponent(query)
                    });
                    if (res.ok) {
                        const data = await res.json();
                        let count = 0;
                        (data.elements || []).forEach(el => {
                            const elLat = el.lat || el.center?.lat;
                            const elLng = el.lon || el.center?.lon;
                            const rawName = el.tags?.name || el.tags?.brand;
                            if (!elLat || !elLng || !rawName) return;
                            count++;
                            const poiIcon = L.divIcon({
                                className: 'poi-badge',
                                html: `<div style="background:white;border:1.5px solid #059669;border-radius:999px;padding:2px 7px;font-size:10px;font-weight:700;color:#065f46;white-space:nowrap;box-shadow:0 2px 5px rgba(0,0,0,0.18);">📍 ${rawName}</div>`,
                                iconAnchor: [25, 10]
                            });
                            L.marker([elLat, elLng], { icon: poiIcon })
                                .on('click', () => window.setCheckoutPin(elLat, elLng, null, false))
                                .addTo(poiLayerGroup);
                        });
                        poiStatusEl.textContent = count > 0
                            ? `🛒 ${count} patokan sekitar ditampilkan`
                            : '🛒 Geser pin merah ke gang/rumah tujuan';
                    }
                } catch (e) {
                    poiStatusEl.textContent = '🛒 Geser pin merah ke gang/rumah tujuan';
                }
            }

            window.setCheckoutPin = function (lat, lng, zoomLevel = null, fetchPoi = false) {
                if (zoomLevel) map.flyTo([lat, lng], zoomLevel);
                marker.setLatLng([lat, lng]);
                document.getElementById('lat-input').value = lat.toFixed(7);
                document.getElementById('lng-input').value = lng.toFixed(7);
                document.getElementById('coord-display').textContent = `${lat.toFixed(4)}, ${lng.toFixed(4)}`;
                if (fetchPoi) loadNearbyLandmarks(lat, lng);
            };

            async function autoFillPostalCode(villName, distName) {
                const key = villName.toLowerCase().trim();
                const distKey = distName.toLowerCase().trim();
                if (distKey.includes('medan tuntungan') && MEDAN_TUNTUNGAN_EXACT[key]) {
                    postalInput.value = MEDAN_TUNTUNGAN_EXACT[key].postal;
                    return postalInput.value;
                }
                try {
                    const res = await fetch(`https://kodepos.vercel.app/search?q=${encodeURIComponent(`${villName} ${distName}`)}`);
                    const json = await res.json();
                    if (json?.data?.length > 0) {
                        const match = json.data.find(d => d.village.toLowerCase().includes(key)) || json.data[0];
                        if (match?.code) postalInput.value = match.code;
                    }
                } catch (e) {}
                return postalInput.value;
            }

            async function flyWhenAllFourSelected() {
                const prov = provSelect.value;
                const city = citySelect.value;
                const dist = distSelect.value;
                const vill = villSelect.value;
                if (!prov || !city || !dist || !vill) return;

                const statusEl = document.getElementById('chk-map-status');
                const key = vill.toLowerCase().trim();
                const distKey = dist.toLowerCase().trim();

                if (distKey.includes('medan tuntungan') && MEDAN_TUNTUNGAN_EXACT[key]) {
                    const exact = MEDAN_TUNTUNGAN_EXACT[key];
                    window.setCheckoutPin(exact.lat, exact.lng, 16, true);
                    statusEl.textContent = `✓ Peta di Kel. ${formatLabel(vill)} (${exact.label})`;
                    return;
                }

                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(`${vill}, ${dist}, ${city}, ${prov}, Indonesia`)}`);
                    const data = await res.json();
                    if (data?.length > 0) {
                        window.setCheckoutPin(parseFloat(data[0].lat), parseFloat(data[0].lon), 16, true);
                        statusEl.textContent = `✓ Peta di Kel. ${formatLabel(vill)}`;
                    }
                } catch (e) {}
            }

            async function loadProvinces() {
                const res = await fetch(`${API_WILAYAH}/provinces.json`);
                const provinces = await res.json();
                provSelect.innerHTML = '<option value="">-- Pilih Provinsi --</option>';
                provinces.forEach(p => {
                    const label = formatLabel(p.name);
                    const opt = new Option(label, label);
                    opt.dataset.id = p.id;
                    provSelect.add(opt);
                });
            }

            async function loadCities(provId) {
                if (!provId) return;
                const res = await fetch(`${API_WILAYAH}/regencies/${provId}.json`);
                const regencies = await res.json();
                citySelect.innerHTML = '<option value="">-- Pilih Kota / Kabupaten --</option>';
                regencies.forEach(r => {
                    const label = formatLabel(r.name);
                    const opt = new Option(label, label);
                    opt.dataset.id = r.id;
                    citySelect.add(opt);
                });
                citySelect.disabled = false;
            }

            async function loadDistricts(cityId) {
                if (!cityId) return;
                const res = await fetch(`${API_WILAYAH}/districts/${cityId}.json`);
                const districts = await res.json();
                distSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                districts.forEach(d => {
                    const label = formatLabel(d.name);
                    const opt = new Option(label, label);
                    opt.dataset.id = d.id;
                    distSelect.add(opt);
                });
                distSelect.disabled = false;
            }

            async function loadVillages(distId) {
                if (!distId) return;
                const res = await fetch(`${API_WILAYAH}/villages/${distId}.json`);
                const villages = await res.json();
                villSelect.innerHTML = '<option value="">-- Pilih Kelurahan / Desa --</option>';
                villages.forEach(v => {
                    const label = formatLabel(v.name);
                    const opt = new Option(label, label);
                    opt.dataset.id = v.id;
                    villSelect.add(opt);
                });
                villSelect.disabled = false;
            }

            window.applyRegionCascade = async function (provName, cityName, distName, villName, postalCode) {
                if (!provName) return;
                for (let opt of provSelect.options) {
                    if (opt.value.toLowerCase() === provName.toLowerCase()) {
                        provSelect.value = opt.value;
                        await loadCities(opt.dataset.id);
                        break;
                    }
                }
                if (cityName) {
                    for (let opt of citySelect.options) {
                        if (opt.value.toLowerCase() === cityName.toLowerCase()) {
                            citySelect.value = opt.value;
                            await loadDistricts(opt.dataset.id);
                            break;
                        }
                    }
                }
                if (distName) {
                    for (let opt of distSelect.options) {
                        if (opt.value.toLowerCase() === distName.toLowerCase()) {
                            distSelect.value = opt.value;
                            await loadVillages(opt.dataset.id);
                            break;
                        }
                    }
                }
                if (villName) {
                    for (let opt of villSelect.options) {
                        if (opt.value.toLowerCase() === villName.toLowerCase()) {
                            villSelect.value = opt.value;
                            break;
                        }
                    }
                }
                if (postalCode) postalInput.value = postalCode;
            };

            provSelect.addEventListener('change', async function () {
                const provId = this.options[this.selectedIndex]?.dataset?.id;
                citySelect.innerHTML = '<option value="">Memuat...</option>';
                citySelect.disabled = true;
                distSelect.innerHTML = '<option value="">-- Pilih Kota/Kabupaten Dulu --</option>';
                distSelect.disabled = true;
                villSelect.innerHTML = '<option value="">-- Pilih Kecamatan Dulu --</option>';
                villSelect.disabled = true;
                postalInput.value = '';
                await loadCities(provId);
            });

            citySelect.addEventListener('change', async function () {
                const cityId = this.options[this.selectedIndex]?.dataset?.id;
                distSelect.innerHTML = '<option value="">Memuat...</option>';
                distSelect.disabled = true;
                villSelect.innerHTML = '<option value="">-- Pilih Kecamatan Dulu --</option>';
                villSelect.disabled = true;
                postalInput.value = '';
                await loadDistricts(cityId);
            });

            distSelect.addEventListener('change', async function () {
                const distId = this.options[this.selectedIndex]?.dataset?.id;
                villSelect.innerHTML = '<option value="">Memuat...</option>';
                villSelect.disabled = true;
                postalInput.value = '';
                await loadVillages(distId);
            });

            villSelect.addEventListener('change', async function () {
                if (!this.value) return;
                await autoFillPostalCode(this.value, distSelect.value);
                await flyWhenAllFourSelected();
            });

            marker.on('dragend', () => {
                const pos = marker.getLatLng();
                window.setCheckoutPin(pos.lat, pos.lng, null, true);
            });

            map.on('click', (e) => {
                window.setCheckoutPin(e.latlng.lat, e.latlng.lng, null, true);
            });

            document.getElementById('btn-gps').addEventListener('click', () => {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition((pos) => {
                        window.setCheckoutPin(pos.coords.latitude, pos.coords.longitude, 16, true);
                    });
                }
            });

            await loadProvinces();
            @if ($primaryAddr && $primaryAddr->province)
                await window.applyRegionCascade(@js($primaryAddr->province), @js($primaryAddr->city), @js($primaryAddr->district), @js($primaryAddr->village), @js($primaryAddr->postal_code));
            @endif
            loadNearbyLandmarks(initLat, initLng);
        });
    </script>

</body>
</html>