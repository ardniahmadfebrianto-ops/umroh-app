<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\PackageDeparture;
use App\Models\PackageOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrdersPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_orders_page_shows_detail_modal_with_approve_action(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $jamaah = User::factory()->create(['role' => 'jamaah', 'name' => 'Siti Aminah', 'phone' => '6281234567890']);
        $package = Package::query()->create(['name' => 'Umroh Reguler', 'price' => 30000000, 'description' => 'x', 'duration_days' => 9]);
        $departure = $package->departures()->create(['departure_date' => now()->addMonth()->toDateString(), 'quota' => 10]);
        PackageOrder::query()->create([
            'user_id' => $jamaah->id, 'package_id' => $package->id, 'package_departure_id' => $departure->id,
            'traveler_count' => 2, 'total_price' => 60000000, 'status' => 'pending', 'requirement_answers' => [],
        ]);

        $this->actingAs($admin)->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('data-dialog-open', false)
            ->assertSee('Detail pendaftaran')
            ->assertSee('6281234567890')
            ->assertSee('Setujui pendaftaran');
    }
}
