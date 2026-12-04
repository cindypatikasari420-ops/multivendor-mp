<x-guest-layout>

    <!-- Header Login -->
    <div class="mb-7">

        <div class="w-14 h-14 rounded-2xl
                    bg-navy-50 border border-navy-100
                    text-navy-900 flex items-center
                    justify-center mb-5">

            <i data-lucide="log-in"
               class="w-7 h-7"></i>

        </div>

        <div class="inline-flex items-center gap-1.5
                    text-[10px] font-extrabold uppercase
                    tracking-[0.16em] text-navy-500 mb-2">

            <span class="w-1.5 h-1.5 rounded-full
                         bg-blue-500"></span>

            Welcome Back

        </div>

        <h1 class="text-3xl sm:text-[32px]
                   font-extrabold tracking-tight
                   text-navy-900">

            Selamat datang<span class="text-navy-400">.</span>

        </h1>

        <p class="text-sm leading-relaxed
                  text-slate-500 mt-2">

            Masuk ke akun Foodora untuk menemukan
            makanan favorit dan menikmati pengalaman
            kuliner terbaik.

        </p>

    </div>

    <!-- Session Status -->
    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    <!-- Form Login -->
    <form method="POST"
          action="{{ route('login') }}"
          class="space-y-5">

        @csrf

        <!-- Email -->
        <div>

            <label for="email" class="foodora-label">

                Alamat Email

            </label>

            <div class="relative">

                <div class="foodora-input-icon">

                    <i data-lucide="mail"
                       class="w-[18px] h-[18px]"></i>

                </div>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@email.com"
                    class="foodora-input
                           @error('email') foodora-invalid @enderror"
                >

            </div>

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />

        </div>

        <!-- Password -->
        <div x-data="{ showPassword: false }">

            <div class="flex items-center
                        justify-between gap-2">

                <label for="password" class="foodora-label">

                    Kata Sandi

                </label>

                @if (Route::has('password.request'))

                    <a href="{{ route('password.request') }}"
                       class="text-[11px] font-bold
                              text-navy-600 hover:text-navy-900
                              hover:underline mb-2">

                        Lupa kata sandi?

                    </a>

                @endif

            </div>

            <div class="relative">

                <div class="foodora-input-icon">

                    <i data-lucide="lock-keyhole"
                       class="w-[18px] h-[18px]"></i>

                </div>

                <input
                    id="password"
                    :type="showPassword ? 'text' : 'password'"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="foodora-input foodora-password
                           @error('password') foodora-invalid @enderror"
                >

                <!-- Tombol Lihat Password -->
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    :aria-pressed="showPassword"
                    class="foodora-password-toggle"
                >

                    <span x-show="!showPassword">

                        <i data-lucide="eye"
                           class="w-[18px] h-[18px]"></i>

                    </span>

                    <span x-show="showPassword" x-cloak>

                        <i data-lucide="eye-off"
                           class="w-[18px] h-[18px]"></i>

                    </span>

                </button>

            </div>

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">

            <label for="remember_me"
                   class="inline-flex items-center
                          gap-2.5 cursor-pointer">

                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-slate-300"
                    {{ old('remember') ? 'checked' : '' }}
                >

                <span class="text-xs font-medium text-slate-600">

                    Ingat saya

                </span>

            </label>

        </div>

        <!-- Tombol Login -->
        <button
            type="submit"
            class="foodora-button w-full group"
        >

            <span>Masuk ke Foodora</span>

            <i data-lucide="arrow-right"
               class="w-[18px] h-[18px]
                      transition-transform
                      group-hover:translate-x-1"></i>

        </button>

    </form>

    <!-- Register -->
    @if (Route::has('register'))

        <div class="relative my-6">

            <div class="absolute inset-0
                        flex items-center">

                <div class="w-full border-t
                            border-slate-200"></div>

            </div>

            <div class="relative flex justify-center">

                <span class="bg-white px-3
                             text-[11px] text-slate-400">

                    Baru di Foodora?

                </span>

            </div>

        </div>

        <a href="{{ route('register') }}"
           class="w-full inline-flex items-center
                  justify-center gap-2 py-3.5 px-4
                  border border-navy-200
                  rounded-xl text-sm font-bold
                  text-navy-800 bg-white
                  hover:bg-navy-50
                  hover:border-navy-400
                  transition">

            <i data-lucide="user-plus"
               class="w-[18px] h-[18px]"></i>

            Buat Akun Baru

        </a>

    @endif

    <!-- Informasi Keamanan -->
    <div class="mt-6 p-3.5 rounded-xl
                bg-navy-50/70 border border-navy-100
                flex items-start gap-3">

        <div class="w-8 h-8 rounded-lg bg-white
                    border border-navy-100
                    text-navy-600 flex items-center
                    justify-center shrink-0">

            <i data-lucide="shield-check"
               class="w-4 h-4"></i>

        </div>

        <div>

            <p class="text-[11px] font-extrabold
                      text-navy-800">

                Jaga keamanan akunmu

            </p>

            <p class="text-[10px] text-slate-500
                      leading-relaxed mt-1">

                Jangan bagikan kata sandi akun Foodora
                kepada siapa pun.

            </p>

        </div>

    </div>

</x-guest-layout>