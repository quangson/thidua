@props(['color' => 'gray'])

@php
$colors = [
    'gray' => 'badge-secondary',
    'green' => 'badge-success',
    'red' => 'badge-danger',
    'amber' => 'badge-warning',
    'indigo' => 'badge-info',
];
$class = $colors[$color] ?? $colors['gray'];
@endphp

<span {{ $attributes->merge(['class' => "badge {$class}"]) }}>
    {{ $slot }}
</span>
