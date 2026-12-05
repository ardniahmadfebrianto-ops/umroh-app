<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebPushTestEndpointTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_without_a_device_gets_a_clear_message(): void
    {
        config(['services.webpush.public_key' => 'x', 'services.webpush.private_key' => 'y']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->postJson(route('admin.notifications.test-push'))
            ->assertOk()
            ->assertJson(['ok' => false])
            ->assertJsonPath('message', fn ($m) => str_contains($m, 'belum punya perangkat'));
    }

    public function test_missing_vapid_keys_are_reported(): void
    {
        config(['services.webpush.public_key' => null, 'services.webpush.private_key' => null]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->postJson(route('admin.notifications.test-push'))
            ->assertJson(['ok' => false])
            ->assertJsonPath('message', fn ($m) => str_contains($m, 'VAPID'));
    }

    public function test_jamaah_cannot_use_the_test_endpoint(): void
    {
        $jamaah = User::factory()->create(['role' => 'jamaah']);

        $this->actingAs($jamaah)->postJson(route('admin.notifications.test-push'))->assertForbidden();
    }
}
