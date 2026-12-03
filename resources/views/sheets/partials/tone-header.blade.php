<div @class([
    'flex flex-wrap items-center justify-between gap-3 px-4 py-3',
    'bg-[#ABCDFA]' => $definition['key'] === 'reports',
    'bg-[#FAB1AB]' => $definition['key'] === 'directions',
])>
    <h2 class="text-base font-semibold">{{ $title }}</h2>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">{!! $actions !!}</div>
    @endisset
</div>
