@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/purchase.css') }}">
@endsection

@section('content')
<form action="{{ route('purchase.store', ['item' => $item->id]) }}" method="POST">
    @csrf
    <div class="content">
        <div class="left-content">
            <div class="content-first">
                <div class="item-image">
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
                </div>
                <div class="item-info">
                    <h2 class="item-name">{{ $item->name }}</h2>
                    <p class="price">¥<span class="price-number">{{ number_format($item->price) }}</span></p>
                </div>
            </div>
            <div class="border"></div>
            <div class="payment-select">
                <h3 class="payment-select_title">支払い方法</h3>
                <select class="custom-select" name="payment_method" id="payment-select">
                    <option value="" disabled selected hidden>選択してください</option>
                    <option value="convenience">コンビニ払い</option>
                    <option value="credit">カード払い</option>
                </select>
                <div class="form__error">
                    @error('payment_method')
                        {{ $message }}
                    @enderror
                </div>
            </div>
            <div class="border"></div>
            <div class="address">
                <div class="address-header">
                    <h3 class="address-title">配達先</h3>
                    <div class="address-change">
                        <a href="{{ route('address.edit') }}">変更する</a>
                    </div>
                </div>
                <p>〒{{ $profile->postal_code }}</p>
                <p>{{ $profile->address }} {{ $profile->building }}</p>
                <input type="hidden" name="profile_id" value="{{ $profile->id }}">
                <div class="form__error">
                    @error('profile_id')
                        {{ $message }}
                    @enderror
                </div>
            </div>
            <div class="border"></div>
        </div>
        <div class="right-content">
            <div class="info-box">
                <p>商品代金　　　　　<span class="price-strong">¥{{ number_format($item->price) }}</span></p>
            </div>
            <div class="info-box">
                <p>支払い方法　　　　<span id="selected-method" class="method-strong">未選択</span></p>
            </div>
            <div class="form__button">
                <button type="submit" class="form__button-submit">購入する</button>
            </div>
        </div>
    </div>
</form>

<script>
const select = document.getElementById('payment-select');
const methodText = document.getElementById('selected-method');

select.addEventListener('change', function() {
    methodText.textContent = this.options[this.selectedIndex].text;
});
</script>
@endsection