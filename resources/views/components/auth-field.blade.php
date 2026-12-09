@props(['name', 'label', 'type', 'autocomplete'])

<div>
    <label for="{{ $name }}" class="block text-sm font-medium">{{ $label }}</label>
    <input
        class="mt-1 w-full rounded-md border border-slate-400 px-3 py-2"
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        autocomplete="{{ $autocomplete }}"
        @if ($type === 'email') value="{{ old($name) }}" maxlength="255" @endif
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        required
    >
    @error($name)
        <p id="{{ $name }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
