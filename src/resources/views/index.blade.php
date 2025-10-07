@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="content-tab">
    <ul class="nav-tabs">
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'all' ? 'active' : '' }}" href="{{ route('home', ['tab' => 'all', 'name' => request('name')]) }}">おすすめ</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'mylist' ? 'active' : '' }}" href="{{ route('home', ['tab' => 'mylist', 'name' => request('name')]) }}">マイリスト</a>
        </li>
    </ul>
</div>
<div class="border"></div>

<div class="item-list">
    @forelse ($items as $item)
        <div class="item-card">
            <a href="{{ route('item.show', ['item' => $item->id]) }}">
                <div class="item-image-wrapper">
                    <img src="{{ $item->image_path ? asset('storage/' . $item->image_path) : asset('images/default_item.png') }}" alt="{{ $item->name }}">
                    @if($item->isSold())
                        <div class="sold-label">Sold</div>
                    @endif
                </div>
                <p>{{ $item->name }}</p>
            </a>
        </div>
    @empty
        <p></p>
    @endforelse
</div>
@endsection