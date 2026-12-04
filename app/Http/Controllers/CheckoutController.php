<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Shop;
use App\Models\ShopOrder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN CHECKOUT
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = Auth::user();

        $carts = Cart::with([
            'product.shop',
            'variant',
        ])
            ->where('user_id', $user->id)
            ->get();

        if ($carts->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang belanjamu masih kosong.');
        }

        $groupedCarts = $carts->groupBy(
            fn ($item) => $item->product->shop_id
        );

        $subtotal = $carts->sum(
            fn ($item) => $item->unit_price * $item->quantity
        );

        $totalShipping = $groupedCarts->count() * 15000;

        $grandTotal = $subtotal + $totalShipping;

        $addresses = $user->addresses()
            ->orderByDesc('is_primary')
            ->latest()
            ->get();

        $availableChannels = $this->resolveAvailableChannels(
            $groupedCarts
        );

        return view('cart.checkout', compact(
            'groupedCarts',
            'subtotal',
            'totalShipping',
            'grandTotal',
            'addresses',
            'availableChannels'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES CHECKOUT
    |--------------------------------------------------------------------------
    */

    public function process(Request $request)
    {
        $validated = $request->validate([

            'recipient_name' => [
                'required',
                'string',
                'max:255',
            ],

            'recipient_phone' => [
                'required',
                'string',
                'max:30',
            ],

            'shipping_province' => [
                'required',
                'string',
                'max:100',
            ],

            'shipping_city' => [
                'required',
                'string',
                'max:100',
            ],

            'shipping_district' => [
                'required',
                'string',
                'max:100',
            ],

            'shipping_village' => [
                'required',
                'string',
                'max:100',
            ],

            'shipping_postal_code' => [
                'required',
                'string',
                'max:10',
            ],

            'shipping_address' => [
                'required',
                'string',
                'max:500',
            ],

            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'payment_method' => [
                'required',
                'in:cod,ewallet,bank_transfer,qris',
            ],

            'payment_channel' => [
                'required',
                'in:dana,gopay,ovo,bca,bri,bni,qris,cod',
            ],

        ]);

        $user = Auth::user();

        $carts = Cart::with([
            'product.shop',
            'variant',
        ])
            ->where('user_id', $user->id)
            ->get();

        if ($carts->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang belanjamu kosong.');
        }

        foreach ($carts as $cartItem) {

            if (!$cartItem->product || !$cartItem->product->shop) {

                throw ValidationException::withMessages([
                    'cart' => 'Produk atau toko sudah tidak tersedia.',
                ]);
            }
        }

        $groupedCarts = $carts->groupBy(
            fn ($item) => $item->product->shop_id
        );

        $availableChannels = $this->resolveAvailableChannels(
            $groupedCarts
        );

        $channel = $validated['payment_channel'];

        if (!in_array($channel, $availableChannels, true)) {

            return back()
                ->withErrors([
                    'payment_channel' =>
                        'Metode pembayaran tidak tersedia di toko yang dipilih.',
                ])
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KESESUAIAN METODE PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        $paymentMethodMapping = [
            'cod' => 'cod',
            'dana' => 'ewallet',
            'gopay' => 'ewallet',
            'ovo' => 'ewallet',
            'bca' => 'bank_transfer',
            'bri' => 'bank_transfer',
            'bni' => 'bank_transfer',
            'qris' => 'qris',
        ];

        if (
            $paymentMethodMapping[$channel]
            !== $validated['payment_method']
        ) {

            return back()
                ->withErrors([
                    'payment_method' =>
                        'Metode pembayaran tidak sesuai dengan pilihan pembayaran.',
                ])
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | MEMBUAT PESANAN DAN MENGURANGI STOK
        |--------------------------------------------------------------------------
        */

        $order = DB::transaction(function () use (
            $validated,
            $user,
            $groupedCarts,
            $channel
        ) {

            $totalPrice = 0;

            /*
            |--------------------------------------------------------------------------
            | VALIDASI DAN KUNCI STOK
            |--------------------------------------------------------------------------
            */

            foreach ($groupedCarts as $items) {

                foreach ($items as $cartItem) {

                    $product = Product::whereKey(
                        $cartItem->product_id
                    )
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (
                        array_key_exists(
                            'is_active',
                            $product->getAttributes()
                        ) &&
                        !$product->is_active
                    ) {

                        throw ValidationException::withMessages([
                            'cart' =>
                                'Produk ' . $product->name .
                                ' sudah tidak tersedia.',
                        ]);
                    }

                    if ($cartItem->quantity < 1) {

                        throw ValidationException::withMessages([
                            'cart' => 'Jumlah produk tidak valid.',
                        ]);
                    }

                    if ($cartItem->variant) {

                        $variant = ProductVariant::whereKey(
                            $cartItem->product_variant_id
                        )
                            ->where('product_id', $product->id)
                            ->lockForUpdate()
                            ->first();

                        if (!$variant) {

                            throw ValidationException::withMessages([
                                'cart' =>
                                    'Varian produk ' .
                                    $product->name .
                                    ' sudah tidak tersedia.',
                            ]);
                        }

                        if ($variant->stock < $cartItem->quantity) {

                            throw ValidationException::withMessages([
                                'cart' =>
                                    'Stok varian ' .
                                    $product->name .
                                    ' tidak mencukupi.',
                            ]);
                        }

                    } else {

                        if ($product->stock < $cartItem->quantity) {

                            throw ValidationException::withMessages([
                                'cart' =>
                                    'Stok produk ' .
                                    $product->name .
                                    ' tidak mencukupi.',
                            ]);
                        }
                    }

                    if (
                        !is_numeric($cartItem->unit_price) ||
                        $cartItem->unit_price < 0
                    ) {

                        throw ValidationException::withMessages([
                            'cart' => 'Harga produk tidak valid.',
                        ]);
                    }

                    $totalPrice +=
                        $cartItem->unit_price * $cartItem->quantity;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | TOTAL PEMBAYARAN
            |--------------------------------------------------------------------------
            */

            $shippingPerShop = 15000;

            $totalShipping = $groupedCarts->count()
                * $shippingPerShop;

            $grandTotal = $totalPrice + $totalShipping;

            /*
            |--------------------------------------------------------------------------
            | MEMBUAT ORDER UTAMA
            |--------------------------------------------------------------------------
            */

            $order = Order::create([

                'user_id' => $user->id,

                'invoice_number' =>
                    'INV-' . date('Ymd') . '-' .
                    strtoupper(Str::random(8)),

                'recipient_name' => $validated['recipient_name'],

                'recipient_phone' => $validated['recipient_phone'],

                'shipping_province' => $validated['shipping_province'],

                'shipping_city' => $validated['shipping_city'],

                'shipping_district' => $validated['shipping_district'],

                'shipping_village' => $validated['shipping_village'],

                'shipping_postal_code' => $validated['shipping_postal_code'],

                'shipping_address' => $validated['shipping_address'],

                'latitude' => $validated['latitude'] ?? null,

                'longitude' => $validated['longitude'] ?? null,

                'total_price' => $totalPrice,

                'shipping_cost' => $totalShipping,

                'grand_total' => $grandTotal,

                'payment_method' =>
                    $channel === 'cod' ? 'cod' : 'midtrans',

                'payment_channel' => $channel,

                'payment_va_number' => null,

                'payment_deeplink' => null,

                'payment_qr_url' => null,

                'snap_token' => null,

                'payment_status' =>
                    $channel === 'cod' ? 'pending' : 'unpaid',

            ]);

            /*
            |--------------------------------------------------------------------------
            | MEMBUAT PESANAN SETIAP TOKO
            |--------------------------------------------------------------------------
            */

            foreach ($groupedCarts as $shopId => $items) {

                $shopSubtotal = $items->sum(
                    fn ($item) =>
                        $item->unit_price * $item->quantity
                );

                $shopOrder = ShopOrder::create([

                    'order_id' => $order->id,

                    'shop_id' => $shopId,

                    'sub_invoice' =>
                        'SUB-' . date('Ymd') . '-' .
                        strtoupper(Str::random(8)),

                    'subtotal' => $shopSubtotal,

                    'shipping_cost' => $shippingPerShop,

                    'status' => $channel === 'cod'
                        ? 'processing'
                        : 'pending_payment',

                ]);

                /*
                |--------------------------------------------------------------------------
                | DETAIL ITEM PESANAN
                |--------------------------------------------------------------------------
                */

                foreach ($items as $cartItem) {

                    $shopOrder->items()->create([

                        'product_id' => $cartItem->product_id,

                        'product_variant_id' =>
                            $cartItem->product_variant_id,

                        'product_name' =>
                            $cartItem->product->name,

                        'variant_label' =>
                            $cartItem->variant?->label,

                        'price' => $cartItem->unit_price,

                        'quantity' => $cartItem->quantity,

                        'subtotal' =>
                            $cartItem->unit_price *
                            $cartItem->quantity,

                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | MENGURANGI STOK
                    |--------------------------------------------------------------------------
                    */

                    if ($cartItem->variant) {

                        ProductVariant::whereKey(
                            $cartItem->product_variant_id
                        )->decrement(
                            'stock',
                            $cartItem->quantity
                        );

                        Product::whereKey(
                            $cartItem->product_id
                        )->decrement(
                            'stock',
                            $cartItem->quantity
                        );

                    } else {

                        Product::whereKey(
                            $cartItem->product_id
                        )->decrement(
                            'stock',
                            $cartItem->quantity
                        );
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | HAPUS KERANJANG SETELAH PESANAN TERSIMPAN
            |--------------------------------------------------------------------------
            */

            Cart::where('user_id', $user->id)->delete();

            return $order;
        });

        /*
        |--------------------------------------------------------------------------
        | PEMBAYARAN COD
        |--------------------------------------------------------------------------
        */

        if ($channel === 'cod') {

            return redirect()
                ->route('orders.show', $order)
                ->with(
                    'status',
                    'Pesanan COD berhasil dibuat.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | MEMBUAT SNAP TOKEN MIDTRANS
        |--------------------------------------------------------------------------
        */

        try {

            $this->createSnapToken($order);

        } catch (\Throwable $e) {

            report($e);

            return redirect()
                ->route('orders.pay', $order)
                ->with(
                    'error',
                    'Pesanan berhasil dibuat, tetapi token pembayaran gagal dibuat. Silakan coba kembali.'
                );
        }

        return redirect()->route('orders.pay', $order);
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBUAT SNAP TOKEN MIDTRANS
    |--------------------------------------------------------------------------
    */

    private function createSnapToken(Order $order): void
    {
        $serverKey = config('services.midtrans.server_key');

        if (empty($serverKey)) {

            throw new \RuntimeException(
                'Midtrans Server Key belum dikonfigurasi.'
            );
        }

        $apiUrl = rtrim(
            config('services.midtrans.api_url'),
            '/'
        );

        if (empty($apiUrl)) {

            throw new \RuntimeException(
                'Midtrans API URL belum dikonfigurasi.'
            );
        }

        $order->load('user', 'shopOrders.items');

        /*
        |--------------------------------------------------------------------------
        | MAPPING CHANNEL PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        $paymentMapping = [

            'dana' => ['dana'],

            'gopay' => ['gopay'],

            'ovo' => ['ovo'],

            'bca' => ['bca_va'],

            'bri' => ['bri_va'],

            'bni' => ['bni_va'],

            'qris' => ['qris'],

        ];

        $enabledPayments =
            $paymentMapping[$order->payment_channel] ?? [];

        if (empty($enabledPayments)) {

            throw new \RuntimeException(
                'Metode pembayaran Midtrans tidak valid.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | ITEM DETAIL
        |--------------------------------------------------------------------------
        */

        $itemDetails = [];

        foreach ($order->shopOrders as $shopOrder) {

            foreach ($shopOrder->items as $item) {

                $itemDetails[] = [

                    'id' => (string) $item->product_id,

                    'price' => (int) round((float) $item->price),

                    'quantity' => (int) $item->quantity,

                    'name' => Str::limit(
                        $item->product_name,
                        50
                    ),

                ];
            }

            $itemDetails[] = [

                'id' => 'SHIPPING-' . $shopOrder->id,

                'price' => (int) round(
                    (float) $shopOrder->shipping_cost
                ),

                'quantity' => 1,

                'name' => 'Ongkos Kirim',

            ];
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI TOTAL ITEM DETAIL
        |--------------------------------------------------------------------------
        */

        $itemTotal = collect($itemDetails)->sum(
            fn ($item) =>
                $item['price'] * $item['quantity']
        );

        if (
            $itemTotal !== (int) round((float) $order->grand_total)
        ) {

            throw new \RuntimeException(
                'Total item pembayaran tidak sama dengan total pesanan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PAYLOAD MIDTRANS
        |--------------------------------------------------------------------------
        */

        $payload = [

            'transaction_details' => [

                'order_id' => $order->invoice_number,

                'gross_amount' => (int) round(
                    (float) $order->grand_total
                ),

            ],

            'enabled_payments' => $enabledPayments,

            'customer_details' => [

                'first_name' => $order->recipient_name,

                'email' => $order->user->email,

                'phone' => $order->recipient_phone,

                'billing_address' => [

                    'first_name' => $order->recipient_name,

                    'phone' => $order->recipient_phone,

                    'address' => $order->shipping_address,

                    'city' => $order->shipping_city,

                    'postal_code' =>
                        $order->shipping_postal_code,

                    'country_code' => 'IDN',

                ],

            ],

            'item_details' => $itemDetails,

            'callbacks' => [

                'finish' => route(
                    'orders.pay',
                    $order
                ),

            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | REQUEST SNAP API
        |--------------------------------------------------------------------------
        */

        $response = Http::withBasicAuth(
            $serverKey,
            ''
        )
            ->acceptJson()
            ->asJson()
            ->timeout(30)
            ->post(
                $apiUrl . '/snap/v1/transactions',
                $payload
            );

        if (!$response->successful()) {

            throw new \RuntimeException(
                'Midtrans error: ' . $response->body()
            );
        }

        $data = $response->json();

        if (empty($data['token'])) {

            throw new \RuntimeException(
                'Midtrans tidak mengembalikan Snap Token.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN SNAP TOKEN
        |--------------------------------------------------------------------------
        */

        $order->update([

            'snap_token' => $data['token'],

            'payment_deeplink' =>
                $data['redirect_url'] ?? null,

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    public function pay(Order $order)
    {
        abort_if(
            $order->user_id !== Auth::id(),
            403
        );

        if ($order->payment_status === 'paid') {

            return redirect()->route(
                'orders.show',
                $order
            );
        }

        /*
        |--------------------------------------------------------------------------
        | BUAT ULANG TOKEN JIKA PEMBAYARAN GAGAL
        |--------------------------------------------------------------------------
        */

        if (
            $order->payment_method === 'midtrans' &&
            empty($order->snap_token) &&
            in_array(
                $order->payment_status,
                ['unpaid', 'pending', 'failed'],
                true
            )
        ) {

            try {

                $this->createSnapToken($order);

                $order->refresh();

            } catch (\Throwable $e) {

                report($e);

                return back()->with(
                    'error',
                    'Gagal membuat token pembayaran. Silakan coba lagi.'
                );
            }
        }

        $order->load([
            'shopOrders.shop',
            'shopOrders.items',
        ]);

        return view('orders.pay', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | CEK STATUS PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    public function checkStatus(Order $order)
    {
        abort_if(
            $order->user_id !== Auth::id(),
            403
        );

        $order->refresh();

        return response()->json([

            'payment_status' => $order->payment_status,

            'redirect_url' => route(
                'orders.show',
                $order
            ),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SINKRONISASI STATUS LANGSUNG DARI MIDTRANS
    |--------------------------------------------------------------------------
    */

    public function syncPaymentStatus(Order $order)
    {
        abort_if(
            $order->user_id !== Auth::id(),
            403
        );

        $order->refresh();

        if (
            $order->payment_method !== 'midtrans' ||
            in_array($order->payment_status, ['paid', 'refunded'], true)
        ) {
            return response()->json([
                'payment_status' => $order->payment_status,
                'redirect_url' => route('orders.show', $order),
            ]);
        }

        $serverKey = config('services.midtrans.server_key');
        $statusApiUrl = rtrim(
            (string) config('services.midtrans.status_api_url'),
            '/'
        );

        if (blank($serverKey) || blank($statusApiUrl)) {
            return response()->json([
                'message' => 'Konfigurasi Midtrans untuk pemeriksaan status belum lengkap.',
            ], 500);
        }

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(15)
                ->get(
                    $statusApiUrl . '/' .
                    rawurlencode($order->invoice_number) .
                    '/status'
                );
        } catch (ConnectionException $exception) {
            report($exception);

            return response()->json([
                'message' => 'Tidak dapat terhubung ke API status Midtrans.',
            ], 502);
        }

        if (!$response->successful()) {
            report(new \RuntimeException(
                'Midtrans status API returned HTTP ' . $response->status()
            ));

            return response()->json([
                'message' => 'Midtrans belum dapat memberikan status transaksi.',
            ], 502);
        }

        $data = $response->json();
        $transactionStatus = $data['transaction_status'] ?? null;
        $reportedOrderId = $data['order_id'] ?? null;
        $grossAmount = $data['gross_amount'] ?? null;

        if (
            $reportedOrderId !== $order->invoice_number ||
            !is_numeric($grossAmount) ||
            abs((float) $grossAmount - (float) $order->grand_total) > 0.01 ||
            blank($transactionStatus)
        ) {
            report(new \RuntimeException(
                'Midtrans status response did not match the requested order.'
            ));

            return response()->json([
                'message' => 'Data status transaksi dari Midtrans tidak cocok dengan pesanan.',
            ], 502);
        }

        $this->applyMidtransTransactionStatus(
            $order,
            $transactionStatus,
            $data['fraud_status'] ?? null
        );

        $order->refresh();

        return response()->json([
            'payment_status' => $order->payment_status,
            'redirect_url' => route('orders.show', $order),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | WEBHOOK MIDTRANS
    |--------------------------------------------------------------------------
    */

    public function midtransWebhook(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL SERVER KEY
        |--------------------------------------------------------------------------
        */

        $serverKey = config('services.midtrans.server_key');

        if (empty($serverKey)) {

            return response()->json([
                'message' => 'Midtrans Server Key belum dikonfigurasi.',
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        $orderId = $request->input('order_id');

        $statusCode = $request->input('status_code');

        $grossAmount = $request->input('gross_amount');

        $signatureKey = $request->input('signature_key');

        if (
            !$orderId ||
            !$statusCode ||
            !$grossAmount ||
            !$signatureKey
        ) {

            return response()->json([
                'message' => 'Data notifikasi tidak lengkap.',
            ], 400);
        }

        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI SIGNATURE SHA-512
        |--------------------------------------------------------------------------
        */

        $expectedSignature = hash(
            'sha512',
            $orderId .
            $statusCode .
            $grossAmount .
            $serverKey
        );

        if (!hash_equals(
            $expectedSignature,
            $signatureKey
        )) {

            return response()->json([
                'message' => 'Signature tidak valid.',
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | CARI PESANAN
        |--------------------------------------------------------------------------
        */

        $order = Order::where(
            'invoice_number',
            $orderId
        )->first();

        if (!$order) {

            return response()->json([
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI NOMINAL PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        if (
            abs(
                (float) $grossAmount -
                (float) $order->grand_total
            ) > 0.01
        ) {

            return response()->json([
                'message' => 'Nominal pembayaran tidak sesuai.',
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | STATUS TRANSAKSI MIDTRANS
        |--------------------------------------------------------------------------
        */

        $transactionStatus = $request->input(
            'transaction_status'
        );

        $fraudStatus = $request->input(
            'fraud_status'
        );

        if (empty($transactionStatus)) {

            return response()->json([
                'message' => 'Status transaksi tidak ditemukan.',
            ], 400);
        }

        $this->applyMidtransTransactionStatus(
            $order,
            $transactionStatus,
            $fraudStatus
        );

        return response()->json([
            'message' => 'Notifikasi pembayaran berhasil diproses.',
        ]);
    }

    private function applyMidtransTransactionStatus(
        Order $order,
        string $transactionStatus,
        ?string $fraudStatus
    ): void {
        DB::transaction(function () use (
            $order,
            $transactionStatus,
            $fraudStatus
        ): void {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($transactionStatus, ['refund', 'partial_refund'], true)) {
                $lockedOrder->update([
                    'payment_status' => 'refunded',
                ]);

                return;
            }

            if (in_array($lockedOrder->payment_status, ['paid', 'refunded'], true)) {
                return;
            }

            $isSuccessful = $transactionStatus === 'settlement' ||
                ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            if ($isSuccessful) {
                $lockedOrder->update([
                    'payment_status' => 'paid',
                ]);

                $lockedOrder->shopOrders()
                    ->where('status', 'pending_payment')
                    ->update([
                        'status' => 'processing',
                    ]);

                return;
            }

            if ($transactionStatus === 'pending') {
                $lockedOrder->update([
                    'payment_status' => 'pending',
                ]);

                return;
            }

            if (in_array(
                $transactionStatus,
                ['deny', 'cancel', 'expire', 'failure'],
                true
            )) {
                $lockedOrder->update([
                    'payment_status' => $transactionStatus === 'failure'
                        ? 'failed'
                        : $transactionStatus,
                    'snap_token' => null,
                    'payment_deeplink' => null,
                    'payment_va_number' => null,
                    'payment_qr_url' => null,
                ]);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | PEMBATALAN PESANAN BELUM DIBAYAR
    |--------------------------------------------------------------------------
    */

    public function cancelAbandoned(
        Request $request,
        Order $order
    ) {

        abort_if(
            $order->user_id !== Auth::id(),
            403
        );

        if ($order->payment_status === 'paid') {

            return redirect()
                ->route('orders.show', $order)
                ->with(
                    'error',
                    'Pesanan yang sudah dibayar tidak dapat dibatalkan melalui halaman ini.'
                );
        }

        if ($order->payment_method === 'cod') {

            return redirect()
                ->route('orders.show', $order)
                ->with(
                    'error',
                    'Pesanan COD tidak dapat dibatalkan melalui halaman pembayaran ini.'
                );
        }

        if (!in_array(
            $order->payment_status,
            ['unpaid', 'pending', 'failed'],
            true
        )) {

            return redirect()
                ->route('orders.pay', $order)
                ->with(
                    'error',
                    'Status pembayaran pesanan tidak memungkinkan pembatalan.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | KEAMANAN PEMBATALAN
        |--------------------------------------------------------------------------
        | Jangan menghapus pesanan atau mengembalikan stok
        | sebelum status transaksi Midtrans dipastikan.
        */

        return redirect()
            ->route('orders.pay', $order)
            ->with(
                'error',
                'Silakan periksa status transaksi Midtrans sebelum membatalkan pesanan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | METODE PEMBAYARAN YANG TERSEDIA
    |--------------------------------------------------------------------------
    */

    private function resolveAvailableChannels(
        $groupedCarts
    ): array {

        $channels = Shop::ALL_PAYMENT_CHANNELS;

        foreach ($groupedCarts as $items) {

            $shop = $items->first()->product->shop;

            $enabledChannels = $shop->enabled_channels ?? [];

            if (!is_array($enabledChannels)) {
                $enabledChannels = [];
            }

            $channels = array_values(
                array_intersect(
                    $channels,
                    $enabledChannels
                )
            );
        }

        return $channels;
    }
}
