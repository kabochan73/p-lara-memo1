@extends('layouts.app')

@section('title', 'メモ一覧')

@section('content')
    <div class="flex min-h-screen">
        <aside class="flex w-56 flex-col border-r border-slate-200 bg-white p-5">
            <p class="font-semibold text-blue-800">quick memo</p>
            <a href="{{ route('notes.create') }}" class="mt-6 rounded-md bg-blue-700 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-blue-800">
                ＋ メモを作成
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button class="text-sm font-medium text-blue-800 hover:underline">ログアウト</button>
            </form>
        </aside>
        <main class="min-w-0 flex-1 p-8">
            <h1 class="mb-6 text-2xl font-bold">メモ一覧</h1>
            @if (session('status'))
                <p role="status" class="mb-4 rounded-md bg-blue-50 px-4 py-2 text-sm text-blue-900">{{ session('status') }}</p>
            @endif
            @if ($notes->isEmpty())
                <p class="text-slate-600">まだメモがありません</p>
            @else
                <div class="grid gap-4 lg:grid-cols-2">
                    @foreach ($notes as $note)
                        <x-note-card :note="$note" />
                    @endforeach
                </div>
            @endif
        </main>
    </div>
@endsection
