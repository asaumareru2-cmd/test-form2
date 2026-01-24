@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="contact">
    <h1 class="contact__logo">FashionablyLate</h1>
    <h2 class="contact__title">Contact</h2>

   <form action="{{ route('contact.confirm') }}" method="POST" class="contact-form">
        @csrf

        <div class="form-group">
    <label class="form-label">お名前 <span class="required">※</span></label>
    <div class="form-input--name">
        <input type="text" name="last_name" placeholder="例）山田" value="{{ old('last_name') }}">
        @error('last_name')
        <p class="form-error">{{ $message }}</p>
        @enderror
        <input type="text" name="first_name" placeholder="例）太郎" value="{{ old('first_name') }}">
         @error('first_name')
        <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>

        <div class="form-group">
            <label class="form-label">性別 <span class="required">※</span></label>
            <div class="form-input--radio">
                <label><input type="radio" name="gender" value="1" {{ old('gender') == '1' ? 'checked' : '' }}> 男性</label>
                <label><input type="radio" name="gender" value="2" {{ old('gender') == '2' ? 'checked' : '' }}> 女性</label>
                <label><input type="radio" name="gender" value="3" {{ old('gender') == '3' ? 'checked' : '' }}> その他</label>
        @error('gender')
        <p class="form-error">{{ $message }}</p>
        @enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">メールアドレス <span class="required">※</span></label>
            <input type="email" name="email" placeholder="例）test@example.com" value="{{ old('email') }}">
        @error('email')
        <p class="form-error">{{ $message }}</p>
        @enderror
        </div>
        <div class="form-group">
            <label class="form-label">電話番号 <span class="required">※</span></label>
            <div class="form-input--tel">
                <input type="text" name="tel1" placeholder="080" value="{{ old('tel1') }}">
                <span>-</span>
                <input type="text" name="tel2" placeholder="1234" value="{{ old('tel2') }}">
                <span>-</span>
                <input type="text" name="tel3" placeholder="5678" value="{{ old('tel3') }}">
              @if ($errors->has('tel1') ||$errors->has('tel2') || $errors->has('tel3'))
        <p class="form-error">
            {{ $errors->first('tel1') ?? $errors->first('tel2') ?? $errors->first('tel3') }}
        </p>
    @endif
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">住所 <span class="required">※</span></label>
            <input type="text" name="address" placeholder="例）東京都渋谷区〇〇" value="{{ old('address') }}">
            @error('address')
        <p class="form-error">{{ $message }}</p>
        @enderror
        </div>
        <div class="form-group">
            <label class="form-label">建物名</label>
            <input type="text" name="building" placeholder="例）〇〇マンション101" value="{{ old('building') }}">
        </div>
        <div class="form-group">
            <label class="form-label">お問い合わせの種類 <span class="required">※</span></label>
            <select name="category_id">
                <option value="">選択してください</option>
                <option value="1" {{ old('category_id') == 1 ? 'selected' : '' }}>商品のお届けについて</option>
                <option value="2" {{ old('category_id') == 2 ? 'selected' : '' }}>商品の交換について</option>
                <option value="4" {{ old('category_id') == 4 ? 'selected' : '' }}>商品トラブル</option>
                <option value="4" {{ old('category_id') == 4 ? 'selected' : '' }}>ショップへのお問い合わせ</option>
                <option value="5" {{ old('category_id') == 5 ? 'selected' : '' }}>その他</option>
            </select>
            @error('category_id')
        <p class="form-error">{{ $message }}</p>
        @enderror
        </div>
        <div class="form-group">
            <label class="form-label">お問い合わせ内容 <span class="required">※</span></label>
            <textarea name="detail" rows="5">{{ old('detail') }}</textarea>
            @error('detail')
        <p class="form-error">{{ $message }}</p>
        @enderror
        </div>

        <div class="form-submit">
            <button type="submit">確認画面</button>
        </div>
    </form>


</div>
@endsection
