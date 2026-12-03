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
    'direction_id',
    'user_id',
])]
class DirectionItem extends Model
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

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    public function sheet(): BelongsTo
    {
        return $this->direction();
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function passed(): bool
    {
        return $this->inspection_flag === Direction::INSPECTION_OK;
    }
}
