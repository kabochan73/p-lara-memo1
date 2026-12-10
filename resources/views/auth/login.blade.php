@extends('layouts.auth')

@section('title', 'ログイン')

@section('form')
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <x-auth.field name="email" label="メールアドレス" type="email" autocomplete="email" />
        <x-auth.field name="password" label="パスワード" type="password" autocomplete="current-password" />
        <button class="w-full rounded-md bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800">
            ログイン
        </button>
    </form>

    <a href="{{ route('register') }}" class="mt-4 inline-block text-sm text-blue-800 underline">アカウント登録へ</a>
@endsection
