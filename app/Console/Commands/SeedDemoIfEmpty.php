<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SeedDemoIfEmpty extends Command
{
    protected $signature = 'demo:seed-if-empty';

    protected $description = 'ユーザーが無いときだけダミーデータを入れる';

    public function handle(): int
    {
        if (User::query()->exists()) {
            $this->info('ダミーデータは既にあるので投入しません。');

            return self::SUCCESS;
        }

        $this->call('db:seed', ['--force' => true]);

        return self::SUCCESS;
    }
}
