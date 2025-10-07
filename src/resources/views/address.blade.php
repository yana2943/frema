@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/address.css') }}">
@endsection

@section('content')
<div class="address-edit__content">
    <div class="address-edit__title">
        <h2>住所の変更</h2>
    </div>
    <form action="{{ route('address.update') }}" method="post">
        @csrf
        <input type="hidden" name="item_id" value="{{ session('last_item_id') }}">

        <div class="address-edit__form">
            <div class="form__group">
                <div class="from__group-title">
                    <label>郵便番号</label>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <input type="text" name="postal_code" value="{{ old('postal_code', $profile->postal_code) }}">
                    </div>
                </div>
                <div class="form__error">
                    @error('postal_code')
                        {{ $message }}
                    @enderror
                </div>
            </div>
            <div class="form__group">
                <div class="from__group-title">
                    <label>住所</label>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <input type="text" name="address" value="{{ old('address', $profile->address) }}">
                    </div>
                </div>
                <div class="form__error">
                    @error('address')
                        {{ $message }}
                    @enderror
                </div>
            </div>
            <div class="form__group">
                <div class="from__group-title">
                    <label>建物</label>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <input type="text" name="building" value="{{ old('building', $profile->building) }}">
                    </div>
                </div>
            </div>
            <div class="form__button">
                <button type="submit" class="form__button-submit">更新する</button>
            </div>
        </div>
    </form>
</div>
@endsection
