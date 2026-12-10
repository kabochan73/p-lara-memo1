@props(['id', 'action', 'title'])

<dialog id="{{ $id }}" aria-labelledby="{{ $id }}-title" aria-describedby="{{ $id }}-description"
    class="m-auto w-full max-w-sm rounded-xl bg-white p-6 shadow-xl backdrop:bg-slate-900/40">
    <h2 id="{{ $id }}-title" class="wrap-break-word text-lg font-bold">{{ $title }}</h2>
    <p id="{{ $id }}-description" class="mt-2 text-sm text-slate-600">{{ $slot }}</p>
    <form method="POST" action="{{ $action }}" class="mt-6 flex justify-end gap-3">
        @csrf
        @method('DELETE')
        <button type="button" command="close" commandfor="{{ $id }}" autofocus class="rounded-md border border-slate-300 px-4 py-2 text-sm">
            キャンセル
        </button>
        <button type="submit" class="rounded-md bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
            削除する
        </button>
    </form>
</dialog>
