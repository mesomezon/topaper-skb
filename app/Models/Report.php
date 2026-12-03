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
class Report extends Model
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
            'key' => 'reports',
            'livewire' => 'report',
            'model' => self::class,
            'item' => ReportItem::class,
            'foreign' => 'report_id',
            'route' => 'admin.reports',
            'param' => 'report',
            'itemParam' => 'reportItem',
            'hasDepot' => true,
            'hasHeaderPiece' => true,
            'lineColumns' => ['name', 'style_name', 'num_name'],
            'pdfTitle' => '入荷連絡書・受入検査報告書',
            'pdfDate' => '入荷日',
            'filename' => '入荷連絡書',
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
        return $this->hasMany(ReportItem::class)->orderBy('id');
    }

    public function inoutDateLabel(): string
    {
        return self::japaneseDate($this->inout_date);
    }

    public function workDateLabel(): string
    {
        return self::japaneseDate($this->work_date, false);
    }

    public static function japaneseDate(mixed $date, bool $withWeek = true): string
    {
        if ($date === null) {
            return '';
        }

        $carbon = $date instanceof \Carbon\CarbonInterface ? $date : \Carbon\Carbon::parse($date);
        $label = $carbon->format('Y年m月d日');

        if (! $withWeek) {
            return $label;
        }

        $weeks = ['日', '月', '火', '水', '木', '金', '土'];

        return $label.'（'.$weeks[$carbon->dayOfWeek].'）';
    }

    public static function japaneseDateTime(mixed $date): string
    {
        if ($date === null) {
            return '';
        }

        $carbon = $date instanceof \Carbon\CarbonInterface ? $date : \Carbon\Carbon::parse($date);

        return self::japaneseDate($carbon).' '.$carbon->format('H時i分s秒');
    }
}
