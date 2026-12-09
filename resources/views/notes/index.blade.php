@extends('layouts.app')

@section('title', 'メモ一覧')

@section('content')
    <div class="flex min-h-screen">
        <aside class="flex w-56 flex-col border-r border-slate-200 bg-white p-5">
            <p class="font-semibold text-blue-800">quick memo</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button class="text-sm font-medium text-blue-800 hover:underline">ログアウト</button>
            </form>
        </aside>
        <main class="p-8">
            <h1 class="text-2xl font-bold">メモ一覧</h1>
        </main>
    </div>
@endsection
