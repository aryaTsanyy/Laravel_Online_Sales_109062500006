<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminStatsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_see_stats(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin, ['admin']);

        $this->getJson('/api/v1/admin/stats')
            ->assertOk()
            ->assertJsonStructure([
                'data' => ['total_orders', 'orders_by_status', 'total_sales'],
            ]);
    }

    public function test_customer_cannot_see_stats(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        Sanctum::actingAs($customer, ['customer']);

        $this->getJson('/api/v1/admin/stats')->assertForbidden();
    }

    public function test_guest_cannot_see_stats(): void
    {
        $this->getJson('/api/v1/admin/stats')->assertUnauthorized();
    }
}
