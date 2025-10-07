@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/item.css') }}">
@endsection

@section('content')
<div class="item-detail">
    <div class="item-detail__left">
        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="item-detail__image">
    </div>
    <div class="item-detail__right">
        <h2 class="item-detail__name">{{ $item->name }}</h2>
        <p class="item-detail_brand">{{ $item->brand_name }}</p>
        <p class="item-detail__price">¥<span class="price-number">{{ number_format($item->price) }}</span> （税込）</p>
        <div class="icon-count">
            <div class="item-evaluation">
                @auth
                <button
                    id="like-button"
                    data-id="{{ $item->id }}"
                    class="like-button"
                >
                    <span class="like-star">
                        @if(Auth::check() && Auth::user()->favorites->contains($item->id))
                            ⭐
                        @else
                            ☆
                        @endif
                    </span>
                    <span class="like-count">{{ $item->favoritedBy()->count() }}</span>
                </button>
                @endauth
                <div class="comment-summary">
                    <img src="{{ asset('images/comment.svg') }}" alt="コメント" class="comment-icon">
                <span id="comment-count">{{ $item->comments->count() }}</span>
                </div>
            </div>
        </div>
        <div class="item-purchase">
            <a href="{{ route('purchase.create', $item->id) }}" class="item-purchase__button">
                購入手続きへ
            </a>
        </div>
        <div class="item-description">
            <h2>商品説明</h2>
        </div>
        <p class="item-detail__description">{{ $item->item_description }}</p>
        <div class="item-information__title">
            <h2>商品の情報</h2>
        </div>
        <div class="item-information">
            <dl>
                <dt>カテゴリー</dt>
                <dd>
                    @foreach($item->categories as $category)
                        <span class="category-tag">{{ $category->name }}</span>
                    @endforeach
                </dd>
                <dt>商品の状態</dt>
                <dd>{{ $item->condition }}</dd>
            </dl>
        </div>
        <div class="comment-area">
            <h2>コメント（{{ $item->comments->count() }}）</h2>
        </div>
        <div id="comment-list" class="comment-list">
            @foreach($item->comments as $comment)
                <div class="comment">
                    <div class="comment-user">
                        <img src="{{ $comment->user->profile->profile_image? asset('storage/' . $comment->user->profile->profile_image)
                            : asset('images/default-profile.png') }}" alt="{{ $comment->user->name }}" class="comment-user__image">
                        <strong class="comment-user__name">{{ $comment->user->name }}</strong>
                    </div>
                    <div class="comment-body">
                        <p>{{ $comment->comment }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="comment-title">
            <h3>商品へのコメント</h3>
        </div>
        @auth
        <form id="comment-form" action="{{ route('item.comment', $item->id) }}" method="POST">
        @csrf
            <div class="form-body">
                <textarea id="comment-input" name="comment">{{ old('comment') }}</textarea>
            </div>
            <div class="form__error">
                @error('comment')
                    {{ $message }}
                @enderror
            </div>
            <div class="comment-submit">
                <button type="submit" class="comment-submit__button">コメントを送信する</button>
            </div>
        </form>
        @endauth
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const likeButton = document.getElementById('like-button');
        if (likeButton) {
            likeButton.addEventListener('click', async () => {
                const itemId = likeButton.dataset.id;
                try {
                    const response = await fetch(`/item/${itemId}/favorite`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({})
                    });
                    const data = await response.json();
                    const star = likeButton.querySelector('.like-star');
                    const count = likeButton.querySelector('.like-count');

                    star.textContent = (data.status === 'liked') ? '⭐' : '☆';
                    count.textContent = data.count;

                } catch (error) {
                    console.error('Error:', error);
                }
            });
        }
    });
</script>
@endsection