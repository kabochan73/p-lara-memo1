@extends('layouts.auth')

@section('title', 'アカウント登録')

@section('form')
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <x-auth.field name="email" label="メールアドレス" type="email" autocomplete="email" />
        <x-auth.field name="password" label="パスワード" type="password" autocomplete="new-password" />
        <x-auth.field name="password_confirmation" label="パスワード確認" type="password" autocomplete="new-password" />
        <button class="w-full rounded-md bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800">
            登録
        </button>
    </form>

    <a href="{{ route('login') }}" class="mt-4 inline-block text-sm text-blue-800 underline">ログインへ</a>
@endsection
