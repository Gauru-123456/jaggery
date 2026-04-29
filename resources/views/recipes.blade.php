@extends('layouts.app')

@section('title', 'Recipes — Cooking with Mithās Jaggery')
@section('meta_description', 'Three generations of jaggery recipes — chai, ladoo, syrup, and more. Slow sweetness, honest flavour.')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden border-b border-border">
        <div class="mx-auto max-w-[1400px] px-6 py-20 md:px-10 md:py-32">
            <div class="text-xs uppercase tracking-[0.3em] text-amber-glow">The Kitchen</div>
            <h1 class="mt-6 font-display text-[14vw] leading-[0.85] text-primary md:text-[10rem]">
                Recipes from <br/><span class="italic text-copper">the kettle</span>.
            </h1>
            <p class="mt-8 max-w-xl text-lg text-foreground/75">
                A small library of dishes our families have cooked for decades. Simple, slow, and built
                around one ingredient that does most of the talking.
            </p>
        </div>
        <div class="absolute right-4 top-12 hidden rotate-[8deg] bg-ink px-4 py-2 text-xs uppercase tracking-[0.25em] text-amber-glow shadow-soft md:block float-slow">
            Cook book · Vol. 01
        </div>
    </section>

    {{-- Recipe articles --}}
    <div class="mx-auto max-w-[1400px] px-6 py-20 md:px-10 md:py-28 space-y-32">
        @php
            $recipes = [
                [
                    'id' => '01',
                    'img' => 'assets/recipe-chai.jpg',
                    'title' => 'The Morning Chai',
                    'time' => '12 min',
                    'serves' => 'Serves 2',
                    'blurb' => 'Cardamom, ginger, jaggery, and the time to sit with it. The cup our grandfather drank every morning of his ninety years.',
                    'ingredients' => [
                        '2 cups water',
                        '1 cup whole milk',
                        '2 tsp loose Assam tea',
                        '4 green cardamom, crushed',
                        '1 inch ginger, smashed',
                        '2 tbsp Mithās powder',
                    ],
                ],
                [
                    'id' => '02',
                    'img' => 'assets/recipe-ladoo.jpg',
                    'title' => 'Til Gud Ladoo',
                    'time' => '30 min',
                    'serves' => 'Makes 14',
                    'blurb' => 'The winter sweet. Sesame is roasted golden, jaggery is melted to thread-stage, and the two are pressed warm into the palm.',
                    'ingredients' => [
                        '2 cups white sesame',
                        '1.5 cups Mithās disc, grated',
                        '2 tbsp ghee',
                        'Pinch of cardamom',
                        'Pinch of salt',
                    ],
                ],
                [
                    'id' => '03',
                    'img' => 'assets/recipe-syrup.jpg',
                    'title' => 'Jaggery Pour Syrup',
                    'time' => '10 min',
                    'serves' => 'Makes 1 cup',
                    'blurb' => 'A pour-over for pancakes, granola, yoghurt, ice cream — anything that wants caramel without the white sugar lecture.',
                    'ingredients' => [
                        '1 cup Mithās powder',
                        '½ cup water',
                        '1 tsp lemon juice',
                        '1 vanilla pod, split',
                        'Pinch of sea salt',
                    ],
                ],
            ];
        @endphp

        @foreach($recipes as $index => $recipe)
            <article class="grid gap-10 md:grid-cols-12 md:gap-16">
                <div class="md:col-span-6 {{ $index % 2 === 1 ? 'md:order-2' : '' }}">
                    <div class="overflow-hidden rounded-sm shadow-deep">
                        <img src="{{ asset($recipe['img']) }}" alt="{{ $recipe['title'] }}" loading="lazy" width="1024" height="1024" class="h-full w-full object-cover" />
                    </div>
                </div>
                <div class="md:col-span-6">
                    <div class="flex items-center gap-4 text-xs uppercase tracking-[0.3em] text-amber-glow">
                        <span>Recipe · {{ $recipe['id'] }}</span>
                        <span class="h-px flex-1 bg-border"></span>
                        <span class="text-muted-foreground">{{ $recipe['time'] }}</span>
                        <span class="text-muted-foreground">·</span>
                        <span class="text-muted-foreground">{{ $recipe['serves'] }}</span>
                    </div>
                    <h2 class="mt-6 font-display text-5xl leading-[1] md:text-7xl">{{ $recipe['title'] }}</h2>
                    <p class="mt-6 text-lg text-foreground/75">{{ $recipe['blurb'] }}</p>

                    <div class="mt-10">
                        <h3 class="text-xs uppercase tracking-[0.25em] text-primary">Ingredients</h3>
                        <ul class="mt-5 space-y-3">
                            @foreach($recipe['ingredients'] as $ingredient)
                                <li class="flex items-start gap-3 border-b border-border/50 pb-3 text-foreground/80">
                                    <span class="mt-2 h-1 w-1 rounded-full bg-amber-glow"></span>
                                    <span>{{ $ingredient }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <button class="mt-10 inline-flex items-center gap-3 rounded-full border border-primary px-6 py-3 text-xs uppercase tracking-[0.25em] text-primary hover:bg-primary hover:text-primary-foreground transition-colors">
                        Read full method →
                    </button>
                </div>
            </article>
        @endforeach
    </div>

    {{-- Newsletter --}}
    <section class="bg-ink py-20 text-cream">
        <div class="mx-auto max-w-2xl px-6 text-center md:px-10">
            <h2 class="font-display text-5xl md:text-7xl">A new recipe<br/>every <span class="italic text-amber-glow">moon</span>.</h2>
            <p class="mt-6 text-cream/70">One slow recipe, once a month. No spam, no marketing.</p>
            <form class="mt-10 flex flex-col gap-3 sm:flex-row">
                <input
                    type="email"
                    placeholder="your@email.com"
                    class="flex-1 rounded-full border border-cream/30 bg-transparent px-6 py-4 text-cream placeholder:text-cream/40 focus:border-amber-glow focus:outline-none"
                />
                <button class="rounded-full bg-amber-glow px-8 py-4 text-xs uppercase tracking-[0.25em] text-ink hover:bg-cream transition-colors">
                    Subscribe
                </button>
            </form>
        </div>
    </section>
@endsection
