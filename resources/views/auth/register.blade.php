<x-guest-layout>

    <style>
        /* ==========================================
           FOODORA REGISTER - INPUT FIX
        ========================================== */

        .foodora-register [x-cloak] {
            display: none !important;
        }

        .foodora-register .foodora-label {
            display: block;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #0B1930;
        }

        .foodora-register .foodora-field {
            position: relative;
            width: 100%;
            min-width: 0;
        }

        /* Kolom input */
        .foodora-register input.foodora-input {
            display: block;
            width: 100%;
            min-width: 0;
            height: 52px;
            box-sizing: border-box;

            padding-top: 12px !important;
            padding-bottom: 12px !important;
            padding-left: 46px !important;
            padding-right: 15px !important;

            border: 1px solid #D7E0EB;
            border-radius: 14px;
            background-color: #F6F8FA;
            color: #0B1930;

            font-size: 14px;
            font-weight: 400;
            line-height: 24px;

            outline: none;
            transition: all 0.2s ease;
        }

        .foodora-register input.foodora-input::placeholder {
            color: #94A3B8;
            opacity: 1;
            font-weight: 400;
        }

        .foodora-register input.foodora-input:hover {
            border-color: #A8B8CC;
        }

        .foodora-register input.foodora-input:focus {
            background-color: #FFFFFF;
            border-color: #162B4D !important;
            box-shadow: 0 0 0 3px rgba(22, 43, 77, 0.08) !important;
            outline: none !important;
        }

        /* Posisi ikon sebelah kiri */
        .foodora-register .foodora-input-icon {
            position: absolute !important;
            top: 50% !important;
            left: 16px !important;
            right: auto !important;
            bottom: auto !important;

            transform: translateY(-50%) !important;

            width: 18px !important;
            height: 18px !important;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #94A3B8;
            pointer-events: none;
            z-index: 2;

            transition: color 0.2s ease;
        }

        .foodora-register .foodora-input-icon svg,
        .foodora-register .foodora-input-icon i {
            width: 18px !important;
            height: 18px !important;
            flex-shrink: 0;
            display: block;
        }

        .foodora-register .foodora-field:focus-within
        .foodora-input-icon {
            color: #162B4D;
        }

        /* Input kata sandi */
        .foodora-register input.foodora-password {
            padding-left: 46px !important;
            padding-right: 48px !important;
        }

        /* Tombol mata kata sandi */
        .foodora-register .foodora-password-toggle {
            position: absolute !important;
            top: 50% !important;
            right: 10px !important;
            left: auto !important;
            bottom: auto !important;

            transform: translateY(-50%) !important;

            display: flex;
            align-items: center;
            justify-content: center;

            width: 36px;
            height: 36px;
            padding: 0;

            border: none;
            border-radius: 9px;
            background: transparent;
            color: #94A3B8;

            cursor: pointer;
            z-index: 3;

            transition: all 0.2s ease;
        }

        .foodora-register .foodora-password-toggle:hover {
            color: #0B1930;
            background-color: #E8EDF4;
        }

        .foodora-register .foodora-password-toggle span {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .foodora-register .foodora-password-toggle svg {
            display: block;
            width: 18px !important;
            height: 18px !important;
        }

        /* Deskripsi toko */
        .foodora-register .foodora-textarea {
            display: block;
            width: 100%;
            min-height: 110px;
            box-sizing: border-box;

            padding: 14px 16px !important;

            background-color: #F6F8FA;
            border: 1px solid #D7E0EB;
            border-radius: 14px;

            font-size: 14px;
            line-height: 1.6;
            color: #0B1930;

            resize: vertical;
            outline: none;
            transition: all 0.2s ease;
        }

        .foodora-register .foodora-textarea::placeholder {
            color: #94A3B8;
            opacity: 1;
        }

        .foodora-register .foodora-textarea:focus {
            background-color: #FFFFFF;
            border-color: #162B4D !important;
            box-shadow: 0 0 0 3px rgba(22, 43, 77, 0.08) !important;
        }

        /* Validasi error */
        .foodora-register input.foodora-invalid,
        .foodora-register textarea.foodora-invalid {
            border-color: #EF4444 !important;
            background-color: #FFF8F8;
        }

        .foodora-register input.foodora-invalid:focus,
        .foodora-register textarea.foodora-invalid:focus {
            border-color: #EF4444 !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.08) !important;
        }

        /* Input nonaktif */
        .foodora-register input:disabled,
        .foodora-register textarea:disabled {
            cursor: not-allowed;
        }

        /* Tampilan mobile */
        @media (max-width: 640px) {

            .foodora-register input.foodora-input {
                font-size: 16px;
                height: 52px;
                padding-left: 46px !important;
            }

            .foodora-register input.foodora-password {
                padding-right: 48px !important;
            }

            .foodora-register .foodora-textarea {
                font-size: 16px;
            }

        }

    </style>

    <div
        x-data="{
            role: @js(old('account_type', 'customer')),
            showPassword: false,
            showConfirmation: false
        }"
        class="foodora-register w-full"
    >

        <!-- Kembali ke Beranda -->
        <a
            href="{{ url('/') }}"
            class="inline-flex items-center gap-2
                   text-sm font-medium text-slate-500
                   hover:text-[#0B1930]
                   transition-colors mb-7"
        >

            <i
                data-lucide="arrow-left"
                class="w-4 h-4"
            ></i>

            Kembali ke beranda

        </a>


        <!-- Heading -->
        <div class="mb-7">

            <div class="inline-flex items-center gap-2
                        px-3 py-1.5 rounded-full
                        bg-slate-100 text-[#162B4D]
                        text-[10px] font-bold
                        tracking-[0.15em] uppercase mb-4">

                <span class="w-1.5 h-1.5 rounded-full
                             bg-[#162B4D]">
                </span>

                Mulai perjalananmu

            </div>

            <h1 class="text-3xl sm:text-4xl
                       font-extrabold text-[#0B1930]
                       tracking-tight">

                Buat akun baru<span class="text-slate-400">.</span>

            </h1>

            <p class="mt-3 text-sm text-slate-500
                      leading-relaxed">

                Satu akun untuk berbagai pengalaman kuliner.
                Pilih jenis akun sesuai kebutuhanmu.

            </p>

        </div>


        <!-- Pilihan Jenis Akun -->
        <div class="mb-7">

            <label class="block text-sm font-semibold
                          text-[#0B1930] mb-3">

                Daftar sebagai

            </label>

            <div class="grid grid-cols-2 gap-3">


                <!-- Pelanggan -->
                <button
                    type="button"
                    @click="role = 'customer'"
                    :aria-pressed="role === 'customer'"
                    :class="role === 'customer'
                        ? 'border-[#0B1930] bg-slate-50 ring-1 ring-[#0B1930]'
                        : 'border-slate-200 bg-white hover:border-slate-400'"
                    class="relative text-left border
                           rounded-2xl p-4
                           transition-all duration-200"
                >

                    <div class="flex items-center
                                justify-between mb-3">

                        <div
                            :class="role === 'customer'
                                ? 'bg-[#0B1930] text-white'
                                : 'bg-slate-100 text-slate-500'"
                            class="w-10 h-10 rounded-xl
                                   flex items-center
                                   justify-center transition-all"
                        >

                            <i
                                data-lucide="shopping-bag"
                                class="w-5 h-5"
                            ></i>

                        </div>

                        <div
                            :class="role === 'customer'
                                ? 'border-[#0B1930] bg-[#0B1930]'
                                : 'border-slate-300 bg-white'"
                            class="w-5 h-5 rounded-full
                                   border flex items-center
                                   justify-center"
                        >

                            <span
                                x-show="role === 'customer'"
                                x-cloak
                            >

                                <i
                                    data-lucide="check"
                                    class="w-3 h-3 text-white"
                                ></i>

                            </span>

                        </div>

                    </div>

                    <h3 class="font-bold text-sm text-[#0B1930]">

                        Pelanggan

                    </h3>

                    <p class="text-[11px] sm:text-xs
                              text-slate-500 mt-1
                              leading-relaxed">

                        Jelajahi menu favoritmu

                    </p>

                </button>


                <!-- Penjual -->
                <button
                    type="button"
                    @click="role = 'vendor'"
                    :aria-pressed="role === 'vendor'"
                    :class="role === 'vendor'
                        ? 'border-[#0B1930] bg-slate-50 ring-1 ring-[#0B1930]'
                        : 'border-slate-200 bg-white hover:border-slate-400'"
                    class="relative text-left border
                           rounded-2xl p-4
                           transition-all duration-200"
                >

                    <div class="flex items-center
                                justify-between mb-3">

                        <div
                            :class="role === 'vendor'
                                ? 'bg-[#0B1930] text-white'
                                : 'bg-slate-100 text-slate-500'"
                            class="w-10 h-10 rounded-xl
                                   flex items-center
                                   justify-center transition-all"
                        >

                            <i
                                data-lucide="store"
                                class="w-5 h-5"
                            ></i>

                        </div>

                        <div
                            :class="role === 'vendor'
                                ? 'border-[#0B1930] bg-[#0B1930]'
                                : 'border-slate-300 bg-white'"
                            class="w-5 h-5 rounded-full
                                   border flex items-center
                                   justify-center"
                        >

                            <span
                                x-show="role === 'vendor'"
                                x-cloak
                            >

                                <i
                                    data-lucide="check"
                                    class="w-3 h-3 text-white"
                                ></i>

                            </span>

                        </div>

                    </div>

                    <h3 class="font-bold text-sm text-[#0B1930]">

                        Penjual

                    </h3>

                    <p class="text-[11px] sm:text-xs
                              text-slate-500 mt-1
                              leading-relaxed">

                        Bangun bisnis kulinermu

                    </p>

                </button>

            </div>

            <x-input-error
                :messages="$errors->get('account_type')"
                class="mt-2"
            />

        </div>


        <!-- Form Registrasi -->
        <form
            method="POST"
            action="{{ route('register') }}"
            class="space-y-5"
        >

            @csrf

            <input
                type="hidden"
                name="account_type"
                value="{{ old('account_type', 'customer') }}"
                :value="role"
            >


            <!-- Nama Lengkap -->
            <div>

                <label for="name" class="foodora-label">

                    Nama Lengkap
                    <span class="text-red-500">*</span>

                </label>

                <div class="foodora-field">

                    <div
                        class="foodora-input-icon"
                        aria-hidden="true"
                    >

                        <i
                            data-lucide="user-round"
                            class="w-[18px] h-[18px]"
                        ></i>

                    </div>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        class="foodora-input @error('name') foodora-invalid @enderror"
                        required
                        maxlength="255"
                        autocomplete="name"
                    >

                </div>

                <x-input-error
                    :messages="$errors->get('name')"
                    class="mt-2"
                />

            </div>


            <!-- Alamat Email -->
            <div>

                <label for="email" class="foodora-label">

                    Alamat Email
                    <span class="text-red-500">*</span>

                </label>

                <div class="foodora-field">

                    <div
                        class="foodora-input-icon"
                        aria-hidden="true"
                    >

                        <i
                            data-lucide="mail"
                            class="w-[18px] h-[18px]"
                        ></i>

                    </div>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        class="foodora-input @error('email') foodora-invalid @enderror"
                        required
                        maxlength="255"
                        autocomplete="username"
                    >

                </div>

                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-2"
                />

            </div>


            <!-- Informasi Toko Khusus Vendor -->
            <div
                x-show="role === 'vendor'"
                x-cloak
                x-transition.opacity.duration.200ms
                class="space-y-5 pt-5 border-t
                       border-slate-200"
            >


                <!-- Heading Informasi Toko -->
                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-xl
                                bg-[#0B1930] text-white
                                flex items-center
                                justify-center shrink-0">

                        <i
                            data-lucide="store"
                            class="w-5 h-5"
                        ></i>

                    </div>

                    <div>

                        <h3 class="text-sm font-bold
                                   text-[#0B1930]">

                            Informasi Toko Kuliner

                        </h3>

                        <p class="text-xs text-slate-500 mt-1">

                            Lengkapi profil bisnis kulinermu.

                        </p>

                    </div>

                </div>


                <!-- Informasi Toko Aktif -->
                <div class="flex items-start gap-3
                            p-4 rounded-xl bg-slate-50
                            border border-slate-200">

                    <i
                        data-lucide="info"
                        class="w-5 h-5 text-[#162B4D]
                               shrink-0"
                    ></i>

                    <p class="text-xs text-slate-600
                              leading-relaxed">

                        Toko kamu akan langsung aktif setelah
                        proses pendaftaran berhasil. Kamu dapat
                        mulai menambahkan menu makanan dan minuman.

                    </p>

                </div>


                <!-- Nama Toko -->
                <div>

                    <label
                        for="shop_name"
                        class="foodora-label"
                    >

                        Nama Toko
                        <span class="text-red-500">*</span>

                    </label>

                    <div class="foodora-field">

                        <div
                            class="foodora-input-icon"
                            aria-hidden="true"
                        >

                            <i
                                data-lucide="store"
                                class="w-[18px] h-[18px]"
                            ></i>

                        </div>

                        <input
                            id="shop_name"
                            type="text"
                            name="shop_name"
                            value="{{ old('shop_name') }}"
                            placeholder="Contoh: Dapur Rasa Nusantara"
                            class="foodora-input @error('shop_name') foodora-invalid @enderror"
                            maxlength="100"
                            :required="role === 'vendor'"
                            :disabled="role !== 'vendor'"
                        >

                    </div>

                    <x-input-error
                        :messages="$errors->get('shop_name')"
                        class="mt-2"
                    />

                </div>


                <!-- Kota dan WhatsApp -->
                <div class="grid grid-cols-1
                            sm:grid-cols-2 gap-4">


                    <!-- Kota Asal Toko -->
                    <div class="min-w-0">

                        <label
                            for="city"
                            class="foodora-label"
                        >

                            Kota Asal Toko
                            <span class="text-red-500">*</span>

                        </label>

                        <div class="foodora-field">

                            <div
                                class="foodora-input-icon"
                                aria-hidden="true"
                            >

                                <i
                                    data-lucide="map-pin"
                                    class="w-[18px] h-[18px]"
                                ></i>

                            </div>

                            <input
                                id="city"
                                type="text"
                                name="city"
                                value="{{ old('city') }}"
                                placeholder="Contoh: Medan"
                                class="foodora-input @error('city') foodora-invalid @enderror"
                                maxlength="100"
                                :required="role === 'vendor'"
                                :disabled="role !== 'vendor'"
                            >

                        </div>

                        <x-input-error
                            :messages="$errors->get('city')"
                            class="mt-2"
                        />

                    </div>


                    <!-- WhatsApp -->
                    <div class="min-w-0">

                        <label
                            for="phone"
                            class="foodora-label"
                        >

                            No. WhatsApp
                            <span class="text-red-500">*</span>

                        </label>

                        <div class="foodora-field">

                            <div
                                class="foodora-input-icon"
                                aria-hidden="true"
                            >

                                <i
                                    data-lucide="phone"
                                    class="w-[18px] h-[18px]"
                                ></i>

                            </div>

                            <input
                                id="phone"
                                type="tel"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="0812xxxxxxxx"
                                class="foodora-input @error('phone') foodora-invalid @enderror"
                                maxlength="20"
                                autocomplete="tel"
                                :required="role === 'vendor'"
                                :disabled="role !== 'vendor'"
                            >

                        </div>

                        <x-input-error
                            :messages="$errors->get('phone')"
                            class="mt-2"
                        />

                    </div>

                </div>


                <!-- Deskripsi Toko -->
                <div>

                    <label
                        for="description"
                        class="foodora-label"
                    >

                        Deskripsi Singkat Toko
                        <span class="text-red-500">*</span>

                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        maxlength="1000"
                        placeholder="Ceritakan tentang bisnis kuliner dan menu yang kamu jual..."
                        class="foodora-textarea @error('description') foodora-invalid @enderror"
                        :required="role === 'vendor'"
                        :disabled="role !== 'vendor'"
                    >{{ old('description') }}</textarea>

                    <p class="mt-1.5 text-[11px] text-slate-400">

                        Maksimal 1.000 karakter.

                    </p>

                    <x-input-error
                        :messages="$errors->get('description')"
                        class="mt-2"
                    />

                </div>

            </div>


            <!-- Kata Sandi -->
            <div>

                <label
                    for="password"
                    class="foodora-label"
                >

                    Kata Sandi
                    <span class="text-red-500">*</span>

                </label>

                <div class="foodora-field">

                    <div
                        class="foodora-input-icon"
                        aria-hidden="true"
                    >

                        <i
                            data-lucide="lock-keyhole"
                            class="w-[18px] h-[18px]"
                        ></i>

                    </div>

                    <input
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        type="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        class="foodora-input foodora-password @error('password') foodora-invalid @enderror"
                        required
                        minlength="8"
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        :aria-label="showPassword
                            ? 'Sembunyikan kata sandi'
                            : 'Tampilkan kata sandi'"
                        :aria-pressed="showPassword"
                        class="foodora-password-toggle"
                    >

                        <span x-show="!showPassword">

                            <i
                                data-lucide="eye"
                                class="w-[18px] h-[18px]"
                            ></i>

                        </span>

                        <span x-show="showPassword" x-cloak>

                            <i
                                data-lucide="eye-off"
                                class="w-[18px] h-[18px]"
                            ></i>

                        </span>

                    </button>

                </div>

                <p class="mt-1.5 text-[11px] text-slate-400">

                    Gunakan minimal 8 karakter untuk kata sandi.

                </p>

                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2"
                />

            </div>


            <!-- Konfirmasi Kata Sandi -->
            <div>

                <label
                    for="password_confirmation"
                    class="foodora-label"
                >

                    Konfirmasi Kata Sandi
                    <span class="text-red-500">*</span>

                </label>

                <div class="foodora-field">

                    <div
                        class="foodora-input-icon"
                        aria-hidden="true"
                    >

                        <i
                            data-lucide="lock-keyhole"
                            class="w-[18px] h-[18px]"
                        ></i>

                    </div>

                    <input
                        id="password_confirmation"
                        :type="showConfirmation ? 'text' : 'password'"
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi kata sandi"
                        class="foodora-input foodora-password @error('password_confirmation') foodora-invalid @enderror"
                        required
                        minlength="8"
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        @click="showConfirmation = !showConfirmation"
                        :aria-label="showConfirmation
                            ? 'Sembunyikan konfirmasi kata sandi'
                            : 'Tampilkan konfirmasi kata sandi'"
                        :aria-pressed="showConfirmation"
                        class="foodora-password-toggle"
                    >

                        <span x-show="!showConfirmation">

                            <i
                                data-lucide="eye"
                                class="w-[18px] h-[18px]"
                            ></i>

                        </span>

                        <span
                            x-show="showConfirmation"
                            x-cloak
                        >

                            <i
                                data-lucide="eye-off"
                                class="w-[18px] h-[18px]"
                            ></i>

                        </span>

                    </button>

                </div>

                <x-input-error
                    :messages="$errors->get('password_confirmation')"
                    class="mt-2"
                />

            </div>


            <!-- Tombol Registrasi -->
            <div class="pt-2">

                <button
                    type="submit"
                    class="group w-full min-h-[52px]
                           flex items-center
                           justify-center gap-3
                           px-5 py-3.5 rounded-xl
                           bg-[#0B1930]
                           hover:bg-[#162B4D]
                           text-white font-semibold
                           text-sm shadow-lg
                           shadow-slate-900/10
                           transition-all duration-200
                           active:scale-[0.99]"
                >

                    <span
                        x-text="role === 'vendor'
                            ? 'Daftar & Buka Toko'
                            : 'Buat Akun Pelanggan'"
                    >

                        Buat Akun Pelanggan

                    </span>

                    <i
                        data-lucide="arrow-right"
                        class="w-[18px] h-[18px]
                               transition-transform
                               group-hover:translate-x-1"
                    ></i>

                </button>

            </div>


            <!-- Informasi Keamanan -->
            <div class="flex items-center justify-center
                        gap-2 text-xs text-slate-400">

                <i
                    data-lucide="shield-check"
                    class="w-4 h-4"
                ></i>

                Kata sandi disimpan secara aman.

            </div>


            <!-- Divider -->
            <div class="relative flex items-center py-1">

                <div class="flex-grow border-t
                            border-slate-200">
                </div>

                <span class="px-4 text-xs text-slate-400">

                    atau

                </span>

                <div class="flex-grow border-t
                            border-slate-200">
                </div>

            </div>


            <!-- Link Login -->
            <div class="text-center pb-2">

                <p class="text-sm text-slate-500">

                    Sudah punya akun?

                    <a
                        href="{{ route('login') }}"
                        class="font-bold text-[#0B1930]
                               hover:underline
                               underline-offset-4"
                    >

                        Masuk sekarang

                    </a>

                </p>

            </div>

        </form>

    </div>

</x-guest-layout>