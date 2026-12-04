<x-app-layout>

    @include('chats.partials.workspace', [
        'mode' => 'customer',

        'pageTitle' => 'Pusat Pesan & Bantuan',

        'pageDescription' => 'Dapatkan bantuan otomatis atau terhubung langsung dengan tim Foodora Market.',

        'conversations' => $conversations,

        'activeConversation' => $activeConversation,
    ])

</x-app-layout>