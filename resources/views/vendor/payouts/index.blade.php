<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-6">
        <div class="bg-[#0B1930] text-white rounded-2xl p-6">
            <h1 class="text-2xl font-bold">Pencairan Saldo</h1>
            <p class="text-sm text-blue-200 mt-2">Ajukan dan pantau status pencairan saldo toko.</p>
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-sm text-yellow-800">
            Mode pengujian lokal. Persetujuan admin hanya mengubah catatan database; tidak mengirim uang ke rekening.
        </div>
        @if(session('success'))
            <div class="bg-green-50 text-green-700 rounded-xl p-4">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 text-red-700 rounded-xl p-4">{{ $errors->first() }}</div>
        @endif
        <div class="grid md:grid-cols-3 gap-4">
            @foreach ([['Saldo tercatat', $shop->balance], ['Pengajuan menunggu admin', $pending], ['Dapat diajukan (simulasi)', $available]] as [$label, $value])
                <div class="bg-white border rounded-xl p-5">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <p class="text-2xl font-bold mt-2">Rp{{ number_format($value, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
        <div class="bg-white border rounded-xl p-5 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-bold">Pengajuan pencairan</h2>
                <a href="{{ route('vendor.payment-settings.edit') }}" class="text-sm underline">Atur rekening pencairan</a>
            </div>
            @if(!app()->environment('local'))
                <p class="text-sm text-gray-500">Pengajuan dinonaktifkan di luar lingkungan lokal.</p>
            @elseif(empty($accounts))
                <p class="text-sm text-gray-500">Tambahkan rekening pengujian melalui pengaturan pembayaran.</p>
            @elseif($available <= 0)
                <p class="text-sm text-gray-500">Belum ada saldo yang dapat diajukan.</p>
            @else
                <form method="POST" action="{{ route('vendor.payouts.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="channel" class="block text-sm font-medium mb-1">Rekening tujuan</label>
                        <select id="channel" name="channel" required class="w-full border rounded-lg p-2">
                            @foreach($accounts as $key => $account)
                                <option value="{{ $key }}">{{ strtoupper($key) }} - {{ $account['account_name'] ?? '' }} (****{{ substr($account['account_number'] ?? '', -4) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="amount" class="block text-sm font-medium mb-1">Nominal pengajuan (Rp)</label>
                        <input id="amount" type="number" name="amount" min="1" max="{{ min($available, 1000000000) }}" required class="w-full border rounded-lg p-2" value="{{ old('amount') }}">
                    </div>
                    <button class="bg-[#0B1930] text-white rounded-lg px-5 py-2">Ajukan simulasi pencairan</button>
                </form>
            @endif
        </div>
        <div class="bg-white border rounded-xl p-5 space-y-4">
            <h2 class="font-bold">Riwayat pengajuan</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100"><tr><th class="p-3">Tanggal</th><th class="p-3">Rekening</th><th class="p-3">Nominal</th><th class="p-3">Status</th><th class="p-3">Catatan admin</th></tr></thead>
                    <tbody>
                        @forelse($rows as $row)
                            <tr class="border-b"><td class="p-3">{{ $row->created_at?->format('d M Y H:i') }}</td><td class="p-3">{{ $row->bank_name }} ****{{ substr($row->account_number, -4) }}</td><td class="p-3">Rp{{ number_format($row->amount, 0, ',', '.') }}</td><td class="p-3">{{ $row->status_label }}</td><td class="p-3">{{ $row->admin_note ?? '-' }}</td></tr>
                        @empty
                            <tr><td colspan="5" class="p-10 text-center text-gray-500">Belum ada pengajuan pencairan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $rows->links() }}
        </div>
    </div>
</x-app-layout>