<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Mockery;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_reset_can_be_requested_without_the_current_password(): void
    {
        $sentCode = null;
        Mail::shouldReceive('send')
            ->once()
            ->with(
                'emails.password-reset-code',
                Mockery::on(function (array $data) use (&$sentCode): bool {
                    $sentCode = $data['code'] ?? null;

                    return is_string($sentCode) && preg_match('/^\d{6}$/', $sentCode) === 1;
                }),
                Mockery::type(\Closure::class),
            );

        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('password.reset.email'));

        $response->assertRedirect(route('password.code'));
        $this->assertGuest();
        $this->assertSame($user->email, session('password_reset_email'));
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);

        $this->post(route('password.code.verify'), ['code' => $sentCode])
            ->assertRedirect(route('password.reset'));
        $this->post(route('password.store'), [
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }
}
