<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-6">

        <div class="bg-[#0B1930] text-white rounded-2xl p-6">
            <h1 class="text-2xl font-bold">Ulasan & Rating Toko</h1>
            <p class="text-sm text-blue-200 mt-2">
                Pantau kepuasan pelanggan dan tanggapi ulasan produk Anda.
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 text-green-700 rounded-xl p-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 text-red-700 rounded-xl p-4">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid md:grid-cols-3 gap-4">

            <div class="bg-white border rounded-xl p-5">
                <p class="text-sm text-gray-500">Rating Toko</p>

                <h2 class="text-3xl font-bold mt-2">
                    {{ $totalReviews ? $shopRating . '/5' : '-' }}
                </h2>

                <p class="text-yellow-500 text-xl mt-2">
                    @for($i = 1; $i <= 5; $i++)
                        {{ $i <= round($shopRating) ? '★' : '☆' }}
                    @endfor
                </p>
            </div>

            <div class="bg-white border rounded-xl p-5">
                <p class="text-sm text-gray-500">Total Ulasan</p>
                <p class="text-3xl font-bold mt-2">
                    {{ $totalReviews }}
                </p>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5">
                <p class="text-sm text-yellow-700">Belum Dibalas</p>
                <p class="text-3xl font-bold text-yellow-700 mt-2">
                    {{ $unanswered }}
                </p>
            </div>

        </div>

        <div class="bg-white border rounded-xl p-6">
            <h2 class="font-bold mb-5">Distribusi Rating</h2>

            @for($i = 5; $i >= 1; $i--)
                <div class="flex items-center gap-4 mb-3">

                    <span class="w-12 text-sm">
                        {{ $i }} ★
                    </span>

                    <div class="flex-1 h-3 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-yellow-400 rounded-full"
                             style="width: {{ $totalReviews ? ($distribution[$i] / $totalReviews) * 100 : 0 }}%">
                        </div>
                    </div>

                    <span class="text-sm w-10 text-right">
                        {{ $distribution[$i] }}
                    </span>

                </div>
            @endfor
        </div>

        <div class="bg-white border rounded-xl p-5">

            <h2 class="font-bold mb-4">Ulasan Pelanggan</h2>

            <form method="GET"
                  action="{{ route('vendor.reviews.index') }}"
                  class="flex flex-wrap gap-3 mb-6">

                <input type="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama produk..."
                       class="foodora-input flex-1 rounded-lg">

                <select name="rating" class="border rounded-lg px-3">
                    <option value="">Semua Rating</option>

                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}"
                            @selected(request('rating') == $i)>
                            {{ $i }} Bintang
                        </option>
                    @endfor

                </select>

                <button class="bg-[#0B1930] text-white px-5 py-2 rounded-lg">
                    Terapkan
                </button>

                <a href="{{ route('vendor.reviews.index') }}"
                   class="border rounded-lg px-4 py-2">
                    Reset
                </a>

            </form>

            <div class="space-y-5">

                @forelse($reviews as $review)

                    <div class="border rounded-xl p-5 space-y-3">

                        <div class="flex justify-between flex-wrap gap-2">
                            <div>
                                <p class="font-bold">
                                    {{ $review->user?->name ?? 'Pelanggan' }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Produk: {{ $review->product?->name ?? '-' }}
                                </p>
                            </div>

                            <span class="text-sm text-gray-500">
                                {{ $review->created_at?->format('d M Y') }}
                            </span>
                        </div>

                        <div class="text-yellow-500 text-lg">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= $review->rating ? '★' : '☆' }}
                            @endfor

                            <span class="text-gray-600 text-sm">
                                {{ $review->rating }}/5
                            </span>
                        </div>

                        <p class="text-sm whitespace-pre-wrap">{{ $review->comment ?: 'Tidak ada komentar.' }}</p>

                        @if($review->image)
                            <a href="{{ asset('storage/' . $review->image) }}"
                               target="_blank" rel="noopener">
                                <img src="{{ asset('storage/' . $review->image) }}"
                                     alt="Foto ulasan pelanggan"
                                     class="w-24 h-24 object-cover rounded-lg border">
                            </a>
                        @endif

                        @if($review->seller_reply)
                            <div class="bg-blue-50 rounded-xl p-4">
                                <p class="text-xs font-bold text-blue-800 mb-2">
                                    Balasan Seller
                                </p>

                                <p class="text-sm whitespace-pre-wrap">{{ $review->seller_reply }}</p>
                            </div>
                        @endif

                        <form method="POST"
                              action="{{ route('vendor.reviews.reply', $review->id) }}"
                              class="space-y-3">

                            @csrf
                            @method('PATCH')

                            <textarea name="seller_reply"
                                      required
                                      maxlength="1000"
                                      rows="3"
                                      placeholder="Tulis balasan untuk pelanggan..."
                                      class="w-full border border-gray-300 rounded-xl p-3">{{ $review->seller_reply }}</textarea>

                            <button class="bg-[#0B1930] text-white px-5 py-2 rounded-lg text-sm">
                                {{ $review->seller_reply ? 'Perbarui Balasan' : 'Kirim Balasan' }}
                            </button>

                        </form>

                    </div>

                @empty

                    <div class="py-12 text-center text-gray-500">
                        <p class="text-3xl mb-3 text-yellow-500">☆</p>

                        <p class="font-semibold">Belum ada ulasan yang ditemukan</p>

                        <p class="text-sm mt-2">
                            Ulasan akan muncul setelah pelanggan memberikan penilaian.
                        </p>
                    </div>

                @endforelse

            </div>

            <div class="mt-5">
                {{ $reviews->links() }}
            </div>

        </div>

    </div>
</x-app-layout>