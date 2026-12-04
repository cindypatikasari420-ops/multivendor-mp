
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Postmark Mail
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Amazon SES
    |--------------------------------------------------------------------------
    */

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Resend
    |--------------------------------------------------------------------------
    */

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Slack Notifications
    |--------------------------------------------------------------------------
    */

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Midtrans Payment Gateway
    |--------------------------------------------------------------------------
    | Konfigurasi pembayaran Foodora Market.
    | Menggunakan Midtrans Sandbox untuk pengujian.
    |--------------------------------------------------------------------------
    */

    'midtrans' => [

        // Server Key Midtrans
        'server_key' => env('MIDTRANS_SERVER_KEY'),

        // Client Key Midtrans
        'client_key' => env('MIDTRANS_CLIENT_KEY'),

        // Mode Sandbox / Production
        'is_production' => (bool) env(
            'MIDTRANS_IS_PRODUCTION',
            false
        ),

        // Keamanan transaksi
        'is_sanitized' => true,

        'is_3ds' => true,

        // Snap.js untuk halaman pembayaran
        'snap_url' => env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js',

        // API URL Midtrans
        'api_url' => env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com',

        // Core API URL untuk mengambil status transaksi
        'status_api_url' => env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2',

    ],

];
