<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * 入荷連絡書と出荷指示書の登録、更新、削除、承認、受入検査。
 */
class SheetRecords
{
    public function __construct(private SheetLines $lines) {}

    /**
     * @param  array<string, mixed>  $definition
     * @param  array<string, mixed>  $input
     */
    public function create(User $actor, array $definition, array $input): Model
    {
        $rows = $this->lineRows($definition, $input);
        $today = now()->toDateString();

        return DB::transaction(function () use ($actor, $definition, $input, $rows, $today) {
            /** @var Model $sheet */
            $sheet = $definition['model']::query()->create([
                'name' => $today,
                'work_date' => $today,
                'type' => 1,
                'issue_flag' => 0,
                'inout_date' => $input['inout_date'],
                'attachment_flag' => (int) $input['attachment_flag'],
                'valid' => (int) $input['valid'],
                'palette' => null,
                'piece' => $definition['hasHeaderPiece'] ? $this->blankToNull($input['piece'] ?? null) : null,
                'memo' => $this->blankToNull($input['memo'] ?? null),
                'lock' => 0,
                'user_id' => $actor->id,
            ]);

            foreach ($rows as $row) {
                $sheet->items()->create($this->sharedItem($definition, $input) + $row + [
                    'inspection_flag' => 0,
                    'user_id' => null,
                ]);
            }

            return $sheet;
        });
    }

    /**
     * @param  array<string, mixed>  $definition
     * @param  array<string, mixed>  $input
     */
    public function addItems(Model $sheet, array $definition, array $input): void
    {
        $rows = $this->lineRows($definition, $input);
        $first = $sheet->items()->first();

        DB::transaction(function () use ($sheet, $definition, $rows, $first) {
            foreach ($rows as $row) {
                $sheet->items()->create($row + [
                    'depot' => $definition['hasDepot'] ? $first?->depot : null,
                    'customer' => $first?->customer,
                    'shipping' => $first?->shipping,
                    'inspection_flag' => 0,
                    'user_id' => null,
                ]);
            }
        });
    }

    /**
     * @param  array<string, mixed>  $definition
     * @param  array<string, mixed>  $input
     */
    public function updateHeader(Model $sheet, array $definition, array $input): void
    {
        DB::transaction(function () use ($sheet, $definition, $input) {
            $sheet->update([
                'inout_date' => $input['inout_date'],
                'attachment_flag' => (int) $input['attachment_flag'],
                'valid' => (int) $input['valid'],
                'result_id' => $this->blankToNull($input['result_id'] ?? null),
                'confirm_id' => $this->blankToNull($input['confirm_id'] ?? null),
                'issue_id' => $this->blankToNull($input['issue_id'] ?? null),
                'palette' => $definition['hasHeaderPiece'] ? null : $sheet->palette,
                'piece' => $definition['hasHeaderPiece'] ? $this->blankToNull($input['piece'] ?? null) : $sheet->piece,
                'memo' => $this->blankToNull($input['memo'] ?? null),
            ]);

            $shared = $this->sharedItem($definition, $input);

            foreach ($sheet->items as $item) {
                $item->update($shared);
            }
        });
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function updateItem(Model $item, array $input): void
    {
        $item->update([
            'name' => $this->blankToNull($input['name'] ?? null),
            'style_name' => $this->blankToNull($input['style_name'] ?? null),
            'num_name' => $this->blankToNull($input['num_name'] ?? null),
            'palette_name' => $this->blankToNull($input['palette_name'] ?? null),
            'inspection_flag' => (int) $input['inspection_flag'],
            'user_id' => $this->blankToNull($input['user_id'] ?? null),
        ]);
    }

    public function deleteSheet(Model $sheet): void
    {
        DB::transaction(function () use ($sheet) {
            $sheet->items()->delete();
            $sheet->delete();
        });
    }

    public function updatePiece(Model $item, ?string $piece): void
    {
        $item->update([
            'piece' => $this->blankToNull($piece),
        ]);
    }

    public function toggleApproval(Model $sheet, User $actor): string
    {
        if ($sheet->result_id !== null) {
            $sheet->update(['result_id' => null]);

            return '解除しました';
        }

        $sheet->update(['result_id' => $actor->id]);

        return '承認しました';
    }

    public function toggleInspection(Model $item, User $actor): string
    {
        if ((int) $item->inspection_flag === 1) {
            $item->update([
                'inspection_flag' => 0,
                'user_id' => null,
            ]);

            return '解除しました';
        }

        $item->update([
            'inspection_flag' => 1,
            'user_id' => $actor->id,
        ]);

        return '合格に設定しました';
    }

    /**
     * @param  array<string, mixed>  $definition
     * @param  array<string, mixed>  $input
     * @return list<array<string, string>>
     */
    private function lineRows(array $definition, array $input): array
    {
        $texts = [];
        $blanks = [];

        foreach ($definition['lineColumns'] as $column) {
            $texts[$column] = $input[$column] ?? '';
            $blanks[$column] = ($input['blank_'.$column] ?? null) === '1';
        }

        $rows = $this->lines->rows($texts, $blanks);

        foreach ($rows as $row) {
            foreach ($row as $column => $value) {
                if (mb_strlen($value) > 255) {
                    throw ValidationException::withMessages([
                        $column => __('validation.max.string', [
                            'attribute' => __('sheets.'.$definition['key'].'.'.$column),
                            'max' => 255,
                        ]),
                    ]);
                }
            }
        }

        return $rows;
    }

    /**
     * @param  array<string, mixed>  $definition
     * @param  array<string, mixed>  $input
     * @return array<string, string|null>
     */
    private function sharedItem(array $definition, array $input): array
    {
        return [
            'depot' => $definition['hasDepot'] ? $this->blankToNull($input['depot'] ?? null) : null,
            'customer' => $this->blankToNull($input['customer'] ?? null),
            'shipping' => $this->blankToNull($input['shipping'] ?? null),
        ];
    }

    private function blankToNull(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
