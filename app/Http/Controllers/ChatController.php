<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Shop;
use App\Services\FoodoraChatbot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Halaman Chat Pelanggan
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.chats.index');
        }

        $adminSupport = Conversation::firstOrCreate(
            [
                'type' => 'admin_support',
                'user_id' => $user->id,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        $conversations = $this
            ->conversationQuery('customer')
            ->get();

        $activeId = $request->query('conversation_id')
            ?? $adminSupport->id;

        $activeConversation = $conversations
            ->firstWhere('id', (int) $activeId)
            ?? $adminSupport;

        $activeConversation->load([
            'shop',
            'user',
        ]);

        return view('chats.index', compact(
            'conversations',
            'activeConversation'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Chat dengan Vendor
    |--------------------------------------------------------------------------
    */

    public function startVendorChat(Shop $shop)
    {
        $user = Auth::user();

        abort_if($user->hasRole('admin'), 403);

        abort_if(
            (int) $shop->user_id === (int) $user->id,
            403,
            'Tidak bisa chat dengan toko sendiri.'
        );

        $conversation = Conversation::firstOrCreate(
            [
                'type' => 'vendor_chat',
                'user_id' => $user->id,
                'shop_id' => $shop->id,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        return redirect()->route('chats.index', [
            'conversation_id' => $conversation->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Chat Bantuan Admin
    |--------------------------------------------------------------------------
    */

    public function startAdminSupport()
    {
        $user = Auth::user();

        abort_if($user->hasRole('admin'), 403);

        $conversation = Conversation::firstOrCreate(
            [
                'type' => 'admin_support',
                'user_id' => $user->id,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        return redirect()->route('chats.index', [
            'conversation_id' => $conversation->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Halaman Chat Vendor
    |--------------------------------------------------------------------------
    */

    public function vendorIndex(Request $request)
    {
        $user = Auth::user();

        abort_unless(
            $user->hasRole('vendor'),
            403
        );

        $shop = $user->shop;

        abort_unless(
            $shop,
            403,
            'Toko belum tersedia.'
        );

        $conversations = $this
            ->conversationQuery('vendor')
            ->get();

        $activeId = $request->query('conversation_id')
            ?? $conversations->first()?->id;

        $activeConversation = $conversations
            ->firstWhere('id', (int) $activeId)
            ?? $conversations->first();

        return view('vendor.chats.index', compact(
            'shop',
            'conversations',
            'activeConversation'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Halaman Chat Admin
    |--------------------------------------------------------------------------
    */

    public function adminIndex(Request $request)
    {
        abort_unless(
            Auth::user()->hasRole('admin'),
            403
        );

        $conversations = $this
            ->conversationQuery('admin')
            ->get();

        $activeId = $request->query('conversation_id')
            ?? $conversations->first()?->id;

        $activeConversation = $conversations
            ->firstWhere('id', (int) $activeId)
            ?? $conversations->first();

        return view('admin.chats.index', compact(
            'conversations',
            'activeConversation'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Query Percakapan
    |--------------------------------------------------------------------------
    */

    private function conversationQuery(string $mode)
    {
        $user = Auth::user();

        $query = Conversation::with([
            'shop',
            'user',
            'latestMessage',
        ])->withCount([
            'messages as unread_count' => function ($q) use (
                $user,
                $mode
            ) {

                $q->where('is_read', false);

                if ($mode === 'customer') {

                    $q->where(function ($sub) use ($user) {

                        $sub->where('sender_id', '!=', $user->id)
                            ->orWhere('is_bot', true);
                    });

                } else {

                    $q->where('sender_id', '!=', $user->id)
                        ->where('is_bot', false);
                }
            },
        ]);

        if ($mode === 'admin') {

            abort_unless(
                $user->hasRole('admin'),
                403
            );

            $query->where(
                'type',
                'admin_support'
            );

        } elseif ($mode === 'vendor') {

            abort_unless(
                $user->hasRole('vendor') && $user->shop,
                403
            );

            $query->where('type', 'vendor_chat')
                ->where('shop_id', $user->shop->id);

        } else {

            abort_if(
                $user->hasRole('admin'),
                403
            );

            $query->where(
                'user_id',
                $user->id
            );
        }

        return $query
            ->orderByDesc('last_message_at')
            ->orderByDesc('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Percakapan Otomatis
    |--------------------------------------------------------------------------
    */

    public function fetchConversations(Request $request)
    {
        $validated = $request->validate([
            'mode' => 'required|in:customer,vendor,admin',
        ]);

        $mode = $validated['mode'];

        $conversations = $this
            ->conversationQuery($mode)
            ->get()
            ->map(function ($conversation) use ($mode) {

                if ($mode === 'customer') {

                    $name = $conversation->type === 'admin_support'
                        ? 'Foodora Support'
                        : ($conversation->shop?->name ?? 'Toko');

                    $subtitle = $conversation->type === 'admin_support'
                        ? 'Asisten otomatis dan admin'
                        : 'Penjual Foodora';

                    $routeName = 'chats.index';

                } elseif ($mode === 'vendor') {

                    $name = $conversation->user?->name
                        ?? 'Pelanggan';

                    $subtitle = 'Pelanggan Foodora';

                    $routeName = 'vendor.chats.index';

                } else {

                    $name = $conversation->user?->name
                        ?? 'Pengguna';

                    $subtitle = 'Permintaan bantuan';

                    $routeName = 'admin.chats.index';
                }

                $latestMessage = $conversation->latestMessage;

                $preview = $latestMessage?->body
                    ?? 'Mulai percakapan baru';

                if ($latestMessage?->is_bot) {

                    $preview = 'Bot: ' . $preview;
                }

                return [
                    'id' => $conversation->id,

                    'name' => $name,

                    'subtitle' => $subtitle,

                    'type' => $conversation->type,

                    'last_message' => $preview,

                    'time' => $conversation->last_message_at
                        ? $conversation->last_message_at
                            ->copy()
                            ->timezone('Asia/Jakarta')
                            ->format('H:i')
                        : '',

                    'unread_count' =>
                        (int) $conversation->unread_count,

                    'url' => route($routeName, [
                        'conversation_id' => $conversation->id,
                    ]),
                ];
            });

        return response()->json([
            'conversations' => $conversations,
        ])->header('Cache-Control', 'no-store');
    }

    /*
    |--------------------------------------------------------------------------
    | Kirim Pesan dan Balasan Otomatis
    |--------------------------------------------------------------------------
    */

    public function sendMessage(
        Request $request,
        Conversation $conversation,
        FoodoraChatbot $chatbot
    ) {
        $this->authorizeParticipant($conversation);

        $user = Auth::user();

        $request->merge([
            'body' => is_string($request->input('body'))
                ? trim($request->input('body'))
                : $request->input('body'),
        ]);

        $validated = $request->validate([
            'body' => [
                'required',
                'string',
                'max:2000',
            ],
        ], [
            'body.required' => 'Pesan tidak boleh kosong.',
            'body.max' => 'Pesan maksimal 2000 karakter.',
        ]);

        $result = DB::transaction(function () use (
            $conversation,
            $validated,
            $user,
            $chatbot
        ) {

            $lockedConversation = Conversation::query()
                ->lockForUpdate()
                ->findOrFail($conversation->id);

            /*
            |--------------------------------------------------------------------------
            | Periksa apakah bantuan sudah ditangani manusia
            |--------------------------------------------------------------------------
            */

            $humanMode = $this->isHumanMode(
                $lockedConversation,
                $chatbot
            );

            /*
            |--------------------------------------------------------------------------
            | Simpan pesan pengguna
            |--------------------------------------------------------------------------
            */

            $message = $lockedConversation->messages()->create([
                'sender_id' => $user->id,

                'body' => $validated['body'],

                'is_read' => false,

                'is_bot' => false,
            ]);

            $botMessage = null;

            /*
            |--------------------------------------------------------------------------
            | Chatbot hanya aktif pada bantuan admin
            |--------------------------------------------------------------------------
            */

            if (
                $lockedConversation->type === 'admin_support'
                && !$user->hasRole('admin')
                && (int) $lockedConversation->user_id === (int) $user->id
                && !$humanMode
            ) {

                $reply = $chatbot->reply(
                    $validated['body']
                );

                /*
                | sender_id menggunakan pemilik percakapan
                | untuk menjaga foreign key yang sudah ada.
                |
                | Identitas bot ditentukan oleh is_bot.
                */

                $botMessage = $lockedConversation
                    ->messages()
                    ->create([
                        'sender_id' => $lockedConversation->user_id,

                        'body' => $reply,

                        'is_read' => false,

                        'is_bot' => true,
                    ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Perbarui waktu percakapan
            |--------------------------------------------------------------------------
            */

            $lockedConversation->update([
                'last_message_at' => now(),
            ]);

            return [
                'message' => $message,
                'bot_message' => $botMessage,
            ];
        });

        $result['message']->load('sender');

        if ($result['bot_message']) {

            $result['bot_message']->load('sender');
        }

        if ($request->expectsJson()) {

            return response()->json([
                'success' => true,

                'message' => $this->formatMessage(
                    $result['message']
                ),

                'bot_message' => $result['bot_message']
                    ? $this->formatMessage(
                        $result['bot_message']
                    )
                    : null,

            ], 201);
        }

        return back()->with(
            'success',
            'Pesan berhasil dikirim.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Periksa Mode Bantuan Manusia
    |--------------------------------------------------------------------------
    */

    private function isHumanMode(
        Conversation $conversation,
        FoodoraChatbot $chatbot
    ): bool {

        if ($conversation->type !== 'admin_support') {
            return false;
        }

        /*
        | Bot berhenti apabila admin sudah membalas.
        */

        $adminHasReplied = $conversation->messages()
            ->where('is_bot', false)
            ->where('sender_id', '!=', $conversation->user_id)
            ->exists();

        if ($adminHasReplied) {
            return true;
        }

        /*
        | Bot juga berhenti apabila pengguna sebelumnya
        | sudah meminta bantuan admin manusia.
        */

        $previousMessages = $conversation->messages()
            ->where('is_bot', false)
            ->where('sender_id', $conversation->user_id)
            ->pluck('body');

        foreach ($previousMessages as $body) {

            if ($chatbot->wantsHuman($body)) {
                return true;
            }
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | Mengambil Pesan
    |--------------------------------------------------------------------------
    */

    public function fetchMessages(
        Conversation $conversation,
        FoodoraChatbot $chatbot
    ) {
        $this->authorizeParticipant($conversation);

        $user = Auth::user();

        $messages = $conversation->messages()
            ->with('sender.roles')
            ->get();

        $isOwner = (int) $conversation->user_id
            === (int) $user->id;

        $unreadIds = $messages
            ->filter(function ($message) use (
                $user,
                $isOwner
            ) {

                if ($message->is_read) {
                    return false;
                }

                if ($message->is_bot) {

                    return $isOwner;
                }

                return (int) $message->sender_id
                    !== (int) $user->id;
            })
            ->pluck('id');

        if ($unreadIds->isNotEmpty()) {

            $conversation->messages()
                ->whereIn('id', $unreadIds)
                ->update([
                    'is_read' => true,
                ]);

            foreach ($messages as $message) {

                if ($unreadIds->contains($message->id)) {

                    $message->is_read = true;
                }
            }
        }

        $humanMode = $this->isHumanMode(
            $conversation,
            $chatbot
        );

        return response()->json([
            'success' => true,

            'human_mode' => $humanMode,

            'messages' => $messages
                ->map(fn ($message) => $this->formatMessage(
                    $message
                ))
                ->values(),

        ])->header('Cache-Control', 'no-store');
    }

    /*
    |--------------------------------------------------------------------------
    | Format Pesan
    |--------------------------------------------------------------------------
    */

    private function formatMessage($message): array
    {
        $isBot = (bool) $message->is_bot;

        $time = $message->created_at
            ->copy()
            ->timezone('Asia/Jakarta');

        return [
            'id' => $message->id,

            'sender_id' => (int) $message->sender_id,

            'sender' => $isBot
                ? 'Foodora Assistant'
                : ($message->sender?->name ?? 'Pengguna'),

            'is_admin' => !$isBot
                && $message->sender
                && $message->sender->hasRole('admin'),

            'is_bot' => $isBot,

            'body' => $message->body,

            'is_read' => (bool) $message->is_read,

            'created_at' => $time->format('H:i'),

            'date' => $time->format('d M Y'),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Keamanan Akses Percakapan
    |--------------------------------------------------------------------------
    */

    private function authorizeParticipant(
        Conversation $conversation
    ): void {

        $user = Auth::user();

        if (
            $user->hasRole('admin')
            && $conversation->type === 'admin_support'
        ) {
            return;
        }

        if (
            (int) $conversation->user_id
            === (int) $user->id
        ) {
            return;
        }

        if (
            $conversation->type === 'vendor_chat'
            && $user->hasRole('vendor')
            && $user->shop
            && (int) $conversation->shop_id
                === (int) $user->shop->id
        ) {
            return;
        }

        abort(
            403,
            'Kamu tidak memiliki akses ke percakapan ini.'
        );
    }
}