@extends('layouts.app')

@section('title', __('sheets.'.$definition['key'].'.title').'編集')

@section('content')
    <p class="mb-4">
        <a href="{{ route($definition['route'].'.show', [$sheet] + request()->query()) }}" class="text-sm text-[#19448e] underline">詳細へ戻る</a>
    </p>
    <form method="POST" action="{{ route($definition['route'].'.update', [$sheet] + request()->query()) }}" class="overflow-hidden rounded bg-white shadow-sm">
        @include('sheets.partials.tone-header', ['title' => __('sheets.'.$definition['key'].'.title').'編集'])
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
        <p class="text-sm">{{ __('sheets.'.$definition['key'].'.author') }}：{{ $sheet->user?->name ?? __('sheets.unset') }}</p>
        <p class="text-sm">{{ __('sheets.'.$definition['key'].'.work_date') }}：{{ $sheet->workDateLabel() }}</p>
        <fieldset>
            <legend class="text-sm">{{ __('sheets.'.$definition['key'].'.attachment') }}</legend>
            <div class="mt-1 flex gap-4">
                @foreach (__('sheets.attachments') as $value => $label)
                    <label class="text-sm">
                        <input type="radio" name="attachment_flag" value="{{ $value }}" @checked((string) old('attachment_flag', $sheet->attachment_flag) === (string) $value)>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        <fieldset>
            <legend class="text-sm">{{ __('sheets.'.$definition['key'].'.valid') }}</legend>
            <div class="mt-1 flex gap-4">
                @foreach (__('sheets.valids') as $value => $label)
                    <label class="text-sm">
                        <input type="radio" name="valid" value="{{ $value }}" @checked((string) old('valid', $sheet->valid) === (string) $value)>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        @foreach (['result_id' => 'result', 'confirm_id' => 'confirm', 'issue_id' => 'issue'] as $field => $label)
            <div>
                <label for="{{ $field }}" class="block text-sm">{{ __('sheets.'.$definition['key'].'.'.$label) }}</label>
                <select id="{{ $field }}" name="{{ $field }}" class="mt-1 w-full rounded border px-3 py-2">
                    <option value="">{{ __('sheets.unset') }}</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected((string) old($field, $sheet->{$field}) === (string) $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
        <div>
            <label for="inout_date" class="block text-sm">{{ __('sheets.'.$definition['key'].'.inout_date') }}</label>
            <input id="inout_date" name="inout_date" type="date" value="{{ old('inout_date', $sheet->inout_date?->toDateString()) }}" class="mt-1 rounded border px-3 py-2">
        </div>
        @include('sheets.partials.master-fields')
        @if ($definition['hasHeaderPiece'])
            <x-input name="piece" :label="__('sheets.'.$definition['key'].'.piece')" type="text" :value="old('piece', $sheet->piece)" />
        @endif
        <div>
            <label for="memo" class="block text-sm">{{ __('sheets.'.$definition['key'].'.memo') }}</label>
            <textarea id="memo" name="memo" rows="5" class="mt-1 w-full rounded border px-3 py-2">{{ old('memo', $sheet->memo) }}</textarea>
        </div>
        <x-button>更新</x-button>
        </div>
    </form>
@endsection
