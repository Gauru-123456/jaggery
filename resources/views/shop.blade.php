@extends('layouts.app')

@section('title', 'Shop — Mithās Heritage Jaggery')
@section('meta_description', 'Discover our range of pure, copper-cooked jaggery — discs, powder, cubes, and gift collections.')

@section('content')
    {{-- Header --}}
    <section class="border-b border-border bg-paper">
        <div class="mx-auto max-w-[1400px] px-6 py-20 md:px-10 md:py-28">
            <div class="text-xs uppercase tracking-[0.3em] text-amber-glow">The Shop</div>
            <h1 class="mt-6 font-display text-[14vw] leading-[0.85] text-primary md:text-[9rem]">
                Six ways to <span class="italic text-copper">be sweet</span>.
            </h1>
            <p class="mt-8 max-w-xl text-lg text-foreground/75">
                Every product begins as cane juice in a copper kettle. What changes is form,
                grain, and the moment the pourer decides to set the batch.
            </p>
        </div>
    </section>

    {{-- Filter strip (visual only) --}}
    <div class="border-b border-border bg-background/60 backdrop-blur">
        <div class="mx-auto flex max-w-[1400px] flex-wrap items-center gap-3 px-6 py-5 md:px-10">
            @foreach(['All', 'Classic', 'Everyday', 'Single-Serve', 'Infused', 'Limited'] as $index => $category)
                <button
                    class="rounded-full border px-5 py-2 text-xs uppercase tracking-[0.2em] transition-colors {{ $index === 0 ? 'border-primary bg-primary text-primary-foreground' : 'border-border text-foreground/70 hover:border-primary hover:text-primary' }}"
                >
                    {{ $category }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Product grid --}}
    <section class="mx-auto max-w-[1400px] px-6 py-20 md:px-10 md:py-28">
        <div class="grid gap-12 md:grid-cols-2 md:gap-x-10 md:gap-y-20 lg:grid-cols-3">
            @php
                $products = [
                    [
                        'slug' => 'the-disc',
                        'name' => 'The Disc',
                        'category' => 'Classic',
                        'tagline' => 'Hand-poured rounds, set in clay, wrapped in paper.',
                        'hero' => 'assets/product-disc.jpg',
                        'weights' => [
                            ['label' => '250g', 'grams' => 250, 'price' => 130],
                            ['label' => '500g', 'grams' => 500, 'price' => 240],
                            ['label' => '1kg', 'grams' => 1000, 'price' => 450],
                        ],
                    ],
                    [
                        'slug' => 'the-powder',
                        'name' => 'The Powder',
                        'category' => 'Everyday',
                        'tagline' => 'Stone-ground to a fine grain. Built for the modern kitchen.',
                        'hero' => 'assets/product-powder.jpg',
                        'weights' => [
                            ['label' => '250g', 'grams' => 250, 'price' => 180],
                            ['label' => '500g', 'grams' => 500, 'price' => 340],
                            ['label' => '1kg', 'grams' => 1000, 'price' => 640],
                        ],
                    ],
                    [
                        'slug' => 'the-cubes',
                        'name' => 'The Cubes',
                        'category' => 'Single-Serve',
                        'tagline' => 'Precise cubes for the cup. One sweetens, two indulges.',
                        'hero' => 'assets/product-cubes.jpg',
                        'weights' => [
                            ['label' => '200g tin', 'grams' => 200, 'price' => 180],
                            ['label' => '400g tin', 'grams' => 400, 'price' => 320],
                            ['label' => '800g tin', 'grams' => 800, 'price' => 600],
                        ],
                    ],
                    [
                        'slug' => 'the-shards',
                        'name' => 'The Shards',
                        'category' => 'Cooking',
                        'tagline' => 'Irregular pieces from the master batches. For the slow pot.',
                        'hero' => 'assets/jaggery-broken.jpg',
                        'weights' => [
                            ['label' => '500g', 'grams' => 500, 'price' => 210],
                            ['label' => '1kg', 'grams' => 1000, 'price' => 390],
                            ['label' => '2kg', 'grams' => 2000, 'price' => 720],
                        ],
                    ],
                    [
                        'slug' => 'ginger-jaggery',
                        'name' => 'Ginger Jaggery',
                        'category' => 'Infused',
                        'tagline' => 'Fresh ginger pressed in during the final hour. A winter remedy.',
                        'hero' => 'assets/product-disc.jpg',
                        'weights' => [
                            ['label' => '150g', 'grams' => 150, 'price' => 170],
                            ['label' => '300g', 'grams' => 300, 'price' => 290],
                            ['label' => '600g', 'grams' => 600, 'price' => 540],
                        ],
                    ],
                    [
                        'slug' => 'date-palm-reserve',
                        'name' => 'Date-Palm Reserve',
                        'category' => 'Limited',
                        'tagline' => 'A smoky, dark palm jaggery from Bengal. Released twice a year.',
                        'hero' => 'assets/product-powder.jpg',
                        'weights' => [
                            ['label' => '150g', 'grams' => 150, 'price' => 320],
                            ['label' => '250g', 'grams' => 250, 'price' => 520],
                            ['label' => '500g', 'grams' => 500, 'price' => 980],
                        ],
                    ],
                ];
            @endphp

            @foreach($products as $product)
                <a
                    href="{{ route('product', ['slug' => $product['slug']]) }}"
                    class="group block"
                >
                    <div class="relative aspect-[4/5] overflow-hidden rounded-sm bg-muted">
                        <img
                            src="{{ asset($product['hero']) }}"
                            alt="{{ $product['name'] }}"
                            loading="lazy"
                            width="800"
                            height="1000"
                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                        />
                        <div class="absolute left-4 top-4 rounded-full bg-cream/90 px-3 py-1 text-[10px] uppercase tracking-[0.25em] text-ink">
                            {{ $product['category'] }}
                        </div>
                        <div class="absolute inset-x-0 bottom-0 translate-y-full bg-ink/90 p-4 text-cream transition-transform duration-500 group-hover:translate-y-0">
                            <div class="w-full rounded-full bg-amber-glow py-3 text-center text-xs uppercase tracking-[0.25em] text-ink">
                                View Details →
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 flex items-baseline justify-between gap-4">
                        <h3 class="font-display text-3xl text-foreground group-hover:text-primary transition-colors">{{ $product['name'] }}</h3>
                        <div class="text-right">
                            <div class="font-display text-xl text-primary">from ₹{{ $product['weights'][0]['price'] }}</div>
                            <div class="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">{{ count($product['weights']) }} sizes</div>
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-foreground/70">{{ $product['tagline'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Wholesale band --}}
    <section class="bg-ink py-20 text-cream">
        <div class="mx-auto grid max-w-[1400px] items-center gap-10 px-6 md:grid-cols-2 md:px-10">
            <h2 class="font-display text-5xl md:text-7xl">Bulk &amp; <span class="italic text-amber-glow">wholesale</span> orders.</h2>
            <div>
                <p class="text-cream/70">
                    Cafés, sweet shops, organic stores and exporters — we ship in 5kg, 10kg and 25kg crates,
                    direct from the kettle. Custom labels available for boutique brands.
                </p>
                <a href="mailto:wholesale@mithas.co" class="mt-6 inline-block border-b border-amber-glow pb-2 text-xs uppercase tracking-[0.25em] text-amber-glow">
                    wholesale@mithas.co →
                </a>
            </div>
        </div>
    </section>
@endsection
