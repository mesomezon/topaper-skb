<div class="flex items-center gap-2">
    <label for="{{ $selectId }}">表示件数</label>
    <select id="{{ $selectId }}" wire:model.live="perPage" class="rounded border px-3 py-2">
        @foreach ($perPageOptions as $size)
            <option value="{{ $size }}">{{ $size }}件</option>
        @endforeach
    </select>
</div>
