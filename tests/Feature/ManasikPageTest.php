<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManasikPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_follows_the_manasik_date_and_reminder_window(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = Package::query()->create(['name' => 'Umroh Reguler', 'price' => 1, 'description' => 'x', 'duration_days' => 9]);
        $package->departures()->create(['departure_date' => now()->addDays(40)->toDateString(), 'manasik_date' => null, 'quota' => 5]);
        $package->departures()->create(['departure_date' => now()->addDays(41)->toDateString(), 'manasik_date' => now()->addDays(3)->toDateString(), 'quota' => 5]);
        $package->departures()->create(['departure_date' => now()->addDays(60)->toDateString(), 'manasik_date' => now()->addDays(30)->toDateString(), 'quota' => 5]);

        $this->actingAs($admin)->get(route('admin.manasik.index'))
            ->assertOk()
            ->assertSee('Belum diatur')
            ->assertSee('Pengingat berjalan')
            ->assertSee('Terjadwal')
            ->assertSee('H-7');
    }

    public function test_manasik_date_can_be_saved_and_cleared(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = Package::query()->create(['name' => 'Umroh Reguler', 'price' => 1, 'description' => 'x', 'duration_days' => 9]);
        $departure = $package->departures()->create(['departure_date' => now()->addDays(40)->toDateString(), 'quota' => 5]);
        $date = now()->addDays(20)->toDateString();

        $this->actingAs($admin)->put(route('admin.manasik.update', $departure), ['manasik_date' => $date])->assertRedirect();
        $this->assertSame($date, $departure->fresh()->manasik_date->toDateString());

        $this->actingAs($admin)->put(route('admin.manasik.update', $departure), ['manasik_date' => ''])->assertRedirect();
        $this->assertNull($departure->fresh()->manasik_date);
    }
}
