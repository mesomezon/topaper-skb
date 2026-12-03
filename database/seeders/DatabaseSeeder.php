<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Depot;
use App\Models\Direction;
use App\Models\Report;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * 確認用のダミーだけを入れる。パスワードは pass1234。
     * ログイン用の5件と、各マスタの「未分類」は件数に含めない。
     */
    public function run(): void
    {
        $this->seedUsers();
        $this->seedCustomers();
        $this->seedShippings();
        $this->seedDepots();
        $this->seedSheets();
    }

    private function seedUsers(): void
    {
        $accounts = [
            ['name' => 'システム管理者', 'abbreviation' => 'システム', 'username' => 'system', 'role' => 'system', 'status' => User::STATUS_ENROLLMENT],
            ['name' => '部長', 'abbreviation' => '部長', 'username' => 'manager', 'role' => 'manager', 'status' => User::STATUS_ENROLLMENT],
            ['name' => '事務', 'abbreviation' => '事務', 'username' => 'clerk', 'role' => 'clerk', 'status' => User::STATUS_ENROLLMENT],
            ['name' => 'リフトマン', 'abbreviation' => 'リフト', 'username' => 'liftman', 'role' => 'liftman', 'status' => User::STATUS_ENROLLMENT],
            ['name' => '退職ダミー', 'abbreviation' => '退職', 'username' => 'retired', 'role' => 'clerk', 'status' => User::STATUS_RETIREMENT],
        ];

        foreach ($accounts as $user) {
            $this->saveUser($user);
        }

        $families = ['佐藤', '鈴木', '高橋', '田中', '伊藤', '渡辺', '山本', '中村', '小林', '加藤', '吉田', '山田', '佐々木', '山口', '松本', '井上', '木村', '林', '斎藤', '清水', '山崎', '森', '池田', '橋本', '阿部', '石川', '山下', '中島', '石井', '小川'];
        $givens = ['健一', '翔太', '大輔', '美咲', '陽子', '直樹', '裕子', '蓮'];
        $roles = ['liftman', 'liftman', 'clerk', 'liftman'];

        for ($i = 1; $i <= 100; $i++) {
            $family = $families[($i - 1) % count($families)];
            $given = $givens[intdiv($i - 1, count($families)) % count($givens)];
            $status = User::STATUS_ENROLLMENT;

            if ($i % 17 === 0) {
                $status = User::STATUS_RETIREMENT;
            } elseif ($i % 23 === 0) {
                $status = User::STATUS_SUSPENSION;
            }

            $this->saveUser([
                'name' => $family.$given,
                'abbreviation' => $family,
                'username' => 'user'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'role' => $i % 20 === 0 ? 'manager' : $roles[$i % count($roles)],
                'status' => $status,
            ]);
        }
    }

    /**
     * @param  array{name: string, abbreviation: string, username: string, role: string, status: int}  $user
     */
    private function saveUser(array $user): void
    {
        User::query()->updateOrCreate(
            ['username' => $user['username']],
            $user + ['password' => 'pass1234'],
        );
    }

    private function seedCustomers(): void
    {
        Customer::query()->updateOrCreate(
            ['name' => Customer::UNCLASSIFIED_NAME],
            ['abbreviation' => '未分類', 'valid' => Customer::VALID_OK],
        );

        $customers = [
            ['大阪ケミカル', '大ケミ'],
            ['堺油脂工業', '堺油脂'],
            ['阪神溶剤', '阪神'],
            ['淀川薬品', '淀川'],
            ['北浜化学', '北浜'],
            ['神戸液送', '神液'],
            ['尼崎樹脂', '尼樹脂'],
            ['西宮塗料', '西塗料'],
            ['枚方工業薬品', '枚方'],
            ['吹田ケミカル', '吹田'],
            ['東大阪溶剤', '東溶剤'],
            ['八尾油脂', '八尾'],
            ['岸和田化学', '岸化学'],
            ['泉佐野液送', '泉液'],
            ['和歌山薬品', '和歌山'],
            ['洛北化学', '洛北'],
            ['姫路塗料', '姫塗料'],
            ['高槻樹脂', '高樹脂'],
            ['茨木溶剤', '茨溶剤'],
            ['豊中ケミカル', '豊中'],
        ];

        foreach ($customers as $index => [$name, $abbreviation]) {
            Customer::query()->updateOrCreate(
                ['name' => $name],
                [
                    'abbreviation' => $abbreviation,
                    'valid' => $index % 5 === 4 ? Customer::VALID_NG : Customer::VALID_OK,
                ],
            );
        }
    }

    private function seedShippings(): void
    {
        Shipping::query()->updateOrCreate(
            ['name' => Shipping::UNCLASSIFIED_NAME],
            ['abbreviation' => '未分類', 'valid' => Shipping::VALID_OK],
        );

        $shippings = [
            ['先方車A', '先方A'],
            ['先方車B', '先方B'],
            ['先方車C', '先方C'],
            ['自社1号車', '自社1'],
            ['自社2号車', '自社2'],
            ['自社3号車', '自社3'],
            ['大阪路線', '大阪路'],
            ['神戸路線', '神戸路'],
            ['京都路線', '京都路'],
            ['奈良路線', '奈良路'],
            ['和歌山路線', '和線路'],
            ['チャーター午前', 'チャ午'],
            ['チャーター午後', 'チャ後'],
            ['タンクローリー1', 'タンク1'],
            ['タンクローリー2', 'タンク2'],
            ['ドラム配送', 'ドラム'],
            ['コンテナ便', 'コンテナ'],
            ['宅配便', '宅配'],
            ['持込', '持込'],
            ['引取', '引取'],
            ['夜間便', '夜間'],
            ['早朝便', '早朝'],
            ['定期便A', '定期A'],
            ['定期便B', '定期B'],
            ['スポット便', 'スポット'],
            ['傭車A', '傭車A'],
            ['傭車B', '傭車B'],
            ['フェリー便', 'フェリー'],
            ['鉄道便', '鉄道'],
            ['航空便', '航空'],
        ];

        foreach ($shippings as $index => [$name, $abbreviation]) {
            Shipping::query()->updateOrCreate(
                ['name' => $name],
                [
                    'abbreviation' => $abbreviation,
                    'valid' => $index % 6 === 5 ? Shipping::VALID_NG : Shipping::VALID_OK,
                ],
            );
        }
    }

    private function seedDepots(): void
    {
        Depot::query()->updateOrCreate(
            ['name' => Depot::UNCLASSIFIED_NAME],
            ['abbreviation' => '未分類', 'valid' => Depot::VALID_OK],
        );

        $depots = [
            ['液槽A', '液A', Depot::VALID_OK],
            ['液槽B', '液B', Depot::VALID_OK],
            ['油槽1', '油1', Depot::VALID_OK],
            ['油槽2', '油2', Depot::VALID_OK],
            ['ドラム置場', 'ドラム', Depot::VALID_OK],
            ['危険物倉庫', '危険物', Depot::VALID_OK],
            ['常温倉庫', '常温', Depot::VALID_OK],
            ['冷蔵倉庫', '冷蔵', Depot::VALID_OK],
            ['屋外ヤード', 'ヤード', Depot::VALID_NG],
            ['充填室', '充填', Depot::VALID_OK],
        ];

        foreach ($depots as [$name, $abbreviation, $valid]) {
            Depot::query()->updateOrCreate(
                ['name' => $name],
                [
                    'abbreviation' => $abbreviation,
                    'valid' => $valid,
                ],
            );
        }
    }

    /**
     * 入荷連絡書と出荷指示書を200件ずつ作る。
     * 入荷日・出荷日は2026年12月1日から2027年1月31日の平日。
     * 再実行しても200件のままになるよう、既存の伝票は入れ直す。
     */
    private function seedSheets(): void
    {
        $dates = $this->weekdayDates('2026-12-01', '2027-01-31');
        $customers = Customer::query()
            ->where('valid', Customer::VALID_OK)
            ->where('name', '!=', Customer::UNCLASSIFIED_NAME)
            ->where('name', 'not like', '%ダミー%')
            ->orderBy('id')
            ->pluck('name')
            ->all();
        $shippings = Shipping::query()
            ->where('valid', Shipping::VALID_OK)
            ->where('name', '!=', Shipping::UNCLASSIFIED_NAME)
            ->where('name', 'not like', '%ダミー%')
            ->orderBy('id')
            ->pluck('name')
            ->all();
        $depots = Depot::query()
            ->where('valid', Depot::VALID_OK)
            ->where('name', '!=', Depot::UNCLASSIFIED_NAME)
            ->where('name', 'not like', '%ダミー%')
            ->orderBy('id')
            ->pluck('name')
            ->all();
        $authors = User::query()
            ->where('status', User::STATUS_ENROLLMENT)
            ->whereIn('role', ['clerk', 'manager'])
            ->orderBy('id')
            ->pluck('id')
            ->all();
        $managers = User::query()
            ->where('status', User::STATUS_ENROLLMENT)
            ->where('role', 'manager')
            ->orderBy('id')
            ->pluck('id')
            ->all();
        $clerks = User::query()
            ->where('status', User::STATUS_ENROLLMENT)
            ->where('role', 'clerk')
            ->orderBy('id')
            ->pluck('id')
            ->all();
        $inspectors = User::query()
            ->where('status', User::STATUS_ENROLLMENT)
            ->whereIn('role', ['liftman', 'clerk', 'manager'])
            ->orderBy('id')
            ->pluck('id')
            ->all();

        Schema::disableForeignKeyConstraints();
        DB::table('report_items')->truncate();
        DB::table('reports')->truncate();
        DB::table('direction_items')->truncate();
        DB::table('directions')->truncate();
        Schema::enableForeignKeyConstraints();

        $now = now();

        DB::transaction(function () use ($dates, $customers, $shippings, $depots, $authors, $managers, $clerks, $inspectors, $now) {
            $this->insertSheets(Report::class, 'report_items', 'report_id', true, $dates, $customers, $shippings, $depots, $authors, $managers, $clerks, $inspectors, $now);
            $this->insertSheets(Direction::class, 'direction_items', 'direction_id', false, $dates, $customers, $shippings, $depots, $authors, $managers, $clerks, $inspectors, $now);
        });
    }

    /**
     * @param  class-string<Report|Direction>  $model
     * @param  list<string>  $dates
     * @param  list<string>  $customers
     * @param  list<string>  $shippings
     * @param  list<string>  $depots
     * @param  list<int>  $authors
     * @param  list<int>  $managers
     * @param  list<int>  $clerks
     * @param  list<int>  $inspectors
     */
    private function insertSheets(
        string $model,
        string $itemTable,
        string $foreignKey,
        bool $isReport,
        array $dates,
        array $customers,
        array $shippings,
        array $depots,
        array $authors,
        array $managers,
        array $clerks,
        array $inspectors,
        Carbon $now,
    ): void {
        $products = ['トルエン', 'キシレン', 'メタノール', '酢酸エチル', 'IPA', 'アセトン', 'MEK', 'エタノール', 'ノルマルヘキサン', 'ブチルセロソルブ', '灯油', '軽油', 'マシン油', '作動油', 'ギヤ油', 'シンナー', '塗料用溶剤', '可塑剤', '樹脂溶液', '界面活性剤'];
        $styles = ['ドラム缶', '一斗缶', 'ペール缶', 'ポリ缶', '袋', 'フレコン', 'IBC'];
        $quantities = ['1', '2', '4', '5', '8', '10', '16', '20'];
        $palettes = ['1', '2', '3', '4'];
        $memos = [null, null, null, null, '午前着希望', '危険物', '先方立会', '温度管理', '分納', '伝票後送'];
        $lineCounts = [1, 1, 2, 2, 2, 3, 3, 4];
        $slots = $this->spreadAcrossDates($dates, 200);

        foreach ($slots as $index => $date) {
            $lines = $lineCounts[$index % count($lineCounts)];
            $approved = $index % 3 !== 2;
            $piece = 0;
            $items = [];

            for ($line = 0; $line < $lines; $line++) {
                $quantity = $quantities[($index + $line) % count($quantities)];
                $piece += (int) $quantity;
                $inspected = ($index + $line) % 3 !== 0;
                $items[] = [
                    'depot' => $isReport ? $depots[$index % count($depots)] : null,
                    'name' => $products[($index + $line) % count($products)],
                    'style_name' => $styles[($index + $line) % count($styles)],
                    'num_name' => $quantity,
                    'palette_name' => $isReport ? null : $palettes[($index + $line) % count($palettes)],
                    'piece' => null,
                    'customer' => $customers[$index % count($customers)],
                    'shipping' => $shippings[($index * 3) % count($shippings)],
                    'inspection_flag' => $inspected ? 1 : 0,
                    'memo' => null,
                    'user_id' => $inspected ? $inspectors[($index + $line) % count($inspectors)] : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            $sheet = $model::query()->create([
                'name' => $date,
                'work_date' => $date,
                'type' => 1,
                'issue_flag' => 0,
                'inout_date' => $date,
                'attachment_flag' => $index % 10 === 0 ? 0 : 1,
                'valid' => $index % 12 === 0 ? 0 : 1,
                'palette' => null,
                'piece' => $isReport ? (string) $piece : null,
                'memo' => $memos[$index % count($memos)],
                'lock' => 0,
                'user_id' => $authors[$index % count($authors)],
                'result_id' => $approved ? $managers[$index % count($managers)] : null,
                'confirm_id' => $approved && $index % 2 === 0 ? $clerks[$index % count($clerks)] : null,
                'issue_id' => $approved && $index % 4 === 0 ? $clerks[($index + 1) % count($clerks)] : null,
            ]);

            foreach ($items as &$item) {
                $item[$foreignKey] = $sheet->id;
            }
            unset($item);

            DB::table($itemTable)->insert($items);
        }
    }

    /**
     * @return list<string>
     */
    private function weekdayDates(string $start, string $end): array
    {
        $dates = [];
        $date = Carbon::parse($start);
        $last = Carbon::parse($end);

        while ($date->lessThanOrEqualTo($last)) {
            if (! $date->isWeekend()) {
                $dates[] = $date->toDateString();
            }

            $date->addDay();
        }

        return $dates;
    }

    /**
     * 200件を平日へ均等に割り、余った件数は前の日から足す。
     *
     * @param  list<string>  $dates
     * @return list<string>
     */
    private function spreadAcrossDates(array $dates, int $total): array
    {
        $perDay = intdiv($total, count($dates));
        $extra = $total % count($dates);
        $slots = [];

        foreach ($dates as $index => $date) {
            $count = $perDay + ($index < $extra ? 1 : 0);

            for ($i = 0; $i < $count; $i++) {
                $slots[] = $date;
            }
        }

        return $slots;
    }
}
