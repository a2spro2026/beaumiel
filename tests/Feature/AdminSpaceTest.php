<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductFormat;
use App\Models\Purchase;
use App\Models\Source;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSpaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_dashboard(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tableau de bord global');
    }

    public function test_guest_is_redirected_to_login_from_admin(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_commercial_cannot_access_admin(): void
    {
        $this->actingAs($this->commercial())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_consult_every_main_admin_section_with_real_data(): void
    {
        $admin = $this->admin();
        $commercial = $this->commercial();
        [$source, $product, $format] = $this->catalogue();
        $supplier = Supplier::query()->create(['name' => 'Ruche Atlas', 'status' => 'actif']);
        $client = Client::query()->create([
            'commercial_id' => $commercial->id,
            'name' => 'Client Réel',
            'phone' => '0600000011',
            'status' => 'actif',
        ]);
        $order = $this->order($client, $commercial);
        Payment::query()->create([
            'order_id' => $order->id,
            'recorded_by' => $admin->id,
            'amount' => 50,
            'paid_at' => now(),
            'method' => 'especes',
            'status' => 'valide',
        ]);
        Expense::query()->create([
            'recorded_by' => $admin->id,
            'label' => 'Transport réel',
            'category' => 'transport',
            'amount' => 20,
            'expense_date' => today(),
        ]);
        $purchase = Purchase::query()->create([
            'supplier_id' => $supplier->id,
            'created_by' => $admin->id,
            'purchase_date' => today(),
            'status' => 'brouillon',
            'total' => 30,
        ]);
        $purchase->items()->create([
            'product_format_id' => $format->id,
            'quantity' => 2,
            'unit_cost' => 15,
            'line_total' => 30,
        ]);
        StockMovement::query()->create([
            'product_format_id' => $format->id,
            'user_id' => $admin->id,
            'type' => 'entree',
            'quantity' => 4,
            'quantity_before' => 6,
            'quantity_after' => 10,
            'moved_at' => now(),
        ]);

        $pages = [
            route('admin.commercials.index') => $commercial->name,
            route('admin.clients.index') => $client->name,
            route('admin.products.index') => $product->name,
            route('admin.sources.index') => $source->name,
            route('admin.formats.index') => $format->label,
            route('admin.suppliers.index') => $supplier->name,
            route('admin.purchases.index') => $supplier->name,
            route('admin.stock.index') => $product->name,
            route('admin.stock.movements') => $product->name,
            route('admin.orders.index') => $order->number,
            route('admin.payments.index') => $order->number,
            route('admin.expenses.index') => 'Transport réel',
            route('admin.reports.index') => 'Rapports',
            route('admin.settings.edit') => 'Paramètres généraux',
            route('admin.users.index') => $commercial->email,
            route('admin.profile.show') => $admin->email,
        ];

        foreach ($pages as $url => $expected) {
            $this->actingAs($admin)->get($url)->assertOk()->assertSee($expected);
        }
    }

    public function test_admin_products_index_uses_action_icons_instead_of_voir_text(): void
    {
        $admin = $this->admin();
        [, $product] = $this->catalogue();

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Actions')
            ->assertSee('Photo')
            ->assertSee('aria-label="Voir"', false)
            ->assertSee('aria-label="Modifier"', false)
            ->assertSee('aria-label="Supprimer"', false)
            ->assertSee('aria-label="Masquer"', false)
            ->assertDontSee('>Voir</a>', false);
    }

    public function test_admin_can_hide_and_restore_a_product_without_deleting_it(): void
    {
        $admin = $this->admin();
        [, $product] = $this->catalogue();

        $this->actingAs($admin)
            ->patch(route('admin.products.hide', $product))
            ->assertRedirect();

        $this->assertSame('inactif', $product->fresh()->status);
        $this->assertNull($product->fresh()->deleted_at);

        $this->actingAs($admin)
            ->patch(route('admin.products.hide', $product))
            ->assertRedirect();

        $this->assertSame('actif', $product->fresh()->status);
    }

    public function test_formats_index_still_renders_when_product_is_archived(): void
    {
        $admin = $this->admin();
        [, $product, $format] = $this->catalogue();

        $this->actingAs($admin)
            ->patch(route('admin.products.archive', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->actingAs($admin)
            ->get(route('admin.formats.index'))
            ->assertOk()
            ->assertSee($format->label)
            ->assertSee($product->name);
    }

    public function test_admin_can_create_a_product_with_reference_weight_price_stock_and_photo(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Ajouter produit')
            ->assertSee('Réf')
            ->assertSee('Titre')
            ->assertSee('Source')
            ->assertSee('Description')
            ->assertSee('Poids')
            ->assertSee('Prix')
            ->assertSee('Qté en stock')
            ->assertSee('Importer')
            ->assertSee('Valider')
            ->assertSee('Fermer')
            ->assertSee('B/Miel0001');

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Miel au citron',
            'source' => 'Citronnier',
            'description' => 'La fraicheur du citron associée à la douceur du miel.',
            'weight' => '250',
            'price' => '95.50',
            'stock_quantity' => 18,
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('name', 'Miel au citron')->firstOrFail();
        $format = $product->formats()->firstOrFail();
        $source = Source::query()->where('name', 'Citronnier')->firstOrFail();

        $this->assertSame($source->id, $product->source_id);
        $this->assertSame('B/Miel0001', $format->sku);
        $this->assertSame('250 g', $format->label);
        $this->assertSame('95.50', $format->price);
        $this->assertSame(18, $format->stock_quantity);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Miel de thym',
            'source' => 'citronnier',
            'weight' => '500 g',
            'price' => '120',
            'stock_quantity' => 10,
        ])->assertRedirect(route('admin.products.index'));

        $this->assertSame($source->id, Product::query()->where('name', 'Miel de thym')->value('source_id'));
        $this->assertSame(1, Source::query()->whereRaw('lower(name) = ?', ['citronnier'])->count());
        $this->assertSame(
            'B/Miel0002',
            Product::query()->where('name', 'Miel de thym')->firstOrFail()->formats()->value('sku')
        );
    }

    public function test_admin_creates_and_suspends_a_commercial_without_changing_roles(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.commercials.store'), [
            'name' => 'Nouvelle Commerciale',
            'email' => 'nouvelle@beaumiel.test',
            'phone' => '0611223344',
            'status' => 'actif',
            'password' => 'motdepasse',
            'password_confirmation' => 'motdepasse',
        ])->assertRedirect();

        $commercial = User::query()->where('email', 'nouvelle@beaumiel.test')->firstOrFail();
        $this->assertSame(User::ROLE_COMMERCIAL, $commercial->role);

        $this->actingAs($admin)
            ->patch(route('admin.commercials.status', $commercial))
            ->assertRedirect();
        $this->assertSame(User::STATUS_SUSPENDED, $commercial->fresh()->status);
    }

    public function test_client_reassignment_preserves_historical_order_commercial(): void
    {
        $admin = $this->admin();
        $commercialA = $this->commercial('a@beaumiel.test');
        $commercialB = $this->commercial('b@beaumiel.test');
        $client = Client::query()->create([
            'commercial_id' => $commercialA->id,
            'name' => 'Client attribué',
            'phone' => '0600000099',
            'status' => 'actif',
        ]);
        $order = $this->order($client, $commercialA);

        $this->actingAs($admin)->put(route('admin.clients.update', $client), [
            'commercial_id' => $commercialB->id,
            'name' => $client->name,
            'phone' => $client->phone,
            'status' => 'actif',
        ])->assertRedirect();

        $this->assertSame($commercialB->id, $client->fresh()->commercial_id);
        $this->assertSame($commercialA->id, $order->fresh()->commercial_id);
    }

    public function test_creating_purchase_does_not_automatically_change_stock(): void
    {
        $admin = $this->admin();
        [, , $format] = $this->catalogue();
        $supplier = Supplier::query()->create(['name' => 'Fournisseur Test', 'status' => 'actif']);

        $this->actingAs($admin)->post(route('admin.purchases.store'), [
            'supplier_id' => $supplier->id,
            'purchase_date' => today()->format('Y-m-d'),
            'items' => [[
                'product_format_id' => $format->id,
                'quantity' => 5,
                'unit_cost' => 25,
            ]],
        ])->assertRedirect();

        $this->assertDatabaseHas('purchases', ['supplier_id' => $supplier->id, 'status' => 'brouillon']);
        $this->assertSame(10, $format->fresh()->stock_quantity);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_empty_admin_lists_show_explicit_empty_states_instead_of_fake_data(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Aucune commande trouvée');
        $this->actingAs($admin)->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('Aucun paiement');
    }

    private function admin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function commercial(string $email = 'commercial@beaumiel.test'): User
    {
        return User::factory()->create([
            'email' => $email,
            'role' => User::ROLE_COMMERCIAL,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    /**
     * @return array{Source, Product, ProductFormat}
     */
    private function catalogue(): array
    {
        $source = Source::query()->create(['name' => 'Atlas', 'status' => 'actif']);
        $product = Product::query()->create([
            'source_id' => $source->id,
            'name' => 'Miel Atlas Réel',
            'status' => 'actif',
        ]);
        $format = ProductFormat::query()->create([
            'product_id' => $product->id,
            'label' => '500 g',
            'price' => 100,
            'stock_quantity' => 10,
            'stock_threshold' => 2,
            'is_available' => true,
            'status' => 'actif',
        ]);

        return [$source, $product, $format];
    }

    private function order(Client $client, User $commercial): Order
    {
        return Order::query()->create([
            'number' => 'CMD-ADMIN-001',
            'client_id' => $client->id,
            'commercial_id' => $commercial->id,
            'created_by' => $commercial->id,
            'origin' => 'commercial',
            'status' => 'nouvelle',
            'ordered_at' => now(),
            'subtotal' => 100,
            'discount_total' => 0,
            'total' => 100,
        ]);
    }
}
