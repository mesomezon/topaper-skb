<?php

namespace App\Services;

use App\Models\Direction;
use App\Models\Report;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * ダッシュボードの月次集計。件数は有効な伝票。
 */
class DashboardSummary
{
    /**
     * @return array<string, mixed>
     */
    public function build(?string $requested): array
    {
        $months = $this->months();
        $selected = $this->selected($requested, $months);

        if ($selected === null) {
            return [
                'month' => null,
                'months' => [],
                'daily' => ['labels' => [], 'reports' => [], 'directions' => []],
                'reports' => $this->emptySide(true),
                'directions' => $this->emptySide(false),
            ];
        }

        $start = Carbon::createFromFormat('Y-m-d', $selected.'-01')->startOfMonth();
        $reports = $this->sheets(Report::class, $start);
        $directions = $this->sheets(Direction::class, $start);

        return [
            'month' => $selected,
            'months' => $months,
            'daily' => $this->daily($start, $reports, $directions),
            'reports' => $this->side($reports, true),
            'directions' => $this->side($directions, false),
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function months(): array
    {
        return collect([Report::class, Direction::class])
            ->flatMap(fn (string $model) => $model::query()->where('valid', $model::VALID_OK)->pluck('inout_date'))
            ->map(fn (mixed $date) => Carbon::parse($date)->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->values()
            ->map(fn (string $month) => [
                'value' => $month,
                'label' => Carbon::createFromFormat('Y-m-d', $month.'-01')->format('Y年n月'),
            ])
            ->all();
    }

    /**
     * @param  list<array{value: string, label: string}>  $months
     */
    private function selected(?string $requested, array $months): ?string
    {
        $values = array_column($months, 'value');

        if ($requested !== null && in_array($requested, $values, true)) {
            return $requested;
        }

        return $values[0] ?? null;
    }

    /**
     * @param  class-string<Report|Direction>  $model
     * @return Collection<int, Report|Direction>
     */
    private function sheets(string $model, Carbon $start): Collection
    {
        return $model::query()
            ->where('valid', $model::VALID_OK)
            ->whereBetween('inout_date', [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()])
            ->with('items')
            ->get();
    }

    /**
     * @param  Collection<int, Report|Direction>  $reports
     * @param  Collection<int, Direction>  $directions
     * @return array{labels: list<string>, reports: list<int>, directions: list<int>}
     */
    private function daily(Carbon $start, Collection $reports, Collection $directions): array
    {
        $reportDays = $reports->countBy(fn (Report $sheet) => $sheet->inout_date?->toDateString());
        $directionDays = $directions->countBy(fn (Direction $sheet) => $sheet->inout_date?->toDateString());
        $labels = [];
        $reportCounts = [];
        $directionCounts = [];

        for ($day = 1; $day <= $start->daysInMonth; $day++) {
            $date = $start->copy()->day($day)->toDateString();
            $labels[] = $start->month.'/'.$day;
            $reportCounts[] = (int) ($reportDays[$date] ?? 0);
            $directionCounts[] = (int) ($directionDays[$date] ?? 0);
        }

        return [
            'labels' => $labels,
            'reports' => $reportCounts,
            'directions' => $directionCounts,
        ];
    }

    /**
     * @param  Collection<int, Report|Direction>  $sheets
     * @return array<string, mixed>
     */
    private function side(Collection $sheets, bool $withDepot): array
    {
        return [
            'total' => $sheets->count(),
            'customers' => $this->counts($sheets, 'customer'),
            'depots' => $withDepot ? $this->counts($sheets, 'depot') : [],
            'shippings' => $this->counts($sheets, 'shipping'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function emptySide(bool $withDepot): array
    {
        return [
            'total' => 0,
            'customers' => [],
            'depots' => $withDepot ? [] : [],
            'shippings' => [],
        ];
    }

    /**
     * 伝票内の先頭明細を、その伝票のお客様・格納場所・便名とする。
     *
     * @param  Collection<int, Report|Direction>  $sheets
     * @return list<array{label: string, count: int}>
     */
    private function counts(Collection $sheets, string $attribute): array
    {
        return $sheets
            ->groupBy(function (Report|Direction $sheet) use ($attribute) {
                $value = trim((string) $sheet->items->first()?->{$attribute});

                return $value === '' ? '未設定' : $value;
            })
            ->map(fn (Collection $group, string $label) => [
                'label' => $label,
                'count' => $group->count(),
            ])
            ->sortByDesc('count')
            ->values()
            ->all();
    }
}
