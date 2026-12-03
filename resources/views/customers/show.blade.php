@extends('layouts.app')

@section('title', 'お客様詳細')

@section('content')
    <p class="mb-4">
        <a href="{{ route('admin.customers.index', $listQuery) }}" class="text-sm text-[#19448e] underline">一覧へ戻る</a>
    </p>
    <div class="overflow-hidden rounded bg-white">
        <dl>
            @foreach ([
                'ID' => $customer->id,
                __('customers.name') => $customer->name,
                __('customers.abbreviation') => $customer->abbreviation,
                __('customers.valid') => __('customers.valids.'.$customer->valid),
                '作成日時' => $customer->created_at?->timezone('UTC')->format('Y-m-d H:i'),
                '更新日時' => $customer->updated_at?->timezone('UTC')->format('Y-m-d H:i'),
            ] as $label => $value)
                <div class="border-b px-6 py-3 last:border-b-0">
                    <dt class="text-sm font-medium">{{ $label }}</dt>
                    <dd class="mt-1">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
@endsection
