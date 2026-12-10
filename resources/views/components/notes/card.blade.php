@props(['note'])

<a href="{{ route('notes.edit', $note) }}" class="block min-w-0 rounded-xl border border-slate-200 bg-white p-5 hover:border-blue-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">
    <h2 class="wrap-break-word text-lg font-bold">{{ $note->title }}</h2>

    @if (filled($note->body))
        <p class="mt-2 whitespace-pre-line wrap-break-word text-sm text-slate-700">{{ mb_strlen($note->body) > 100 ? mb_substr($note->body, 0, 100).'…' : $note->body }}</p>
    @endif

    <span class="mt-3 inline-block rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700">
        {{ $note->category?->name ?? '未分類' }}
    </span>
</a>
