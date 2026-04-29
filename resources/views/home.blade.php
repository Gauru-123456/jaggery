@extends('layouts.app')

@section('title', 'Mithās — Heritage Jaggery, Slow-Cooked & Pure')
@section('meta_description', 'Artisan jaggery handcrafted in copper kettles by farmer families across the Deccan plateau. Pure, unrefined, golden.')

@section('content')
    {{-- HERO — magazine cover --}}
    <section class="relative overflow-hidden">
        <div class="mx-auto grid max-w-[1400px] gap-10 px-6 pb-20 pt-12 md:grid-cols-12 md:gap-8 md:px-10 md:pb-32 md:pt-20">
            {{-- Left: type --}}
            <div class="md:col-span-7 md:pr-6">
                <div class="flex items-center gap-3 text-xs uppercase tracking-[0.3em] text-muted-foreground reveal-up">
                    <span class="h-px w-8 bg-primary"></span>
                    Issue 01 · Spring Harvest
                </div>

                <h1 class="mt-8 font-display text-[14vw] leading-[0.85] text-primary md:text-[9rem] reveal-up">
                    The
                    <br />
                    <span class="italic text-amber-glow">golden</span>
                    <br />
                    alphabet
                    <br />
                    of sweetness.
                </h1>

                <p class="mt-10 max-w-md text-pretty text-lg leading-relaxed text-foreground/80 reveal-up">
                    Mithās is unrefined cane sugar, cooked the way grandmothers remember.
                    Stirred in copper. Set in clay. Wrapped in paper. Nothing more.
                </p>

                <div class="mt-10 flex flex-wrap items-center gap-4 reveal-up">
                    <a
                        href="{{ route('shop') }}"
                        class="group inline-flex items-center gap-3 rounded-full bg-primary px-8 py-4 text-xs uppercase tracking-[0.25em] text-primary-foreground transition-all hover:bg-ink hover:scale-105 shadow-deep"
                    >
                        Taste the Harvest
                        <span class="transition-transform group-hover:translate-x-1">→</span>
                    </a>
                    <a
                        href="{{ route('story') }}"
                        class="text-xs uppercase tracking-[0.25em] text-foreground/70 underline-offset-8 hover:text-primary hover:underline"
                    >
                        Read the story
                    </a>
                </div>

                {{-- Stat strip --}}
                <div class="mt-16 grid grid-cols-3 gap-4 border-t border-border pt-8 reveal-up sm:gap-6">
                    @foreach([
                        ['n' => '62', 'l' => 'Years of fire'],
                        ['n' => '147', 'l' => 'Farmer families'],
                        ['n' => '0', 'l' => 'Refined sugar']
                    ] as $stat)
                        <div>
                            <div class="font-display text-3xl text-primary sm:text-5xl">{{ $stat['n'] }}</div>
                            <div class="mt-1 text-[9px] uppercase tracking-[0.15em] text-muted-foreground sm:text-[10px] sm:tracking-[0.2em]">{{ $stat['l'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: hero image --}}
            <div class="relative md:col-span-5">
                <div class="relative aspect-[3/4] overflow-hidden rounded-sm shadow-deep">
                    <img
                        src="{{ asset('assets/hero-jaggery.jpg') }}"
                        alt="A glistening block of golden jaggery on burnt sienna backdrop with sugarcane stalks"
                        class="h-full w-full object-cover"
                        width="1080"
                        height="1440"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/40 via-transparent to-transparent"></div>
                    <div class="absolute bottom-6 left-6 text-cream">
                        <div class="text-[10px] uppercase tracking-[0.3em] opacity-80">Cover</div>
                        <div class="font-display text-2xl">No. 01 / Block of Gold</div>
                    </div>
                </div>
                {{-- Floating tag --}}
                <div class="absolute -left-6 top-10 hidden rotate-[-8deg] bg-amber-glow px-5 py-2 text-xs uppercase tracking-[0.25em] text-ink shadow-soft md:block float-slow">
                    100% Unrefined
                </div>
            </div>
        </div>

        {{-- Decorative ticker --}}
        <div class="border-y border-border bg-ink/95 py-4 overflow-hidden">
            <div class="ticker flex gap-12 whitespace-nowrap text-cream/60 text-sm uppercase tracking-[0.3em]">
                @for($k = 0; $k < 2; $k++)
                    <div class="flex gap-12">
                        <span>★ Chemical-free</span>
                        <span>★ Copper-cooked</span>
                        <span>★ Wood-fired</span>
                        <span>★ Single-origin cane</span>
                        <span>★ Hand-poured</span>
                        <span>★ Paper-wrapped</span>
                        <span>★ Farmer-owned</span>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- MAGAZINE FEATURE — split --}}
    <section class="mx-auto max-w-[1400px] px-6 py-24 md:px-10 md:py-32">
        <div class="grid gap-12 md:grid-cols-12 md:gap-16">
            <div class="md:col-span-5">
                <div class="overflow-hidden rounded-sm shadow-soft">
                    <img src="{{ asset('assets/jaggery-broken.jpg') }}" alt="Broken jaggery pieces with brass spoon on dark wood" class="h-full w-full object-cover" loading="lazy" width="1080" height="1620" />
                </div>
            </div>
            <div class="md:col-span-7 md:pl-10">
                <div class="text-xs uppercase tracking-[0.3em] text-amber-glow">Feature · 02</div>
                <h2 class="mt-6 font-display text-6xl leading-[0.95] md:text-8xl">
                    A taste with <span class="italic text-copper">memory</span>.
                </h2>
                <p class="mt-8 text-lg leading-relaxed text-foreground/75">
                    Most sweetness today is engineered — bleached white, stripped clean of its origin.
                    Jaggery is the opposite philosophy. It carries the iron of the soil, the smoke of the
                    kettle, the patience of the family that stirred it for nine slow hours.
                </p>
                <p class="mt-5 text-lg leading-relaxed text-foreground/75">
                    Each block of Mithās is a small, edible memory of a place.
                </p>

                <div class="mt-12 grid grid-cols-2 gap-8 border-t border-border pt-8">
                    <div>
                        <div class="text-[10px] uppercase tracking-[0.25em] text-muted-foreground">Origin</div>
                        <div class="mt-2 font-display text-2xl text-primary">Kolhapur · Sangli</div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase tracking-[0.25em] text-muted-foreground">Method</div>
                        <div class="mt-2 font-display text-2xl text-primary">Open Copper Kettle</div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase tracking-[0.25em] text-muted-foreground">Cane Variety</div>
                        <div class="mt-2 font-display text-2xl text-primary">Co-86032</div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase tracking-[0.25em] text-muted-foreground">Cook time</div>
                        <div class="mt-2 font-display text-2xl text-primary">9 hours, slow</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PRODUCT GRID — magazine style --}}
    <section class="relative py-24 text-cream md:py-32 overflow-hidden">
        <div class="absolute inset-0 bg-ink"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-transparent" style="background: radial-gradient(circle at 50% 50%, rgba(228, 142, 38, 0.05), transparent 70%), var(--ink);"></div>
        <div class="relative mx-auto max-w-[1400px] px-6 md:px-10">
            <div class="flex items-end justify-between">
                <div>
                    <div class="text-xs uppercase tracking-[0.3em] text-amber-glow">The Catalog · 03</div>
                    <h2 class="mt-4 font-display text-6xl text-cream md:text-8xl">Three forms.<br/>One soul.</h2>
                </div>
                <a href="{{ route('shop') }}" class="hidden text-xs uppercase tracking-[0.25em] text-cream/70 underline-offset-8 hover:underline md:inline-block">
                    Shop all →
                </a>
            </div>

            <div class="mt-16 grid gap-8 md:grid-cols-3">
                @foreach([
                    ['img' => 'product-disc.jpg', 'name' => 'The Disc', 'price' => '₹240 / 500g', 'note' => 'Classic round, paper-wrapped'],
                    ['img' => 'product-powder.jpg', 'name' => 'The Powder', 'price' => '₹180 / 250g', 'note' => 'Stone-ground, fine grain'],
                    ['img' => 'product-cubes.jpg', 'name' => 'The Cubes', 'price' => '₹320 / 400g', 'note' => 'Hand-cut, single-serve']
                ] as $index => $product)
                    <article class="group">
                        <div class="relative aspect-[4/5] overflow-hidden rounded-sm bg-card">
                            <img src="{{ asset('assets/' . $product['img']) }}" alt="{{ $product['name'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy" width="800" height="1000" />
                            <div class="absolute left-4 top-4 rounded-full bg-cream/90 px-3 py-1 text-[10px] uppercase tracking-[0.25em] text-ink">
                                No. 0{{ $index + 1 }}
                            </div>
                        </div>
                        <div class="mt-5 flex items-baseline justify-between">
                            <h3 class="font-display text-3xl text-cream">{{ $product['name'] }}</h3>
                            <div class="text-amber-glow">{{ $product['price'] }}</div>
                        </div>
                        <p class="mt-2 text-sm text-cream/60">{{ $product['note'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- THE PROCESS — full bleed --}}
    <section class="relative">
        <div class="relative h-[60vh] min-h-[500px] overflow-hidden md:h-[80vh]">
            <img src="{{ asset('assets/jaggery-making.jpg') }}" alt="Traditional jaggery being cooked in a copper kettle over fire" class="h-full w-full object-cover" loading="lazy" width="1920" height="1080" />
            <div class="absolute inset-0 bg-gradient-to-r from-ink/85 via-ink/40 to-transparent"></div>
            <div class="absolute inset-0 flex items-center">
                <div class="mx-auto w-full max-w-[1400px] px-6 md:px-10">
                    <div class="max-w-xl text-cream">
                        <div class="text-xs uppercase tracking-[0.3em] text-amber-glow">Process · 04</div>
                        <h2 class="mt-6 font-display text-6xl md:text-8xl">Fire, copper, time.</h2>
                        <p class="mt-6 text-lg text-cream/80">
                            No additives, no shortcuts. Just sugarcane juice reduced over wood fire
                            until the moment the master pourer says it's ready.
                        </p>
                        <a
                            href="{{ route('story') }}"
                            class="mt-10 inline-flex items-center gap-3 border-b border-amber-glow pb-2 text-xs uppercase tracking-[0.25em] text-amber-glow"
                        >
                            See the full method →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- EDITORIAL QUOTE --}}
    <section class="mx-auto max-w-[1400px] px-6 py-24 md:px-10 md:py-40">
        <blockquote class="text-balance text-center font-display text-5xl leading-[1.05] text-foreground md:text-8xl">
            <span class="text-amber-glow">&ldquo;</span>
            Sugar is what the factory made. <br />
            Jaggery is what the field <span class="italic text-copper">remembers</span>.
            <span class="text-amber-glow">&rdquo;</span>
        </blockquote>
        <div class="mt-10 text-center text-xs uppercase tracking-[0.3em] text-muted-foreground">
            — Aaji Saraswati · Master Pourer, 4th generation
        </div>
    </section>

    {{-- FIELD STRIP --}}
    <section class="relative h-[50vh] min-h-[400px] overflow-hidden">
        <img src="{{ asset('assets/sugarcane-field.jpg') }}" alt="Sugarcane field at golden hour" class="h-full w-full object-cover" loading="lazy" width="1920" height="1080" />
        <div class="absolute inset-0 bg-gradient-to-t from-ink/70 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-12 text-center">
            <div class="font-display text-5xl text-cream md:text-7xl">From this field, to your kitchen.</div>
            <a href="{{ route('shop') }}" class="mt-8 inline-block rounded-full bg-amber-glow px-8 py-4 text-xs uppercase tracking-[0.25em] text-ink hover:bg-cream transition-colors">
                Shop the harvest
            </a>
        </div>
    </section>
@endsection
