<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ExhibitionRequest;
use App\Http\Requests\CommentRequest;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'all');
        $search = $request->query('name');
        $user = Auth::user();

        if ($tab === 'mylist') {
            $query = $user
                ? Item::whereIn('id', $user->favorites()->pluck('item_id'))
                : Item::query()->whereRaw('0 = 1');
        } else {
            $query = Item::query();
            if ($user) {
                $query->whereRaw('(user_id != ? OR user_id IS NULL)', [$user->id]);
            }
        }

        if (!empty($search)) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        $items = $query->latest()->get();

        return view('index', [
            'tab' => $tab,
            'items' => $items,
        ]);
    }

    public function show(Item $item)
    {
        return view('item', compact('item'));
    }

    public function favorite(Item $item)
    {
        $user = Auth::user();

        if ($user->favorites()->where('item_id', $item->id)->exists()) {
            $user->favorites()->detach($item->id);
            $status = 'unliked';
        } else {
            $user->favorites()->attach($item->id);
            $status = 'liked';
        }
        return response()->json([
            'status' => $status,
            'count' => $item->favoritedBy()->count(),
        ]);
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('sell', compact('categories'));
    }

    public function store(ExhibitionRequest $request)
    {
        $path = $request->file('image')->store('items', 'public');

        $item = Item::create([
            'user_id' => Auth::id(),
            'image_path' => $path,
            'condition' => $request->condition,
            'name' => $request->name,
            'brand_name' => $request->brand_name ?? '',
            'item_description' => $request->item_description,
            'price' => $request->price,
        ]);

        if ($request->has('categories')) {
            $item->categories()->sync($request->categories);
                }

                return redirect()->route('home');
    }

    public function storeComment(CommentRequest $request, Item $item)
    {
        $item->comments()->create([
            'user_id' => Auth::id(),
            'comment' => $request->comment,
        ]);

        return redirect()->route('item.show', $item->id);
    }
}
