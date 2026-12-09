@props(['note' => null])

<div>
    <label for="title" class="block text-sm font-medium">タイトル（必須）</label>
    <input
        id="title"
        name="title"
        type="text"
        value="{{ old('title', $note?->title) }}"
        maxlength="100"
        required
        class="mt-1 w-full rounded-md border border-slate-400 px-3 py-2"
        @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
    >
    @error('title')
        <p id="title-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="body" class="block text-sm font-medium">本文（任意）</label>
    <textarea
        id="body"
        name="body"
        rows="8"
        maxlength="5000"
        class="mt-1 w-full rounded-md border border-slate-400 px-3 py-2"
        @error('body') aria-invalid="true" aria-describedby="body-error" @enderror
    >{{ old('body', $note?->body) }}</textarea>
    @error('body')
        <p id="body-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
