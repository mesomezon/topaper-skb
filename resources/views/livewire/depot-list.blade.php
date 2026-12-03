<div>
    <div id="depot-form" tabindex="-1" class="mb-6 overflow-hidden rounded bg-white outline-none">
        <div @class([
            'border-b',
            'bg-[#c1e4e9]' => $formOpen && $editingId === null,
            'bg-[#f8e58c]' => $formOpen && $editingId !== null,
        ])>
            <h2>
                <button type="button" wire:click="toggleForm" class="flex w-full items-center gap-2 px-6 py-3 text-left font-semibold">
                    <x-icon :name="$editingId ? 'pencil' : 'plus'" />
                    {{ $editingId ? '格納場所編集' : '格納場所登録' }}
                </button>
            </h2>
            @if ($formOpen && $saveFailed)
                <p id="depot-save-error" tabindex="-1" role="alert" class="px-6 pb-3 text-sm text-red-600 outline-none">{{ $editingId ? '更新に失敗しました' : '登録に失敗しました' }}</p>
            @endif
        </div>
        @if ($formOpen)
            <form wire:submit="save" class="space-y-4 p-6">
                <x-input name="name" :label="__('depots.name')" type="text" wire:model="name" />
                <x-input name="abbreviation" :label="__('depots.abbreviation')" type="text" wire:model="abbreviation" />
                <div>
                    <label for="valid" class="block text-sm">{{ __('depots.valid') }}</label>
                    <select id="valid" wire:model="valid" class="mt-1 w-full rounded border px-3 py-2">
                        @foreach (__('depots.valids') as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-error name="valid" />
                </div>
                <x-button>{{ $editingId ? '更新' : '登録' }}</x-button>
            </form>
        @endif
    </div>

    <div class="mb-6 overflow-hidden rounded bg-white">
        <div @class([
            'border-b',
            'bg-[#7ebea5]' => $searchOpen,
        ])>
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
                    <x-input name="searchName" :label="__('depots.name')" type="text" wire:model="searchNameInput" />
                    <x-input name="searchAbbreviation" :label="__('depots.abbreviation')" type="text" wire:model="searchAbbreviationInput" />
                    <div>
                        <label for="searchValid" class="block text-sm">{{ __('depots.valid') }}</label>
                        <select id="searchValid" wire:model="searchValidInput" class="mt-1 w-full rounded border px-3 py-2">
                            <option value="">すべて</option>
                            @foreach (__('depots.valids') as $value => $label)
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
            @include('livewire.page-links', ['paginator' => $depots])
            @include('livewire.per-page-select', ['selectId' => 'depotPerPageTop'])
        </div>
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="border-b bg-gray-50">
                    <tr>
                        @foreach ($sortableColumns as $column => $label)
                            <th class="px-4 py-3 font-medium">
                                <button type="button" wire:click="sortBy('{{ $column }}')" class="underline">
                                    {{ $label }}@if ($sort === $column){{ $direction === 'asc' ? ' ↑' : ' ↓' }}@endif
                                </button>
                            </th>
                        @endforeach
                        <th class="px-4 py-3 font-medium"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($depots as $depot)
                        <tr class="border-b last:border-b-0">
                            <td class="px-4 py-3">{{ $depot->id }}</td>
                            <td class="px-4 py-3">{{ $depot->name }}</td>
                            <td class="px-4 py-3">{{ $depot->abbreviation }}</td>
                            <td class="px-4 py-3">{{ __('depots.valids.'.$depot->valid) }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.depots.show', ['depot' => $depot->id] + $listQuery) }}" class="text-sm text-[#19448e] underline">詳細</a>
                                @can('update', $depot)
                                    <button type="button" wire:click="edit({{ $depot->id }})" class="ml-4 text-sm text-[#19448e] underline">編集</button>
                                @endcan
                                @can('delete', $depot)
                                    <button type="button" wire:click="destroy({{ $depot->id }})" wire:confirm="削除しますか？" class="ml-4 text-sm text-red-600">削除</button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-3">{{ $hasSearch ? '該当する格納場所はありません' : '格納場所はまだありません' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4 border-t px-4 py-3 text-sm">
            @include('livewire.page-links', ['paginator' => $depots])
            @include('livewire.per-page-select', ['selectId' => 'depotPerPageBottom'])
        </div>
    </div>
</div>
