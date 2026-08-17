<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductFormat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CommercialSpaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_commercial_can_access_personal_dashboard(): void
    {
        $commercial = $this->commercial();

        $this->actingAs($commercial)
            ->get(route('commercial.dashboard'))
            ->assertOk()
            ->assertViewIs('commercial.dashboard');
    }

    public function test_all_commercial_pages_render_with_empty_states(): void
    {
        $commercial = $this->commercial();

        $this->actingAs($commercial);

        $this->get(route('commercial.orders.index'))->assertOk();
        $this->get(route('commercial.orders.create'))->assertOk();
        $this->get(route('commercial.clients.index'))->assertOk();
        $this->get(route('commercial.sales.index'))->assertOk();
        $this->get(route('commercial.balance.index'))->assertOk();
        $this->get(route('commercial.profile.show'))->assertOk();
    }

    public function test_guest_is_redirected_from_commercial_pages(): void
    {
        $this->get(route('commercial.dashboard'))->assertRedirect(route('login'));
        $this->get(route('commercial.orders.index'))->assertRedirect(route('login'));
        $this->get(route('commercial.clients.index'))->assertRedirect(route('login'));
    }

    public function test_commercial_only_sees_own_orders(): void
    {
        $commercialA = $this->commercial('a@example.test');
        $commercialB = $this->commercial('b@example.test');
        $clientA = $this->client($commercialA, 'Client Alpha');
        $clientB = $this->client($commercialB, 'Client Beta');
        $orderA = $this->order($commercialA, $clientA, ['number' => 'CMD-ALPHA']);
        $orderB = $this->order($commercialB, $clientB, ['number' => 'CMD-BETA']);

        $this->actingAs($commercialA)
            ->get(route('commercial.orders.index'))
            ->assertOk()
            ->assertSee($orderA->number)
            ->assertDontSee($orderB->number);
    }

    public function test_commercial_only_sees_own_clients(): void
    {
        $commercialA = $this->commercial('a@example.test');
        $commercialB = $this->commercial('b@example.test');
        $clientA = $this->client($commercialA, 'Client Alpha');
        $clientB = $this->client($commercialB, 'Client Beta');

        $this->actingAs($commercialA)
            ->get(route('commercial.clients.index'))
            ->assertOk()
            ->assertSee($clientA->name)
            ->assertDontSee($clientB->name);
    }

    public function test_commercial_cannot_open_another_commercial_order_or_client(): void
    {
        $commercialA = $this->commercial('a@example.test');
        $commercialB = $this->commercial('b@example.test');
        $clientB = $this->client($commercialB, 'Client Beta');
        $orderB = $this->order($commercialB, $clientB);

        $this->actingAs($commercialA)
            ->get(route('commercial.orders.show', $orderB))
            ->assertNotFound();

        $this->actingAs($commercialA)
            ->get(route('commercial.clients.show', $clientB))
            ->assertNotFound();
    }

    public function test_commercial_can_open_own_order_and_client_details(): void
    {
        $commercial = $this->commercial();
        $client = $this->client($commercial);
        $order = $this->order($commercial, $client);

        $this->actingAs($commercial)
            ->get(route('commercial.orders.show', $order))
            ->assertOk()
            ->assertSee($order->number);

        $this->actingAs($commercial)
            ->get(route('commercial.clients.show', $client))
            ->assertOk()
            ->assertSee($client->name);
    }

    public function test_commercial_can_create_order_for_own_client_without_stock_movement(): void
    {
        $commercial = $this->commercial();
        $client = $this->client($commercial);
        $format = $this->format(125.50);

        $response = $this->actingAs($commercial)->post(route('commercial.orders.store'), [
            'client_mode' => 'existing',
            'client_id' => $client->id,
            'items' => [
                ['product_format_id' => $format->id, 'quantity' => 2],
            ],
            'discount_total' => 1,
            'delivery_city' => 'Nador',
        ]);

        $order = Order::query()->firstOrFail();

        $response->assertRedirect(route('commercial.orders.show', $order));
        $this->assertSame($commercial->id, $order->commercial_id);
        $this->assertSame($commercial->id, $order->created_by);
        $this->assertSame(Order::ORIGIN_COMMERCIAL, $order->origin);
        $this->assertSame(Order::STATUS_NEW, $order->status);
        $this->assertSame('251.00', $order->subtotal);
        $this->assertSame('250.00', $order->total);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_format_id' => $format->id,
            'unit_price' => 125.50,
            'quantity' => 2,
            'line_total' => 251.00,
        ]);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_commercial_can_create_client_during_order_creation(): void
    {
        $commercial = $this->commercial();
        $format = $this->format();

        $this->actingAs($commercial)
            ->post(route('commercial.orders.store'), [
                'client_mode' => 'new',
                'new_client_name' => 'Nouveau Client',
                'new_client_phone' => '0611111111',
                'new_client_city' => 'Oujda',
                'items' => [
                    ['product_format_id' => $format->id, 'quantity' => 1],
                ],
            ])
            ->assertRedirect();

        $client = Client::query()->firstOrFail();
        $order = Order::query()->firstOrFail();

        $this->assertSame($commercial->id, $client->commercial_id);
        $this->assertSame($client->id, $order->client_id);
        $this->assertSame($commercial->id, $order->commercial_id);
    }

    public function test_commercial_cannot_create_order_for_another_commercial_client(): void
    {
        $commercialA = $this->commercial('a@example.test');
        $commercialB = $this->commercial('b@example.test');
        $clientB = $this->client($commercialB);
        $format = $this->format();

        $this->actingAs($commercialA)
            ->post(route('commercial.orders.store'), [
                'client_mode' => 'existing',
                'client_id' => $clientB->id,
                'items' => [
                    ['product_format_id' => $format->id, 'quantity' => 1],
                ],
            ])
            ->assertSessionHasErrors('client_id');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_commercial_balance_is_calculated_from_own_valid_orders_and_payments(): void
    {
        $commercialA = $this->commercial('a@example.test');
        $commercialB = $this->commercial('b@example.test');
        $clientA = $this->client($commercialA);
        $clientB = $this->client($commercialB);
        $orderA = $this->order($commercialA, $clientA, ['total' => 1000, 'subtotal' => 1000]);
        $orderB = $this->order($commercialB, $clientB, ['total' => 900, 'subtotal' => 900]);

        Payment::query()->create([
            'order_id' => $orderA->id,
            'recorded_by' => $commercialA->id,
            'amount' => 300,
            'paid_at' => now(),
            'method' => 'especes',
            'status' => 'valide',
        ]);
        Payment::query()->create([
            'order_id' => $orderA->id,
            'recorded_by' => $commercialA->id,
            'amount' => 100,
            'paid_at' => now(),
            'method' => 'especes',
            'status' => 'annule',
        ]);
        Payment::query()->create([
            'order_id' => $orderB->id,
            'recorded_by' => $commercialB->id,
            'amount' => 900,
            'paid_at' => now(),
            'method' => 'virement',
            'status' => 'valide',
        ]);

        $this->actingAs($commercialA)
            ->get(route('commercial.balance.index'))
            ->assertOk()
            ->assertViewHas('summary', fn (array $summary) => $summary === [
                'orders_count' => 1,
                'sales_total' => 1000.0,
                'paid_total' => 300.0,
                'remaining_total' => 700.0,
            ]);
    }

    public function test_profile_update_cannot_change_role_or_status(): void
    {
        $commercial = $this->commercial();

        $this->actingAs($commercial)
            ->patch(route('commercial.profile.update'), [
                'name' => 'Nouveau nom',
                'phone' => '0600000000',
                'role' => User::ROLE_ADMIN,
                'status' => User::STATUS_SUSPENDED,
            ])
            ->assertRedirect();

        $commercial->refresh();

        $this->assertSame('Nouveau nom', $commercial->name);
        $this->assertSame('0600000000', $commercial->phone);
        $this->assertSame(User::ROLE_COMMERCIAL, $commercial->role);
        $this->assertSame(User::STATUS_ACTIVE, $commercial->status);
    }

    private function commercial(string $email = 'commercial@example.test'): User
    {
        return User::factory()->create([
            'email' => $email,
            'role' => User::ROLE_COMMERCIAL,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function client(User $commercial, string $name = 'Client Test'): Client
    {
        return Client::query()->create([
            'commercial_id' => $commercial->id,
            'name' => $name,
            'phone' => '0600000000',
            'city' => 'Nador',
            'status' => 'actif',
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function order(User $commercial, Client $client, array $overrides = []): Order
    {
        return Order::query()->create(array_merge([
            'number' => 'CMD-'.strtoupper(fake()->unique()->bothify('######')),
            'client_id' => $client->id,
            'commercial_id' => $commercial->id,
            'created_by' => $commercial->id,
            'origin' => Order::ORIGIN_COMMERCIAL,
            'status' => Order::STATUS_CONFIRMED,
            'ordered_at' => now(),
            'subtotal' => 100,
            'discount_total' => 0,
            'total' => 100,
        ], $overrides));
    }

    private function format(float $price = 100): ProductFormat
    {
        $sourceId = DB::table('sources')->insertGetId([
            'name' => 'Source test',
            'status' => 'actif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $product = Product::query()->create([
            'source_id' => $sourceId,
            'name' => 'Miel de test',
            'status' => 'actif',
        ]);

        return ProductFormat::query()->create([
            'product_id' => $product->id,
            'label' => '250 g',
            'price' => $price,
            'stock_quantity' => 20,
            'stock_threshold' => 5,
            'is_available' => true,
            'status' => 'actif',
        ]);
    }
}
