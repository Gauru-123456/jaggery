@extends('layouts.app')

@section('title', 'Contact — Mithās Jaggery')
@section('meta_description', 'Get in touch with Mithās — for orders, wholesale, partnerships, or to visit our kettle in Kolhapur.')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-paper via-cream/10 to-paper">
    {{-- Hero Section --}}
    <section class="relative overflow-hidden border-b border-border/50">
        {{-- Background --}}
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(251,191,36,0.08),transparent_50%)]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_80%,rgba(180,83,9,0.06),transparent_50%)]"></div>
            <img
                src="{{ asset('assets/jaggery-making.jpg') }}"
                alt="Traditional jaggery making"
                class="h-full w-full object-cover opacity-[0.07] mix-blend-multiply"
                loading="eager"
            />
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-6 py-16 md:px-10 md:py-24 lg:py-32">
            <div class="grid gap-12 lg:grid-cols-2 lg:gap-16 xl:gap-24">
                {{-- Left: Hero Content --}}
                <div class="flex flex-col justify-center">
                    <span class="inline-block text-xs font-medium uppercase tracking-[0.3em] text-amber-glow">
                        Get in Touch
                    </span>
                    <h1 class="mt-6 font-display text-6xl leading-[0.9] text-primary md:text-7xl lg:text-8xl">
                        Say
                        <span class="relative inline-block italic text-copper">
                            hello
                            <svg
                                class="absolute -bottom-2 left-0 w-full text-copper/30"
                                viewBox="0 0 200 12"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M2 9C50 3 150 3 198 9"
                                    stroke="currentColor"
                                    stroke-width="3"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </span>.
                    </h1>
                    <p class="mt-8 max-w-xl text-lg leading-relaxed text-foreground/75 md:text-xl">
                        Questions about the cane, the kettle, or your order? Want to visit during harvest season? Drop us a
                        line. A real person — usually Bapu's grandson — will write back within a day.
                    </p>

                    {{-- Stats --}}
                    <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-3">
                        @foreach([
                            ['label' => 'Response Time', 'value' => '< 24h'],
                            ['label' => 'Customer Rating', 'value' => '4.9/5'],
                            ['label' => 'Orders Fulfilled', 'value' => '5000+'],
                        ] as $stat)
                            <div class="border-l-2 border-amber-glow/40 pl-4">
                                <div class="font-display text-2xl font-semibold text-primary md:text-3xl">{{ $stat['value'] }}</div>
                                <div class="mt-1 text-xs uppercase tracking-wider text-muted-foreground">{{ $stat['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Right: Contact Cards --}}
                <div class="flex items-center">
                    <div class="w-full space-y-4">
                        @php
                            $contactInfo = [
                                ['id' => 'general', 'label' => 'General Inquiries', 'value' => 'hello@mithas.co', 'icon' => '✉', 'href' => 'mailto:hello@mithas.co'],
                                ['id' => 'wholesale', 'label' => 'Wholesale Orders', 'value' => 'wholesale@mithas.co', 'icon' => '📦', 'href' => 'mailto:wholesale@mithas.co'],
                                ['id' => 'phone', 'label' => 'Phone', 'value' => '+91 98765 43210', 'icon' => '📞', 'href' => 'tel:+919876543210'],
                                ['id' => 'address', 'label' => 'Visit Us', 'value' => "Mauje Kasba Bawda,\nKolhapur 416003,\nMaharashtra, India", 'icon' => '📍', 'href' => 'https://maps.google.com/?q=Kolhapur+Maharashtra+India'],
                            ];
                        @endphp

                        @foreach($contactInfo as $contact)
                            <a
                                href="{{ $contact['href'] }}"
                                @if($contact['id'] === 'address') target="_blank" rel="noopener noreferrer" @endif
                                class="group block rounded-2xl border border-border/50 bg-paper/80 p-6 shadow-sm backdrop-blur-sm transition-all hover:border-amber-glow/50 hover:shadow-lg hover:-translate-y-1"
                            >
                                <div class="flex items-start gap-4">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-glow/10 text-2xl transition-transform group-hover:scale-110">
                                        {{ $contact['icon'] }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-[10px] font-medium uppercase tracking-[0.25em] text-muted-foreground">
                                            {{ $contact['label'] }}
                                        </div>
                                        <div class="mt-2 whitespace-pre-line font-display text-xl text-primary transition-colors group-hover:text-copper">
                                            {{ $contact['value'] }}
                                        </div>
                                    </div>
                                    <svg
                                        class="h-5 w-5 shrink-0 text-muted-foreground opacity-0 transition-all group-hover:translate-x-1 group-hover:opacity-100"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Form Section --}}
    <section class="relative py-20 md:py-28 lg:py-36">
        <div class="mx-auto max-w-7xl px-6 md:px-10">
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
                {{-- Left: Form Info --}}
                <div class="lg:col-span-4">
                    <div class="lg:sticky lg:top-24">
                        <span class="text-xs font-medium uppercase tracking-[0.3em] text-amber-glow">Send a Message</span>
                        <h2 class="mt-6 font-display text-4xl leading-tight text-primary md:text-5xl lg:text-6xl">
                            Tell us what you need.
                        </h2>
                        <p class="mt-6 text-base leading-relaxed text-foreground/70 md:text-lg">
                            We read every message. We promise the only auto-reply you'll receive is a humble confirmation
                            that your note arrived safely.
                        </p>

                        {{-- Benefits --}}
                        <div class="mt-10 space-y-4">
                            @foreach([
                                ['icon' => '⚡', 'text' => 'Response within 24 hours'],
                                ['icon' => '👤', 'text' => 'Personal attention to your inquiry'],
                                ['icon' => '📊', 'text' => 'Custom solutions for bulk orders'],
                                ['icon' => '🎯', 'text' => 'Direct line to decision makers'],
                            ] as $benefit)
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-glow/10 text-lg">
                                        {{ $benefit['icon'] }}
                                    </div>
                                    <span class="text-sm text-foreground/70">{{ $benefit['text'] }}</span>
                                </div>
                            @endforeach
                        </div>

                        {{-- Trust Badge --}}
                        <div class="mt-10 rounded-xl border border-border/50 bg-gradient-to-br from-amber-glow/5 to-copper/5 p-6">
                            <div class="flex items-center gap-3">
                                <div class="text-3xl">🔒</div>
                                <div>
                                    <div class="font-display text-sm font-semibold text-primary">Your data is secure</div>
                                    <div class="mt-1 text-xs text-foreground/60">
                                        We never share your information with third parties
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right: Contact Form --}}
                <div class="lg:col-span-8">
                    <form
                        action="{{ route('contact.submit') }}"
                        method="POST"
                        class="rounded-3xl border border-border/50 bg-paper p-8 shadow-xl md:p-10 lg:p-12"
                    >
                        @csrf
                        <div class="space-y-8">
                            {{-- Inquiry Type --}}
                            <div>
                                <label
                                    for="inquiryType"
                                    class="block text-[10px] font-medium uppercase tracking-[0.25em] text-muted-foreground"
                                >
                                    Inquiry Type
                                </label>
                                <select
                                    id="inquiryType"
                                    name="inquiry_type"
                                    class="mt-3 w-full rounded-xl border border-border bg-cream/20 px-4 py-3.5 text-base text-foreground transition-all focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                >
                                    <option value="general">General Inquiry</option>
                                    <option value="wholesale">Wholesale Order</option>
                                    <option value="visit">Visit Booking</option>
                                    <option value="partnership">Partnership</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            {{-- Name & Email --}}
                            <div class="grid gap-6 md:grid-cols-2">
                                <div>
                                    <label for="name" class="block text-[10px] font-medium uppercase tracking-[0.25em] text-muted-foreground">
                                        Full Name <span class="text-amber-glow">*</span>
                                    </label>
                                    <input
                                        id="name"
                                        name="name"
                                        type="text"
                                        required
                                        placeholder="John Doe"
                                        class="mt-3 w-full rounded-xl border border-border bg-cream/20 px-4 py-3.5 text-base text-foreground placeholder:text-muted-foreground/40 transition-all focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                    />
                                </div>
                                <div>
                                    <label for="email" class="block text-[10px] font-medium uppercase tracking-[0.25em] text-muted-foreground">
                                        Email Address <span class="text-amber-glow">*</span>
                                    </label>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        required
                                        placeholder="john@example.com"
                                        class="mt-3 w-full rounded-xl border border-border bg-cream/20 px-4 py-3.5 text-base text-foreground placeholder:text-muted-foreground/40 transition-all focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                    />
                                </div>
                            </div>

                            {{-- Phone & Subject --}}
                            <div class="grid gap-6 md:grid-cols-2">
                                <div>
                                    <label for="phone" class="block text-[10px] font-medium uppercase tracking-[0.25em] text-muted-foreground">
                                        Phone Number
                                    </label>
                                    <input
                                        id="phone"
                                        name="phone"
                                        type="tel"
                                        placeholder="+91 98765 43210"
                                        class="mt-3 w-full rounded-xl border border-border bg-cream/20 px-4 py-3.5 text-base text-foreground placeholder:text-muted-foreground/40 transition-all focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                    />
                                </div>
                                <div>
                                    <label for="subject" class="block text-[10px] font-medium uppercase tracking-[0.25em] text-muted-foreground">
                                        Subject <span class="text-amber-glow">*</span>
                                    </label>
                                    <input
                                        id="subject"
                                        name="subject"
                                        type="text"
                                        required
                                        placeholder="What's this about?"
                                        class="mt-3 w-full rounded-xl border border-border bg-cream/20 px-4 py-3.5 text-base text-foreground placeholder:text-muted-foreground/40 transition-all focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                    />
                                </div>
                            </div>

                            {{-- Message --}}
                            <div>
                                <label
                                    for="message"
                                    class="block text-[10px] font-medium uppercase tracking-[0.25em] text-muted-foreground"
                                >
                                    Your Message <span class="text-amber-glow">*</span>
                                </label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="6"
                                    required
                                    placeholder="Tell us more about your inquiry..."
                                    class="mt-3 w-full resize-none rounded-xl border border-border bg-cream/20 px-4 py-3.5 text-base text-foreground placeholder:text-muted-foreground/40 transition-all focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                ></textarea>
                                <div class="mt-2 flex items-center justify-between">
                                    <span class="text-xs text-muted-foreground">Minimum 10 characters</span>
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <div class="flex flex-col gap-4 border-t border-border/50 pt-8 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-xs text-muted-foreground">
                                    <span class="text-amber-glow">*</span> Required fields
                                </p>
                                <button
                                    type="submit"
                                    class="group relative inline-flex items-center justify-center gap-3 overflow-hidden rounded-full bg-primary px-8 py-4 text-xs font-medium uppercase tracking-[0.25em] text-primary-foreground shadow-lg transition-all hover:scale-105 hover:shadow-xl"
                                >
                                    <span class="flex items-center gap-2">
                                        Send Message
                                        <span class="transition-transform group-hover:translate-x-1">→</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Visit CTA Section --}}
    <section class="relative min-h-[80vh] overflow-hidden border-y border-border/50">
        <div class="absolute inset-0">
            <img src="{{ asset('assets/sugarcane-field.jpg') }}" alt="Sugarcane fields at sunset" class="h-full w-full object-cover" loading="lazy" />
            <div class="absolute inset-0 bg-gradient-to-t from-ink/95 via-ink/60 to-ink/30"></div>
        </div>

        <div class="relative z-10 flex h-full items-end">
            <div class="mx-auto w-full max-w-7xl px-6 pb-16 md:px-10 md:pb-20 lg:pb-24">
                <div class="max-w-4xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-amber-glow/30 bg-amber-glow/10 px-5 py-2 backdrop-blur-md">
                        <span class="text-lg">🔥</span>
                        <span class="text-xs font-medium uppercase tracking-[0.25em] text-amber-glow">
                            Visit the Kettle
                        </span>
                    </div>
                    <h2 class="mt-8 font-display text-5xl leading-tight text-cream md:text-7xl lg:text-8xl">
                        November to February.
                        <br />
                        <span class="italic text-amber-glow">The fires are burning.</span>
                    </h2>
                    <p class="mt-8 max-w-2xl text-lg leading-relaxed text-cream/80 md:text-xl">
                        Tours run weekly during harvest. Walk the cane field, taste the fresh juice, stand by the kettle, and
                        leave with a warm block wrapped in paper.
                    </p>
                    <div class="mt-10 flex flex-wrap gap-4">
                        <button class="group inline-flex items-center gap-3 rounded-full bg-cream px-8 py-4 text-xs font-medium uppercase tracking-[0.25em] text-ink shadow-xl transition-all hover:scale-105 hover:shadow-2xl">
                            <span>Book a Visit</span>
                            <span class="transition-transform group-hover:translate-x-1">→</span>
                        </button>
                        <button class="group inline-flex items-center gap-3 rounded-full border-2 border-cream/30 bg-cream/10 px-8 py-4 text-xs font-medium uppercase tracking-[0.25em] text-cream backdrop-blur-md transition-all hover:border-cream hover:bg-cream/20">
                            <span>Learn More</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
