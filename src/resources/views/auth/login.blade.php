@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('content')
<div class="login-wrapper">
    <h2 class="login-title">Login</h2>

    <div class="login-card">
        <form class=form action="/login" method="post">
            @csrf
            <ul class=header-nav>
                @if (Auth::check())
                <li class=header-nav__item>
                    <form action="/logout" method=post>
                        @csrf
                        <button class=header-nav__button>logout</button>
                    </form>
                </li>
                @endif
            </ul>
            <div class="login-group">
                <label>メールアドレス</label>
                <input type="email" placeholder="例：test@example.com">
            </div>

            <div class="login-group">
                <label>パスワード</label>
                <input type="password" placeholder="例：password">
            </div>

            <button type="submit" class="login-button">ログイン</button>
        </form>
    </div>
</div>
@endsection
