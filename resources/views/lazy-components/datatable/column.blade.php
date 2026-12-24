@props([
    'data' => null,
    'name' => null,
    'label' => null,
    'align' => null,
    'orderable' => true,
    'searchable' => true,
    'control' => null,
    'hideable' => true,
    'visible' => true,
    'width' => null,
    'fixed' => null,
])

@php
    $resolvedName = $name ?? $data;
    $resolvedLabel = $label ?? ($data !== null ? \Illuminate\Support\Str::headline($data) : ($resolvedName !== null ? \Illuminate\Support\Str::headline($resolvedName) : ''));

    $colConfig = [
        'data' => $data,
        'name' => $resolvedName,
        'orderable' => (bool) $orderable,
        'searchable' => (bool) $searchable,
        'hideable' => (bool) $hideable,
        'visible' => (bool) $visible,
    ];

    if ($control !== null) {
        $colConfig['control'] = $control;
    }
    if ($align !== null) {
        $colConfig['align'] = $align;
    }
    if ($width !== null) {
        $colConfig['width'] = $width;
    }

    $resolvedFixed = match ($fixed) {
        'left', 'start' => 'left',
        'right', 'end' => 'right',
        default => null,
    };
    if ($resolvedFixed !== null) {
        $colConfig['fixed'] = $resolvedFixed;
    }

    $hasSlot = trim($slot->toHtml()) !== '';
@endphp

<th
    data-dt-col-config='@json($colConfig)'
    @if ($align) data-align="{{ $align }}" @endif
    @if (! $searchable) data-searchable="false" @endif
    @if (! $orderable) data-orderable="false" @endif
    @if (! $hideable) data-hideable="false" @endif
    @if ($width) data-width="{{ $width }}" @endif
    @if ($resolvedFixed) data-fixed="{{ $resolvedFixed }}" @endif
    {{ $attributes }}
>{{ $resolvedLabel }}@if ($hasSlot)<template data-dt-col-template>{{ $slot }}</template>@endif</th>
