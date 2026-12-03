@extends('layouts.app')

@section('title', '明細編集')

@section('content')
    <p class="mb-4">
        <a href="{{ route($definition['route'].'.show', [$sheet] + request()->query()) }}" class="text-sm text-[#19448e] underline">詳細へ戻る</a>
    </p>
    <form method="POST" action="{{ route($definition['route'].'.items.update', [$item] + request()->query()) }}" class="overflow-hidden rounded bg-white shadow-sm">
        @include('sheets.partials.tone-header', ['title' => '明細編集'])
        <div class="space-y-4 p-6">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <div class="rounded bg-white px-4 py-3 text-sm text-red-600">
                @foreach ($errors->all() as $message)
                    <p>{{ $message }}</p>
                @endforeach
            </div>
        @endif
        <p class="text-sm">{{ __('sheets.'.$definition['key'].'.customer') }}：{{ $item->customer }}</p>
        <p class="text-sm">{{ __('sheets.'.$definition['key'].'.shipping') }}：{{ $item->shipping }}</p>
        @if ($definition['hasDepot'])
            <p class="text-sm">{{ __('sheets.'.$definition['key'].'.depot') }}：{{ $item->depot }}</p>
        @endif
        @foreach ($definition['lineColumns'] as $column)
            <x-input :name="$column" :label="__('sheets.'.$definition['key'].'.'.$column)" type="text" :value="old($column, $item->{$column})" />
        @endforeach
        <fieldset>
            <legend class="text-sm">{{ __('sheets.'.$definition['key'].'.inspection') }}</legend>
            <div class="mt-1 flex gap-4">
                @foreach (__('sheets.marks') as $value => $label)
                    <label class="text-sm">
                        <input type="radio" name="inspection_flag" value="{{ $value }}" @checked((string) old('inspection_flag', $item->inspection_flag) === (string) $value)>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        <div>
            <label for="user_id" class="block text-sm">{{ __('sheets.'.$definition['key'].'.inspector') }}</label>
            <select id="user_id" name="user_id" class="mt-1 w-full rounded border px-3 py-2">
                <option value="">{{ __('sheets.unset') }}</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected((string) old('user_id', $item->user_id) === (string) $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <x-button>更新</x-button>
        </div>
    </form>
@endsection
