<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'N3w-Passw0rd!',
            'password_confirmation' => 'N3w-Passw0rd!',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('N3w-Passw0rd!', $user->refresh()->password));
    }

    public function test_correct_password_must_be_provided_to_update_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->from(route('profile'))
            ->put(route('profile.password.update'), [
                'current_password' => 'wrong-password',
                'password' => 'N3w-Passw0rd!',
                'password_confirmation' => 'N3w-Passw0rd!',
            ])->assertSessionHasErrors('current_password');
    }
}
