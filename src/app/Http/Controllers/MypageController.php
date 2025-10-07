<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MypageController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $sellItems = $user->sellItems()->get();

        $buyItems = $user->buyItems()->with('item')->get()->pluck('item');

        $activeTab = $request->query('page', 'sell');

        return view('mypage', compact('user', 'sellItems', 'buyItems', 'activeTab'));
    }
}
