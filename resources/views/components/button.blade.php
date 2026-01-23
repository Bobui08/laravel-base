{{-- Button Component --}}
@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'href' => null
])

@php
    $baseClasses = 'btn';
    $variantClass = "btn-{$variant}";
    $sizeClass = $size !== 'md' ? "btn-{$size}" : '';
    $classes = trim("{$baseClasses} {$variantClass} {$sizeClass}");
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
