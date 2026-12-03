@extends('layouts.app')

@section('title', $definition['pdfTitle'])

@section('content')
    @php($actions = view('sheets.partials.show-actions', get_defined_vars())->render())
    @if (session('status'))
        <p class="mb-4 rounded bg-white px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <div class="mb-4 overflow-hidden rounded bg-white shadow-sm">
        @include('sheets.partials.tone-header', ['title' => $definition['pdfTitle'], 'actions' => $actions])
    </div>

    <div class="mb-4 overflow-hidden rounded bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b px-4 py-3">
            <h3 class="text-base font-semibold">内訳</h3>
            <div class="flex items-center gap-3 text-sm">
                @can('update', $sheet)
                    <a href="{{ route($definition['route'].'.items.create', [$sheet] + $listQuery) }}" class="rounded border border-green-600 px-3 py-1 text-green-700">追 加</a>
                @endcan
                <a href="{{ route($definition['route'].'.index', $listQuery) }}" class="text-[#19448e] underline">一つ前のページに戻る</a>
            </div>
        </div>
        <table class="w-full text-left text-sm">
            <tbody>
                <tr class="border-b">
                    <th class="w-48 px-4 py-2 font-medium">{{ __('sheets.'.$definition['key'].'.result') }}</th>
                    <td class="px-4 py-2">
                        {{ $sheet->result?->name ?? __('sheets.unset') }}
                        @can('approve', $sheet)
                            <form method="POST" action="{{ route($definition['route'].'.approval', [$sheet] + $listQuery) }}" class="ml-4 inline">
                                @csrf
                                <button type="submit" @class([
                                    'rounded px-3 py-1 text-white',
                                    'bg-red-600' => $sheet->result_id,
                                    'bg-cyan-600' => ! $sheet->result_id,
                                ])>{{ $sheet->result_id ? '解 除' : '承 認' }}</button>
                            </form>
                        @endcan
                    </td>
                </tr>
                @if ($definition['hasDepot'])
                    <tr class="border-b">
                        <th class="px-4 py-2 font-medium">{{ __('sheets.'.$definition['key'].'.depot') }}</th>
                        <td class="px-4 py-2">{{ $sheet->items->first()?->depot }}</td>
                    </tr>
                @endif
                <tr class="border-b">
                    <th class="px-4 py-2 font-medium">{{ __('sheets.'.$definition['key'].'.customer') }}</th>
                    <td class="px-4 py-2">{{ $sheet->items->first()?->customer }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-4 py-2 font-medium">{{ __('sheets.'.$definition['key'].'.shipping') }}</th>
                    <td class="px-4 py-2">{{ $sheet->items->first()?->shipping }}</td>
                </tr>
                <tr>
                    <th class="px-4 py-2 font-medium">{{ __('sheets.'.$definition['key'].'.memo') }}</th>
                    <td class="px-4 py-2 whitespace-pre-wrap">{{ $sheet->memo }}</td>
                </tr>
            </tbody>
        </table>
        <div class="overflow-x-auto border-t">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        @foreach ($definition['lineColumns'] as $column)
                            <th class="px-4 py-2 font-medium">{{ __('sheets.'.$definition['key'].'.'.$column) }}</th>
                        @endforeach
                        <th class="px-4 py-2 font-medium">{{ __('sheets.'.$definition['key'].'.inspection') }}</th>
                        <th class="px-4 py-2 font-medium">{{ __('sheets.'.$definition['key'].'.inspector') }}</th>
                        <th class="px-4 py-2 font-medium"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sheet->items as $item)
                        <tr class="border-t odd:bg-white even:bg-gray-50">
                            @foreach ($definition['lineColumns'] as $column)
                                <td class="px-4 py-2">{{ $item->{$column} }}</td>
                            @endforeach
                            <td class="px-4 py-2">{{ __('sheets.marks.'.$item->inspection_flag) }}</td>
                            <td class="px-4 py-2">{{ $item->inspector?->name ?? __('sheets.unset') }}</td>
                            <td class="px-4 py-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <form method="POST" action="{{ route($definition['route'].'.items.inspection', [$item] + $listQuery) }}">
                                        @csrf
                                        <button type="submit" @class([
                                            'rounded px-3 py-1 text-white',
                                            'bg-red-600' => $item->passed(),
                                            'bg-cyan-600' => ! $item->passed(),
                                        ])>{{ $item->passed() ? '解 除' : '合 格' }}</button>
                                    </form>
                                    @can('update', $item)
                                        <a href="{{ route($definition['route'].'.items.edit', [$item] + $listQuery) }}" class="rounded border border-blue-600 px-3 py-1 text-blue-700">編集</a>
                                        <form method="POST" action="{{ route($definition['route'].'.items.destroy', [$item] + $listQuery) }}" onsubmit="return confirm('削除しますか？')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded border border-red-600 px-3 py-1 text-red-600">削除</button>
                                        </form>
                                    @endcan
                                    <form method="POST" action="{{ route($definition['route'].'.items.piece', [$item] + $listQuery) }}">
                                        @csrf
                                        <input name="piece" type="text" value="{{ $item->piece }}" onchange="this.form.requestSubmit()" class="w-40 rounded border px-2 py-1">
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="overflow-hidden rounded bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <tbody>
                @foreach ([
                    'ID' => $sheet->id,
                    __('sheets.'.$definition['key'].'.author') => $sheet->user?->name ?? __('sheets.unset'),
                    __('sheets.'.$definition['key'].'.work_date') => \App\Models\Report::japaneseDate($sheet->work_date),
                    __('sheets.'.$definition['key'].'.attachment') => __('sheets.attachments.'.$sheet->attachment_flag),
                    __('sheets.'.$definition['key'].'.confirm') => $sheet->confirmer?->name ?? __('sheets.unset'),
                    __('sheets.'.$definition['key'].'.issue') => $sheet->issuer?->name ?? __('sheets.unset'),
                    __('sheets.'.$definition['key'].'.inout_date') => $sheet->inoutDateLabel(),
                    '登録日時' => \App\Models\Report::japaneseDateTime($sheet->created_at),
                    '更新日時' => \App\Models\Report::japaneseDateTime($sheet->updated_at),
                ] as $label => $value)
                    <tr class="border-b">
                        <th class="w-48 px-4 py-2 font-medium">{{ $label }}</th>
                        <td class="px-4 py-2">{{ $value }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-4 py-3 text-sm">
            <h3 class="font-semibold">関連リンク</h3>
            <ul class="mt-2 space-y-1">
                @foreach ($links as $link)
                    <li>
                        <a href="{{ route($definition['route'].'.show', [$link] + $listQuery) }}" class="text-[#19448e] underline">
                            {{ $link->items->first()?->customer }}
                            <span class="mx-2">|</span>
                            {{ $link->user?->name }}
                            <span class="mx-2">|</span>
                            {{ $link->inspected_count }}/{{ $link->items_count }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
