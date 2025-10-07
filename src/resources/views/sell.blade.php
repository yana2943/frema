@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/sell.css') }}">
@endsection

@section('content')
<div class="sell-form">
    <h2>商品の出品</h2>
    <form action="{{ route('item.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <section class="sell-section">
            <div class="form__group">
                <div class="form__group-title">
                    <label for="image">商品の画像</label>
                </div>
                <div class="select-image">
                    <div class="image-preview" id="image-preview">
                        <img src=""  id="previewImg" style="display: none;">
                    </div>
                    <div class="select-bottom">
                        <label for="image" class="custom-file-label">画像を選択する</label>
                        <input type="file" name="image" id="image" accept="image/*" hidden>
                    </div>
                </div>
                <div class="form__error">
                    @error('image')
                        {{ $message }}
                    @enderror
                </div>
            </div>
        </section>
        <section class="sell-detail">
            <div class="section-title">
                <h3>商品の詳細</h3>
            </div>
            <div class="border"></div>
            <div class="form__group">
                <div class="form__group-title">
                    <label>カテゴリー</label>
                </div>
                <div class="category-list">
                    @foreach($categories as $category)
                        <input type="checkbox" name="categories[]" id="category-{{ $category->id }}" value="{{ $category->id }}" hidden>
                        <label for="category-{{ $category->id }}" class="category-option">
                            {{ $category->name }}
                        </label>
                    @endforeach
                </div>
                <div class="form__error">
                    @error('categories')
                    {{ $message }}
                    @enderror
                </div>
            </div>
            <div class="form__group">
                <div class="form__group-title">
                    <label for="condition">商品の状態</label>
                </div>
                <div class="condition-select">
                    <select name="condition" id="condition" class="custom-select">
                        <option value="" disabled selected hidden>選択してください</option>
                        <option value="良好">良好</option>
                        <option value="目立った傷や汚れなし">目立った傷や汚れなし</option>
                        <option value="やや傷や汚れあり">やや傷や汚れあり</option>
                        <option value="状態が悪い">状態が悪い</option>
                    </select>
                </div>
                <div class="form__error">
                    @error('condition')
                    {{ $message }}
                    @enderror
                </div>
            </div>
        </section>
        <section class="sell-other">
            <div class="section-title">
                <h3>商品名と説明</h3>
            </div>
            <div class="border"></div>
            <div class="form__group">
                <div class="form__group-title">
                    <label for="name">商品名</label>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <input type="text" name="name" id="name" value="{{ old('name') }}">
                    </div>
                </div>
                <div class="form__error">
                    @error('name')
                    {{ $message }}
                    @enderror
                </div>
            </div>
            <div class="form__group">
                <div class="form__group-title">
                    <label for="brand_name">ブランド名</label>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <input type="text" name="brand_name" id="brand_name" value="{{ old('brand_name') }}">
                    </div>
                </div>
                <div class="form__error">
                    @error('brand_name')
                    {{ $message }}
                    @enderror
                </div>
            </div>
            <div class="form__group">
                <div class="form__group-title">
                    <label for="item_description">商品の説明</label>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <textarea name="item_description" id="item_description" rows="5">{{ old('item_description') }}</textarea>
                    </div>
                </div>
                <div class="form__error">
                    @error('item_description')
                    {{ $message }}
                    @enderror
                </div>
            </div>
            <div class="form__group">
                <div class="form__group-title">
                    <label for="price">販売価格</label>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text price-input">
                        <input type="number" name="price" id="price" value="{{ old('price') }}" min="1">
                    </div>
                </div>
                <div class="form__error">
                    @error('price')
                    {{ $message }}
                    @enderror
                </div>
            </div>
        </section>
        <div class="form__button">
            <button class="form__button-submit" type="submit">出品する</button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('image').addEventListener('change', function(event){
    const file = event.target.files[0];
    const previewImg = document.getElementById('previewImg');

    if(file){
        previewImg.src = URL.createObjectURL(file);
        previewImg.style.display = 'block';
    } else {
        previewImg.src = '';
        previewImg.style.display = 'none';
    }
});
</script>
@endsection