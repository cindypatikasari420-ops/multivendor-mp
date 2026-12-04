<?php

namespace App\Http\Controllers;

use App\Models\UserAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:150'],
            'recipient_phone' => ['required', 'string', 'max:25'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'village' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:10'],
            'full_address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ]);

        $user = Auth::user();
        $isFirst = $user->addresses()->count() === 0;
        $makePrimary = $isFirst || $request->has('is_primary');

        if ($makePrimary) {
            $user->addresses()->update(['is_primary' => false]);
        }

        $user->addresses()->create([
            'label' => $request->label,
            'recipient_name' => $request->recipient_name,
            'recipient_phone' => $request->recipient_phone,
            'province' => $request->province,
            'city' => $request->city,
            'district' => $request->district,
            'village' => $request->village,
            'postal_code' => $request->postal_code,
            'full_address' => $request->full_address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'is_primary' => $makePrimary,
        ]);

        return back()->with('status', 'address-added');
    }

    public function setPrimary(UserAddress $address): RedirectResponse
    {
        abort_if($address->user_id !== Auth::id(), 403);

        Auth::user()->addresses()->update(['is_primary' => false]);
        $address->update(['is_primary' => true]);

        return back()->with('status', 'address-primary-updated');
    }

    public function destroy(UserAddress $address): RedirectResponse
    {
        abort_if($address->user_id !== Auth::id(), 403);
        $wasPrimary = $address->is_primary;
        $address->delete();

        if ($wasPrimary) {
            $next = Auth::user()->addresses()->first();
            if ($next) {
                $next->update(['is_primary' => true]);
            }
        }

        return back()->with('status', 'address-deleted');
    }
}