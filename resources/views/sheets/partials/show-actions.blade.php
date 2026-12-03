<a href="{{ route($definition['route'].'.index', $listQuery) }}" class="rounded border border-gray-500 bg-white px-3 py-1 text-sm">一覧</a>
@can('pdf', $sheet)
    <a href="{{ route($definition['route'].'.pdf', $sheet) }}" class="rounded bg-green-600 px-3 py-1 text-sm text-white" target="_blank">PDF出力</a>
@endcan
@can('update', $sheet)
    <a href="{{ route($definition['route'].'.edit', [$sheet] + $listQuery) }}" class="rounded border border-blue-600 bg-white px-3 py-1 text-sm text-blue-700">編集</a>
    <form method="POST" action="{{ route($definition['route'].'.destroy', [$sheet] + $listQuery) }}" onsubmit="return confirm('削除しますか？')">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded border border-red-600 bg-white px-3 py-1 text-sm text-red-600">削除</button>
    </form>
@endcan
