<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-6">
        <div class="bg-[#0B1930] text-white rounded-2xl p-6">
            <h1 class="text-2xl font-bold">{{ $isAdmin ? 'Traffic & Analitik Marketplace' : 'Tren Penjualan Toko' }}</h1>
            <p class="text-sm text-blue-200 mt-2">Pantau aktivitas {{ $isAdmin ? 'marketplace dan seluruh toko' : 'penjualan toko Anda' }} berdasarkan data sistem.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach([7, 30, 90] as $period)
                <a href="{{ route($isAdmin ? 'admin.analytics.index' : 'vendor.analytics.index', ['days' => $period]) }}" class="px-4 py-2 rounded-lg border {{ $days === $period ? 'bg-[#0B1930] text-white' : 'bg-white' }}">{{ $period }} hari</a>
            @endforeach
            <a href="{{ route($isAdmin ? 'dashboard' : 'vendor.dashboard') }}" class="px-4 py-2 underline">Kembali ke dashboard</a>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border rounded-xl p-5"><p class="text-sm text-gray-500">Subtotal produk</p><p class="text-2xl font-bold mt-2">Rp{{ number_format($rows->sum('gross'), 0, ',', '.') }}</p></div>
            <div class="bg-white border rounded-xl p-5"><p class="text-sm text-gray-500">Pesanan toko selesai & lunas</p><p class="text-2xl font-bold mt-2">{{ number_format($rows->sum('orders'), 0, ',', '.') }}</p></div>
            @if($isAdmin)
                <div class="bg-white border rounded-xl p-5"><p class="text-sm text-gray-500">Tampilan halaman</p><p class="text-2xl font-bold mt-2">{{ number_format($rows->sum('views'), 0, ',', '.') }}</p></div>
                <div class="bg-white border rounded-xl p-5"><p class="text-sm text-gray-500">Total sesi unik harian</p><p class="text-2xl font-bold mt-2">{{ number_format($uniqueSessions, 0, ',', '.') }}</p></div>
            @endif
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-sm text-yellow-800">
            Penjualan: subtotal produk pesanan toko yang saat ini selesai dan lunas non-COD, dikelompokkan berdasarkan tanggal pesanan (WIB). Belum dikurangi voucher/refund dan bukan saldo atau laba. Satu checkout multivendor dapat berisi beberapa pesanan toko.
            @if($isAdmin)<br>Traffic: halaman utama, detail produk dan toko. Sesi yang sama dihitung sekali per hari; refresh menambah tampilan halaman. Tidak menghitung akun admin/seller yang sedang login, belum menyaring bot, dan bukan jumlah orang unik sepanjang periode. Data mulai sejak pemasangan fitur.@endif
        </div>
        @if($isAdmin)
            <div class="bg-white border rounded-xl p-5 space-y-3">
                <h2 class="font-bold text-lg">Grafik traffic pengunjung</h2>
                <p class="text-sm text-gray-500">Biru: tampilan halaman. Hijau: sesi unik harian.</p>
                @php $trafficMax = max(1, $rows->max('views')); @endphp
                @foreach($rows as $row)
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-12 shrink-0">{{ $row['label'] }}</span>
                        <div class="flex-1 space-y-1">
                            <div class="h-3 bg-gray-100 rounded overflow-hidden"><div class="h-full bg-[#34547C]" style="width:{{ $row['views'] / $trafficMax * 100 }}%"></div></div>
                            <div class="h-2 bg-gray-100 rounded overflow-hidden"><div class="h-full bg-green-500" style="width:{{ $row['sessions'] / $trafficMax * 100 }}%"></div></div>
                        </div>
                        <span class="w-24 text-right">{{ $row['views'] }} / {{ $row['sessions'] }}</span>
                    </div>
                @endforeach
            </div>
        @endif
        <div class="bg-white border rounded-xl p-5 space-y-3">
            <h2 class="font-bold text-lg">Grafik tren penjualan</h2>
            <p class="text-sm text-gray-500">Subtotal pesanan toko selesai dan lunas (non-COD).</p>
            @php $salesMax = max(1, $rows->max('gross')); @endphp
            @foreach($rows as $row)
                <div class="flex items-center gap-3 text-xs">
                    <span class="w-12 shrink-0">{{ $row['label'] }}</span>
                    <div class="flex-1 h-4 bg-gray-100 rounded overflow-hidden"><div class="h-full bg-[#34547C]" style="width:{{ $row['gross'] / $salesMax * 100 }}%"></div></div>
                    <span class="w-32 text-right">Rp{{ number_format($row['gross'], 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>
        <div class="bg-white border rounded-xl p-5 overflow-x-auto">
            <h2 class="font-bold mb-4">Rincian harian (WIB)</h2>
            <table class="w-full text-sm text-left"><thead class="bg-gray-100"><tr><th class="p-3">Tanggal</th><th class="p-3">Pesanan toko</th><th class="p-3">Subtotal produk</th>@if($isAdmin)<th class="p-3">Tampilan</th><th class="p-3">Sesi unik</th>@endif</tr></thead><tbody>
                @foreach($rows->reverse() as $row)<tr class="border-b"><td class="p-3">{{ $row['label'] }}</td><td class="p-3">{{ $row['orders'] }}</td><td class="p-3">Rp{{ number_format($row['gross'], 0, ',', '.') }}</td>@if($isAdmin)<td class="p-3">{{ $row['views'] }}</td><td class="p-3">{{ $row['sessions'] }}</td>@endif</tr>@endforeach
            </tbody></table>
        </div>
    </div>
</x-app-layout>