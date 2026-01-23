{{-- Badge Component --}}
@props(['variant' => 'primary'])

<span {{ $attributes->merge(['class' => "badge bg-{$variant}"]) }}>
    {{ $slot }}
</span>
