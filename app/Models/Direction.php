<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'work_date',
    'type',
    'issue_flag',
    'inout_date',
    'attachment_flag',
    'valid',
    'palette',
    'piece',
    'memo',
    'lock',
    'user_id',
    'result_id',
    'confirm_id',
    'issue_id',
])]
class Direction extends Model
{
    public const VALID_OK = 1;

    public const VALID_NG = 0;

    public const ATTACHMENT_OK = 1;

    public const ATTACHMENT_NG = 0;

    public const INSPECTION_OK = 1;

    public const INSPECTION_NG = 0;

    /**
     * @return array<string, mixed>
     */
    public static function definition(): array
    {
        return [
            'key' => 'directions',
            'livewire' => 'direction',
            'model' => self::class,
            'item' => DirectionItem::class,
            'foreign' => 'direction_id',
            'route' => 'admin.directions',
            'param' => 'direction',
            'itemParam' => 'directionItem',
            'hasDepot' => false,
            'hasHeaderPiece' => false,
            'lineColumns' => ['name', 'style_name', 'num_name', 'palette_name'],
            'pdfTitle' => '出荷指示書・出荷前検査報告書',
            'pdfDate' => '出荷日',
            'filename' => '出荷指示書',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'name' => 'date',
            'work_date' => 'date',
            'inout_date' => 'date',
            'type' => 'integer',
            'issue_flag' => 'integer',
            'attachment_flag' => 'integer',
            'valid' => 'integer',
            'lock' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(User::class, 'result_id');
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirm_id');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issue_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(DirectionItem::class)->orderBy('id');
    }

    public function inoutDateLabel(): string
    {
        return Report::japaneseDate($this->inout_date);
    }

    public function workDateLabel(): string
    {
        return Report::japaneseDate($this->work_date, false);
    }
}
