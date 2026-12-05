<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\PackageOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportPageTest extends TestCase
{
    use RefreshDatabase;

    private function seedOrders(): void
    {
        $user = User::factory()->create(['role' => 'jamaah']);

        foreach ([['Umroh Reguler', 30000000, 'approved', 2], ['Haji Khusus', 200000000, 'pending', 1]] as $i => [$name, $price, $status, $count]) {
            $package = Package::query()->create(['name' => $name, 'price' => $price, 'description' => 'x', 'duration_days' => 9]);
            $departure = $package->departures()->create(['departure_date' => now()->addDays(60 + $i)->toDateString(), 'quota' => 8]);
            PackageOrder::query()->create([
                'user_id' => $user->id, 'package_id' => $package->id, 'package_departure_id' => $departure->id,
                'traveler_count' => $count, 'total_price' => $price * $count, 'status' => $status,
            ]);
        }
    }

    public function test_admin_sees_totals_and_type_split(): void
    {
        $this->seedOrders();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Rp 60.000.000')
            ->assertSee('Umroh Reguler')
            ->assertSee('Haji Khusus');
    }

    public function test_type_filter_limits_rows(): void
    {
        $this->seedOrders();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.reports.index', ['type' => 'haji']))
            ->assertOk()
            ->assertSee('Haji Khusus')
            ->assertDontSee('Umroh Reguler');
    }

    public function test_csv_export_and_access_control(): void
    {
        $this->seedOrders();
        $admin = User::factory()->create(['role' => 'admin']);
        $jamaah = User::factory()->create(['role' => 'jamaah']);

        $response = $this->actingAs($admin)->get(route('admin.reports.index', ['export' => 'csv']));
        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('Haji Khusus', $response->streamedContent());

        $this->actingAs($jamaah)->get(route('admin.reports.index'))->assertForbidden();
    }
}
