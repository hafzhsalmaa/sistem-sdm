<?php

namespace Tests\Feature;

use App\Models\Divisi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_each_role_can_access_its_own_dashboard(): void
    {
        $routes = [
            User::ROLE_PIMPINAN => 'pimpinan.dashboard',
            User::ROLE_MANAJER => 'manajer.dashboard',
            User::ROLE_HRD => 'hrd.dashboard',
        ];

        foreach ($routes as $role => $routeName) {
            $user = User::factory()->create([
                'role_id' => Role::query()->where('slug', $role)->value('id'),
                'divisi_id' => $role === User::ROLE_MANAJER ? Divisi::factory()->create()->id : null,
            ]);

            $this->actingAs($user)
                ->get(route($routeName))
                ->assertOk()
                ->assertSee($user->roleLabel());
        }
    }

    public function test_role_cannot_access_another_role_dashboard(): void
    {
        $manager = User::factory()->create([
            'role_id' => Role::query()->where('slug', User::ROLE_MANAJER)->value('id'),
            'divisi_id' => Divisi::factory()->create()->id,
        ]);

        $this->actingAs($manager)
            ->get(route('pimpinan.dashboard'))
            ->assertForbidden();
    }
}
