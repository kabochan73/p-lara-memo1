@props(['categories', 'filter'])

<aside class="flex w-56 shrink-0 flex-col border-r border-slate-200 bg-white p-5">
    <p class="font-semibold text-blue-800">quick memo</p>
    <a href="{{ route('notes.create') }}" class="mt-6 rounded-md bg-blue-700 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-blue-800">
        ＋ メモを作成
    </a>

    <details class="mt-2" @if ($errors->categoryCreation->any()) open @endif>
        <summary class="cursor-pointer list-none rounded-md border border-blue-700 px-3 py-2 text-center text-sm font-semibold text-blue-800 hover:bg-blue-50">
            ＋ カテゴリー作成
        </summary>
        <form method="POST" action="{{ route('categories.store') }}" class="mt-3 space-y-2">
            @csrf
            <label for="category-name" class="block text-sm font-medium">カテゴリー名</label>
            <input id="category-name" name="name" value="{{ $errors->categoryCreation->has('name') ? old('name') : '' }}" maxlength="30" required
                class="w-full rounded-md border border-slate-400 px-2 py-1.5 text-sm"
                @error('name', 'categoryCreation') aria-invalid="true" aria-describedby="category-name-error" @enderror>
            @error('name', 'categoryCreation')
                <p id="category-name-error" class="text-sm text-red-700">{{ $message }}</p>
            @enderror
            <button type="submit" class="rounded-md bg-blue-700 px-3 py-1.5 text-sm font-semibold text-white hover:bg-blue-800">作成</button>
        </form>
    </details>

    <section class="my-6" aria-labelledby="category-heading">
        <h2 id="category-heading" class="mb-2 text-sm font-semibold">カテゴリー</h2>
        <ul class="space-y-1 text-sm">
            <li><x-categories.filter-link :active="$filter === null">すべて</x-categories.filter-link></li>
            <li><x-categories.filter-link filter="uncategorized" :active="$filter === 'uncategorized'">未分類</x-categories.filter-link></li>
            @foreach ($categories as $category)
                <x-categories.row :category="$category" :active="$filter === (string) $category->id" />
            @endforeach
        </ul>
    </section>

    <form method="POST" action="{{ route('logout') }}" class="mt-auto">
        @csrf
        <button class="text-sm font-medium text-blue-800 hover:underline">ログアウト</button>
    </form>
</aside>
