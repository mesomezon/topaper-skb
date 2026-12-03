@extends('layouts.app')

@section('title', '格納場所詳細')

@section('content')
    <p class="mb-4">
        <a href="{{ route('admin.depots.index', $listQuery) }}" class="text-sm text-[#19448e] underline">一覧へ戻る</a>
    </p>
    <div class="overflow-hidden rounded bg-white">
        <dl>
            @foreach ([
                'ID' => $depot->id,
                __('depots.name') => $depot->name,
                __('depots.abbreviation') => $depot->abbreviation,
                __('depots.valid') => __('depots.valids.'.$depot->valid),
                '作成日時' => $depot->created_at?->timezone('UTC')->format('Y-m-d H:i'),
                '更新日時' => $depot->updated_at?->timezone('UTC')->format('Y-m-d H:i'),
            ] as $label => $value)
                <div class="border-b px-6 py-3 last:border-b-0">
                    <dt class="text-sm font-medium">{{ $label }}</dt>
                    <dd class="mt-1">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
@endsection
