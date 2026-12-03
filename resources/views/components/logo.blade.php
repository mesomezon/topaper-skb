@props([
    'tone' => 'dark',
])

@php
    $ink = $tone === 'light' ? '#223a70' : '#ffffff';
    $stroke = $tone === 'light' ? '#223a70' : 'none';
@endphp

<svg
    {{ $attributes->merge(['class' => 'block']) }}
    style="width:100%;max-width:220px;height:auto"
    viewBox="0 0 220 55"
    role="img"
    aria-label="{{ config('app.name') }}"
>
    <path
        fill="#ffffff"
        stroke="{{ $stroke }}"
        stroke-width="1.5"
        d="M8 10h18l10 10v22a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V14a4 4 0 0 1 4-4z"
    />
    <path fill="#6fd3e3" d="M26 10v7a3 3 0 0 0 3 3h7z" />
    <path
        stroke="#8ed4a4"
        stroke-width="2.2"
        stroke-linecap="round"
        d="M12 28h16M12 34h10"
    />
    <text
        x="48"
        y="28"
        fill="{{ $ink }}"
        dominant-baseline="central"
        font-family="Instrument Sans, ui-sans-serif, system-ui, sans-serif"
        font-size="22"
        font-weight="600"
        letter-spacing="-0.04em"
    >topaper</text>
</svg>
