@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/mypage.css') }}">
@endsection

@section('content')
<div class="mypage-content">
    <div class="profile-header">
        <div class="profile-header_image">
            <img src="{{ Auth::user()->profile_image_url ?? '' }}" class="{{ Auth::user()->profile_image_url ? '' : 'empty-circle' }}" >
        </div>
        <div class="profile-header_info">
            <h2 class="user-name">{{ Auth::user()->name }}</h2>
            <a href="{{ route('profile.edit') }}">プロフィールを編集</a>
        </div>
    </div>
    <div class="tab-link">
        <ul class="tabs">
            <li class="{{ $activeTab === 'sell' ? 'active' : '' }}">
                <a href="{{ route('mypage', ['page' => 'sell']) }}">出品した商品</a>
            </li>
            <li class="{{ $activeTab === 'buy' ? 'active' : '' }}">
                <a href="{{ route('mypage', ['page' => 'buy']) }}">購入した商品</a>
            </li>
        </ul>
        <div class="border"></div>

        <div class="tab-content">
            @if($activeTab === 'sell')
                @foreach($sellItems as $item)
                    <div class="item-card">
                        <a href="{{ route('item.show', ['item' => $item->id]) }}">
                            <img src="{{ $item->image_url ?? asset('images/default_item.png') }}" alt="{{ $item->name }}">
                            <p>{{ $item->name }}</p>
                        </a>
                    </div>
                @endforeach
            @elseif($activeTab === 'buy')
                @foreach($buyItems as $item)
                    <div class="item-card">
                        <a href="{{ route('item.show', ['item' => $item->id]) }}">
                            <img src="{{ $item->image_url ?? asset('images/default_item.png') }}" alt="{{ $item->name }}">
                            <p>{{ $item->name }}</p>
                        </a>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection

