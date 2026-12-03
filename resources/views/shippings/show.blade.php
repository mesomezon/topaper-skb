@extends('layouts.app')

@section('title', '便名詳細')

@section('content')
    <p class="mb-4">
        <a href="{{ route('admin.shippings.index', $listQuery) }}" class="text-sm text-[#19448e] underline">一覧へ戻る</a>
    </p>
    <div class="overflow-hidden rounded bg-white">
        <dl>
            @foreach ([
                'ID' => $shipping->id,
                __('shippings.name') => $shipping->name,
                __('shippings.abbreviation') => $shipping->abbreviation,
                __('shippings.valid') => __('shippings.valids.'.$shipping->valid),
                '作成日時' => $shipping->created_at?->timezone('UTC')->format('Y-m-d H:i'),
                '更新日時' => $shipping->updated_at?->timezone('UTC')->format('Y-m-d H:i'),
            ] as $label => $value)
                <div class="border-b px-6 py-3 last:border-b-0">
                    <dt class="text-sm font-medium">{{ $label }}</dt>
                    <dd class="mt-1">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
@endsection
