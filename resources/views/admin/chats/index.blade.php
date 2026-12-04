<x-app-layout>

    @include('chats.partials.workspace', [
        'mode' => 'admin',

        'pageTitle' => 'Foodora Support Center',

        'pageDescription' => 'Kelola pertanyaan, keluhan, dan bantuan pengguna Foodora Market.',

        'conversations' => $conversations,

        'activeConversation' => $activeConversation,
    ])

</x-app-layout>