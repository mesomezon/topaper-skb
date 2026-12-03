<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'abbreviation', 'valid'])]
class Customer extends Model
{
    /** 有効。 */
    public const VALID_OK = 1;

    /** 無効。 */
    public const VALID_NG = 0;

    /** 削除しないお客様。名前の完全一致で判定する。 */
    public const UNCLASSIFIED_NAME = '未分類';

    public function isUnclassified(): bool
    {
        return $this->name === self::UNCLASSIFIED_NAME;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'valid' => 'integer',
        ];
    }
}
