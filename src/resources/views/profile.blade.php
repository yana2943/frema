@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endsection

@section('content')
<div class="profile-setting">
    <h2>プロフィール設定</h2>

    <form action="{{ route('profile.storeOrUpdate')  }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="profile-image-content">
            <div class="profile-image-preview">
                @if($profile->profile_image)
                    <img id="profile-image-preview" src="{{ asset('storage/' . $profile->profile_image) }}" >
                @else
                    <div class="empty-circle"></div>
                @endif
            </div>
            <div class="profile_image-button">
                <label for="profile_image" class="custom-file-label">画像を選択する</label>
                <input type="file" name="profile_image" id="profile_image" accept="image/jpeg,image/png" hidden>
            </div>
            <div class="form__error">
                    @error('image')
                        {{ $message }}
                    @enderror
            </div>
        </div>
        <div class="form__group">
            <div class="form__label--item">
                <label for="name">ユーザー名</label>
            </div>
            <div class="form__input--text">
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}">
            </div>
        </div>
        <div class="form__error">
                    @error('name')
                        {{ $message }}
                    @enderror
        </div>
        <div class="form__group">
            <div class="form__label--item">
                <label for="postal_code">郵便番号</label>
            </div>
            <div class="form__input--text">
                <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $profile->postal_code) }}">
            </div>
        </div>
        <div class="form__error">
                    @error('postal_code')
                        {{ $message }}
                    @enderror
        </div>
        <div class="form__group">
            <div class="form__label--item">
                <label for="address">住所</label>
            </div>
            <div class="form__input--text">
                <input type="text" name="address" id="address" value="{{ old('address', $profile->address) }}">
            </div>
        </div>
        <div class="form__error">
                    @error('address')
                        {{ $message }}
                    @enderror
        </div>
        <div class="form__group">
            <div class="form__label--item">
                <label for="building">建物</label>
            </div>
            <div class="form__input--text">
                <input type="text" name="building" id="building" value="{{ old('building', $profile->building) }}">
            </div>
        </div>
        <div class="form__button">
            <button class="form__button-submit" type="submit">更新する</button>
        </div>
    </form>
</div>

<script>
document.getElementById('profile_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(event) {
        const preview = document.getElementById('profile-image-preview');

        // 既存の灰色丸（empty-circle）があれば削除
        if (preview.classList.contains('empty-circle')) {
            preview.classList.remove('empty-circle');
        }

        preview.src = event.target.result;
        preview.style.display = 'block';
    }
    reader.readAsDataURL(file);
});
</script>
@endsection
