@if ($definition['hasDepot'])
    <div>
        <label for="depot" class="block text-sm">{{ __('sheets.'.$definition['key'].'.depot') }}</label>
        <input id="depot" name="depot" type="text" list="depot-list" value="{{ old('depot', isset($sheet) ? $sheet->items->first()?->depot : '') }}" autocomplete="off" class="mt-1 w-full rounded border px-3 py-2">
        <datalist id="depot-list">
            @foreach ($names['depots'] as $name)
                <option value="{{ $name }}"></option>
            @endforeach
        </datalist>
    </div>
@endif
<div>
    <label for="customer" class="block text-sm">{{ __('sheets.'.$definition['key'].'.customer') }}</label>
    <input id="customer" name="customer" type="text" list="customer-list" value="{{ old('customer', isset($sheet) ? $sheet->items->first()?->customer : '') }}" autocomplete="off" class="mt-1 w-full rounded border px-3 py-2">
    <datalist id="customer-list">
        @foreach ($names['customers'] as $name)
            <option value="{{ $name }}"></option>
        @endforeach
    </datalist>
</div>
<div>
    <label for="shipping" class="block text-sm">{{ __('sheets.'.$definition['key'].'.shipping') }}</label>
    <input id="shipping" name="shipping" type="text" list="shipping-list" value="{{ old('shipping', isset($sheet) ? $sheet->items->first()?->shipping : '') }}" autocomplete="off" class="mt-1 w-full rounded border px-3 py-2">
    <datalist id="shipping-list">
        @foreach ($names['shippings'] as $name)
            <option value="{{ $name }}"></option>
        @endforeach
    </datalist>
</div>
