@props(['filter' => null, 'active'])

<a href="{{ route('notes.index', ['category' => $filter]) }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'block wrap-break-word rounded-md px-3 py-2 focus-visible:outline-2 focus-visible:outline-blue-700',
        'bg-blue-100 font-semibold text-blue-900' => $active,
        'hover:bg-blue-50' => ! $active,
    ]) }}>
    {{ $slot }}
</a>
