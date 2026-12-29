<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_register_as_a_member(): void
    {
        $this->post('/register', [
            'name' => 'Sita',
            'email' => 'sita@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => 'librarian', // must be ignored
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertSame('member', User::first()->role);
    }

    public function test_registration_is_validated(): void
    {
        $this->post('/register', [])->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_login_needs_the_correct_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_a_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_only_a_librarian_passes_the_role_check(): void
    {
        Route::get('/librarian-only', fn () => 'ok')->middleware(['web', 'auth', 'role:librarian']);

        $this->actingAs(User::factory()->create())->get('/librarian-only')->assertForbidden();

        $librarian = User::factory()->create();
        $librarian->forceFill(['role' => User::LIBRARIAN])->save();
        $this->actingAs($librarian)->get('/librarian-only')->assertOk();
    }
}
