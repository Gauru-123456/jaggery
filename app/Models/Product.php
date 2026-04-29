<?php

namespace App\Models;

class Product
{
    public static function all()
    {
        return [
            [
                'slug' => 'the-disc',
                'name' => 'The Disc',
                'category' => 'Classic',
                'tagline' => 'Hand-poured rounds, set in clay, wrapped in paper.',
                'hero' => '/assets/product-disc.jpg',
                'gallery' => ['/assets/product-disc.jpg', '/assets/jaggery-broken.jpg', '/assets/product-cubes.jpg'],
                'story' => 'Our original form. The molten jaggery is poured at the precise moment the master pourer judges the batch ready, then set in shallow clay moulds on the cool stone floor overnight. By morning, each disc has its own fingerprint of crystallisation — no two are identical. Wrapped by hand in unbleached paper tied with jute twine.',
                'notes' => ['Caramel', 'Light molasses', 'Toasted hay', 'A whisper of smoke'],
                'pairings' => ['Morning chai', 'Slow-cooked dal', 'Coconut chutney', 'Warm milk with saffron'],
                'weights' => [
                    ['label' => '250g', 'grams' => 250, 'price' => 130],
                    ['label' => '500g', 'grams' => 500, 'price' => 240],
                    ['label' => '1kg', 'grams' => 1000, 'price' => 450],
                ],
                'variants' => [
                    ['label' => 'Plain', 'value' => 'plain'],
                    ['label' => 'Ginger-infused', 'value' => 'ginger'],
                    ['label' => 'Cardamom', 'value' => 'cardamom'],
                ],
                'details' => [
                    ['label' => 'Origin', 'value' => 'Kolhapur, Maharashtra'],
                    ['label' => 'Cane', 'value' => 'Co-86032, rain-fed'],
                    ['label' => 'Method', 'value' => 'Open copper kettle'],
                    ['label' => 'Shelf life', 'value' => '12 months, cool & dry'],
                ],
            ],
            [
                'slug' => 'the-powder',
                'name' => 'The Powder',
                'category' => 'Everyday',
                'tagline' => 'Stone-ground to a fine grain. Built for the modern kitchen.',
                'hero' => '/assets/product-powder.jpg',
                'gallery' => ['/assets/product-powder.jpg', '/assets/jaggery-broken.jpg', '/assets/product-disc.jpg'],
                'story' => 'Whole discs are stone-ground in small batches and sieved twice for a soft, even powder. It dissolves in seconds — into hot milk, cake batter, salad dressing, marinades — without the lumps that defeat most cooks the first time they leave white sugar behind.',
                'notes' => ['Bright caramel', 'Fresh cane', 'Buttery finish'],
                'pairings' => ['Baking', 'Smoothies', 'Salad dressings', 'Coffee'],
                'weights' => [
                    ['label' => '250g', 'grams' => 250, 'price' => 180],
                    ['label' => '500g', 'grams' => 500, 'price' => 340],
                    ['label' => '1kg', 'grams' => 1000, 'price' => 640],
                ],
                'details' => [
                    ['label' => 'Grain', 'value' => 'Fine, free-flowing'],
                    ['label' => 'Solubility', 'value' => 'High, even in cold liquids'],
                    ['label' => 'Origin', 'value' => 'Kolhapur, Maharashtra'],
                    ['label' => 'Shelf life', 'value' => '9 months, sealed jar'],
                ],
            ],
            [
                'slug' => 'the-cubes',
                'name' => 'The Cubes',
                'category' => 'Single-Serve',
                'tagline' => 'Precise cubes for the cup. One sweetens, two indulges.',
                'hero' => '/assets/product-cubes.jpg',
                'gallery' => ['/assets/product-cubes.jpg', '/assets/product-disc.jpg', '/assets/product-powder.jpg'],
                'story' => 'Set in small wooden frames before the batch fully crystallises, then hand-cut into uniform cubes. Each cube is the right sweetness for one cup of chai or coffee. Tin-packed, perfect for travel and the office desk.',
                'notes' => ['Warm caramel', 'Toffee', 'Long, clean finish'],
                'pairings' => ['Chai', 'Coffee', 'Cocktails', 'Dessert plates'],
                'weights' => [
                    ['label' => '200g tin', 'grams' => 200, 'price' => 180],
                    ['label' => '400g tin', 'grams' => 400, 'price' => 320],
                    ['label' => '800g tin', 'grams' => 800, 'price' => 600],
                ],
                'details' => [
                    ['label' => 'Cube size', 'value' => '~5g each'],
                    ['label' => 'Packaging', 'value' => 'Recyclable steel tin'],
                    ['label' => 'Origin', 'value' => 'Kolhapur, Maharashtra'],
                    ['label' => 'Shelf life', 'value' => '12 months'],
                ],
            ],
            [
                'slug' => 'the-shards',
                'name' => 'The Shards',
                'category' => 'Cooking',
                'tagline' => 'Irregular pieces from the master batches. For the slow pot.',
                'hero' => '/assets/jaggery-broken.jpg',
                'gallery' => ['/assets/jaggery-broken.jpg', '/assets/product-disc.jpg', '/assets/product-powder.jpg'],
                'story' => 'When discs are broken to be packed, the irregular pieces become the shards — uneven, honest, full of character. We sell them at a softer price for cooks who melt their jaggery into dals, sambar, bisi bele bath, and the heritage sweets that have always called for it.',
                'notes' => ['Deep molasses', 'Roasted earth', 'A touch of bitter cocoa'],
                'pairings' => ['Tamarind dishes', 'Slow-cooked dals', 'Puran poli', 'Chikki'],
                'weights' => [
                    ['label' => '500g', 'grams' => 500, 'price' => 210],
                    ['label' => '1kg', 'grams' => 1000, 'price' => 390],
                    ['label' => '2kg', 'grams' => 2000, 'price' => 720],
                ],
                'details' => [
                    ['label' => 'Form', 'value' => 'Irregular pieces, 10–40g'],
                    ['label' => 'Origin', 'value' => 'Kolhapur, Maharashtra'],
                    ['label' => 'Best for', 'value' => 'Cooking, melting'],
                    ['label' => 'Shelf life', 'value' => '12 months'],
                ],
            ],
            [
                'slug' => 'ginger-jaggery',
                'name' => 'Ginger Jaggery',
                'category' => 'Infused',
                'tagline' => 'Fresh ginger pressed in during the final hour. A winter remedy.',
                'hero' => '/assets/product-disc.jpg',
                'gallery' => ['/assets/product-disc.jpg', '/assets/jaggery-broken.jpg', '/assets/product-powder.jpg'],
                'story' => 'In the last hour of the cook, hand-pressed ginger juice from the same farm is folded into the kettle. The result is sharp, warm, and traditional — a spoonful in hot water at the first sign of a cold has been our family\'s answer for three generations.',
                'notes' => ['Bright ginger heat', 'Caramel base', 'Lingering warmth'],
                'pairings' => ['Hot water at dawn', 'Lemon-ginger tea', 'Cold mornings'],
                'weights' => [
                    ['label' => '150g', 'grams' => 150, 'price' => 170],
                    ['label' => '300g', 'grams' => 300, 'price' => 290],
                    ['label' => '600g', 'grams' => 600, 'price' => 540],
                ],
                'details' => [
                    ['label' => 'Ginger', 'value' => 'Single-origin, farm-pressed'],
                    ['label' => 'Heat', 'value' => 'Medium'],
                    ['label' => 'Origin', 'value' => 'Kolhapur, Maharashtra'],
                    ['label' => 'Shelf life', 'value' => '9 months'],
                ],
            ],
            [
                'slug' => 'date-palm-reserve',
                'name' => 'Date-Palm Reserve',
                'category' => 'Limited',
                'tagline' => 'A smoky, dark palm jaggery from Bengal. Released twice a year.',
                'hero' => '/assets/product-powder.jpg',
                'gallery' => ['/assets/product-powder.jpg', '/assets/jaggery-broken.jpg', '/assets/product-disc.jpg'],
                'story' => 'Made not from cane but from the sap of the date palm, harvested only in the cold weeks of December and January in Bengal. Reduced over wood fire by a single family we have worked with for nine years. Smoky, dark, deeply caramel — closer to molasses than to sugar. Released in two small batches a year.',
                'notes' => ['Smoke', 'Dark molasses', 'Black tea', 'Burnt brown butter'],
                'pairings' => ['Pithe & payesh', 'Vanilla ice cream', 'Espresso', 'Aged rum'],
                'weights' => [
                    ['label' => '150g', 'grams' => 150, 'price' => 320],
                    ['label' => '250g', 'grams' => 250, 'price' => 520],
                    ['label' => '500g', 'grams' => 500, 'price' => 980],
                ],
                'details' => [
                    ['label' => 'Source', 'value' => 'Date-palm sap, Bengal'],
                    ['label' => 'Season', 'value' => 'December – January'],
                    ['label' => 'Batch size', 'value' => '~80kg twice yearly'],
                    ['label' => 'Shelf life', 'value' => '9 months, refrigerate after opening'],
                ],
            ],
        ];
    }

    public static function find($slug)
    {
        return collect(self::all())->firstWhere('slug', $slug);
    }

    public static function getRelated($slug, $count = 3)
    {
        return collect(self::all())
            ->filter(fn($p) => $p['slug'] !== $slug)
            ->take($count)
            ->values()
            ->all();
    }
}
