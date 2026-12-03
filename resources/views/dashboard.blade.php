@extends('layouts.app')

@section('title', __('nav.dashboard'))

@section('content')
    @if ($summary['month'] === null)
        <p>表示できる伝票はありません。</p>
    @else
        <form method="GET" action="{{ route('dashboard') }}" class="mb-6">
            <label for="month" class="mr-2 text-sm">表示月</label>
            <select id="month" name="month" class="rounded border px-3 py-2" onchange="this.form.submit()">
                @foreach ($summary['months'] as $month)
                    <option value="{{ $month['value'] }}" @selected($month['value'] === $summary['month'])>{{ $month['label'] }}</option>
                @endforeach
            </select>
        </form>

        <section class="rounded bg-white p-4">
            <h2 class="mb-4 text-sm font-semibold">入荷日・出荷日</h2>
            <div class="relative h-72">
                <canvas id="chart-daily"></canvas>
            </div>
        </section>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            @include('dashboard.side', ['key' => 'reports', 'title' => __('nav.reports'), 'side' => $summary['reports'], 'showDepot' => true])
            @include('dashboard.side', ['key' => 'directions', 'title' => __('nav.directions'), 'side' => $summary['directions'], 'showDepot' => false])
        </div>

        <script id="dashboard-data" type="application/json">@json($summary)</script>
    @endif
@endsection

@push('scripts')
    @vite('resources/js/dashboard.js')
@endpush
