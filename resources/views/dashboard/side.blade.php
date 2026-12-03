<section class="rounded bg-white p-4">
    <h2 class="text-sm font-semibold">{{ $title }}</h2>
    <p class="mt-1 text-sm">{{ $side['total'] }}件</p>
    @if ($side['total'] === 0)
        <p class="mt-4 text-sm">この月の伝票はありません。</p>
    @else
        <h3 class="mt-6 mb-2 text-sm">お客様名</h3>
        <div class="relative mx-auto h-64 max-w-xs">
            <canvas id="chart-{{ $key }}-customers"></canvas>
        </div>
        <ul id="legend-{{ $key }}-customers" class="mt-3 grid grid-cols-1 gap-y-1 text-sm sm:grid-cols-2 sm:gap-x-4"></ul>
        @if ($showDepot)
            <h3 class="mt-6 mb-2 text-sm">格納場所名</h3>
            <div class="relative mx-auto h-64 max-w-xs">
                <canvas id="chart-{{ $key }}-depots"></canvas>
            </div>
            <ul id="legend-{{ $key }}-depots" class="mt-3 grid grid-cols-1 gap-y-1 text-sm sm:grid-cols-2 sm:gap-x-4"></ul>
        @endif
        <h3 class="mt-6 mb-2 text-sm">便名</h3>
        <div class="relative min-h-56">
            <canvas id="chart-{{ $key }}-shippings"></canvas>
        </div>
    @endif
</section>
