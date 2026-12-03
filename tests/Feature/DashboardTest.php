<?php

namespace Tests\Feature;

use App\Models\Direction;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_dashboard_uses_the_latest_month_and_counts_valid_sheets(): void
    {
        $user = User::factory()->create(['role' => 'liftman']);
        $this->sheet(Report::class, '2026-12-01', '十二月商事', 'ドラム置場', '持込');
        $this->sheet(Report::class, '2027-01-04', '大阪ケミカル', '液槽A', '先方車A', items: 2);
        $this->sheet(Report::class, '2027-01-04', '堺油脂工業', '油槽1', '自社1号車');
        $this->sheet(Report::class, '2027-01-04', '無効商事', '液槽B', '先方車B', valid: Report::VALID_NG);
        $this->sheet(Report::class, '2027-01-05', '', '液槽A', '先方車A');
        $this->sheet(Direction::class, '2027-01-06', '大阪ケミカル', '液槽A', '先方車A');

        $summary = $this->summary($this->actingAs($user)->get('/dashboard')->assertOk());

        $this->assertSame('2027-01', $summary['month']);
        $this->assertSame(3, $summary['reports']['total']);
        $this->assertSame(2, $summary['daily']['reports'][3]);
        $this->assertSame(0, $summary['daily']['reports'][2]);
        $this->assertSame(
            [['label' => '大阪ケミカル', 'count' => 1], ['label' => '堺油脂工業', 'count' => 1], ['label' => '未設定', 'count' => 1]],
            $summary['reports']['customers'],
        );
        $this->assertSame(
            [['label' => '液槽A', 'count' => 2], ['label' => '油槽1', 'count' => 1]],
            $summary['reports']['depots'],
        );
        $this->assertSame(1, $summary['directions']['total']);
        $this->assertSame([], $summary['directions']['depots']);
        $this->assertSame([['label' => '先方車A', 'count' => 1]], $summary['directions']['shippings']);

        $december = $this->summary($this->actingAs($user)->get('/dashboard?month=2026-12')->assertOk());

        $this->assertSame('2026-12', $december['month']);
        $this->assertSame(1, $december['reports']['total']);
        $this->assertSame(0, $december['directions']['total']);
    }

    /**
     * @param  class-string<Report|Direction>  $model
     */
    private function sheet(string $model, string $date, string $customer, string $depot, string $shipping, int $valid = 1, int $items = 1): void
    {
        $sheet = $model::query()->create([
            'work_date' => $date,
            'inout_date' => $date,
            'attachment_flag' => 1,
            'valid' => $valid,
            'user_id' => User::factory()->create()->id,
        ]);

        for ($index = 0; $index < $items; $index++) {
            $sheet->items()->create([
                'customer' => $customer,
                'depot' => $depot,
                'shipping' => $shipping,
                'name' => 'トルエン',
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function summary(\Illuminate\Testing\TestResponse $response): array
    {
        preg_match('/<script id="dashboard-data" type="application\/json">(.*?)<\/script>/s', $response->getContent(), $matches);

        return json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);
    }
}
