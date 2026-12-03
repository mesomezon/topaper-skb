@extends('layouts.app')

@section('title', '明細追加')

@section('content')
    <p class="mb-4">
        <a href="{{ route($definition['route'].'.show', [$sheet] + request()->query()) }}" class="text-sm text-[#19448e] underline">詳細へ戻る</a>
    </p>
    <div class="mb-4 rounded bg-white p-4 text-sm">
        <p>{{ __('sheets.'.$definition['key'].'.customer') }}：{{ $sheet->items->first()?->customer }}</p>
        <p>{{ __('sheets.'.$definition['key'].'.shipping') }}：{{ $sheet->items->first()?->shipping }}</p>
        @if ($definition['hasDepot'])
            <p>{{ __('sheets.'.$definition['key'].'.depot') }}：{{ $sheet->items->first()?->depot }}</p>
        @endif
    </div>
    <form method="POST" action="{{ route($definition['route'].'.items.store', [$sheet] + request()->query()) }}" class="overflow-hidden rounded bg-white shadow-sm">
        @include('sheets.partials.tone-header', ['title' => '明細追加'])
        <div class="space-y-4 p-6">
        @csrf
        @if ($errors->any())
            <div class="rounded bg-white px-4 py-3 text-sm text-red-600">
                @foreach ($errors->all() as $message)
                    <p>{{ $message }}</p>
                @endforeach
            </div>
        @endif
        @include('sheets.partials.line-fields')
        <x-button>追加</x-button>
        </div>
    </form>
@endsection
