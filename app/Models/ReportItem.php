<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'depot',
    'name',
    'style_name',
    'num_name',
    'palette_name',
    'piece',
    'customer',
    'shipping',
    'inspection_flag',
    'memo',
    'report_id',
    'user_id',
])]
class ReportItem extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'inspection_flag' => 'integer',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function sheet(): BelongsTo
    {
        return $this->report();
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function passed(): bool
    {
        return $this->inspection_flag === Report::INSPECTION_OK;
    }
}
