<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductFormat;
use App\Models\ProductImage;
use App\Models\Source;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicStorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_is_publicly_accessible_with_professional_empty_states(): void
    {
        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('BEAUMIEL')
            ->assertSee('La sélection arrive bientôt');
    }

    public function test_catalogue_is_publicly_accessible(): void
    {
        $this->get(route('public.products.index'))
            ->assertOk()
            ->assertSee('Catalogue BEAUMIEL');
    }

    public function test_homepage_displays_active_catalogue_data(): void
    {
        [$source, $product, $format] = $this->catalogue();

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($source->name)
            ->assertSee(number_format((float) $format->price, 2, ',', ' ').' DH');
    }

    public function test_active_source_and_its_products_are_publicly_accessible(): void
    {
        [$source, $product] = $this->catalogue();

        $this->get(route('public.sources.show', $source->publicSlug()))
            ->assertOk()
            ->assertSee($source->name)
            ->assertSee($product->name);
    }

    public function test_public_product_page_uses_database_price_format_and_arabic_description(): void
    {
        [, $product, $format] = $this->catalogue();

        $this->get(route('public.products.show', $product->publicSlug()))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($format->label)
            ->assertSee('147,50 DH')
            ->assertSee('عسل طبيعي من الأطلس');
    }

    public function test_archived_or_inactive_product_is_not_publicly_visible(): void
    {
        [$source, $visible] = $this->catalogue();
        $hidden = Product::query()->create([
            'source_id' => $source->id,
            'name' => 'Miel archivé secret',
            'description_ar' => 'منتج مؤرشف',
            'status' => 'archive',
        ]);
        ProductFormat::query()->create([
            'product_id' => $hidden->id,
            'label' => '250 g',
            'price' => 70,
            'stock_quantity' => 5,
            'stock_threshold' => 1,
            'is_available' => true,
            'status' => 'actif',
        ]);

        $this->get(route('public.products.index'))
            ->assertOk()
            ->assertSee($visible->name)
            ->assertDontSee($hidden->name);

        $this->get(route('public.products.show', $hidden->publicSlug()))
            ->assertNotFound();
    }

    public function test_archived_source_is_not_publicly_accessible(): void
    {
        $source = Source::query()->create([
            'name' => 'Source archivée',
            'status' => 'archive',
        ]);

        $this->get(route('public.sources.index'))->assertDontSee($source->name);
        $this->get(route('public.sources.show', $source->publicSlug()))->assertNotFound();
    }

    public function test_stock_states_come_from_format_data_without_changing_stock(): void
    {
        [, $product, $format] = $this->catalogue();
        $format->update(['stock_quantity' => 2, 'stock_threshold' => 3]);

        $this->get(route('public.products.show', $product->publicSlug()))
            ->assertOk()
            ->assertSee('Stock limité');

        $this->assertSame(2, $format->fresh()->stock_quantity);
    }

    public function test_guest_cannot_access_admin_from_public_storefront(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_public_header_exposes_admin_link_without_admin_features(): void
    {
        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Espace Admin')
            ->assertSee('/admin/dashboard');
    }

    public function test_homepage_uses_provided_bee_hero_and_bilingual_slogans(): void
    {
        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('images/beaumiel-bee-pollen.jpg')
            ->assertSee('Abeille butinant le cœur d’une fleur jaune en pleine lumière', false)
            ->assertSee('De la ruche à votre table')
            ->assertSee('من خلية النحل إلى مائدتكم')
            ->assertSee('Le goût de la nature vous attend.');

        $this->assertFileExists(public_path('images/beaumiel-bee-pollen.jpg'));
    }

    public function test_landing_product_section_shows_source_price_and_collection_cta(): void
    {
        [$source, $product, $format] = $this->catalogue();

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Nos Miels')
            ->assertSee($product->name)
            ->assertSee($source->name)
            ->assertSee(number_format((float) $format->price, 2, ',', ' ').' DH')
            ->assertSee('Ajouter au panier')
            ->assertSee(route('public.cart.store'))
            ->assertSee('Voir toute la collection');
    }

    public function test_homepage_displays_product_photos_in_exceptional_honeys_section(): void
    {
        [$source] = $this->catalogue();
        $product = Product::query()->create([
            'source_id' => $source->id,
            'name' => 'MielOrange',
            'description' => 'La fraicheur du citron associée à la douceur du miel.',
            'status' => 'actif',
        ]);
        ProductImage::query()->create([
            'product_id' => $product->id,
            'path' => 'products/miel-orange.png',
            'sort_order' => 0,
            'is_primary' => true,
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Nos miels')
            ->assertSee($product->name)
            ->assertSee('storage/products/miel-orange.png');
    }

    public function test_cart_and_checkout_exist_without_a_separate_public_order_route(): void
    {
        $this->get(route('public.cart.index'))->assertOk();
        $this->get('/checkout')->assertRedirect(route('public.cart.index'));
        $this->post('/orders')->assertNotFound();
    }

    /**
     * @return array{Source, Product, ProductFormat}
     */
    private function catalogue(): array
    {
        $source = Source::query()->create([
            'name' => 'Atlas Central',
            'region' => 'Moyen Atlas',
            'plant' => 'Thym',
            'harvest_period' => 'Été',
            'description' => 'Une origine de montagne.',
            'status' => 'actif',
        ]);
        $product = Product::query()->create([
            'source_id' => $source->id,
            'name' => 'Miel du Moyen Atlas',
            'description_ar' => 'عسل طبيعي من الأطلس',
            'description' => 'Un miel présenté depuis sa source.',
            'status' => 'actif',
        ]);
        $format = ProductFormat::query()->create([
            'product_id' => $product->id,
            'label' => '500 g',
            'price' => 147.50,
            'stock_quantity' => 12,
            'stock_threshold' => 3,
            'is_available' => true,
            'status' => 'actif',
        ]);

        return [$source, $product, $format];
    }
}
