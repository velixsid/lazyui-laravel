@props([
    'id' => null,
    'src' => null,
    'serverSide' => false,
    'order' => null,
    'pageLength' => 10,
    'stateSave' => false,
    'rowKey' => 'id',
    'columnControl' => null,
    'density' => 'default',
    'border' => 'horizontal',
    'striped' => false,
    'hoverable' => true,
    'animate' => 'fade',
    'config' => [],
])

@php
    $tableId = $id ?: 'lazy-dt-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(8));
    $hasHeader = isset($header) && trim($header->toHtml()) !== '';
    $hasBulk = isset($bulk) && trim($bulk->toHtml()) !== '';
    $hasFooter = isset($footer) && trim($footer->toHtml()) !== '';
    $resolvedColumnControl = $columnControl === true ? 'top' : ($columnControl ?: null);
    $resolvedAnimate = match (true) {
        $animate === false, $animate === 'none', $animate === 'false' => 'none',
        in_array($animate, ['fade', 'slide', 'slide-x'], true) => $animate,
        default => 'fade',
    };

    $dtConfig = array_filter([
        'ajax' => $src,
        'serverSide' => $src ? (bool) $serverSide : null,
        'order' => $order,
        'pageLength' => (int) $pageLength,
        'stateSave' => (bool) $stateSave,
        'rowKey' => $rowKey,
        'selectable' => $hasBulk ? true : null,
        'columnControl' => $resolvedColumnControl,
    ], static fn (mixed $v): bool => $v !== null);

    $dtConfig = array_merge($dtConfig, $config);
@endphp

<div
    data-density="{{ $density }}"
    data-border="{{ $border }}"
    data-dt-animate="{{ $resolvedAnimate }}"
    @if ($striped) data-striped @endif
    @if ($hoverable) data-hoverable @endif
    {{ $attributes->class(['lazy-datatable lazy-surface relative w-full rounded-2xl bg-card']) }}
>
    @if ($hasBulk)
        <div
            data-dt-bulk-bar
            hidden
            class="overflow-hidden rounded-t-2xl border-b border-subtle/50 bg-elevated/45"
        >
            <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-2.5 text-xs">
                <div class="flex items-center gap-2">
                    <span data-dt-selected-count class="font-medium text-primary">0 selected</span>
                    <x-lazy::button size="xs" variant="ghost" data-dt-clear-selection>
                        Clear
                    </x-lazy::button>
                </div>
                <div data-dt-bulk-actions class="flex flex-wrap items-center gap-2">
                    {{ $bulk }}
                </div>
            </div>
        </div>
    @endif

    @if ($hasHeader)
        <div
            data-dt-header
            {{ $header->attributes->class(['lazy-dt-header flex flex-wrap items-center justify-between gap-3 px-5 py-4']) }}
        >
            {{ $header }}
        </div>
    @endif

    <div class="lazy-dt-skeleton" aria-hidden="true" role="presentation">
        <div class="lazy-dt-skeleton-head flex items-center gap-6">
            <span class="lazy-dt-skeleton-bar h-2.5 w-24 rounded-full"></span>
            <span class="lazy-dt-skeleton-bar h-2.5 w-32 rounded-full"></span>
            <span class="lazy-dt-skeleton-bar hidden h-2.5 w-20 rounded-full sm:block"></span>
            <span class="lazy-dt-skeleton-bar ml-auto hidden h-2.5 w-16 rounded-full md:block"></span>
        </div>
        <div class="lazy-dt-skeleton-body">
            @foreach ([['w-36', 'w-44', 'w-20', 'w-14'], ['w-28', 'w-52', 'w-24', 'w-12'], ['w-40', 'w-36', 'w-16', 'w-16'], ['w-32', 'w-48', 'w-20', 'w-10'], ['w-36', 'w-40', 'w-24', 'w-14']] as $row)
                <div class="lazy-dt-skeleton-row flex items-center gap-6">
                    <span class="lazy-dt-skeleton-bar h-3 {{ $row[0] }} max-w-[35%] rounded-full"></span>
                    <span class="lazy-dt-skeleton-bar h-3 {{ $row[1] }} max-w-[38%] rounded-full opacity-75"></span>
                    <span class="lazy-dt-skeleton-bar hidden h-3 {{ $row[2] }} rounded-full opacity-60 sm:block"></span>
                    <span class="lazy-dt-skeleton-bar ml-auto hidden h-3 {{ $row[3] }} rounded-full opacity-50 md:block"></span>
                </div>
            @endforeach
        </div>
    </div>

    <table
        id="{{ $tableId }}"
        data-lazy-datatable
        data-dt-config='@json($dtConfig)'
        class="display w-full"
    >
        @isset($columns)
            <thead>
                <tr>
                    {{ $columns }}
                </tr>
            </thead>
        @endisset
        {{ $slot }}
    </table>

    @if ($hasFooter)
        <div
            data-dt-footer
            {{ $footer->attributes->class(['lazy-dt-footer flex flex-wrap items-center justify-between gap-3 border-t border-subtle/50 px-5 py-3']) }}
        >
            {{ $footer }}
        </div>
    @endif
</div>
