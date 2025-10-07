<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Purchase;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Http\Requests\PurchaseRequest;

class PurchaseController extends Controller
{
    public function create(Item $item)
    {
        $user = Auth::user();
        session(['last_item_id' => $item->id]);

        return view('purchase', [
            'item' => $item,
            'user' => $user,
            'profile' => $user->profile,
        ]);
    }

    public function store(PurchaseRequest $request, Item $item)
    {
        $user = Auth::user();
        $paymentMethod = $request->input('payment_method');

        if ($paymentMethod === 'convenience') {
            Purchase::create([
                'user_id' => $user->id,
                'item_id' => $item->id,
                'payment_method' => 'convenience',
            ]);

            return redirect()->route('home');
        }

        if ($paymentMethod === 'credit') {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'jpy',
                        'product_data' => ['name' => $item->name],
                        'unit_amount' => $item->price,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('purchase.success', ['item' => $item->id]),
            ]);

            return redirect($session->url);
        }

        return back();
    }

    public function success(Item $item)
    {
        Purchase::create([
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'payment_method' => 'credit',
        ]);

        return redirect()->route('home');
    }
}


