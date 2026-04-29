@extends('layouts.app')

@section('title', 'Our Story — Mithās Jaggery')
@section('meta_description', 'Three generations of jaggery makers. From the cane fields of Kolhapur to your kitchen — slow, honest, unrefined.')

@section('content')
    {{-- Hero --}}
    <section class="relative h-[80vh] min-h-[600px] overflow-hidden">
        <img src="{{ asset('assets/sugarcane-field.jpg') }}" alt="Sugarcane fields at golden hour" class="h-full w-full object-cover" width="1920" height="1080" />
        <div class="absolute inset-0 bg-gradient-to-b from-ink/40 via-ink/30 to-ink/90"></div>
        <div class="absolute inset-x-0 bottom-0 mx-auto max-w-[1400px] px-6 pb-16 md:px-10 md:pb-24">
            <div class="text-xs uppercase tracking-[0.3em] text-amber-glow">Est. 1962</div>
            <h1 class="mt-6 font-display text-[14vw] leading-[0.85] text-cream md:text-[10rem]">
                From <span class="italic text-amber-glow">field</span><br/>to fire to flavour.
            </h1>
        </div>
    </section>

    {{-- Intro --}}
    <section class="mx-auto max-w-[900px] px-6 py-24 md:px-10 md:py-32">
        <div class="text-xs uppercase tracking-[0.3em] text-amber-glow">Chapter One</div>
        <h2 class="mt-6 font-display text-5xl leading-[1] md:text-7xl">A grandfather, a kettle, a vow.</h2>
        <div class="mt-12 space-y-6 text-lg leading-relaxed text-foreground/80">
            <p class="first-letter:float-left first-letter:mr-3 first-letter:font-display first-letter:text-7xl first-letter:leading-none first-letter:text-primary md:first-letter:text-9xl">
                In the winter of 1962, in a small village outside Kolhapur, our grandfather Bapu set up his
                first copper kettle. He had one rule, taught to him by his father: never hurry the cane.
            </p>
            <p>
                Three generations later, that rule has not moved. The kettles are bigger. The families are
                many. The cane is still cut at dawn, the juice still cooked the same nine hours over wood
                fire, the jaggery still poured by hand into clay moulds and set on the cool stone floor.
            </p>
            <p>
                We are not a factory. We are a circle of farmer families — 147 of them — bound by an
                agreement that the sweetness of this country deserves better than what bleached sugar
                became. Mithās is the name we gave that agreement.
            </p>
        </div>
    </section>

    {{-- Timeline --}}
    <section class="bg-ink py-24 text-cream md:py-32">
        <div class="mx-auto max-w-[1400px] px-6 md:px-10">
            <h2 class="font-display text-5xl md:text-7xl">Sixty-two <span class="italic text-amber-glow">slow</span> years.</h2>
            <div class="mt-16 grid gap-12 md:grid-cols-4">
                @php
                    $timeline = [
                        ['year' => '1962', 'title' => 'First kettle', 'text' => 'Bapu sets up a single copper vessel under a banyan tree.'],
                        ['year' => '1989', 'title' => 'The cooperative', 'text' => 'Twelve farmer families pool land, cane, and labour.'],
                        ['year' => '2008', 'title' => 'Going organic', 'text' => 'All cane is certified pesticide-free and rain-fed.'],
                        ['year' => '2024', 'title' => 'Mithās brand', 'text' => 'We bring the kettle to kitchens across the country.'],
                    ];
                @endphp

                @foreach($timeline as $item)
                    <div class="border-t border-cream/20 pt-6">
                        <div class="font-display text-5xl text-amber-glow">{{ $item['year'] }}</div>
                        <div class="mt-3 text-lg font-medium text-cream">{{ $item['title'] }}</div>
                        <div class="mt-2 text-sm text-cream/60">{{ $item['text'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="mx-auto max-w-[1400px] px-6 py-24 md:px-10 md:py-32">
        <div class="grid gap-12 md:grid-cols-12 md:gap-16">
            <div class="md:col-span-5">
                <div class="sticky top-24 overflow-hidden rounded-sm shadow-deep">
                    <img src="{{ asset('assets/jaggery-making.jpg') }}" alt="Master pourer stirring jaggery in copper kettle" loading="lazy" width="1200" height="900" class="h-full w-full object-cover" />
                </div>
            </div>
            <div class="md:col-span-7 md:pl-6">
                <div class="text-xs uppercase tracking-[0.3em] text-amber-glow">Chapter Two</div>
                <h2 class="mt-6 font-display text-5xl leading-[1] md:text-7xl">The nine-hour <span class="italic text-copper">method</span>.</h2>
                <ol class="mt-12 space-y-10">
                    @php
                        $steps = [
                            ['n' => '01', 't' => 'Cut at dawn', 'd' => 'Cane is cut between 4 and 6 AM, when sucrose is at its peak. It must be crushed within four hours, or the sugars begin to invert.'],
                            ['n' => '02', 't' => 'Press &amp; strain', 'd' => 'Stone rollers extract the juice. It is strained through three muslin cloths to remove fibre and sediment.'],
                            ['n' => '03', 't' => 'First boil', 'd' => 'The juice enters the copper kettle and meets fire for the first time. A pale green foam rises and is skimmed away.'],
                            ['n' => '04', 't' => 'The long stir', 'd' => 'For seven hours the master pourer walks the wooden paddle around the kettle, never once leaving its side.'],
                            ['n' => '05', 't' => 'The moment', 'd' => 'A drop is taken on a thumbnail. If it stands without spreading, the batch is ready. There is no thermometer.'],
                            ['n' => '06', 't' => 'Pour &amp; rest', 'd' => 'The molten gold is poured into clay moulds and rests overnight on a cool stone floor. By morning, jaggery.'],
                        ];
                    @endphp

                    @foreach($steps as $step)
                        <li class="grid grid-cols-[60px_1fr] gap-6 border-t border-border pt-6">
                            <div class="font-display text-4xl text-amber-glow">{{ $step['n'] }}</div>
                            <div>
                                <div class="font-display text-2xl text-foreground">{!! $step['t'] !!}</div>
                                <div class="mt-2 text-foreground/70">{{ $step['d'] }}</div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section class="border-y border-border bg-paper py-24 md:py-32">
        <div class="mx-auto max-w-[1400px] px-6 md:px-10">
            <div class="text-xs uppercase tracking-[0.3em] text-amber-glow">What we promise</div>
            <h2 class="mt-6 font-display text-5xl md:text-7xl">Three things, always.</h2>
            <div class="mt-16 grid gap-10 md:grid-cols-3">
                @php
                    $values = [
                        ['t' => 'Nothing added', 'd' => 'No sulphur, no chemical clarifiers, no preservatives. The colour you see is the colour of cane and fire.'],
                        ['t' => 'Farmers paid first', 'd' => 'Our families receive 38% above the regional minimum cane price. Always. Even in low-yield years.'],
                        ['t' => 'Slow over scale', 'd' => 'We will never grow past what nine hours and a copper kettle can honestly produce.'],
                    ];
                @endphp

                @foreach($values as $index => $value)
                    <div class="border-t border-primary/40 pt-8">
                        <div class="font-display text-7xl text-primary/30">0{{ $index + 1 }}</div>
                        <h3 class="mt-4 font-display text-3xl text-foreground">{{ $value['t'] }}</h3>
                        <p class="mt-3 text-foreground/70">{{ $value['d'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Closing image --}}
    <section class="relative h-[60vh] min-h-[400px] overflow-hidden">
        <img src="{{ asset('assets/jaggery-broken.jpg') }}" alt="Broken jaggery pieces" class="h-full w-full object-cover" loading="lazy" width="1080" height="1620" />
        <div class="absolute inset-0 bg-gradient-to-t from-ink/80 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-12 px-6 text-center">
            <div class="font-display text-4xl text-cream md:text-6xl">— and that is the whole story.</div>
        </div>
    </section>
@endsection
