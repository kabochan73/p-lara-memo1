@extends('layouts.app')

@section('title', 'メモ詳細・編集')

@section('content')
    <main class="mx-auto max-w-2xl px-6 py-10">
        <h1 class="mb-6 text-2xl font-bold">メモ詳細・編集</h1>

        <form method="POST" action="{{ route('notes.update', $note) }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6">
            @csrf
            @method('PATCH')
            <x-note-fields :note="$note" :categories="$categories" />

            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('notes.index') }}" class="text-sm text-blue-800 underline">一覧へ戻る</a>
                <button class="rounded-md bg-blue-700 px-5 py-2 font-semibold text-white hover:bg-blue-800">保存</button>
            </div>
        </form>

        <div class="mt-8 border-t border-slate-200 pt-5">
            <button type="button" command="show-modal" commandfor="delete-note" class="rounded-md px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">
                メモを削除
            </button>
        </div>

        <dialog id="delete-note" aria-labelledby="delete-note-title" class="m-auto w-full max-w-sm rounded-xl bg-white p-6 shadow-xl backdrop:bg-slate-900/40">
            <h2 id="delete-note-title" class="text-lg font-bold">メモを削除しますか？</h2>
            <p class="mt-2 text-sm text-slate-600">このメモを完全に削除します。</p>
            <form method="POST" action="{{ route('notes.destroy', $note) }}" class="mt-6 flex justify-end gap-3">
                @csrf
                @method('DELETE')
                <button type="button" command="close" commandfor="delete-note" autofocus class="rounded-md border border-slate-300 px-4 py-2 text-sm">
                    キャンセル
                </button>
                <button type="submit" class="rounded-md bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
                    削除する
                </button>
            </form>
        </dialog>
    </main>
@endsection
