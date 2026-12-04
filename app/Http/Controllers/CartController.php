<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cartItems = Cart::with([
            'product.shop',
            'product.category',
            'variant',
        ])
            ->where('user_id', Auth::id())
            ->get();

        $groupedCarts = $cartItems->groupBy(function ($item) {
            return $item->product->shop->id;
        });

        $totalPrice = $cartItems->sum(function ($item) {
            return $item->unit_price * $item->quantity;
        });

        return view('cart.index', compact(
            'groupedCarts',
            'totalPrice',
            'cartItems'
        ));
    }

    public function store(
        Request $request,
        Product $product
    ): RedirectResponse {

        $product->loadMissing('shop');

        if (
            !$product->is_active
            || !$product->shop
            || $product->shop->status !== 'active'
        ) {

            return back()->with(
                'error',
                'Menu makanan ini sedang tidak tersedia.'
            );
        }

        if (
            Auth::user()->shop
            && Auth::user()->shop->id === $product->shop_id
        ) {

            return back()->with(
                'error',
                'Kamu tidak dapat membeli makanan dari tokomu sendiri.'
            );
        }

        $hasVariants = $product->variants()->exists();

        $validated = $request->validate([
            'product_variant_id' => [
                $hasVariants ? 'required' : 'nullable',
                'exists:product_variants,id',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ], [
            'product_variant_id.required' =>
                'Silakan pilih varian atau ukuran makanan terlebih dahulu.',
            'quantity.min' =>
                'Jumlah makanan minimal 1.',
        ]);

        $variant = !empty($validated['product_variant_id'])
            ? ProductVariant::where('product_id', $product->id)
                ->findOrFail($validated['product_variant_id'])
            : null;

        $availableStock = $variant
            ? $variant->stock
            : $product->stock;

        if ($availableStock <= 0) {

            return back()->with(
                'error',
                'Maaf, stok makanan sedang habis.'
            );
        }

        if ($availableStock < $validated['quantity']) {

            return back()->with(
                'error',
                'Jumlah makanan melebihi stok yang tersedia.'
            );
        }

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant?->id)
            ->first();

        if ($cart) {

            $newQty = $cart->quantity + $validated['quantity'];

            if ($newQty > $availableStock) {

                return back()->with(
                    'error',
                    'Jumlah makanan di keranjang melebihi stok tersedia.'
                );
            }

            $cart->update([
                'quantity' => $newQty,
            ]);

        } else {

            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'quantity' => $validated['quantity'],
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Makanan berhasil ditambahkan ke keranjang!'
            );
    }

    public function update(
        Request $request,
        Cart $cart
    ): RedirectResponse {

        abort_if(
            (int) $cart->user_id !== (int) Auth::id(),
            403
        );

        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:' . $cart->available_stock,
            ],
        ], [
            'quantity.max' =>
                'Jumlah makanan melebihi stok yang tersedia.',
        ]);

        $cart->update([
            'quantity' => $validated['quantity'],
        ]);

        return back()->with(
            'success',
            'Jumlah makanan berhasil diperbarui.'
        );
    }

    public function destroy(Cart $cart): RedirectResponse
    {
        abort_if(
            (int) $cart->user_id !== (int) Auth::id(),
            403
        );

        $cart->delete();

        return back()->with(
            'success',
            'Makanan berhasil dihapus dari keranjang.'
        );
    }

    public function checkout(): View|RedirectResponse
    {
        $cartItems = Cart::with([
            'product.shop',
            'variant',
        ])
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Keranjang makananmu masih kosong.'
                );
        }

        foreach ($cartItems as $item) {

            if (
                !$item->product->is_active
                || $item->product->shop->status !== 'active'
                || $item->quantity > $item->available_stock
            ) {

                return redirect()
                    ->route('cart.index')
                    ->with(
                        'error',
                        'Terdapat makanan yang sudah tidak tersedia. Silakan perbarui keranjang.'
                    );
            }
        }

        $groupedCarts = $cartItems->groupBy(function ($item) {
            return $item->product->shop->id;
        });

        $subtotal = $cartItems->sum(
            fn ($item) => $item->unit_price * $item->quantity
        );

        $totalShipping = $groupedCarts->count() * 15000;

        $grandTotal = $subtotal + $totalShipping;

        $addresses = Auth::user()->addresses;

        return view('cart.checkout', compact(
            'groupedCarts',
            'subtotal',
            'totalShipping',
            'grandTotal',
            'addresses'
        ));
    }
}