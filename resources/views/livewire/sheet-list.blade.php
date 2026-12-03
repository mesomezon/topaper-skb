<div>
    @if (session('status'))
        <p class="mb-4 rounded bg-white px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex gap-2 text-sm">
            <button type="button" wire:click="showDay('{{ $previousDay }}')" class="rounded border bg-white px-3 py-2">前日</button>
            <button type="button" wire:click="showDay('{{ $today }}')" class="rounded border bg-white px-3 py-2">本日</button>
            <button type="button" wire:click="showDay('{{ $nextDay }}')" class="rounded border bg-white px-3 py-2">翌日</button>
            @if ($shownDay !== '')
                <span class="self-center">{{ \App\Models\Report::japaneseDate($shownDay) }}</span>
            @endif
        </div>
        @can('create', $definition['model'])
            <a href="{{ route($definition['route'].'.create') }}" class="rounded bg-black px-4 py-2 text-sm text-white">登録</a>
        @endcan
    </div>

    <div class="mb-6 overflow-hidden rounded bg-white">
        <div @class(['border-b', 'bg-[#7ebea5]' => $searchOpen])>
            <h2>
                <button type="button" wire:click="toggleSearch" class="flex w-full items-center gap-2 px-6 py-3 text-left font-semibold">
                    <x-icon name="search" />
                    検索
                </button>
            </h2>
        </div>
        @if ($searchOpen)
            <form wire:submit="applySearch" class="space-y-4 p-6">
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="sheet-start" class="block text-sm">{{ __('sheets.'.$definition['key'].'.inout_date') }}(開始)</label>
                        <input id="sheet-start" type="date" wire:model="startInput" class="mt-1 w-full rounded border px-3 py-2">
                    </div>
                    <div>
                        <label for="sheet-finish" class="block text-sm">{{ __('sheets.'.$definition['key'].'.inout_date') }}(終了)</label>
                        <input id="sheet-finish" type="date" wire:model="finishInput" class="mt-1 w-full rounded border px-3 py-2">
                    </div>
                    <x-input name="sheet-customer" :label="__('sheets.'.$definition['key'].'.customer')" type="text" wire:model="customerInput" />
                    <x-input name="sheet-shipping" :label="__('sheets.'.$definition['key'].'.shipping')" type="text" wire:model="shippingInput" />
                    <x-input name="sheet-item-name" :label="__('sheets.'.$definition['key'].'.name')" type="text" wire:model="itemNameInput" />
                    <x-input name="sheet-style" :label="__('sheets.'.$definition['key'].'.style_name')" type="text" wire:model="styleNameInput" />
                    <div>
                        <label for="sheet-user" class="block text-sm">{{ __('sheets.'.$definition['key'].'.author') }}</label>
                        <select id="sheet-user" wire:model="userIdInput" class="mt-1 w-full rounded border px-3 py-2">
                            <option value="">全て</option>
                            @foreach ($authors as $author)
                                <option value="{{ $author->id }}">{{ $author->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="sheet-attachment" class="block text-sm">{{ __('sheets.'.$definition['key'].'.attachment') }}</label>
                        <select id="sheet-attachment" wire:model="attachmentInput" class="mt-1 w-full rounded border px-3 py-2">
                            <option value="">全て</option>
                            @foreach (__('sheets.attachments') as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="sheet-valid" class="block text-sm">{{ __('sheets.'.$definition['key'].'.valid') }}</label>
                        <select id="sheet-valid" wire:model="validInput" class="mt-1 w-full rounded border px-3 py-2">
                            <option value="">全て</option>
                            @foreach (__('sheets.valids') as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="sheet-approval" class="block text-sm">{{ __('sheets.'.$definition['key'].'.result') }}</label>
                        <select id="sheet-approval" wire:model="approvalInput" class="mt-1 w-full rounded border px-3 py-2">
                            <option value="">全て</option>
                            @foreach (__('sheets.approvals') as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex gap-4">
                    <x-button>検索</x-button>
                    <x-button type="button" wire:click="clearSearch">クリア</x-button>
                </div>
            </form>
        @endif
    </div>

    <div class="overflow-hidden rounded bg-white">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b px-4 py-3 text-sm">
            @include('livewire.page-links', ['paginator' => $sheets])
            @include('livewire.per-page-select', ['selectId' => 'sheetPerPageTop'])
        </div>
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="border-b bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 font-medium">{{ __('sheets.'.$definition['key'].'.inout_date') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('sheets.'.$definition['key'].'.customer') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('sheets.'.$definition['key'].'.attachment') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('sheets.'.$definition['key'].'.author') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('sheets.'.$definition['key'].'.count') }}</th>
                        <th class="px-4 py-3 font-medium"></th>
                        <th class="px-4 py-3 font-medium"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sheets as $sheet)
                        <tr class="border-b last:border-b-0">
                            <td class="px-4 py-3">{{ $sheet->inoutDateLabel() }}</td>
                            <td class="px-4 py-3">{{ $sheet->items->first()?->customer }}</td>
                            <td class="px-4 py-3">{{ __('sheets.attachments.'.$sheet->attachment_flag) }}</td>
                            <td class="px-4 py-3">{{ $sheet->user?->name ?? __('sheets.unset') }}</td>
                            <td @class(['px-4 py-3', 'text-red-600' => $sheet->inspected_count === $sheet->items_count])>
                                {{ $sheet->inspected_count }} / {{ $sheet->items_count }}
                            </td>
                            <td class="px-4 py-3 text-green-700">{{ $sheet->result_id ? '承認' : '' }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route($definition['route'].'.show', [$sheet] + $listQuery) }}" class="text-sm text-[#19448e] underline">詳細</a>
                                @can('update', $sheet)
                                    <a href="{{ route($definition['route'].'.edit', [$sheet] + $listQuery) }}" class="ml-4 text-sm text-[#19448e] underline">編集</a>
                                    <a href="{{ route($definition['route'].'.items.create', [$sheet] + $listQuery) }}" class="ml-4 text-sm text-[#19448e] underline">追加</a>
                                    <form method="POST" action="{{ route($definition['route'].'.destroy', [$sheet] + $listQuery) }}" class="inline" onsubmit="return confirm('削除しますか？')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-4 text-sm text-red-600">削除</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-3">{{ $hasSearch || $shownDay !== '' ? __('sheets.'.$definition['key'].'.no_results') : __('sheets.'.$definition['key'].'.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4 border-t px-4 py-3 text-sm">
            @include('livewire.page-links', ['paginator' => $sheets])
            @include('livewire.per-page-select', ['selectId' => 'sheetPerPageBottom'])
        </div>
    </div>
</div>
