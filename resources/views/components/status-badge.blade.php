@props(['status'])

@php
    $labels = [
        'open' => 'Aberta',
        'in_progress' => 'Em andamento',
        'completed' => 'Concluída',
    ];
@endphp

<span {{ $attributes->class(['tf-status', 'tf-status-'.$status]) }}>{{ $labels[$status] }}</span>
