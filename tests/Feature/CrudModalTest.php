<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\PackageOrder;
use App\Models\Requirement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudModalTest extends TestCase
{
    use RefreshDatabase;

    private function package(): Package
    {
        $package = Package::query()->create(['name' => 'Umroh Reguler', 'price' => 30000000, 'description' => 'Hotel bintang 4', 'duration_days' => 9]);
        $package->departures()->create(['departure_date' => now()->addMonth()->toDateString(), 'quota' => 10]);

        return $package;
    }

    public function test_package_and_departure_pages_edit_in_modals_without_separate_edit_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = $this->package();
        $departure = $package->departures()->first();

        $this->actingAs($admin)->get(route('admin.packages'))
            ->assertOk()
            ->assertSee('package-edit-'.$package->id, false);

        $this->actingAs($admin)->get(route('admin.packages.departures', $package))
            ->assertOk()
            ->assertSee('departure-edit-'.$departure->id, false);

        $this->actingAs($admin)->get('/admin/packages/'.$package->id.'/edit')->assertNotFound();
        $this->actingAs($admin)->get('/admin/requirements/1/edit')->assertNotFound();
    }

    public function test_failed_package_update_reopens_the_same_edit_modal(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = $this->package();

        $this->actingAs($admin)->from(route('admin.packages'))
            ->put(route('admin.packages.update', $package), ['_dialog' => 'edit-'.$package->id, 'name' => '', 'duration_days' => 9, 'price' => 1000, 'description' => 'x'])
            ->assertRedirect(route('admin.packages'))
            ->assertSessionHasErrors('name');

        $this->actingAs($admin)->get(route('admin.packages'))->assertOk();
    }

    public function test_jamaah_registers_from_dashboard_modal_and_phone_is_saved(): void
    {
        Requirement::query()->delete();
        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $package = $this->package();
        $departure = $package->departures()->first();

        $this->actingAs($jamaah)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('order-modal-'.$package->id, false)
            ->assertSee('Daftar paket ini');

        $this->actingAs($jamaah)->post(route('orders.store', $package), [
            'departure_id' => $departure->id,
            'traveler_count' => 2,
            'phone' => '081234567890',
        ])->assertRedirect(route('dashboard'));

        $this->assertSame(1, PackageOrder::query()->where('user_id', $jamaah->id)->count());
        $this->assertSame('6281234567890', $jamaah->fresh()->phone);
        $this->assertSame(8, $departure->fresh()->quota);
    }

    public function test_admin_cannot_register_and_does_not_see_the_register_modal(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = $this->package();

        $this->actingAs($admin)->get(route('dashboard'))->assertOk()->assertDontSee('order-modal-'.$package->id, false);
        $this->actingAs($admin)->post(route('orders.store', $package), ['departure_id' => 1, 'traveler_count' => 1, 'phone' => '081234567890'])->assertForbidden();
    }

    public function test_jamaah_has_package_page_that_opens_registration_modal(): void
    {
        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $package = $this->package();

        $this->actingAs($jamaah)->get(route('packages.browse'))
            ->assertOk()
            ->assertSee('Pilih Paket Umroh')
            ->assertSee('data-modal-open="order-modal-'.$package->id.'"', false)
            ->assertSee('id="order-modal-'.$package->id.'"', false)
            ->assertSee('Kirim pendaftaran');

        $this->actingAs($jamaah)->get(route('dashboard'))->assertOk()->assertSee(route('packages.browse'), false);
    }

    public function test_admin_is_redirected_away_from_jamaah_package_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('packages.browse'))->assertRedirect(route('admin.packages'));
    }
}
