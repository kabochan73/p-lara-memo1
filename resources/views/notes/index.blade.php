@extends('layouts.app')

@section('title', 'メモ一覧')

@section('content')
    <div class="flex min-h-screen">
        <x-notes.sidebar :categories="$categories" :filter="$filter" />
        <main class="min-w-0 flex-1 p-8">
            <h1 class="mb-6 text-2xl font-bold">メモ一覧</h1>
            @if (session('status'))
                <p role="status" class="mb-4 rounded-md bg-blue-50 px-4 py-2 text-sm text-blue-900">{{ session('status') }}</p>
            @endif
            @if ($notes->isEmpty())
                <p class="text-slate-600">{{ $filter === null ? 'まだメモがありません' : '条件に合うメモがありません' }}</p>
            @else
                <div class="grid gap-4 lg:grid-cols-2">
                    @foreach ($notes as $note)
                        <x-notes.card :note="$note" />
                    @endforeach
                </div>
            @endif
        </main>
    </div>
@endsection
