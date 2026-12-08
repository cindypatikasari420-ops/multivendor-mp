<x-app-layout>
<div class="max-w-7xl mx-auto space-y-6">
    <div class="bg-[#0B1930] text-white rounded-2xl p-6">
        <h1 class="text-2xl font-bold">Promo & Flash Sale</h1>
        <p class="text-sm text-blue-200 mt-2">Atur diskon dan jadwal harga promo setiap produk.</p>
    </div>
    @if(session('success')) <div class="bg-green-50 text-green-800 p-4 rounded-xl">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="bg-red-50 text-red-800 p-4 rounded-xl">{{ $errors->first() }}</div> @endif
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-sm text-yellow-800">Waktu menggunakan WIB. Diskon ditanggung seller, berlaku juga untuk semua varian produk, dan berakhir otomatis. Voucher tetap mengikuti aturan checkout yang sudah ada.</div>
    <div class="bg-white border rounded-xl p-5 space-y-4">
        <h2 class="font-bold">Daftar produk dan jadwal promo</h2>
        @forelse($products as $product)
            <div class="border rounded-xl p-4 space-y-3">
                <div class="flex flex-wrap justify-between gap-2">
                    <div><h3 class="font-bold">{{ $product->name }}</h3><p class="text-sm text-gray-500">Harga normal / mulai Rp{{ number_format($product->price,0,',','.') }} · Stok {{ $product->stock }}</p></div>
                    <div class="text-right text-sm">
                        @if($product->flashActive()) <span class="text-green-700 font-bold">Aktif · Diskon {{ $product->flash_discount }}%</span><p>Mulai Rp{{ number_format($product->salePrice(),0,',','.') }}</p>
                        @elseif($product->flash_discount && $product->flash_starts_at && \Illuminate\Support\Carbon::parse($product->flash_starts_at)->gt(now())) <span class="text-blue-700">Terjadwal</span>
                        @else <span class="text-gray-500">Tidak aktif / berakhir</span> @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('vendor.promotions.update',$product->id) }}" class="grid md:grid-cols-4 gap-3 items-end">
                    @csrf @method('PATCH')
                    <label class="text-sm">Diskon (%)<input class="block w-full border rounded-lg p-2 mt-1" name="discount" type="number" min="1" max="90" value="{{ $product->flash_discount ?: 10 }}" required></label>
                    <label class="text-sm">Mulai (WIB)<input class="block w-full border rounded-lg p-2 mt-1" name="starts_at" type="datetime-local" required value="{{ $product->flash_starts_at ? \Illuminate\Support\Carbon::parse($product->flash_starts_at)->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i') : now()->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i') }}"></label>
                    <label class="text-sm">Berakhir (WIB)<input class="block w-full border rounded-lg p-2 mt-1" name="ends_at" type="datetime-local" required value="{{ $product->flash_ends_at ? \Illuminate\Support\Carbon::parse($product->flash_ends_at)->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i') : now()->addHours(2)->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i') }}"></label>
                    <button class="bg-[#0B1930] text-white rounded-lg p-2">Simpan Promo</button>
                </form>
                @if($product->flash_discount)
                    <form method="POST" action="{{ route('vendor.promotions.update',$product->id) }}">@csrf @method('PATCH')<input type="hidden" name="action" value="stop"><button class="text-red-700 border rounded-lg px-3 py-2 text-sm">Nonaktifkan Promo</button></form>
                @endif
            </div>
        @empty
            <p class="text-center text-gray-500 py-10">Belum ada produk. <a class="underline" href="{{ route('vendor.products.create') }}">Tambah produk</a> untuk membuat promo.</p>
        @endforelse
        {{ $products->links() }}
    </div>
</div>
</x-app-layout>