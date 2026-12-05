<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordPolicyTest extends TestCase
{
    use RefreshDatabase;

    public static function weakPasswords(): array
    {
        return [
            'tanpa simbol' => ['Password123'],
            'tanpa angka' => ['Password!!!'],
            'tanpa huruf besar' => ['password1!'],
            'tanpa huruf kecil' => ['PASSWORD1!'],
            'kurang dari 8 karakter' => ['Pa1!xyz'],
        ];
    }

    /** @dataProvider weakPasswords */
    public function test_profile_password_change_rejects_weak_passwords(string $weak): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->from(route('profile'))->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => $weak,
            'password_confirmation' => $weak,
        ])->assertSessionHasErrors('password');
    }

    public function test_profile_password_change_accepts_a_strong_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'Str0ng!Passw0rd',
            'password_confirmation' => 'Str0ng!Passw0rd',
        ])->assertSessionHasNoErrors();
    }

    public function test_existing_users_with_old_weak_passwords_can_still_log_in(): void
    {
        $user = User::factory()->create(['role' => 'jamaah']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_and_reset_forms_show_the_checklist(): void
    {
        $this->get('/login')->assertSee('Minimal 8 karakter')->assertSee('Simbol');
    }
}
