@extends('layouts.app')

@section('title', 'ユーザー詳細')

@section('content')
    <p class="mb-4">
        <a href="{{ route('admin.users.index', $listQuery) }}" class="text-sm text-[#19448e] underline">一覧へ戻る</a>
    </p>
    <div class="overflow-hidden rounded bg-white">
        <dl>
            @foreach ([
                'ID' => $user->id,
                __('validation.attributes.name') => $user->name,
                __('validation.attributes.abbreviation') => $user->abbreviation,
                __('validation.attributes.username') => $user->username,
                __('validation.attributes.role') => __('roles.'.$user->role),
                __('validation.attributes.status') => __('statuses.'.$user->status),
                '作成日時' => $user->created_at?->timezone('UTC')->format('Y-m-d H:i'),
                '更新日時' => $user->updated_at?->timezone('UTC')->format('Y-m-d H:i'),
            ] as $label => $value)
                <div class="border-b px-6 py-3 last:border-b-0">
                    <dt class="text-sm font-medium">{{ $label }}</dt>
                    <dd class="mt-1">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
@endsection
