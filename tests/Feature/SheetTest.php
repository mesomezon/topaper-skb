<?php

namespace Tests\Feature;

use App\Livewire\SheetList;
use App\Models\Direction;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SheetTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_lines_split_and_roles_follow_the_old_screen(): void
    {
        $clerk = User::factory()->create(['role' => 'clerk']);
        $liftman = User::factory()->create(['role' => 'liftman']);
        $manager = User::factory()->create(['role' => 'manager']);

        $this->actingAs($clerk)->post('/admin/reports', [
            'inout_date' => '2026-11-30',
            'attachment_flag' => '1',
            'valid' => '1',
            'customer' => 'ダミー商事',
            'shipping' => '便ダミー',
            'depot' => '場所ダミー',
            'name' => "品A\n品B",
            'style_name' => "袋\n箱",
            'num_name' => "1\n2",
            'piece' => '10',
            'memo' => '確認メモ',
        ])->assertRedirect();

        $report = Report::query()->with('items')->first();
        $this->assertNotNull($report);
        $this->assertSame('2026-11-30', $report->inout_date->toDateString());
        $this->assertSame($clerk->id, $report->user_id);
        $this->assertSame('10', $report->piece);
        $this->assertCount(2, $report->items);
        $this->assertSame('品B', $report->items[1]->name);
        $this->assertSame('箱', $report->items[1]->style_name);
        $this->assertSame('ダミー商事', $report->items[0]->customer);
        $this->assertSame('場所ダミー', $report->items[0]->depot);

        $this->actingAs($clerk)->from('/admin/reports/create')->post('/admin/reports', [
            'inout_date' => '2026-11-30',
            'attachment_flag' => '1',
            'valid' => '1',
            'name' => "品A\n品B",
            'style_name' => '袋',
            'num_name' => '1',
        ])->assertRedirect('/admin/reports/create')->assertSessionHasErrors('lines');

        $this->actingAs($clerk)->post('/admin/reports', [
            'inout_date' => '2026-11-29',
            'attachment_flag' => '0',
            'valid' => '1',
            'name' => "品C\n品D",
            'style_name' => '袋',
            'blank_style_name' => '1',
            'num_name' => "3\n4",
        ])->assertRedirect();

        $blanked = Report::query()->whereDate('inout_date', '2026-11-29')->first();
        $this->assertSame(['', ''], $blanked->items->pluck('style_name')->all());

        $this->actingAs($liftman)->get('/admin/reports')->assertOk();
        $this->actingAs($liftman)->get('/admin/reports/'.$report->id)->assertOk();
        $this->actingAs($liftman)->get('/admin/reports/create')->assertForbidden();
        $this->actingAs($liftman)->get('/admin/reports/'.$report->id.'/pdf')->assertForbidden();
        $this->actingAs($liftman)->post('/admin/reports/'.$report->id.'/approval')->assertForbidden();

        $item = $report->items[0];
        $this->actingAs($liftman)
            ->post('/admin/report-items/'.$item->id.'/inspection')
            ->assertRedirect('/admin/reports/'.$report->id);
        $this->assertSame(1, $item->fresh()->inspection_flag);
        $this->assertSame($liftman->id, $item->fresh()->user_id);

        $this->actingAs($liftman)
            ->post('/admin/report-items/'.$item->id.'/piece', ['piece' => '8'])
            ->assertRedirect();
        $this->assertSame('8', $item->fresh()->piece);

        $this->actingAs($clerk)->post('/admin/reports/'.$report->id.'/approval')->assertForbidden();
        $this->actingAs($manager)
            ->post('/admin/reports/'.$report->id.'/approval')
            ->assertRedirect('/admin/reports/'.$report->id);
        $this->assertSame($manager->id, $report->fresh()->result_id);

        $pdf = $this->actingAs($clerk)->get('/admin/reports/'.$report->id.'/pdf');
        $pdf->assertOk();
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
    }

    public function test_direction_requires_palette_lines_and_search_is_partial(): void
    {
        $clerk = User::factory()->create(['role' => 'clerk']);

        $this->actingAs($clerk)->post('/admin/directions', [
            'inout_date' => '2026-11-30',
            'attachment_flag' => '1',
            'valid' => '1',
            'customer' => '東京倉庫',
            'shipping' => '便ダミー',
            'name' => '品A',
            'style_name' => '袋',
            'num_name' => '1',
            'palette_name' => '2',
            'memo' => '出荷',
        ])->assertRedirect();

        $direction = Direction::query()->with('items')->first();
        $this->assertSame('2', $direction->items[0]->palette_name);
        $this->assertNull($direction->items[0]->depot);

        $this->actingAs($clerk)->from('/admin/directions/create')->post('/admin/directions', [
            'inout_date' => '2026-11-30',
            'attachment_flag' => '1',
            'valid' => '1',
            'name' => "品A\n品B",
            'style_name' => '袋',
            'num_name' => '1',
            'palette_name' => '2',
        ])->assertSessionHasErrors('lines');

        Livewire::actingAs($clerk)
            ->test(SheetList::class, ['kind' => 'direction'])
            ->set('customerInput', '倉庫')
            ->call('applySearch')
            ->assertSee('東京倉庫');
    }
}
