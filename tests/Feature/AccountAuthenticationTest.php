<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_login_and_registration_pages_from_account_link(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('ចូលគណនីរបស់អ្នក')
            ->assertDontSee('បន្តជាមួយ Google');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('បង្កើតគណនីរបស់អ្នក')
            ->assertDontSee('បន្តជាមួយ Google');
    }

    public function test_signed_in_user_account_link_opens_their_account(): void
    {
        $user = User::factory()->create(['name' => 'Dara Shopper']);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('href="'.route('account.show').'"', false)
            ->assertSee('Dara Shopper');
    }

    public function test_user_can_register_and_view_their_protected_account(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Dara Shopper',
            'email' => 'dara@example.com',
            'password' => 'safe-password-123',
            'password_confirmation' => 'safe-password-123',
        ]);

        $response->assertRedirect(route('account.show'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'dara@example.com']);
        $this->assertTrue(Hash::check('safe-password-123', User::where('email', 'dara@example.com')->value('password')));

        $this->get(route('account.show'))
            ->assertOk()
            ->assertSee('សូមស្វាគមន៍មកកាន់គណនីរបស់អ្នក')
            ->assertSee('dara@example.com');
    }

    public function test_user_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create([
            'email' => 'shopper@example.com',
            'password' => 'safe-password-123',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'safe-password-123',
            'remember' => '1',
        ])->assertRedirect(route('account.show'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('store.home'));

        $this->assertGuest();
    }

    public function test_invalid_credentials_and_duplicate_registration_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'shopper@example.com',
            'password' => 'safe-password-123',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'shopper@example.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->post(route('register.store'), [
            'name' => 'Another Shopper',
            'email' => 'shopper@example.com',
            'password' => 'safe-password-123',
            'password_confirmation' => 'different-password',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->get(route('account.show'))
            ->assertRedirect(route('login'));
    }
}
