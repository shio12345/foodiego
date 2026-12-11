<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Delivery;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Payment;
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
        $customer = $this->makeCustomer();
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
                'payment_method' => 'cod',
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $customer->id)->latest('id')->firstOrFail();

        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'pending', 'method' => 'cod']);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'menu_item_id' => $item->id, 'quantity' => 2]);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_customer_can_proceed_directly_to_checkout_from_menu(): void
    {
        $customer = $this->makeCustomer();
        $item = MenuItem::firstOrFail();

        $this->actingAs($customer)
            ->post(route('checkout.buy-now', $item), ['quantity' => 2, 'notes' => 'Extra sauce'])
            ->assertRedirect(route('checkout.create'));

        $this->assertDatabaseCount('cart_items', 0);
        $this->assertSame($item->id, session('buy_now.menu_item_id'));

        $this->actingAs($customer)
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee($item->name)
            ->assertSee('Add to Cart');
    }

    public function test_direct_checkout_can_add_item_to_cart(): void
    {
        $customer = $this->makeCustomer();
        $item = MenuItem::firstOrFail();

        $this->actingAs($customer)
            ->post(route('checkout.buy-now', $item), ['quantity' => 3])
            ->assertRedirect(route('checkout.create'));

        $this->actingAs($customer)
            ->post(route('checkout.add-to-cart'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionMissing('buy_now');

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $customer->id,
            'menu_item_id' => $item->id,
            'quantity' => 3,
        ]);
    }

    public function test_direct_checkout_places_order_without_touching_cart(): void
    {
        $customer = $this->makeCustomer();
        $directItem = MenuItem::firstOrFail();
        $savedItem = MenuItem::whereKeyNot($directItem->id)->firstOrFail();

        CartItem::create([
            'user_id' => $customer->id,
            'menu_item_id' => $savedItem->id,
            'quantity' => 1,
        ]);

        $this->actingAs($customer)
            ->post(route('checkout.buy-now', $directItem), ['quantity' => 2])
            ->assertRedirect(route('checkout.create'));

        $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'delivery_address' => '123 Test Street, Makati City',
                'contact_phone' => '09170000000',
                'payment_method' => 'cod',
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'menu_item_id' => $directItem->id,
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $customer->id,
            'menu_item_id' => $savedItem->id,
            'quantity' => 1,
        ]);
        $this->assertNull(session('buy_now'));
    }

    public function test_direct_checkout_rejects_unavailable_items(): void
    {
        $customer = $this->makeCustomer();
        $item = MenuItem::firstOrFail();
        $item->update(['is_available' => false]);

        $this->actingAs($customer)
            ->post(route('checkout.buy-now', $item))
            ->assertNotFound();
    }

    public function test_cart_checkout_ignores_stale_direct_checkout_items(): void
    {
        $customer = $this->makeCustomer();
        $savedItem = MenuItem::firstOrFail();
        $directItem = MenuItem::whereKeyNot($savedItem->id)->firstOrFail();

        CartItem::create([
            'user_id' => $customer->id,
            'menu_item_id' => $savedItem->id,
            'quantity' => 1,
        ]);

        $this->actingAs($customer)
            ->post(route('checkout.buy-now', $directItem), ['quantity' => 2]);

        $this->actingAs($customer)
            ->get(route('checkout.create', ['from_cart' => 1]))
            ->assertOk()
            ->assertSee($savedItem->name)
            ->assertDontSee($directItem->name)
            ->assertSessionMissing('buy_now');
    }

    public function test_customer_can_checkout_with_gcash_reference(): void
    {
        $customer = $this->makeCustomer();
        $item = MenuItem::firstOrFail();

        $this->actingAs($customer)
            ->post(route('cart.store', $item), ['quantity' => 1]);

        $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'delivery_address' => '123 Test Street, Makati City',
                'contact_phone' => '09170000000',
                'payment_method' => 'gcash',
                'gcash_sender' => 'Juan Dela Cruz',
                'gcash_reference' => 'GC123456789',
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $customer->id)->latest('id')->firstOrFail();

        $this->assertSame(Order::PAYMENT_GCASH, $order->payment_method);
        $this->assertSame(Order::PAYMENT_STATUS_PENDING, $order->payment_status);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'method' => Payment::METHOD_GCASH,
            'status' => Payment::STATUS_PENDING,
            'reference' => 'GC123456789',
        ]);
    }

    public function test_kitchen_can_reject_a_pending_order_with_a_note(): void
    {
        $kitchen = User::where('email', 'kitchen@foodiego.test')->firstOrFail();
        $order = $this->makeOrder($this->makeCustomer(), ['status' => Order::STATUS_PENDING]);

        $this->actingAs($kitchen)
            ->patch(route('kitchen.orders.status', $order), [
                'status' => 'cancelled',
                'note' => 'Out of ingredients',
            ])
            ->assertRedirect();

        $order->refresh();

        $this->assertSame(Order::STATUS_CANCELLED, $order->status);
        $this->assertDatabaseHas('order_status_history', [
            'order_id' => $order->id,
            'status' => 'cancelled',
            'note' => 'Out of ingredients',
            'changed_by' => $kitchen->id,
        ]);
    }

    public function test_kitchen_can_move_confirmed_order_to_preparing(): void
    {
        $kitchen = User::where('email', 'kitchen@foodiego.test')->firstOrFail();
        $order = $this->makeOrder($this->makeCustomer(), ['status' => Order::STATUS_CONFIRMED]);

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
        $order = $this->makeOrder($this->makeCustomer(), ['status' => Order::STATUS_READY]);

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

    public function test_admin_can_verify_a_gcash_payment(): void
    {
        $admin = User::where('email', 'admin@foodiego.test')->firstOrFail();
        $order = $this->makeOrder($this->makeCustomer(), ['payment_method' => Order::PAYMENT_GCASH]);
        $payment = Payment::create([
            'order_id' => $order->id,
            'method' => Payment::METHOD_GCASH,
            'amount' => $order->total,
            'status' => Payment::STATUS_PENDING,
            'reference' => 'GC-ORIGINAL',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.payments.paid', $payment))
            ->assertRedirect();

        $this->assertSame(Payment::STATUS_PAID, $payment->fresh()->status);
        $this->assertSame(Order::PAYMENT_STATUS_PAID, $order->fresh()->payment_status);
        $this->assertNotNull($payment->fresh()->paid_at);
    }

    public function test_administrator_accounts_cannot_be_deleted(): void
    {
        $admin = User::where('email', 'admin@foodiego.test')->firstOrFail();
        $otherAdmin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $otherAdmin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);
    }

    public function test_reports_group_paid_sales_by_week(): void
    {
        $admin = User::where('email', 'admin@foodiego.test')->firstOrFail();
        $this->makeOrder($this->makeCustomer(), [
            'status' => Order::STATUS_DELIVERED,
            'payment_status' => Order::PAYMENT_STATUS_PAID,
            'total' => 275,
            'placed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index', ['group' => 'week']))
            ->assertOk()
            ->assertSee('Sales by Week')
            ->assertSee('275');
    }

    public function test_customers_cannot_access_admin_pages(): void
    {
        $customer = $this->makeCustomer();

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
        $customer = $this->makeCustomer();
        $order = $this->makeOrder($customer);

        $this->actingAs($customer)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Order Tracking');
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $customer = $this->makeCustomer();
        $order = $this->makeOrder($customer);
        $other = $this->makeCustomer();

        $this->actingAs($other)->get(route('orders.show', $order))->assertForbidden();
    }

    public function test_customer_pages_render(): void
    {
        $customer = $this->makeCustomer();
        $item = MenuItem::firstOrFail();
        $order = $this->makeOrder($customer);

        $this->actingAs($customer);
        $this->get(route('home'))->assertOk()->assertSee('Proceed to Checkout');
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
        $order = $this->makeOrder($this->makeCustomer());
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

    private function makeCustomer(): User
    {
        return User::factory()->create(['role' => User::ROLE_CUSTOMER]);
    }

    private function makeOrder(User $customer, array $attributes = []): Order
    {
        return Order::create(array_merge([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $customer->id,
            'status' => Order::STATUS_PENDING,
            'subtotal' => 100,
            'delivery_fee' => 49,
            'total' => 149,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'delivery_address' => '123 Test Street, Makati City',
            'contact_phone' => '09170000000',
            'placed_at' => now(),
        ], $attributes));
    }
}
