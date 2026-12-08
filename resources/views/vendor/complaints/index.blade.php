<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-6">
        <div class="bg-[#0B1930] text-white rounded-2xl p-6">
            <h1 class="text-2xl font-bold">Retur &amp; Komplain</h1>
            <p class="text-sm text-blue-200 mt-2">Tinjau pengajuan pelanggan dan kirim tanggapan kepada pelanggan serta admin.</p>
        </div>
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4">{{ $errors->first() }}</div>
        @endif
        @php
            $labels = ['open' => 'Pengajuan baru', 'reviewing' => 'Sedang ditinjau', 'resolved' => 'Selesai', 'rejected' => 'Ditolak'];
        @endphp
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($labels as $key => $label)
                <a href="{{ route('vendor.complaints.index', ['status' => $key]) }}" class="bg-white border rounded-xl p-5 block">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <p class="text-3xl font-bold mt-2">{{ $counts[$key] }}</p>
                </a>
            @endforeach
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-sm text-yellow-800">
            Seller dapat mengusulkan retur ke toko, penggantian produk, atau refund. Admin menentukan penyelesaian akhir. Jangan meminta pelanggan mengirim barang atau mengirim uang sebelum ada kesepakatan. Refund dalam sistem saat ini hanya pencatatan lokal, bukan transfer dana.
        </div>
        <div class="bg-white border rounded-xl p-5 space-y-5">
            <form method="GET" action="{{ route('vendor.complaints.index') }}" class="flex flex-wrap gap-3">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari invoice atau alasan..." class="foodora-input flex-1" maxlength="100">
                <select name="type" class="border rounded-lg px-3">
                    <option value="">Semua jenis</option>
                    <option value="return" @selected(request('type') === 'return')>Retur</option>
                    <option value="complaint" @selected(request('type') === 'complaint')>Komplain</option>
                </select>
                <select name="status" class="border rounded-lg px-3">
                    <option value="">Semua status</option>
                    @foreach($labels as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="bg-[#0B1930] text-white rounded-lg px-5 py-2">Terapkan</button>
                <a href="{{ route('vendor.complaints.index') }}" class="border rounded-lg px-4 py-2">Reset</a>
            </form>
            @forelse($rows as $case)
                <article class="border rounded-xl p-5 space-y-4">
                    <div class="flex flex-wrap justify-between gap-2">
                        <div>
                            <p class="text-xs text-gray-500">Kasus #{{ $case->id }} | {{ $case->type_label }}</p>
                            <h2 class="font-bold text-lg">{{ $case->reason }}</h2>
                            <p class="text-sm text-gray-500">Invoice: {{ $case->order?->invoice_number ?? '-' }} | Paket: {{ $case->shopOrder?->sub_invoice ?? '-' }}</p>
                            <p class="text-sm text-gray-500">Pelanggan: {{ $case->user?->name ?? '-' }} | {{ $case->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</p>
                        </div>
                        <span class="bg-gray-100 rounded-full px-3 py-1 text-sm self-start">{{ $case->status_label }}</span>
                    </div>
                    <p class="whitespace-pre-wrap text-sm">{{ $case->description }}</p>
                    @if($case->photo_path)
                        <div>
                            <p class="text-sm font-semibold mb-2">Bukti foto pelanggan</p>
                            <a href="{{ asset('storage/' . $case->photo_path) }}" target="_blank" rel="noopener noreferrer">
                                <img src="{{ asset('storage/' . $case->photo_path) }}" alt="Bukti komplain" class="w-40 h-32 object-cover rounded-lg border">
                            </a>
                        </div>
                    @else
                        <p class="text-sm text-gray-500">Tidak ada foto bukti.</p>
                    @endif
                    @if($case->seller_note)
                        <div class="bg-blue-50 rounded-lg p-3">
                            <p class="text-xs font-bold mb-1">Tanggapan seller</p>
                            <p class="text-sm whitespace-pre-wrap">{{ $case->seller_note }}</p>
                        </div>
                    @endif
                    @if($case->resolution_note)
                        <div class="bg-gray-100 rounded-lg p-3">
                            <p class="text-xs font-bold mb-1">Catatan admin</p>
                            <p class="text-sm whitespace-pre-wrap">{{ $case->resolution_note }}</p>
                        </div>
                    @endif
                    @if(in_array($case->status, ['open','reviewing'], true))
                        <form method="POST" action="{{ route('vendor.complaints.respond', $case->id) }}" class="space-y-3">
                            @csrf
                            @method('PATCH')
                            <label for="note-{{ $case->id }}" class="block font-semibold text-sm">Tanggapan / usulan penyelesaian</label>
                            <textarea id="note-{{ $case->id }}" name="seller_note" maxlength="2000" required rows="3" class="w-full border border-gray-300 rounded-lg p-3" placeholder="Jelaskan hasil pemeriksaan dan usulan solusi. Hindari mencantumkan data rekening pribadi.">{{ $case->seller_note }}</textarea>
                            <button class="bg-[#0B1930] text-white px-5 py-2 rounded-lg">{{ $case->seller_note ? 'Perbarui tanggapan' : 'Kirim tanggapan' }}</button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="py-12 text-center text-gray-500">
                    <p class="font-semibold">Belum ada pengajuan retur atau komplain</p>
                    <p class="text-sm mt-2">Pengajuan pelanggan untuk toko Anda akan muncul di sini.</p>
                </div>
            @endforelse
            {{ $rows->links() }}
        </div>
    </div>
</x-app-layout>