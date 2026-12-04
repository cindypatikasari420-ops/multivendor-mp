<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Foodora Market') }}</title>

    <link rel="preconnect"
          href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap"
          rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            50: '#f1f5fa',
                            100: '#e3eaf4',
                            200: '#c7d5e8',
                            300: '#9db4d2',
                            400: '#6c8cb5',
                            500: '#486b98',
                            600: '#34547c',
                            700: '#243f63',
                            800: '#162b4d',
                            900: '#0b1930',
                            950: '#071222'
                        }
                    },

                    fontFamily: {
                        sans: [
                            'Plus Jakarta Sans',
                            'sans-serif'
                        ]
                    },

                    boxShadow: {
                        soft: '0 8px 30px rgba(11, 25, 48, 0.05)',
                        navy: '0 10px 25px rgba(11, 25, 48, 0.18)'
                    }
                }
            }
        }
    </script>

    <script defer
            src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js">
    </script>

    <style>

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f5f7fa;
            color: #0b1930;
        }

        [x-cloak] {
            display: none !important;
        }

        button,
        a,
        input,
        select,
        textarea {
            -webkit-tap-highlight-color: transparent;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #34547c;
        }

        .foodora-card {
            background: #ffffff;
            border: 1px solid #e5eaf1;
            border-radius: 24px;
            box-shadow: 0 8px 30px rgba(11, 25, 48, .035);
        }

        .foodora-button {
            background: #0b1930;
            color: white;
            border-radius: 14px;
            font-weight: 700;
            transition: all .2s ease;
        }

        .foodora-button:hover {
            background: #243f63;
        }

        .foodora-button:active {
            transform: scale(.98);
        }

        ::selection {
            background: #0b1930;
            color: white;
        }

        ::-webkit-scrollbar {
            width: 7px;
            height: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 20px;
        }

    </style>

    @stack('styles')

</head>

<body class="antialiased">

    <div class="min-h-screen flex flex-col">

        {{-- ========================================= --}}
        {{-- NAVIGASI UTAMA BERDASARKAN ROLE --}}
        {{-- ========================================= --}}

        @auth

            @if (Auth::user()->hasRole('admin'))

                {{-- Administrator hanya memiliki satu navbar --}}

                @include('partials.admin-menu')

            @else

                {{-- Navbar pelanggan dan seller tetap seperti semula --}}

                @include('layouts.navigation')

            @endif

        @else

            {{-- Navbar pengunjung --}}

            @include('layouts.navigation')

        @endauth

        {{-- ========================================= --}}
        {{-- HEADER HALAMAN --}}
        {{-- ========================================= --}}

        @isset($header)

            <header class="bg-white border-b border-slate-200">

                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">

                    {{ $header }}

                </div>

            </header>

        @endisset

        {{-- ========================================= --}}
        {{-- KONTEN UTAMA --}}
        {{-- ========================================= --}}

        <main class="flex-1 pb-24">

            {{ $slot }}

        </main>

        {{-- ========================================= --}}
        {{-- FOOTER --}}
        {{-- ========================================= --}}

        <footer class="bg-white border-t border-slate-200">

            <div class="max-w-7xl mx-auto px-6 py-6
                        flex flex-col sm:flex-row
                        justify-between items-center gap-3">

                <div class="text-sm font-extrabold text-navy-900">

                    Foodora<span class="text-navy-500">.</span>

                </div>

                <p class="text-xs text-slate-400">

                    &copy; {{ date('Y') }} Foodora Market.
                    Temukan cita rasa favoritmu.

                </p>

            </div>

        </footer>

    </div>

    {{-- ========================================= --}}
    {{-- FITUR CHAT DAN BANTUAN --}}
    {{-- ========================================= --}}

    @auth

        @php

            $authUser = Auth::user();

            $unreadCount = 0;

            if ($authUser->hasRole('admin')) {

                $unreadCount = \App\Models\Message::whereHas(
                    'conversation',
                    fn ($q) => $q->where(
                        'type',
                        'admin_support'
                    )
                )
                    ->where(
                        'sender_id',
                        '!=',
                        $authUser->id
                    )
                    ->where('is_read', false)
                    ->count();

                $chatRoute = route('admin.chats.index');

                $chatLabel = 'Bantuan Pengguna';

            } else {

                $unreadCount = \App\Models\Message::whereHas(
                    'conversation',
                    function ($q) use ($authUser) {

                        $q->where(
                            'user_id',
                            $authUser->id
                        );

                        if ($authUser->shop) {

                            $q->orWhere(
                                'shop_id',
                                $authUser->shop->id
                            );

                        }

                    }
                )
                    ->where(
                        'sender_id',
                        '!=',
                        $authUser->id
                    )
                    ->where('is_read', false)
                    ->count();

                if (
                    $authUser->hasRole('vendor')
                    && $authUser->shop
                ) {

                    $chatRoute = route('vendor.chats.index');

                    $chatLabel = 'Chat Pembeli';

                } else {

                    $chatRoute = route('chats.index');

                    $chatLabel = 'Chat & Bantuan';

                }

            }

        @endphp

        <div class="fixed bottom-5 right-5 z-40">

            <a href="{{ $chatRoute }}"
               class="flex items-center gap-3
                      bg-navy-900 hover:bg-navy-700
                      text-white px-5 py-4
                      rounded-full shadow-navy transition">

                <svg class="w-5 h-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M21 11.5a8.38 8.38 0 01-.9 3.8A8.5 8.5 0 0112.5 20a8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8A8.5 8.5 0 018.7 3.9a8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>

                </svg>

                <span class="text-xs font-bold">

                    {{ $chatLabel }}

                </span>

                @if ($unreadCount > 0)

                    <span class="bg-white text-navy-900
                                 rounded-full px-2 py-0.5
                                 text-[10px] font-extrabold">

                        {{ $unreadCount }}

                    </span>

                @endif

            </a>

        </div>

    @endauth

    {{-- ========================================= --}}
    {{-- SCRIPT TAMBAHAN --}}
    {{-- ========================================= --}}

    @stack('scripts')

</body>
</html>