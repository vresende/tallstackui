@php
    $personalize = $classes();
@endphp

<x-dynamic-component :component="TallStackUi::prefix('wrapper.input')" :$id :$property :$error :$label :$hint :$invalidate class="flex">
    <div class="relative flex w-full">
        @if ($side === 'left')
            {{ $selector }}
        @endif
        <div class="{{ $personalize['input.wrapper'] }}">
            @if ($prefix instanceof \Illuminate\View\ComponentSlot)
                <div {{ $prefix->attributes->merge(['class' => $personalize['input.slot']]) }}>
                    {{ $prefix }}
                </div>
            @elseif (is_string($prefix))
                <div class="absolute left-0 pl-8">
                    <span @class(['ml-2 mr-1 mt-2', 'absolute', $personalize['input.slot'], $personalize['error'] => $error])>{{ $prefix }}</span>
                </div>
            @endif
            <input @if ($id) id="{{ $id }}" @endif
            type="{{ $attributes->get('type', 'text') }}"
                   x-ref="{{ $attributes->get('x-ref', 'input') }}"
                    {{ $attributes->class([
                         'pl-8' => $prefix !== null,
                         'pr-12' => $suffix !== null,
                         $personalize['input.base'],
                         $personalize['input.color.base'],
                         $personalize['input.color.background'],
                         $personalize['input.round.left'] => $side === 'left',
                         $personalize['input.round.right'] => $side === 'right'
                    ]) }}>
            @if ($suffix instanceof \Illuminate\View\ComponentSlot)
                <div {{ $suffix->attributes->merge(['class' => $personalize['input.slot']]) }}>
                    {{ $suffix }}
                </div>
            @elseif (is_string($suffix))
                <div class="absolute right-0 pr-8">
                    <span @class(['ml-1 mr-2 mt-2', 'absolute right-0', $personalize['input.slot'], $personalize['error'] => $error])>{{ $suffix }}</span>
                </div>
            @endif
        </div>
        @if ($side === 'right')
            {{ $selector }}
        @endif
    </div>
</x-dynamic-component>
