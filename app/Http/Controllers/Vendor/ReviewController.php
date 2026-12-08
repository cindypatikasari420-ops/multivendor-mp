<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $shop = Auth::user()->shop;

        abort_unless($shop, 403);

        $filters = $request->validate([
            'rating' => 'nullable|integer|between:1,5',
            'search' => 'nullable|string|max:100',
        ]);

        $totalReviews = $shop->reviews()->count();

        $shopRating = round(
            (float) $shop->reviews()->avg('rating'), 1
        );

        $unanswered = $shop->reviews()
            ->whereNull('seller_reply')
            ->count();

        $distribution = [];

        for ($i = 1; $i <= 5; $i++) {
            $distribution[$i] = $shop->reviews()
                ->where('rating', $i)
                ->count();
        }

        $query = $shop->reviews()
            ->with(['user', 'product']);

        if (!empty($filters['rating'])) {
            $query->where('rating', $filters['rating']);
        }

        if (!empty($filters['search'])) {
            $query->whereHas('product', function ($q) use ($filters) {
                $q->where(
                    'name',
                    'like',
                    '%' . $filters['search'] . '%'
                );
            });
        }

        $reviews = $query
            ->latest('reviews.created_at')
            ->paginate(10)
            ->withQueryString();

        return view('vendor.reviews.index', compact(
            'shop',
            'totalReviews',
            'shopRating',
            'unanswered',
            'distribution',
            'reviews'
        ));
    }

    public function reply(Request $request, $review)
    {
        $shop = Auth::user()->shop;

        abort_unless($shop, 403);

        $review = Review::query()
            ->whereHas('product', function ($query) use ($shop) {
                $query->where('shop_id', $shop->id);
            })
            ->findOrFail($review);

        $data = $request->validate([
            'seller_reply' => 'required|string|max:1000',
        ]);

        $review->update([
            'seller_reply' => $data['seller_reply'],
            'seller_replied_at' => now(),
        ]);

        return back()->with(
            'success',
            'Balasan ulasan berhasil disimpan.'
        );
    }
}