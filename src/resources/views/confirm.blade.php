@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('content')
<div class="confirm">
    <h1 class="confirm__logo">FashionablyLate</h1>
    <h2 class="confirm__title">Confirm</h2>

    <form action="{{ route('contact.store') }}" method="POST">
        @csrf

        <table class="confirm-table">
            <tr>
                <th>お名前</th>
                <td>{{$inputs['last_name']}}<input type="hidden" name="last_name" value="{{ $inputs['last_name'] }}">{{$inputs['first_name']}}<input type="hidden" name="first_name" value="{{ $inputs['first_name'] }}"></td>
            </tr>

            <tr>
    <th>性別</th>
    <td>
        {{$inputs['gender_label']}}
        <input type="hidden" name="gender" value="{{ $inputs['gender'] }}">
    </td>
</tr>

            <tr>
                <th>メールアドレス</th>
                <td>
                    {{$inputs['email']}}
                    <input type="hidden" name="email" value="{{ $inputs['email'] }}">
                </td>
            </tr>

           <tr>
    <th>電話番号</th>
    <td>
        {{$inputs['tel']}}
        <input type="hidden" name="tel" value="{{ $inputs['tel'] }}">
    </td>
</tr>

            <tr>
                <th>住所</th>
                <td>
                    {{$inputs['address']}}
                <input type="hidden" name="address" value="{{ $inputs['address'] }}">
                </td>
            </tr>

            <tr>
                <th>建物名</th>
                <td>
                    {{$inputs['building']??''}}
                    <input type="hidden" name="building" value="{{ $inputs['building']??'' }}">
                </td>
            </tr>

            <tr>
                <th>お問い合わせの種類</th>
                <td>
                    {{$inputs['category_label']}}
        <input type="hidden" name="category_id" value="{{ $inputs['category_id'] }}">
    </td>
            </tr>

            <tr>
                <th>お問い合わせ内容</th>
                <td>{{ $inputs['detail'] }}
                    <input type="hidden" name="detail" value="{{ $inputs['detail'] }}">
                </td>
            </tr>
        </table>

        <div class="confirm-buttons">
            <button type="submit">送信</button>
        </div>
    </form>
        <a href="{{ route('contact.index') }}" class="confirm-back">修正する</a>

</div>
@endsection
