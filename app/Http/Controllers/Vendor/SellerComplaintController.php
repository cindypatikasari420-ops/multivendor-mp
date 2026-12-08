<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderComplaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SellerComplaintController extends Controller
{
    private function cases(Request $request)
    {
        $shop = $request->user()->shop;
        abort_unless($shop, 403);
        return OrderComplaint::query()->whereHas('shopOrder', fn ($q) => $q->where('shop_id', $shop->id));
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => 'nullable|in:open,reviewing,resolved,rejected',
            'type' => 'nullable|in:complaint,return',
            'search' => 'nullable|string|max:100',
        ]);
        $base = $this->cases($request);
        $counts = [];
        foreach (['open', 'reviewing', 'resolved', 'rejected'] as $status) {
            $counts[$status] = (clone $base)->where('status', $status)->count();
        }
        $rows = $base->with(['order', 'shopOrder', 'user'])
            ->when(!empty($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->when(!empty($filters['type']), fn ($q) => $q->where('type', $filters['type']))
            ->when(!empty($filters['search']), function ($q) use ($filters) {
                $term = '%' . $filters['search'] . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('reason', 'like', $term)
                        ->orWhereHas('order', fn ($o) => $o->where('invoice_number', 'like', $term));
                });
            })->latest()->paginate(10)->withQueryString();
        return view('vendor.complaints.index', compact('rows', 'counts'));
    }

    public function respond(Request $request, $complaint)
    {
        $data = $request->validate([
            'seller_note' => 'required|string|max:2000',
        ]);
        DB::transaction(function () use ($request, $complaint, $data) {
            $case = $this->cases($request)->whereKey($complaint)->lockForUpdate()->firstOrFail();
            if (!in_array($case->status, ['open', 'reviewing'], true)) {
                throw ValidationException::withMessages(['seller_note' => 'Kasus ini sudah ditutup oleh admin.']);
            }
            $case->seller_note = $data['seller_note'];
            $case->seller_responded_at = now();
            $case->status = 'reviewing';
            $case->save();
        });
        return back()->with('success', 'Tanggapan tersimpan. Pelanggan dan admin dapat membacanya.');
    }
}