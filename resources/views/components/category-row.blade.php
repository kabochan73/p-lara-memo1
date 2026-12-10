@props(['category', 'active'])

@php
    $errorBag = 'categoryRename'.$category->id;
    $inputId = 'category-name-'.$category->id;
    $hasError = $errors->getBag($errorBag)->has('name');
@endphp

<li class="relative rounded-md">
    <x-category-filter-link :filter="$category->id" :active="$active" class="pr-10">
        {{ $category->name }}
    </x-category-filter-link>
    <details @if ($hasError) open @endif>
        <summary aria-label="{{ $category->name }}の名前を変更"
            class="absolute right-1 top-1 grid size-7 cursor-pointer list-none place-items-center rounded-md text-slate-600 hover:bg-blue-50 hover:text-blue-800">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                <path d="m14 6 4 4M4 20l4.5-1 11-11a2.8 2.8 0 0 0-4-4l-11 11L4 20Z" />
            </svg>
        </summary>
        <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-2 px-3 py-2">
            @csrf
            @method('PATCH')
            <label for="{{ $inputId }}" class="block font-medium">カテゴリー名</label>
            <input id="{{ $inputId }}" name="name" value="{{ $hasError ? old('name') : $category->name }}"
                maxlength="30" required class="w-full rounded-md border border-slate-400 px-2 py-1.5"
                @if ($hasError) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @endif>
            @error('name', $errorBag)
                <p id="{{ $inputId }}-error" class="text-red-700">{{ $message }}</p>
            @enderror
            <button type="submit" class="rounded-md bg-blue-700 px-3 py-1.5 font-semibold text-white hover:bg-blue-800">保存</button>
        </form>
    </details>
</li>
