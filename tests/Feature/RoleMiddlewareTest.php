<?php

namespace Tests\Feature;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    // ─── HELPER ───────────────────────────────────────────────────────────────

    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    // ─── Suite B: Seller → Admin/Super Admin ──────────────────────────────────

    public function test_seller_cannot_access_admin_only_routes(): void
    {
        $seller = $this->userWithRole('seller');

        $this->actingAs($seller)
            ->get('/admin/sales')
            ->assertStatus(403);
    }

    public function test_seller_cannot_access_super_admin_only_routes(): void
    {
        $seller = $this->userWithRole('seller');

        $endpoints = [
            ['GET', '/admin/users'],
            ['GET', '/admin/products'],
            ['GET', '/admin/audit-log'],
        ];

        foreach ($endpoints as [$method, $uri]) {
            $this->actingAs($seller)
                ->call($method, $uri)
                ->assertStatus(403);
        }
    }

    // ─── Suite C: Admin → Super Admin ─────────────────────────────────────────

    public function test_admin_cannot_access_super_admin_only_routes(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertStatus(403);

        $this->actingAs($admin)
            ->get('/admin/audit-log')
            ->assertStatus(403);
    }

    public function test_admin_can_access_shared_admin_routes(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get('/admin/sales')
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get('/admin/payments')
            ->assertStatus(200);
    }

    // ─── Suite E: Super Admin ─────────────────────────────────────────────────

    public function test_super_admin_can_access_all_admin_routes(): void
    {
        $superAdmin = $this->userWithRole('super_admin');

        $endpoints = [
            '/admin/users',
            '/admin/products',
            '/admin/audit-log',
            '/admin/sales',
            '/admin/payments',
            '/admin/stock',
        ];

        foreach ($endpoints as $endpoint) {
            $this->actingAs($superAdmin)
                ->get($endpoint)
                ->assertStatus(200);
        }
    }

    public function test_super_admin_cannot_access_seller_routes(): void
    {
        $superAdmin = $this->userWithRole('super_admin');

        $this->actingAs($superAdmin)
            ->get('/seller/sales/create')
            ->assertStatus(403);
    }

    // ─── Suite A: Guest ───────────────────────────────────────────────────────

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/users')->assertRedirect('/login');
        $this->get('/seller/sales/create')->assertRedirect('/login');
        $this->get('/manager/dashboard')->assertRedirect('/login');
        $this->get('/production/batch')->assertRedirect('/login');
    }

    // ─── Suite I: Edge Cases ──────────────────────────────────────────────────

    public function test_user_without_role_gets_403_not_500(): void
    {
        $user = User::factory()->make(['role' => null]);
        
        $this->actingAs($user)
            ->get('/admin/users')
            ->assertStatus(403); 
    }

    public function test_manager_cannot_access_seller_routes(): void
    {
        $manager = $this->userWithRole('manager');

        $this->actingAs($manager)
            ->post('/seller/sales', [])
            ->assertStatus(403);
    }

    public function test_produksi_cannot_access_manager_routes(): void
    {
        $produksi = $this->userWithRole('produksi');

        $this->actingAs($produksi)
            ->get('/manager/dashboard')
            ->assertStatus(403);
    }
}
