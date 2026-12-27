<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use App\Services\OrderStatisticsService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DailyOrderStatisticsReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_reports_orders_and_completed_value_for_the_requested_day(): void
    {
        $today = CarbonImmutable::parse('2026-12-01 10:00:00', config('app.timezone'));

        $this->createOrder($today, Order::STATUS_PENDING, '20.00');
        $this->createOrder($today, Order::STATUS_COMPLETED, '35.50');
        $this->createOrder($today, Order::STATUS_COMPLETED, '14.50');
        $this->createOrder($today, Order::STATUS_CANCELLED, '8.00');
        $this->createOrder($today->addDay(), Order::STATUS_COMPLETED, '100.00');

        $this->assertSame([
            'date' => '2026-12-01',
            'total_orders' => 4,
            'pending_orders' => 1,
            'completed_orders' => 2,
            'completed_value' => '50.00',
        ], app(OrderStatisticsService::class)->forDate($today));

        $this->artisan('orders:daily-statistics', ['--date' => '2026-12-01'])
            ->assertSuccessful()
            ->expectsOutputToContain('Total orders')
            ->expectsOutputToContain('50.00');
    }

    public function test_it_rejects_an_invalid_report_date(): void
    {
        $this->artisan('orders:daily-statistics', ['--date' => '2026-02-31'])
            ->assertFailed()
            ->expectsOutputToContain('The --date option must be a valid date in YYYY-MM-DD format.');
    }

    public function test_admin_can_view_the_report_in_the_interface(): void
    {
        $role = Role::firstOrCreate([
            'name' => 'admin',
        ], [
            'display_name' => 'Administrator',
            'description' => 'System administrator',
        ]);
        $admin = User::factory()->create();
        $admin->addRole($role);

        $this->createOrder(
            CarbonImmutable::parse('2026-12-01 10:00:00', config('app.timezone')),
            Order::STATUS_COMPLETED,
            '42.75'
        );

        $this->actingAs($admin)
            ->get(route('admin.reports.daily-orders', ['date' => '2026-12-01']))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Reports/DailyOrders')
                ->where('selectedDate', '2026-12-01')
                ->where('statistics.total_orders', 1)
                ->where('statistics.completed_orders', 1)
                ->where('statistics.completed_value', '42.75'));
    }

    private function createOrder(CarbonImmutable $createdAt, string $status, string $totalAmount): Order
    {
        return Order::forceCreate([
            'order_number' => fake()->uuid(),
            'customer_name' => 'Test Customer',
            'customer_email' => 'customer@example.com',
            'shipping_address' => '123 Test Street',
            'total_amount' => $totalAmount,
            'status' => $status,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }
}
