<?php

namespace Tests\Feature;

use App\Livewire\CustomerList;
use App\Livewire\DepotList;
use App\Livewire\ShippingList;
use App\Livewire\UserList;
use App\Models\Customer;
use App\Models\Depot;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_retired_clerk_is_rejected_and_inactive_manager_can_login(): void
    {
        User::factory()->create([
            'username' => 'retired',
            'role' => 'clerk',
            'status' => User::STATUS_RETIREMENT,
        ]);
        User::factory()->create([
            'username' => 'boss',
            'role' => 'manager',
            'status' => User::STATUS_RETIREMENT,
        ]);

        $this->from('/login')->post('/login', [
            'username' => 'retired',
            'password' => 'pass1234',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors([
                'username' => '無効なユーザーのログインです',
            ]);
        $this->assertGuest();

        $this->post('/login', [
            'username' => 'boss',
            'password' => 'pass1234',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_liftman_cannot_open_master_screens(): void
    {
        $liftman = User::factory()->create(['role' => 'liftman']);
        $clerk = User::factory()->create(['role' => 'clerk']);

        $this->actingAs($liftman)->get('/admin/users')->assertForbidden();
        $this->actingAs($liftman)->get('/admin/customers')->assertForbidden();
        $this->actingAs($liftman)->get('/admin/shippings')->assertForbidden();
        $this->actingAs($liftman)->get('/admin/depots')->assertForbidden();
        $this->actingAs($clerk)->get('/admin/users')->assertOk();
        $this->actingAs($clerk)->get('/admin/customers')->assertOk();
        $this->actingAs($clerk)->get('/admin/shippings')->assertOk();
        $this->actingAs($clerk)->get('/admin/depots')->assertOk();
    }

    public function test_protected_rows_follow_role_and_name(): void
    {
        $clerk = User::factory()->create(['role' => 'clerk']);
        $system = User::factory()->create(['role' => 'system']);
        $manager = User::factory()->create(['role' => 'manager']);
        $unclassified = Customer::query()->create([
            'name' => '未分類',
            'abbreviation' => '未分類',
            'valid' => Customer::VALID_OK,
        ]);
        $other = Customer::query()->create([
            'name' => 'ダミー商事',
            'abbreviation' => 'ダミー',
            'valid' => Customer::VALID_OK,
        ]);

        $this->assertFalse($clerk->can('update', $system));
        $this->assertFalse($clerk->can('delete', $system));
        $this->assertTrue($clerk->can('update', $manager));
        $this->assertFalse($clerk->can('delete', $manager));
        $this->assertFalse($clerk->can('delete', $clerk));
        $this->assertFalse($clerk->can('delete', $unclassified));
        $this->assertTrue($clerk->can('delete', $other));

        $unclassifiedShipping = Shipping::query()->create([
            'name' => '未分類',
            'abbreviation' => '未分類',
            'valid' => Shipping::VALID_OK,
        ]);
        $otherShipping = Shipping::query()->create([
            'name' => '便ダミー',
            'abbreviation' => '便',
            'valid' => Shipping::VALID_OK,
        ]);
        $unclassifiedDepot = Depot::query()->create([
            'name' => '未分類',
            'abbreviation' => '未分類',
            'valid' => Depot::VALID_OK,
        ]);
        $otherDepot = Depot::query()->create([
            'name' => '場所ダミー',
            'abbreviation' => '場所',
            'valid' => Depot::VALID_OK,
        ]);

        $this->assertFalse($clerk->can('delete', $unclassifiedShipping));
        $this->assertTrue($clerk->can('delete', $otherShipping));
        $this->assertFalse($clerk->can('delete', $unclassifiedDepot));
        $this->assertTrue($clerk->can('delete', $otherDepot));
    }

    public function test_blank_password_on_edit_is_kept_and_short_password_is_rejected(): void
    {
        $system = User::factory()->create(['role' => 'system']);
        $target = User::factory()->create([
            'role' => 'liftman',
            'password' => 'pass1234',
        ]);
        $hash = $target->password;

        Livewire::actingAs($system)
            ->test(UserList::class)
            ->call('edit', $target->id)
            ->set('password', '')
            ->set('password_confirmation', '')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame($hash, $target->fresh()->password);

        Livewire::actingAs($system)
            ->test(UserList::class)
            ->set('name', '新規')
            ->set('abbreviation', '新規')
            ->set('username', 'newuser')
            ->set('password', 'short')
            ->set('password_confirmation', 'short')
            ->set('role', 'liftman')
            ->set('status', '1')
            ->call('save')
            ->assertHasErrors(['password' => 'min']);
    }

    public function test_customer_name_search_uses_partial_match(): void
    {
        $clerk = User::factory()->create(['role' => 'clerk']);
        Customer::query()->create([
            'name' => '東京倉庫',
            'abbreviation' => '東倉',
            'valid' => Customer::VALID_OK,
        ]);

        Livewire::actingAs($clerk)
            ->test(CustomerList::class)
            ->set('searchNameInput', '倉庫')
            ->call('applySearch')
            ->assertSee('東京倉庫')
            ->set('searchNameInput', '')
            ->set('searchAbbreviationInput', '東')
            ->call('applySearch')
            ->assertSee('東京倉庫');
    }

    public function test_shipping_and_depot_name_search_uses_partial_match(): void
    {
        $clerk = User::factory()->create(['role' => 'clerk']);
        Shipping::query()->create([
            'name' => '便ダミー',
            'abbreviation' => '便',
            'valid' => Shipping::VALID_OK,
        ]);
        Depot::query()->create([
            'name' => '場所ダミー',
            'abbreviation' => '場所',
            'valid' => Depot::VALID_OK,
        ]);

        Livewire::actingAs($clerk)
            ->test(ShippingList::class)
            ->set('searchNameInput', '便')
            ->call('applySearch')
            ->assertSee('便ダミー')
            ->set('searchNameInput', '')
            ->set('searchAbbreviationInput', '便')
            ->call('applySearch')
            ->assertSee('便ダミー');

        Livewire::actingAs($clerk)
            ->test(DepotList::class)
            ->set('searchNameInput', '場所')
            ->call('applySearch')
            ->assertSee('場所ダミー')
            ->set('searchNameInput', '')
            ->set('searchAbbreviationInput', '場')
            ->call('applySearch')
            ->assertSee('場所ダミー');
    }
}
