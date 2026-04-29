{{-- 
  SiteFooter Component - Converted from React/TSX to Laravel Blade
  Original: resources/components/SiteFooter.tsx
  
  Usage: @include('components.site-footer')
  
  Features:
  - Dark footer with gradient background
  - Animated marquee text
  - 4-column grid layout (responsive)
  - Navigation links
  - Contact information
  - Copyright with dynamic year
  - Custom color scheme (ink, cream, amber-glow)
--}}

<footer class="relative mt-32 overflow-hidden bg-ink text-cream">
    {{-- Background gradient overlay --}}
    <div class="absolute inset-0 bg-gradient-glow opacity-30"></div>
    
    {{-- Top gradient line --}}
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-amber-glow to-transparent"></div>

    {{-- Marquee Section --}}
    <div class="border-b border-cream/10 py-6 overflow-hidden">
        <div class="ticker flex whitespace-nowrap gap-16 font-display text-5xl text-cream/40 md:text-7xl">
            {{-- Duplicate content for seamless loop --}}
            <div class="flex gap-16 animate-marquee">
                <span>Pure Jaggery</span>
                <span class="text-amber-glow">·</span>
                <span>Slow Cooked</span>
                <span class="text-amber-glow">·</span>
                <span>Farm Fresh</span>
                <span class="text-amber-glow">·</span>
                <span>Since 1962</span>
                <span class="text-amber-glow">·</span>
            </div>
            <div class="flex gap-16 animate-marquee">
                <span>Pure Jaggery</span>
                <span class="text-amber-glow">·</span>
                <span>Slow Cooked</span>
                <span class="text-amber-glow">·</span>
                <span>Farm Fresh</span>
                <span class="text-amber-glow">·</span>
                <span>Since 1962</span>
                <span class="text-amber-glow">·</span>
            </div>
        </div>
    </div>

    {{-- Main Footer Content --}}
    <div class="relative mx-auto grid max-w-[1400px] gap-12 px-6 py-20 md:grid-cols-4 md:px-10">
        {{-- Brand Section (2 columns on desktop) --}}
        <div class="md:col-span-2">
            <h3 class="font-display text-5xl text-cream md:text-7xl">Mithās</h3>
            <p class="mt-4 max-w-md text-cream/60">
                Heritage jaggery handcrafted in copper kettles by farmer families across the Deccan plateau.
                From cane to crystal, slow and honest.
            </p>
        </div>

        {{-- Visit Links --}}
        <div>
            <h4 class="text-xs uppercase tracking-[0.25em] text-amber-glow">Visit</h4>
            <ul class="mt-5 space-y-2 text-cream/70">
                <li><a href="{{ url('/') }}" class="hover:text-cream transition-colors">Home</a></li>
                <li><a href="{{ url('/shop') }}" class="hover:text-cream transition-colors">Shop</a></li>
                <li><a href="{{ url('/story') }}" class="hover:text-cream transition-colors">Our Story</a></li>
                <li><a href="{{ url('/recipes') }}" class="hover:text-cream transition-colors">Recipes</a></li>
                <li><a href="{{ url('/contact') }}" class="hover:text-cream transition-colors">Contact</a></li>
            </ul>
        </div>

        {{-- Contact Information --}}
        <div>
            <h4 class="text-xs uppercase tracking-[0.25em] text-amber-glow">Reach Us</h4>
            <ul class="mt-5 space-y-2 text-cream/70">
                <li>hello@mithas.co</li>
                <li>+91 98765 43210</li>
                <li>Kolhapur, Maharashtra</li>
            </ul>
        </div>
    </div>

    {{-- Copyright Section --}}
    <div class="border-t border-cream/10">
        <div class="mx-auto flex max-w-[1400px] flex-col items-center justify-between gap-3 px-6 py-6 text-xs uppercase tracking-[0.2em] text-cream/40 md:flex-row md:px-10">
            <span>© {{ date('Y') }} Mithās Jaggery Co.</span>
            <span>Crafted with fire, sugar &amp; care</span>
        </div>
    </div>
</footer>

{{-- Marquee Animation Styles --}}
@once
<style>
    /* Marquee animation */
    @keyframes marquee {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-100%);
        }
    }
    
    .animate-marquee {
        animation: marquee 30s linear infinite;
    }
    
    /* Ensure smooth scrolling */
    .ticker {
        will-change: transform;
    }
    
    /* Pause animation on hover */
    .ticker:hover .animate-marquee {
        animation-play-state: paused;
    }
</style>
@endonce
