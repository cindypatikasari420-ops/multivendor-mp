<?php
namespace App\Http\Controllers\Vendor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
class FlashSaleController extends Controller {
    public function index(Request $request) {
        $shop = $request->user()->shop;
        abort_unless($shop, 403);
        $products = $shop->products()->latest()->paginate(12);
        return view('vendor.promotions.index', compact('shop','products'));
    }
    public function update(Request $request, $product) {
        $shop = $request->user()->shop;
        abort_unless($shop, 403);
        $product = $shop->products()->findOrFail($product);
        if ($request->input('action') === 'stop') {
            $product->forceFill(['flash_discount'=>0,'flash_starts_at'=>null,'flash_ends_at'=>null])->save();
            return back()->with('success','Promo dinonaktifkan.');
        }
        $data = $request->validate([
            'discount'=>'required|integer|between:1,90',
            'starts_at'=>'required|date_format:Y-m-d\TH:i',
            'ends_at'=>'required|date_format:Y-m-d\TH:i|after:starts_at',
        ]);
        $start = Carbon::createFromFormat('Y-m-d\TH:i', $data['starts_at'], 'Asia/Jakarta')->setTimezone(config('app.timezone'));
        $end = Carbon::createFromFormat('Y-m-d\TH:i', $data['ends_at'], 'Asia/Jakarta')->setTimezone(config('app.timezone'));
        if ($end->lte(now())) return back()->withErrors(['ends_at'=>'Waktu akhir harus di masa depan.']);
        $product->forceFill(['flash_discount'=>$data['discount'],'flash_starts_at'=>$start->format('Y-m-d H:i:s'),'flash_ends_at'=>$end->format('Y-m-d H:i:s')])->save();
        return back()->with('success','Jadwal promo berhasil disimpan.');
    }
}