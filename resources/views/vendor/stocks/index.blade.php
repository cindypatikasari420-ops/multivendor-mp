<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-6">

        <div class="bg-[#0B1930] rounded-2xl text-white p-6">
            <h1 class="text-2xl font-bold">Manajemen Stok</h1>
            <p class="text-sm text-blue-200 mt-2">
                Pantau persediaan dan peringatan stok produk toko Anda.
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 text-green-700 border border-green-200 rounded-xl p-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 text-red-700 rounded-xl p-4">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border rounded-xl p-5">
                <p class="text-sm text-gray-500">Total Produk</p>
                <p class="text-3xl font-bold mt-2">{{ $totalProducts }}</p>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-xl p-5">
                <p class="text-sm text-green-700">Stok Aman</p>
                <p class="text-3xl font-bold text-green-700 mt-2">{{ $safeStock }}</p>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5">
                <p class="text-sm text-yellow-700">Stok Menipis</p>
                <p class="text-3xl font-bold text-yellow-700 mt-2">{{ $lowStock }}</p>
            </div>

            <div class="bg-red-50 border border-red-200 rounded-xl p-5">
                <p class="text-sm text-red-700">Stok Habis</p>
                <p class="text-3xl font-bold text-red-700 mt-2">{{ $outOfStock }}</p>
            </div>
        </div>

        @if($lowStock > 0 || $outOfStock > 0)
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-yellow-800">
                <strong>Peringatan Persediaan!</strong>
                Terdapat {{ $lowStock }} produk dengan stok menipis
                dan {{ $outOfStock }} produk yang kehabisan stok.
                Segera lakukan restock.
            </div>
        @endif

        <div class="bg-white border rounded-xl p-5">

            <form method="GET"
                  action="{{ route('vendor.stocks.index') }}"
                  class="flex flex-wrap gap-3 mb-6">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama produk..."
                       class="border-gray-300 rounded-lg flex-1">

                <select name="status" class="border-gray-300 rounded-lg">
                    <option value="">Semua Status</option>
                    <option value="safe" @selected(request('status') === 'safe')>Stok Aman</option>
                    <option value="low" @selected(request('status') === 'low')>Stok Menipis</option>
                    <option value="empty" @selected(request('status') === 'empty')>Stok Habis</option>
                </select>

                <button class="bg-[#0B1930] text-white px-5 py-2 rounded-lg">
                    Terapkan
                </button>

                <a href="{{ route('vendor.stocks.index') }}"
                   class="border px-4 py-2 rounded-lg">
                    Reset
                </a>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Produk</th>
                            <th class="p-3">Kategori</th>
                            <th class="p-3">Stok</th>
                            <th class="p-3">Batas Minimum</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr class="border-b">

                                <td class="p-3 font-semibold">
                                    {{ $product->name }}
                                </td>

                                <td class="p-3">
                                    {{ $product->category?->name ?? '-' }}
                                </td>

                                <td class="p-3 font-bold">
                                    {{ $product->stock }}
                                </td>

                                <td class="p-3">
                                    <form method="POST"
                                          action="{{ route('vendor.stocks.update', $product->id) }}"
                                          class="flex gap-2 items-center">
                                        @csrf
                                        @method('PATCH')

                                        <input type="number"
                                               name="min_stock"
                                               min="0"
                                               max="999999"
                                               required
                                               value="{{ $product->min_stock }}"
                                               class="w-24 border-gray-300 rounded-lg">

                                        <button class="bg-[#34547C] text-white px-3 py-2 rounded-lg text-xs">
                                            Simpan
                                        </button>
                                    </form>
                                </td>

                                <td class="p-3">
                                    @if($product->stock <= 0)
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                            Stok Habis
                                        </span>
                                    @elseif($product->stock <= $product->min_stock)
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                                            Stok Menipis
                                        </span>
                                    @else
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                            Stok Aman
                                        </span>
                                    @endif
                                </td>

                                <td class="p-3">
                                    <a href="{{ route('vendor.products.edit', $product) }}"
                                       class="bg-[#0B1930] text-white px-3 py-2 rounded-lg text-xs whitespace-nowrap">
                                        Restock / Edit
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-10 text-center text-gray-500">
                                    Tidak ada produk yang ditemukan.
                                    <a href="{{ route('vendor.products.create') }}"
                                       class="text-blue-700 underline">
                                        Tambah Produk
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-5">
                {{ $products->links() }}
            </div>

        </div>
    </div>
</x-app-layout>