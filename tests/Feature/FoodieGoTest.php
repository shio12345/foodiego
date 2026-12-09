<?php

namespace Tests\Feature;

use App\Models\Delivery;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoodieGoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_page_shows_the_menu(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('FoodieGo')
            ->assertSee('Rice Meals');
    }

    public function test_customer_can_add_to_cart_and_checkout(): void
    {
        $customer = User::where('email', 'customer@foodiego.test')->firstOrFail();
        $item = MenuItem::firstOrFail();

        $this->actingAs($customer)
            ->post(route('cart.store', $item), ['quantity' => 2])
            ->assertRedirect();

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $customer->id,
            'menu_item_id' => $item->id,
            'quantity' => 2,
        ]);

        $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'delivery_address' => '123 Test Street, Makati City',
                'contact_phone' => '09170000000',
                'notes' => 'Leave at the gate.',
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $customer->id)->latest('id')->firstOrFail();

        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'pending', 'method' => 'cod']);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'menu_item_id' => $item->id, 'quantity' => 2]);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_kitchen_can_move_confirmed_order_to_preparing(): void
    {
        $kitchen = User::where('email', 'kitchen@foodiego.test')->firstOrFail();
        $order = Order::firstOrFail();
        $order->update(['status' => Order::STATUS_CONFIRMED]);

        $this->actingAs($kitchen)
            ->patch(route('kitchen.orders.status', $order), ['status' => 'preparing'])
            ->assertRedirect();

        $this->assertSame(Order::STATUS_PREPARING, $order->fresh()->status);
        $this->assertDatabaseHas('order_status_history', [
            'order_id' => $order->id,
            'status' => 'preparing',
            'changed_by' => $kitchen->id,
        ]);
    }

    public function test_rider_can_claim_and_complete_a_ready_order(): void
    {
        $rider = User::where('email', 'rider@foodiego.test')->firstOrFail();
        $customer = User::where('email', 'customer@foodiego.test')->firstOrFail();

        $order = Order::create([
            'order_number' => 'ORD-TEST-0001',
            'user_id' => $customer->id,
            'status' => Order::STATUS_READY,
            'subtotal' => 100,
            'delivery_fee' => 49,
            'total' => 149,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'delivery_address' => 'Test address',
            'contact_phone' => '09170000000',
            'placed_at' => now(),
        ]);

        Delivery::create(['order_id' => $order->id]);

        $this->actingAs($rider)
            ->patch(route('rider.orders.status', $order), ['status' => 'out_for_delivery'])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame(Order::STATUS_OUT_FOR_DELIVERY, $order->status);
        $this->assertSame($rider->id, $order->delivery->rider_id);

        $this->actingAs($rider)
            ->patch(route('rider.orders.status', $order), ['status' => 'delivered'])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame(Order::STATUS_DELIVERED, $order->status);
        $this->assertSame('paid', $order->payment_status);
        $this->assertNotNull($order->delivery->delivered_at);
    }

    public function test_customers_cannot_access_admin_pages(): void
    {
        $customer = User::where('email', 'customer@foodiego.test')->firstOrFail();

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_access_dashboard_and_reports(): void
    {
        $admin = User::where('email', 'admin@foodiego.test')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard');
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk()->assertSee('Gross Sales');
    }

    public function test_customer_can_track_their_order(): void
    {
        $customer = User::where('email', 'customer@foodiego.test')->firstOrFail();
        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($customer)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Order Tracking');
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $other = User::where('email', 'maria@foodiego.test')->firstOrFail();
        $order = Order::where('user_id', '!=', $other->id)->firstOrFail();

        $this->actingAs($other)->get(route('orders.show', $order))->assertForbidden();
    }

    public function test_customer_pages_render(): void
    {
        $customer = User::where('email', 'customer@foodiego.test')->firstOrFail();
        $item = MenuItem::firstOrFail();
        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($customer);
        $this->get(route('cart.index'))->assertOk();
        $this->post(route('cart.store', $item))->assertRedirect();
        $this->get(route('checkout.create'))->assertOk()->assertSee('Cash on Delivery');
        $this->get(route('orders.index'))->assertOk()->assertSee($order->order_number);
        $this->get(route('profile.edit'))->assertOk();
        $this->get(route('menu.show', $item))->assertOk()->assertSee($item->name);
    }

    public function test_admin_pages_render(): void
    {
        $admin = User::where('email', 'admin@foodiego.test')->firstOrFail();
        $order = Order::firstOrFail();
        $item = MenuItem::firstOrFail();
        $category = $item->category;

        $this->actingAs($admin);

        $routes = [
            route('admin.dashboard'),
            route('admin.orders.index'),
            route('admin.orders.show', $order),
            route('admin.menu-items.index'),
            route('admin.menu-items.create'),
            route('admin.menu-items.edit', $item),
            route('admin.categories.index'),
            route('admin.categories.create'),
            route('admin.categories.edit', $category),
            route('admin.users.index'),
            route('admin.users.create'),
            route('admin.users.edit', $admin),
            route('admin.payments.index'),
            route('admin.reports.index'),
            route('kitchen.index'),
            route('rider.index'),
        ];

        foreach ($routes as $route) {
            $this->get($route)->assertOk();
        }
    }
}
