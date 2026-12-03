<div>
    <div id="user-form" tabindex="-1" class="mb-6 overflow-hidden rounded bg-white outline-none">
        <div @class([
            'border-b',
            'bg-[#c1e4e9]' => $formOpen && $editingId === null,
            'bg-[#f8e58c]' => $formOpen && $editingId !== null,
        ])>
            <h2>
                <button type="button" wire:click="toggleForm" class="flex w-full items-center gap-2 px-6 py-3 text-left font-semibold">
                    <x-icon :name="$editingId ? 'pencil' : 'plus'" />
                    {{ $editingId ? 'ユーザー編集' : 'ユーザー登録' }}
                </button>
            </h2>
            @if ($formOpen && $saveFailed)
                <p id="user-save-error" tabindex="-1" role="alert" class="px-6 pb-3 text-sm text-red-600 outline-none">{{ $editingId ? '更新に失敗しました' : '登録に失敗しました' }}</p>
            @endif
        </div>
        @if ($formOpen)
            <form wire:submit="save" class="space-y-4 p-6">
                <x-input name="name" :label="__('validation.attributes.name')" type="text" wire:model="name" />
                <x-input name="abbreviation" :label="__('validation.attributes.abbreviation')" type="text" wire:model="abbreviation" />
                <x-input name="username" :label="__('validation.attributes.username')" type="text" wire:model="username" />
                <div>
                    <x-input name="password" :label="__('validation.attributes.password')" type="password" wire:model="password" autocomplete="new-password" />
                    @if ($editingId)
                        <p class="mt-1 text-sm text-gray-600">空のままならパスワードは変更しません</p>
                    @endif
                </div>
                <x-input name="password_confirmation" label="パスワード（確認）" type="password" wire:model="password_confirmation" autocomplete="new-password" />
                <div>
                    <label for="role" class="block text-sm">{{ __('validation.attributes.role') }}</label>
                    <select id="role" wire:model="role" class="mt-1 w-full rounded border px-3 py-2">
                        @foreach ($roleOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-error name="role" />
                </div>
                <div>
                    <label for="status" class="block text-sm">{{ __('validation.attributes.status') }}</label>
                    <select id="status" wire:model="status" class="mt-1 w-full rounded border px-3 py-2">
                        @foreach (__('statuses') as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-error name="status" />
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
                    <x-input name="searchName" :label="__('validation.attributes.name')" type="text" wire:model="searchNameInput" />
                    <x-input name="searchAbbreviation" :label="__('validation.attributes.abbreviation')" type="text" wire:model="searchAbbreviationInput" />
                    <x-input name="searchUsername" :label="__('validation.attributes.username')" type="text" wire:model="searchUsernameInput" />
                    <div>
                        <label for="searchRole" class="block text-sm">{{ __('validation.attributes.role') }}</label>
                        <select id="searchRole" wire:model="searchRoleInput" class="mt-1 w-full rounded border px-3 py-2">
                            <option value="">すべて</option>
                            @foreach (__('roles') as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="searchStatus" class="block text-sm">{{ __('validation.attributes.status') }}</label>
                        <select id="searchStatus" wire:model="searchStatusInput" class="mt-1 w-full rounded border px-3 py-2">
                            <option value="">すべて</option>
                            @foreach (__('statuses') as $value => $label)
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
            @include('livewire.page-links', ['paginator' => $users])
            @include('livewire.per-page-select', ['selectId' => 'perPageTop'])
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
                    @forelse ($users as $user)
                        <tr class="border-b last:border-b-0">
                            <td class="px-4 py-3">{{ $user->id }}</td>
                            <td class="px-4 py-3">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->abbreviation }}</td>
                            <td class="px-4 py-3">{{ $user->username }}</td>
                            <td class="px-4 py-3">{{ __('roles.'.$user->role) }}</td>
                            <td class="px-4 py-3">{{ __('statuses.'.$user->status) }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.users.show', ['user' => $user->id] + $listQuery) }}" class="text-sm text-[#19448e] underline">詳細</a>
                                @can('update', $user)
                                    <button type="button" wire:click="edit({{ $user->id }})" class="ml-4 text-sm text-[#19448e] underline">編集</button>
                                @endcan
                                @can('delete', $user)
                                    <button type="button" wire:click="destroy({{ $user->id }})" wire:confirm="削除しますか？" class="ml-4 text-sm text-red-600">削除</button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-3">{{ $hasSearch ? '該当するユーザーはありません' : 'ユーザーはまだありません' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4 border-t px-4 py-3 text-sm">
            @include('livewire.page-links', ['paginator' => $users])
            @include('livewire.per-page-select', ['selectId' => 'perPageBottom'])
        </div>
    </div>
</div>
