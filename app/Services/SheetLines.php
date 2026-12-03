<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;

/**
 * 品名、荷姿、数量、パレット数を改行で明細に分ける。
 * 「入力なし」の列は、いちばん長い列の行数まで空にする。
 */
class SheetLines
{
    /**
     * @param  array<string, string|null>  $texts
     * @param  array<string, bool>  $blanks
     * @return list<array<string, string>>
     */
    public function rows(array $texts, array $blanks): array
    {
        $parsed = [];

        foreach ($texts as $column => $text) {
            $parsed[$column] = explode("\n", str_replace(["\r\n", "\r"], "\n", (string) $text));
        }

        $max = max(array_map('count', $parsed));

        foreach ($blanks as $column => $blank) {
            if ($blank && array_key_exists($column, $parsed)) {
                $parsed[$column] = array_fill(0, $max, '');
            }
        }

        $counts = array_unique(array_map('count', $parsed));

        if (count($counts) !== 1) {
            throw ValidationException::withMessages([
                'lines' => 'テキストエリアの行数が一致しません',
            ]);
        }

        $rows = [];
        $count = (int) reset($counts);

        for ($index = 0; $index < $count; $index++) {
            $row = [];

            foreach ($parsed as $column => $lines) {
                $row[$column] = $lines[$index];
            }

            $rows[] = $row;
        }

        return $rows;
    }
}
