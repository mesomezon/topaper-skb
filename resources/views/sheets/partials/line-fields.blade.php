@foreach ($definition['lineColumns'] as $column)
    <div>
        <label for="{{ $column }}" class="text-sm">{{ __('sheets.'.$definition['key'].'.'.$column) }}</label>
        <label class="ml-4 text-sm">
            <input type="checkbox" name="blank_{{ $column }}" value="1" @checked(old('blank_'.$column) === '1')>
            入力なし
        </label>
        <textarea id="{{ $column }}" name="{{ $column }}" rows="5" class="mt-1 w-full rounded border px-3 py-2">{{ old($column) }}</textarea>
    </div>
@endforeach
