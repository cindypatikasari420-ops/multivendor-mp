<x-app-layout>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        {{-- Header --}}

        <section class="relative overflow-hidden rounded-[30px] bg-gradient-to-br from-navy-950 via-navy-900 to-navy-700 text-white p-8 md:p-10">

            <div class="absolute -right-16 -top-24 w-80 h-80 rounded-full border border-white/10"></div>

            <div class="relative">

                <span class="inline-block px-4 py-2 rounded-full bg-white/10 text-[10px] font-bold uppercase tracking-widest">
                    Administrator Panel
                </span>

                <h1 class="text-3xl md:text-4xl font-extrabold mt-5">
                    {{ $title }}
                </h1>

                <p class="text-sm text-navy-200 mt-3">
                    {{ $description }}
                </p>

            </div>

        </section>

        {{-- Notifikasi --}}

        @if (session('success'))

            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl p-4 text-sm font-bold">
                {{ session('success') }}
            </div>

        @endif

        @if ($errors->any())

            <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl p-4 text-sm">

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        {{-- Statistik --}}

        @isset($stats)

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                @foreach ($stats as $label => $value)

                    <div class="foodora-card p-6">

                        <p class="text-xs text-slate-500 font-semibold">
                            {{ $label }}
                        </p>

                        <h3 class="text-xl font-extrabold mt-3">
                            {{ $value }}
                        </h3>

                    </div>

                @endforeach

            </div>

        @endisset

        {{-- Pengaturan --}}

        @if ($section === 'settings')

            <div class="foodora-card p-6">

                <h2 class="text-lg font-extrabold">
                    Konfigurasi Payment Gateway
                </h2>

                <p class="text-sm text-slate-500 mt-3 leading-relaxed">
                    Pengaturan Server Key dan Client Key dilakukan melalui
                    konfigurasi environment Laravel. Kunci rahasia tidak
                    ditampilkan pada halaman administrator.
                </p>

                <a href="https://dashboard.sandbox.midtrans.com/"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="foodora-button inline-block px-5 py-3 text-xs mt-5">

                    Buka Midtrans Sandbox

                </a>

            </div>

        @endif

        {{-- Tambah Kategori --}}

        @if ($section === 'categories')

            <div class="foodora-card p-6">

                <h2 class="font-extrabold mb-4">
                    Tambah Kategori
                </h2>

                <form method="POST"
                      action="{{ route('admin.categories.store') }}"
                      class="flex flex-col sm:flex-row gap-3">

                    @csrf

                    <input type="text"
                           name="name"
                           required
                           maxlength="100"
                           value="{{ old('name') }}"
                           placeholder="Nama kategori makanan"
                           class="flex-1 border border-slate-200 rounded-xl px-4 py-3 text-sm">

                    <button class="foodora-button px-6 py-3 text-sm">
                        Tambah Kategori
                    </button>

                </form>

            </div>

        @endif

        @isset($rows)

            <section class="foodora-card overflow-hidden">

                {{-- Pencarian dan Filter --}}

                @unless ($section === 'reports')

                    <form method="GET"
                          class="p-5 flex flex-wrap gap-3 border-b border-slate-100">

                        @unless ($section === 'shipments')

                            <input type="search"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Cari data..."
                                   class="flex-1 min-w-[180px] border border-slate-200 rounded-xl px-4 py-3 text-sm">

                        @endunless

                        @if (in_array($section, ['orders', 'payments']))

                            <select name="status"
                                    class="border border-slate-200 rounded-xl px-4 py-3 text-sm">

                                <option value="">Semua Pembayaran</option>

                                <option value="paid" @selected(request('status') === 'paid')>
                                    Lunas
                                </option>

                                <option value="unpaid" @selected(request('status') === 'unpaid')>
                                    Belum Dibayar
                                </option>

                            </select>

                        @elseif ($section === 'shipments')

                            <select name="status"
                                    class="border border-slate-200 rounded-xl px-4 py-3 text-sm">

                                <option value="">Semua Status</option>

                                @foreach ([
                                    'processing' => 'Dikemas',
                                    'shipped' => 'Dikirim',
                                    'completed' => 'Selesai',
                                    'cancelled' => 'Dibatalkan',
                                ] as $key => $label)

                                    <option value="{{ $key }}"
                                            @selected(request('status') === $key)>
                                        {{ $label }}
                                    </option>

                                @endforeach

                            </select>

                        @endif

                        <button class="foodora-button px-6 py-3 text-xs">
                            Terapkan
                        </button>

                        <a href="{{ url()->current() }}"
                           class="border border-slate-200 rounded-xl px-5 py-3 text-xs font-bold">
                            Reset
                        </a>

                    </form>

                @endunless

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left whitespace-nowrap">

                        <thead class="bg-navy-50 text-navy-900 text-[11px] uppercase tracking-wide">

                            <tr>

                                @if ($section === 'users')

                                    <th class="p-5">Nama Pengguna</th>
                                    <th class="p-5">Email</th>
                                    <th class="p-5">Role</th>
                                    <th class="p-5">Bergabung</th>

                                @elseif ($section === 'products')

                                    <th class="p-5">Produk</th>
                                    <th class="p-5">Seller</th>
                                    <th class="p-5">Harga</th>
                                    <th class="p-5">Stok</th>
                                    <th class="p-5">Status</th>
                                    <th class="p-5">Aksi</th>

                                @elseif ($section === 'categories')

                                    <th class="p-5">Nama Kategori</th>
                                    <th class="p-5">Slug</th>
                                    <th class="p-5">Aksi</th>

                                @elseif ($section === 'shipments')

                                    <th class="p-5">Invoice</th>
                                    <th class="p-5">Toko</th>
                                    <th class="p-5">Kurir</th>
                                    <th class="p-5">Nomor Resi</th>
                                    <th class="p-5">Status</th>
                                    <th class="p-5">Aksi</th>

                                @else

                                    <th class="p-5">Invoice</th>
                                    <th class="p-5">Pelanggan</th>
                                    <th class="p-5">Total</th>
                                    <th class="p-5">Pembayaran</th>
                                    <th class="p-5">Status</th>
                                    <th class="p-5">Aksi</th>

                                @endif

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($rows as $row)

                                <tr class="hover:bg-slate-50/70 transition">

                                    @if ($section === 'users')

                                        <td class="p-5 font-bold">
                                            {{ $row->name }}
                                        </td>

                                        <td class="p-5 text-slate-500">
                                            {{ $row->email }}
                                        </td>

                                        <td class="p-5">

                                            <span class="bg-navy-50 text-navy-800 rounded-lg px-3 py-2 text-xs font-bold">

                                                {{ $row->roles->pluck('name')->implode(', ') }}

                                            </span>

                                        </td>

                                        <td class="p-5 text-slate-500">
                                            {{ $row->created_at?->format('d M Y') }}
                                        </td>

                                    @elseif ($section === 'products')

                                        <td class="p-5">

                                            <div class="flex items-center gap-3">

                                                @if ($row->image)

                                                    <img src="{{ asset('storage/' . $row->image) }}"
                                                         class="w-12 h-12 object-cover rounded-xl"
                                                         alt="{{ $row->name }}">

                                                @else

                                                    <div class="w-12 h-12 rounded-xl bg-navy-50"></div>

                                                @endif

                                                <div>

                                                    <p class="font-bold">
                                                        {{ $row->name }}
                                                    </p>

                                                    <p class="text-xs text-slate-400 mt-1">
                                                        {{ $row->category?->name ?? '-' }}
                                                    </p>

                                                </div>

                                            </div>

                                        </td>

                                        <td class="p-5">
                                            {{ $row->shop?->name ?? '-' }}
                                        </td>

                                        <td class="p-5 font-bold">
                                            Rp{{ number_format($row->price, 0, ',', '.') }}
                                        </td>

                                        <td class="p-5">
                                            {{ $row->stock }}
                                        </td>

                                        <td class="p-5">

                                            <span class="px-3 py-2 rounded-lg text-xs font-bold
                                                {{ $row->is_active
                                                    ? 'bg-emerald-50 text-emerald-700'
                                                    : 'bg-rose-50 text-rose-700' }}">

                                                {{ $row->is_active ? 'Aktif' : 'Nonaktif' }}

                                            </span>

                                        </td>

                                        <td class="p-5">

                                            <form method="POST"
                                                  action="{{ route('admin.products.toggle', $row->id) }}"
                                                  onsubmit="return confirm('Ubah status produk ini?')">

                                                @csrf
                                                @method('PATCH')

                                                <button class="foodora-button px-4 py-2 text-xs">

                                                    {{ $row->is_active ? 'Nonaktifkan' : 'Aktifkan' }}

                                                </button>

                                            </form>

                                        </td>

                                    @elseif ($section === 'categories')

                                        <td class="p-5 font-bold">
                                            {{ $row->name }}
                                        </td>

                                        <td class="p-5 text-slate-500">
                                            {{ $row->slug }}
                                        </td>

                                        <td class="p-5">

                                            <form method="POST"
                                                  action="{{ route('admin.categories.update', $row->id) }}"
                                                  class="flex items-center gap-2">

                                                @csrf
                                                @method('PATCH')

                                                <input name="name"
                                                       value="{{ $row->name }}"
                                                       required
                                                       maxlength="100"
                                                       class="border border-slate-200 rounded-lg px-3 py-2 text-xs">

                                                <button class="foodora-button px-4 py-2 text-xs">
                                                    Simpan
                                                </button>

                                            </form>

                                        </td>

                                    @elseif ($section === 'shipments')

                                        <td class="p-5 font-bold">
                                            {{ $row->order?->invoice_number ?? '-' }}
                                        </td>

                                        <td class="p-5">
                                            {{ $row->shop?->name ?? '-' }}
                                        </td>

                                        <td class="p-5">
                                            {{ $row->courier ?? '-' }}
                                        </td>

                                        <td class="p-5">
                                            {{ $row->tracking_number ?? '-' }}
                                        </td>

                                        <td class="p-5">

                                            <span class="bg-navy-50 text-navy-800 rounded-lg px-3 py-2 text-xs font-bold">

                                                {{ match ($row->status) {
                                                    'pending' => 'Menunggu',
                                                    'processing' => 'Dikemas',
                                                    'shipped' => 'Dikirim',
                                                    'completed' => 'Selesai',
                                                    'cancelled' => 'Dibatalkan',
                                                    default => $row->status
                                                } }}

                                            </span>

                                        </td>

                                        <td class="p-5">

                                            @if ($row->order)

                                                <a href="{{ route('admin.orders.show', $row->order) }}"
                                                   class="foodora-button px-4 py-2 text-xs">

                                                    Detail

                                                </a>

                                            @endif

                                        </td>

                                    @else

                                        <td class="p-5 font-bold">
                                            {{ $row->invoice_number }}
                                        </td>

                                        <td class="p-5">
                                            {{ $row->user?->name ?? '-' }}
                                        </td>

                                        <td class="p-5 font-bold">
                                            Rp{{ number_format($row->grand_total, 0, ',', '.') }}
                                        </td>

                                        <td class="p-5 uppercase text-xs font-bold">
                                            {{ $row->payment_channel ?? $row->payment_method }}
                                        </td>

                                        <td class="p-5">

                                            <span class="px-3 py-2 rounded-lg text-xs font-bold
                                                {{ $row->payment_status === 'paid'
                                                    ? 'bg-emerald-50 text-emerald-700'
                                                    : 'bg-amber-50 text-amber-700' }}">

                                                {{ $row->payment_status === 'paid'
                                                    ? 'Lunas'
                                                    : ($row->payment_method === 'cod'
                                                        ? 'Menunggu COD'
                                                        : $row->payment_status) }}

                                            </span>

                                        </td>

                                        <td class="p-5">

                                            <a href="{{ route('admin.orders.show', $row) }}"
                                               class="foodora-button px-4 py-2 text-xs">

                                                Detail

                                            </a>

                                        </td>

                                    @endif

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="p-16 text-center">

                                        <div class="w-16 h-16 bg-navy-50 rounded-2xl mx-auto flex items-center justify-center">

                                            <svg class="w-8 h-8 text-navy-400"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path stroke-width="1.5"
                                                      d="M4 4h16v16H4z M4 14h5l2 3h2l2-3h5"/>

                                            </svg>

                                        </div>

                                        <p class="font-extrabold mt-4">
                                            Belum ada data
                                        </p>

                                        <p class="text-xs text-slate-400 mt-2">
                                            Data akan muncul ketika aktivitas marketplace tersedia.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="p-5 border-t border-slate-100">

                    {{ $rows->links() }}

                </div>

            </section>

        @endisset

    </div>

</x-app-layout>