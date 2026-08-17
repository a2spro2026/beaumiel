<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductFormat;
use App\Models\Source;
use Illuminate\Database\Seeder;

class LocalDemoSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Thym de l’Atlas', 'Miel de Thym', 'عسل الزعتر الطبيعي', 'Un miel ambré au caractère intense, présenté depuis son terroir.', '500 g', 120, 18],
            ['Euphorbe du Sud', 'Miel d’Euphorbe', 'عسل الدغموس الطبيعي', 'Une origine chaleureuse au profil aromatique singulier.', '500 g', 145, 12],
            ['Fleurs d’Oranger', 'Miel d’Oranger', 'عسل زهر البرتقال', 'Un miel doux et floral issu des vergers ensoleillés.', '250 g', 85, 24],
            ['Romarin du Rif', 'Miel de Romarin', 'عسل إكليل الجبل', 'Un miel clair aux notes végétales délicates.', '500 g', 110, 15],
        ];

        foreach ($items as [$sourceName, $productName, $arabic, $description, $label, $price, $stock]) {
            $source = Source::query()->firstOrCreate(
                ['name' => $sourceName],
                [
                    'region' => 'Maroc',
                    'plant' => $sourceName,
                    'description' => 'Source de démonstration locale BEAUMIEL.',
                    'status' => 'actif',
                ],
            );

            $product = Product::query()->firstOrCreate(
                ['source_id' => $source->id, 'name' => $productName],
                [
                    'description_ar' => $arabic,
                    'description' => $description,
                    'status' => 'actif',
                ],
            );

            ProductFormat::query()->updateOrCreate(
                ['product_id' => $product->id, 'label' => $label],
                [
                    'price' => $price,
                    'stock_quantity' => $stock,
                    'stock_threshold' => 3,
                    'is_available' => true,
                    'status' => 'actif',
                ],
            );
        }
    }
}
