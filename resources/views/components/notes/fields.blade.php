@props(['categories', 'note' => null])

@php
    $categoryId = old('category_id', $note?->category_id);
    $categoryId = is_scalar($categoryId) ? (string) $categoryId : '';
@endphp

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

<div>
    <label for="category_id" class="block text-sm font-medium">カテゴリー（任意）</label>
    <select id="category_id" name="category_id"
        class="mt-1 w-full rounded-md border border-slate-400 px-3 py-2"
        @error('category_id') aria-invalid="true" aria-describedby="category-error" @enderror>
        <option value="">未分類</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected($categoryId === (string) $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    @error('category_id')
        <p id="category-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
