@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
<div class="register-wrapper">
    <h2 class="register-title">Register</h2>

    <div class="register-card">
        <form class=form action="/register" method="post">
            @csrf
            <ul class=header-nav>
                @if (Auth::check())
                <li class=header-nav__item>
                    <form action="/login" method=post>
                        @csrf
                        <button class=header-nav__button>login</button>
                    </form>
                </li>
                @endif
            </ul>
            <div class="register-group">
                <label>お名前</label>
                <input type="text" placeholder="例：山田 太郎">
            </div>

            <div class="register-group">
                <label>メールアドレス</label>
                <input type="email" placeholder="例：test@example.com">
            </div>

            <div class="register-group">
                <label>パスワード</label>
                <input type="password" placeholder="例：password">
            </div>

            <button type="submit" class="register-button">登録</button>
        </form>
    </div>
</div>
@endsection
