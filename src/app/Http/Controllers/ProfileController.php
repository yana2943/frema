<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ProfileRequest;
use App\Models\Profile;
use App\Http\Requests\AddressRequest;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->profile ?? new Profile(['user_id' => $user->id]);

        return view('profile', compact('user', 'profile'));
    }

    public function storeOrUpdate(ProfileRequest $request)
    {
        $user = auth()->user();

        $user->name = $request->input('name');
        $user->save();

        $profile = $user->profile ?? new Profile();
        $profile->user_id = $user->id;

        $profile->fill($request->only(['postal_code', 'address', 'building']));

        if ($request->hasFile('profile_image')){
            $profile->profile_image = $request->file('profile_image')->store('profiles', 'public');
        }

        $profile->save();

        return redirect()->route('home');
    }

    public function editAddress()
    {
        $profile = Auth::user()->profile;
        return view('address', compact('profile'));
    }

    public function updateAddress(AddressRequest $request)
    {
        $user = auth()->user();
        $profile = $user->profile;
        $profile->update($request->only([
            'postal_code',
            'address',
            'building',
        ]));

        return redirect()
        ->route('purchase.create', ['item' => session('last_item_id')]);
    }
}
