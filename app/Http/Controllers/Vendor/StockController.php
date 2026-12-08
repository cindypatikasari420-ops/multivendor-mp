<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $shop = Auth::user()->shop;

        abort_unless($shop, 403);

        $query = $shop->products()->with('category');

        $totalProducts = $shop->products()->count();

        $lowStock = $shop->products()
            ->where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();

        $outOfStock = $shop->products()
            ->where('stock', '<=', 0)
            ->count();

        $safeStock = $totalProducts - $lowStock - $outOfStock;

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->status === 'low') {
            $query->where('stock', '>', 0)
                ->whereColumn('stock', '<=', 'min_stock');
        }

        if ($request->status === 'empty') {
            $query->where('stock', '<=', 0);
        }

        if ($request->status === 'safe') {
            $query->whereColumn('stock', '>', 'min_stock')
                ->where('stock', '>', 0);
        }

        $products = $query->orderBy('stock')
            ->paginate(12)
            ->withQueryString();

        return view('vendor.stocks.index', compact(
            'shop',
            'products',
            'totalProducts',
            'lowStock',
            'outOfStock',
            'safeStock'
        ));
    }

    public function update(Request $request, $product)
    {
        $shop = Auth::user()->shop;

        abort_unless($shop, 403);

        $product = $shop->products()->findOrFail($product);

        $data = $request->validate([
            'min_stock' => 'required|integer|min:0|max:999999',
        ]);

        $product->update([
            'min_stock' => $data['min_stock'],
        ]);

        return back()->with(
            'success',
            'Batas minimum stok berhasil diperbarui.'
        );
    }
}