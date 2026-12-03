<div class="flex items-center gap-2">
    <span class="whitespace-nowrap">{{ number_format($paginator->total()) }}件</span>
    @if ($paginator->onFirstPage())
        <span class="text-gray-400">前へ</span>
    @else
        <button type="button" wire:click="previousPage" class="underline">前へ</button>
    @endif
    @php
        $pageStart = max(1, $paginator->currentPage() - 2);
        $pageEnd = min($paginator->lastPage(), $paginator->currentPage() + 2);
    @endphp
    @if ($pageStart > 1)
        <button type="button" wire:click="gotoPage(1)" class="underline">1</button>
        @if ($pageStart > 2)
            <span>…</span>
        @endif
    @endif
    @for ($page = $pageStart; $page <= $pageEnd; $page++)
        @if ($page === $paginator->currentPage())
            <span class="font-semibold">{{ $page }}</span>
        @else
            <button type="button" wire:click="gotoPage({{ $page }})" class="underline">{{ $page }}</button>
        @endif
    @endfor
    @if ($pageEnd < $paginator->lastPage())
        @if ($pageEnd < $paginator->lastPage() - 1)
            <span>…</span>
        @endif
        <button type="button" wire:click="gotoPage({{ $paginator->lastPage() }})" class="underline">{{ $paginator->lastPage() }}</button>
    @endif
    @if ($paginator->hasMorePages())
        <button type="button" wire:click="nextPage" class="underline">次へ</button>
    @else
        <span class="text-gray-400">次へ</span>
    @endif
</div>
