@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
@endsection

@section('content')
<div class="thanks">
    <p class="thanks__message">
        お問い合わせありがとうございました
    </p>

    <a href="{{ route('contact.index') }}" class="thanks__button">
        HOME
    </a>

    <p class="thanks__bg">
        Thank you
    </p>
</div>
@endsection
