<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_register_as_a_buyer(): void
    {
        $response = $this->post('/register', [
            'name' => 'أحمد المصري',
            'email' => 'ahmed@example.test',
            'phone' => '01000000001',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'buyer',
        ]);

        $response->assertRedirect(route('account.orders'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'ahmed@example.test', 'role' => 'buyer']);
    }

    public function test_a_seller_registration_lands_on_the_seller_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'سارة',
            'email' => 'sara@example.test',
            'phone' => '01000000002',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'seller',
        ]);

        $response->assertRedirect(route('seller.dashboard'));
        $this->assertSame(UserRole::Seller, User::where('email', 'sara@example.test')->first()->role);
    }

    public function test_login_rejects_a_wrong_password(): void
    {
        User::factory()->create(['email' => 'buyer@example.test']);

        $this->from('/login')->post('/login', [
            'email' => 'buyer@example.test',
            'password' => 'wrong-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_a_buyer_cannot_open_the_seller_dashboard(): void
    {
        $buyer = User::factory()->create(['role' => UserRole::Buyer]);

        $this->actingAs($buyer)->get('/seller')->assertForbidden();
    }

    public function test_a_guest_is_redirected_to_login_from_checkout(): void
    {
        $this->get('/checkout')->assertRedirect(route('login'));
    }

    public function test_a_user_can_log_out(): void
    {
        $buyer = User::factory()->create(['role' => UserRole::Buyer]);

        $this->actingAs($buyer)->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
