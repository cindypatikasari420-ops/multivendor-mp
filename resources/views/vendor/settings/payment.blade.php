
<x-app-layout>

    @php
        $selectedChannels = old(
            'payment_channels',
            $enabledChannels ?? []
        );

        $accounts = $payoutAccounts ?? [];

        $paymentGroups = [
            'Dompet Digital' => [
                [
                    'id' => 'dana',
                    'name' => 'DANA',
                    'icon' => 'DANA',
                    'description' => 'Dompet digital',
                ],
                [
                    'id' => 'gopay',
                    'name' => 'GoPay',
                    'icon' => 'GP',
                    'description' => 'Dompet digital',
                ],
                [
                    'id' => 'ovo',
                    'name' => 'OVO',
                    'icon' => 'OVO',
                    'description' => 'Dompet digital',
                ],
            ],

            'Transfer Bank' => [
                [
                    'id' => 'bca',
                    'name' => 'Bank BCA',
                    'icon' => 'BCA',
                    'description' => 'Virtual Account',
                ],
                [
                    'id' => 'bri',
                    'name' => 'Bank BRI',
                    'icon' => 'BRI',
                    'description' => 'BRIVA',
                ],
                [
                    'id' => 'bni',
                    'name' => 'Bank BNI',
                    'icon' => 'BNI',
                    'description' => 'Virtual Account',
                ],
            ],

            'Pembayaran Lainnya' => [
                [
                    'id' => 'qris',
                    'name' => 'QRIS',
                    'icon' => 'QR',
                    'description' => 'Scan dan bayar',
                ],
                [
                    'id' => 'cod',
                    'name' => 'Bayar di Tempat',
                    'icon' => 'COD',
                    'description' => 'Pembayaran tunai',
                ],
            ],
        ];

        $payoutMethods = [
            'dana' => [
                'name' => 'DANA',
                'icon' => 'DANA',
                'type' => 'ewallet',
            ],
            'gopay' => [
                'name' => 'GoPay',
                'icon' => 'GP',
                'type' => 'ewallet',
            ],
            'ovo' => [
                'name' => 'OVO',
                'icon' => 'OVO',
                'type' => 'ewallet',
            ],
            'bca' => [
                'name' => 'Bank BCA',
                'icon' => 'BCA',
                'type' => 'bank',
            ],
            'bri' => [
                'name' => 'Bank BRI',
                'icon' => 'BRI',
                'type' => 'bank',
            ],
            'bni' => [
                'name' => 'Bank BNI',
                'icon' => 'BNI',
                'type' => 'bank',
            ],
        ];
    @endphp

    <style>
        [x-cloak] {
            display: none !important;
        }

        .payment-page {
            background: #f3f5f9;
            min-height: 100vh;
            padding: 36px 16px 60px;
            color: #0b192e;
        }

        .payment-container {
            max-width: 1180px;
            margin: 0 auto;
        }

        .payment-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 30px;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(11, 25, 46, .035);
        }

        .payment-heading {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.5px;
            color: #0b192e;
        }

        .payment-description {
            font-size: 14px;
            color: #64748b;
            margin-top: 5px;
        }

        .payment-group-title {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .8px;
            margin-bottom: 16px;
        }

        .payment-option {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 20px 17px;
            min-height: 105px;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            cursor: pointer;
            transition: all .2s ease;
            background: #ffffff;
        }

        .payment-option:hover {
            border-color: #0b192e;
            transform: translateY(-2px);
        }

        .payment-option.selected {
            background: #eef2f7;
            border: 2px solid #0b192e;
        }

        .payment-icon {
            width: 53px;
            height: 53px;
            border-radius: 15px;
            background: #0b192e;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .payment-check {
            width: 24px;
            height: 24px;
            border: 1px solid #cbd5e1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-left: auto;
        }

        .payment-check.active {
            background: #0b192e;
            border-color: #0b192e;
            color: #ffffff;
        }

        .payout-header {
            background: #0b192e;
            color: #ffffff;
            padding: 24px;
            border-radius: 18px;
            margin-bottom: 24px;
        }

        .payout-card {
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 22px;
            background: #ffffff;
            transition: border-color .2s ease;
        }

        .payout-card:hover {
            border-color: #94a3b8;
        }

        .payout-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dbe2ea;
            border-radius: 11px;
            background: #ffffff;
            color: #0b192e;
            font-size: 14px;
            outline: none;
            transition: all .2s ease;
        }

        .payout-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
        }

        .payout-input::placeholder {
            color: #94a3b8;
        }

        .payout-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
        }

        .payment-info {
            background: #eef2f7;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 18px;
            color: #475569;
        }

        .payment-save-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 25px;
            background: #0b192e;
            color: #ffffff;
            border-radius: 13px;
            font-size: 14px;
            font-weight: 700;
            transition: all .2s ease;
        }

        .payment-save-button:hover {
            background: #1e3a8a;
        }

        .payment-save-button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        @media (max-width: 640px) {
            .payment-card {
                padding: 19px;
                border-radius: 18px;
            }

            .payment-heading {
                font-size: 20px;
            }

            .payment-option {
                min-height: 90px;
                padding: 14px;
            }

            .payment-save-button {
                width: 100%;
            }

            .payout-card {
                padding: 17px;
            }
        }
    </style>

    <div class="payment-page">

        <div class="payment-container"
             x-data="{
                channels: @js($selectedChannels),

                toggleChannel(channel) {
                    if (this.channels.includes(channel)) {
                        this.channels = this.channels.filter(
                            item => item !== channel
                        );
                    } else {
                        this.channels.push(channel);
                    }
                }
             }">

            {{-- HEADER HALAMAN --}}

            <div class="mb-7">

                <div class="flex items-center gap-2 text-sm text-slate-500 mb-3">
                    <a href="{{ route('vendor.products.index') }}"
                       class="hover:text-slate-900">
                        Seller Center
                    </a>

                    <span>/</span>

                    <span class="font-semibold text-slate-900">
                        Pengaturan Pembayaran
                    </span>
                </div>

                <h1 class="text-3xl font-extrabold tracking-tight">
                    Pengaturan Pembayaran
                </h1>

                <p class="text-slate-500 text-sm mt-2">
                    Kelola metode pembayaran dan rekening
                    pencairan pendapatan tokomu.
                </p>

            </div>

            {{-- NOTIFIKASI BERHASIL --}}

            @if (session('status'))

                <div x-data="{ show: true }"
                     x-show="show"
                     class="mb-6 rounded-2xl border border-blue-200
                            bg-blue-50 p-4 text-blue-900">

                    <div class="flex items-center gap-3">

                        <svg class="w-6 h-6 shrink-0"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0
                                     11-18 0 9 9 0 0118 0z"/>

                        </svg>

                        <p class="flex-1 text-sm font-semibold">
                            {{ session('status') }}
                        </p>

                        <button type="button"
                                @click="show = false"
                                class="text-xl">
                            &times;
                        </button>

                    </div>

                </div>

            @endif

            {{-- NOTIFIKASI ERROR --}}

            @if ($errors->any())

                <div class="mb-6 rounded-2xl border border-red-200
                            bg-red-50 p-5 text-red-700">

                    <p class="font-bold mb-2">
                        Pengaturan belum berhasil disimpan.
                    </p>

                    <ul class="list-disc pl-5 text-sm space-y-1">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form method="POST"
                  action="{{ route('vendor.payment-settings.update') }}">

                @csrf
                @method('PUT')

                {{-- INPUT METODE PEMBAYARAN --}}

                <template x-for="channel in channels"
                          :key="channel">

                    <input type="hidden"
                           name="payment_channels[]"
                           :value="channel">

                </template>

                {{-- BAGIAN METODE PEMBAYARAN --}}

                <section class="payment-card">

                    <div class="flex items-center justify-between
                                gap-4 pb-6 border-b border-slate-200">

                        <div>

                            <h2 class="payment-heading">
                                Metode Pembayaran
                            </h2>

                            <p class="payment-description">
                                Pilih metode pembayaran yang diterima tokomu.
                            </p>

                        </div>

                        <div class="rounded-full bg-slate-100
                                    px-4 py-2 text-xs font-bold
                                    whitespace-nowrap">

                            <span x-text="channels.length"></span>
                            dipilih

                        </div>

                    </div>

                    @foreach ($paymentGroups as $groupName => $methods)

                        <div class="mt-8">

                            <h3 class="payment-group-title">
                                {{ $groupName }}
                            </h3>

                            <div class="grid grid-cols-1
                                        sm:grid-cols-2
                                        lg:grid-cols-3 gap-4">

                                @foreach ($methods as $method)

                                    <button type="button"
                                            class="payment-option w-full text-left"
                                            @click="toggleChannel('{{ $method['id'] }}')"
                                            :aria-pressed="channels.includes('{{ $method['id'] }}')"
                                            :class="{
                                                'selected':
                                                channels.includes('{{ $method['id'] }}')
                                            }">

                                        <div class="payment-icon">
                                            {{ $method['icon'] }}
                                        </div>

                                        <div class="flex-1">

                                            <div class="font-bold text-sm">
                                                {{ $method['name'] }}
                                            </div>

                                            <div class="text-xs text-slate-500 mt-1">
                                                {{ $method['description'] }}
                                            </div>

                                        </div>

                                        <div class="payment-check"
                                             :class="{
                                                'active':
                                                channels.includes('{{ $method['id'] }}')
                                             }">

                                            <svg x-show="channels.includes('{{ $method['id'] }}')"
                                                 x-cloak
                                                 class="w-4 h-4"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2.5"
                                                      d="M5 13l4 4L19 7"/>

                                            </svg>

                                        </div>

                                    </button>

                                @endforeach

                            </div>

                        </div>

                    @endforeach

                    {{-- INFORMASI PEMBAYARAN --}}

                    <div class="payment-info mt-7">

                        <div class="flex items-start gap-3">

                            <svg class="w-6 h-6 shrink-0 text-slate-900"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M12 11c-1.1 0-2 .9-2 2s.9 2
                                         2 2 2-.9 2-2-.9-2-2-2zm6-2V7
                                         a6 6 0 00-12 0v2M5 9h14a2 2
                                         0 012 2v8a2 2 0 01-2 2H5a2 2
                                         0 01-2-2v-8a2 2 0 012-2z"/>

                            </svg>

                            <div>

                                <h4 class="font-bold text-sm text-slate-900">
                                    Informasi Pembayaran
                                </h4>

                                <p class="text-sm mt-1 leading-relaxed">
                                    Pembayaran digital diproses melalui
                                    Payment Gateway Midtrans.
                                    Metode yang dipilih akan digunakan
                                    sebagai pengaturan pembayaran tokomu.
                                </p>

                            </div>

                        </div>

                    </div>

                </section>

                {{-- BAGIAN REKENING PENCAIRAN --}}

                <section class="payment-card">

                    <div class="payout-header">

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 rounded-xl
                                        bg-white/10 flex items-center
                                        justify-center shrink-0">

                                <svg class="w-7 h-7"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="1.7"
                                          d="M3 7h16a2 2 0 012 2v10a2 2
                                             0 01-2 2H5a2 2 0 01-2-2V7zm0
                                             0V5a2 2 0 012-2h12m4 9h-5a2 2
                                             0 000 4h5"/>

                                </svg>

                            </div>

                            <div>

                                <h2 class="text-xl font-extrabold">
                                    Rekening Pencairan Dana
                                </h2>

                                <p class="text-sm text-slate-300 mt-1">
                                    Tambahkan akun penerima pendapatan
                                    untuk tokomu.
                                </p>

                            </div>

                        </div>

                    </div>

                    {{-- DOMPET DIGITAL --}}

                    <h3 class="payment-group-title">
                        Rekening Dompet Digital
                    </h3>

                    <div class="grid grid-cols-1
                                md:grid-cols-2
                                lg:grid-cols-3 gap-5">

                        @foreach ($payoutMethods as $channel => $method)

                            @if ($method['type'] === 'ewallet')

                                <div class="payout-card">

                                    <div class="flex items-center gap-3 mb-5">

                                        <div class="payment-icon">
                                            {{ $method['icon'] }}
                                        </div>

                                        <div class="flex-1">

                                            <h4 class="font-extrabold">
                                                {{ $method['name'] }}
                                            </h4>

                                            <p class="text-xs text-slate-500 mt-1">
                                                Dompet digital seller
                                            </p>

                                        </div>

                                    </div>

                                    <div class="mb-4">

                                        <label class="payout-label"
                                               for="{{ $channel }}_name">

                                            Nama Pemilik Akun

                                        </label>

                                        <input type="text"
                                               id="{{ $channel }}_name"
                                               name="payout_accounts[{{ $channel }}][account_name]"
                                               value="{{ old(
                                                   'payout_accounts.' . $channel . '.account_name',
                                                   $accounts[$channel]['account_name'] ?? ''
                                               ) }}"
                                               maxlength="100"
                                               placeholder="Nama sesuai akun"
                                               class="payout-input">

                                        @error('payout_accounts.' . $channel . '.account_name')

                                            <p class="text-xs text-red-600 mt-1">
                                                {{ $message }}
                                            </p>

                                        @enderror

                                    </div>

                                    <div>

                                        <label class="payout-label"
                                               for="{{ $channel }}_number">

                                            Nomor {{ $method['name'] }}

                                        </label>

                                        <input type="tel"
                                               id="{{ $channel }}_number"
                                               name="payout_accounts[{{ $channel }}][account_number]"
                                               value="{{ old(
                                                   'payout_accounts.' . $channel . '.account_number',
                                                   $accounts[$channel]['account_number'] ?? ''
                                               ) }}"
                                               inputmode="numeric"
                                               maxlength="16"
                                               placeholder="08xxxxxxxxxx"
                                               class="payout-input">

                                        @error('payout_accounts.' . $channel . '.account_number')

                                            <p class="text-xs text-red-600 mt-1">
                                                {{ $message }}
                                            </p>

                                        @enderror

                                        <p class="text-xs text-slate-400 mt-2">
                                            Masukkan nomor yang terdaftar
                                            pada akun {{ $method['name'] }}.
                                        </p>

                                    </div>

                                    @if (!empty($accounts[$channel]['account_number']))

                                        <div class="mt-4 flex items-center
                                                    gap-2 text-xs font-semibold
                                                    text-blue-700">

                                            <svg class="w-4 h-4"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M5 13l4 4L19 7"/>

                                            </svg>

                                            Akun telah disimpan

                                        </div>

                                    @endif

                                </div>

                            @endif

                        @endforeach

                    </div>

                    {{-- REKENING BANK --}}

                    <h3 class="payment-group-title mt-8">
                        Rekening Bank Seller
                    </h3>

                    <div class="grid grid-cols-1
                                md:grid-cols-2
                                lg:grid-cols-3 gap-5">

                        @foreach ($payoutMethods as $channel => $method)

                            @if ($method['type'] === 'bank')

                                <div class="payout-card">

                                    <div class="flex items-center gap-3 mb-5">

                                        <div class="payment-icon">
                                            {{ $method['icon'] }}
                                        </div>

                                        <div class="flex-1">

                                            <h4 class="font-extrabold">
                                                {{ $method['name'] }}
                                            </h4>

                                            <p class="text-xs text-slate-500 mt-1">
                                                Rekening bank seller
                                            </p>

                                        </div>

                                    </div>

                                    <div class="mb-4">

                                        <label class="payout-label"
                                               for="{{ $channel }}_name">

                                            Nama Pemilik Rekening

                                        </label>

                                        <input type="text"
                                               id="{{ $channel }}_name"
                                               name="payout_accounts[{{ $channel }}][account_name]"
                                               value="{{ old(
                                                   'payout_accounts.' . $channel . '.account_name',
                                                   $accounts[$channel]['account_name'] ?? ''
                                               ) }}"
                                               maxlength="100"
                                               placeholder="Nama sesuai rekening"
                                               class="payout-input">

                                        @error('payout_accounts.' . $channel . '.account_name')

                                            <p class="text-xs text-red-600 mt-1">
                                                {{ $message }}
                                            </p>

                                        @enderror

                                    </div>

                                    <div>

                                        <label class="payout-label"
                                               for="{{ $channel }}_number">

                                            Nomor Rekening

                                        </label>

                                        <input type="text"
                                               id="{{ $channel }}_number"
                                               name="payout_accounts[{{ $channel }}][account_number]"
                                               value="{{ old(
                                                   'payout_accounts.' . $channel . '.account_number',
                                                   $accounts[$channel]['account_number'] ?? ''
                                               ) }}"
                                               inputmode="numeric"
                                               maxlength="20"
                                               placeholder="Masukkan nomor rekening"
                                               class="payout-input">

                                        @error('payout_accounts.' . $channel . '.account_number')

                                            <p class="text-xs text-red-600 mt-1">
                                                {{ $message }}
                                            </p>

                                        @enderror

                                        <p class="text-xs text-slate-400 mt-2">
                                            Gunakan rekening bank yang aktif.
                                        </p>

                                    </div>

                                    @if (!empty($accounts[$channel]['account_number']))

                                        <div class="mt-4 flex items-center
                                                    gap-2 text-xs font-semibold
                                                    text-blue-700">

                                            <svg class="w-4 h-4"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M5 13l4 4L19 7"/>

                                            </svg>

                                            Rekening telah disimpan

                                        </div>

                                    @endif

                                </div>

                            @endif

                        @endforeach

                    </div>

                    {{-- INFORMASI KEAMANAN --}}

                    <div class="payment-info mt-7">

                        <div class="flex items-start gap-3">

                            <svg class="w-6 h-6 shrink-0 text-slate-900"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M12 22s8-4 8-11V5l-8-3-8
                                         3v6c0 7 8 11 8 11zm-3-11l2
                                         2 4-4"/>

                            </svg>

                            <div>

                                <h4 class="font-bold text-sm text-slate-900">
                                    Keamanan Rekening Seller
                                </h4>

                                <p class="text-sm mt-1 leading-relaxed">
                                    Informasi rekening disimpan secara
                                    terenkripsi dan tidak ditampilkan
                                    kepada pembeli. Pastikan nama dan
                                    nomor rekening sudah benar.
                                </p>

                                <p class="text-xs mt-2 text-slate-500">
                                    Penyimpanan rekening belum mengaktifkan
                                    pencairan otomatis melalui Midtrans.
                                    Kosongkan kedua kolom apabila ingin
                                    menghapus akun yang tersimpan.
                                </p>

                            </div>

                        </div>

                    </div>

                </section>

                {{-- TOMBOL SIMPAN --}}

                <section class="payment-card">

                    <div class="flex flex-col sm:flex-row
                                items-center justify-between gap-4">

                        <div>

                            <h3 class="font-extrabold text-lg">
                                Simpan Pengaturan
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Pastikan seluruh informasi sudah benar.
                            </p>

                        </div>

                        <button type="submit"
                                class="payment-save-button"
                                :disabled="channels.length === 0">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M5 13l4 4L19 7"/>

                            </svg>

                            Simpan Pengaturan Pembayaran

                        </button>

                    </div>

                    <p x-show="channels.length === 0"
                       x-cloak
                       class="text-red-600 text-sm mt-3">

                        Pilih minimal satu metode pembayaran.

                    </p>

                </section>

            </form>

        </div>

    </div>

</x-app-layout>
