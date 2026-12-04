<x-app-layout>

    @include('chats.partials.workspace', [
        'mode' => 'vendor',

        'pageTitle' => 'Pesan Pelanggan',

        'pageDescription' => 'Kelola percakapan pelanggan untuk toko ' . $shop->name,

        'conversations' => $conversations,

        'activeConversation' => $activeConversation,
    ])

</x-app-layout>