<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-6">
        <div class="bg-[#0B1930] text-white rounded-2xl p-6">
            <h1 class="text-2xl font-bold">Pendapatan & Komisi</h1>
            <p class="text-sm text-blue-200 mt-2">Ringkasan pencatatan komisi dan pendapatan toko.</p>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([['Penjualan produk tercatat', $gross], ['Komisi platform tercatat', $commission], ['Hak seller tercatat (termasuk ongkir)', $earnings], ['Saldo toko tercatat', $shop->balance]] as [$label, $value])
                <div class="bg-white border rounded-xl p-5">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <p class="text-xl font-bold mt-2">Rp{{ number_format($value, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-sm text-yellow-800">
            Nilai di atas berasal dari pencatatan komisi sistem (seluruh periode), bukan bukti dana diterima. Rekonsiliasi COD, voucher, dan refund belum selesai.
        </div>
        <div class="bg-white border rounded-xl p-5 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-bold">Riwayat pendapatan tercatat</h2>
                <a href="{{ route('vendor.payouts.index') }}" class="bg-[#0B1930] text-white px-4 py-2 rounded-lg text-sm">Pencairan saldo</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100"><tr>
                        <th class="p-3">Invoice</th><th class="p-3">Tanggal pencatatan</th><th class="p-3">Subtotal</th><th class="p-3">Komisi</th><th class="p-3">Hak seller</th>
                    </tr></thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr class="border-b">
                                <td class="p-3">{{ $row->sub_invoice }}</td>
                                <td class="p-3">{{ $row->commission_settled_at?->format('d M Y H:i') }}</td>
                                <td class="p-3">Rp{{ number_format($row->subtotal, 0, ',', '.') }}</td>
                                <td class="p-3">Rp{{ number_format($row->commission_amount, 0, ',', '.') }} ({{ $row->commission_rate }}%)</td>
                                <td class="p-3">Rp{{ number_format($row->seller_earnings, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-10 text-center text-gray-500">Belum ada pendapatan tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $rows->links() }}
        </div>
    </div>
</x-app-layout>