<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_page(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_user_can_login_and_is_redirected_by_role(): void
    {
        $users = [
            User::ROLE_PIMPINAN => route('pimpinan.dashboard'),
            User::ROLE_MANAJER => route('manajer.dashboard'),
            User::ROLE_HRD => route('hrd.dashboard'),
        ];

        foreach ($users as $role => $expectedUrl) {
            $user = User::factory()->create([
                'email' => "{$role}@example.com",
                'password' => 'secret123',
                'role_id' => Role::query()->where('slug', $role)->value('id'),
            ]);

            $this->post('/login', [
                'email' => $user->email,
                'password' => 'secret123',
            ])->assertRedirect($expectedUrl);

            $this->post('/logout');
        }
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_seeded_accounts_can_login_and_redirect_to_their_dashboards(): void
    {
        $this->seed(DatabaseSeeder::class);

        $accounts = [
            'pimpinan@triosukses.co.id' => route('pimpinan.dashboard'),
            'manajer.hrd@triosukses.co.id' => route('manajer.dashboard'),
            'manajer.keuangan@triosukses.co.id' => route('manajer.dashboard'),
            'manajer.produksi@triosukses.co.id' => route('manajer.dashboard'),
            'manajer.gudang@triosukses.co.id' => route('manajer.dashboard'),
            'hrd@triosukses.co.id' => route('hrd.dashboard'),
        ];

        foreach ($accounts as $email => $expectedUrl) {
            $this->post(route('login.store'), [
                'email' => $email,
                'password' => 'password',
            ])->assertRedirect($expectedUrl);

            $this->post(route('logout'));
        }
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
