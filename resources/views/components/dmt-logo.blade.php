@props([
    'variant' => 'dark',
    'showSubtitle' => true,
    'size' => 'md',
])

@php
    $textColor = $variant === 'light' ? 'text-white' : 'text-dmt-navy';
    $subColor = $variant === 'light' ? 'text-sky-200' : 'text-dmt-blue';
    $svgHeight = match ($size) {
        'lg' => 'h-12 w-auto',
        'sm' => 'h-7 w-auto',
        default => 'h-9 w-auto',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <svg viewBox="0 0 180 68" fill="none" xmlns="http://www.w3.org/2000/svg" class="{{ $svgHeight }} shrink-0" aria-hidden="true">
        <!-- Dynamic red curved arrow swooshing over DMT -->
        <path
            d="M22 25C55 7 104 4 146 13"
            stroke="#DC2626"
            stroke-width="6.5"
            stroke-linecap="round"
        />
        <path
            d="M137 4L165 15L140 28L145 16L137 4Z"
            fill="#DC2626"
        />
        <!-- Bold italic DMT wordmark -->
        <text
            x="10"
            y="57"
            fill="{{ $variant === 'light' ? '#FFFFFF' : '#0B3A8F' }}"
            font-family="Plus Jakarta Sans, Arial, sans-serif"
            font-weight="900"
            font-style="italic"
            font-size="44"
            letter-spacing="-2"
        >DMT</text>
    </svg>

    @if ($showSubtitle)
        <div class="leading-tight">
            <div class="text-sm font-extrabold tracking-wide uppercase {{ $textColor }}">
                CV. Daffin Mandiri Trans
            </div>
            <div class="text-[11px] font-bold tracking-[0.18em] uppercase {{ $subColor }}">
                Travel Executive
            </div>
        </div>
    @endif
</div>
