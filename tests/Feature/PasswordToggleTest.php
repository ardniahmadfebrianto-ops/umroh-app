<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordToggleTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_password_fields_have_a_show_hide_toggle(): void
    {
        $user = User::factory()->create(['role' => 'jamaah']);

        $html = $this->actingAs($user)->get(route('profile'))->assertOk()->getContent();

        // Kata sandi saat ini, baru, konfirmasi, dan hapus akun.
        $this->assertSame(4, substr_count($html, 'data-toggle-password'));
    }

    public function test_login_page_has_the_toggle(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('data-toggle-password', false);
    }
}
