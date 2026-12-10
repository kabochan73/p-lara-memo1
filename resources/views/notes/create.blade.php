@extends('layouts.app')

@section('title', 'メモを作成')

@section('content')
    <main class="mx-auto max-w-2xl px-6 py-10">
        <h1 class="mb-6 text-2xl font-bold">メモを作成</h1>

        <form method="POST" action="{{ route('notes.store') }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6">
            @csrf
            <x-notes.fields :categories="$categories" />

            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('notes.index') }}" class="text-sm text-blue-800 underline">一覧へ戻る</a>
                <button class="rounded-md bg-blue-700 px-5 py-2 font-semibold text-white hover:bg-blue-800">保存</button>
            </div>
        </form>
    </main>
@endsection
