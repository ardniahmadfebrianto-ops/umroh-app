<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_quick_actions_and_pending_stat(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Rahmat Hidayat']);

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee("Assalamu'alaikum, Rahmat", false)
            ->assertSee('Tinjau pendaftaran')
            ->assertSee('Menunggu persetujuan');
    }

    public function test_jamaah_dashboard_shows_own_quick_actions_without_admin_links(): void
    {
        $jamaah = User::factory()->create(['role' => 'jamaah', 'name' => 'Siti Aminah']);

        $this->actingAs($jamaah)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pendaftaran saya')
            ->assertSee('Doa-doa umroh')
            ->assertDontSee('Tinjau pendaftaran')
            ->assertDontSee('Menunggu persetujuan');
    }
}
