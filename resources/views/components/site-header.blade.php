{{-- 
  SiteHeader Component - Converted from React/TSX to Laravel Blade
  Original: resources/components/SiteHeader.tsx
  
  Usage: @include('components.site-header')
  
  Features:
  - Sticky header with backdrop blur
  - Responsive navigation (desktop + mobile)
  - Mobile hamburger menu with animation
  - Active route highlighting
  - Dark mode support
--}}

@php
    $links = [
        ['to' => '/', 'label' => 'Home'],
        ['to' => '/shop', 'label' => 'Shop'],
        ['to' => '/story', 'label' => 'Our Story'],
        ['to' => '/recipes', 'label' => 'Recipes'],
        ['to' => '/contact', 'label' => 'Contact'],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-border/60 bg-background/80 backdrop-blur-xl">
    <div class="mx-auto flex max-w-[1400px] items-center justify-between px-6 py-5 md:px-10">
        {{-- Logo --}}
        <a href="{{ url('/') }}" class="flex items-baseline gap-2 group">
            <span class="font-display text-3xl tracking-tight text-primary">Mithās</span>
            <span class="hidden text-[10px] uppercase tracking-[0.3em] text-muted-foreground sm:inline">
                Pure Jaggery Co.
            </span>
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden items-center gap-9 md:flex">
            @foreach($links as $link)
                @php
                    $isActive = false;
                    $path = ltrim($link['to'], '/');
                    
                    // Check if current route matches
                    if ($path === '') {
                        // Home page - exact match
                        $isActive = request()->is('/');
                    } else {
                        // Other pages - starts with path
                        $isActive = request()->is($path) || request()->is($path . '/*');
                    }
                @endphp
                
                <a 
                    href="{{ url($link['to']) }}" 
                    class="text-sm uppercase tracking-[0.18em] text-foreground/70 transition-colors hover:text-primary {{ $isActive ? 'text-primary !font-medium' : '' }}"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Shop Now Button (Desktop) --}}
        <a 
            href="{{ url('/shop') }}" 
            class="hidden rounded-full bg-primary px-5 py-2.5 text-xs uppercase tracking-[0.2em] text-primary-foreground transition-transform hover:scale-105 md:inline-block"
        >
            Shop Now
        </a>

        {{-- Mobile Menu Toggle Button --}}
        <button
            aria-label="Toggle menu"
            id="mobile-menu-toggle"
            class="md:hidden flex h-10 w-10 flex-col items-center justify-center gap-1.5"
        >
            <span class="h-px w-6 bg-foreground transition-transform" id="menu-line-1"></span>
            <span class="h-px w-6 bg-foreground transition-opacity" id="menu-line-2"></span>
            <span class="h-px w-6 bg-foreground transition-transform" id="menu-line-3"></span>
        </button>
    </div>

    {{-- Mobile Navigation Menu --}}
    <nav id="mobile-menu" class="hidden border-t border-border/60 bg-background md:hidden">
        <div class="flex flex-col px-6 py-4">
            @foreach($links as $link)
                @php
                    $isActive = false;
                    $path = ltrim($link['to'], '/');
                    
                    if ($path === '') {
                        $isActive = request()->is('/');
                    } else {
                        $isActive = request()->is($path) || request()->is($path . '/*');
                    }
                @endphp
                
                <a 
                    href="{{ url($link['to']) }}" 
                    class="mobile-menu-link border-b border-border/40 py-3 text-sm uppercase tracking-[0.18em] text-foreground/80 {{ $isActive ? 'text-primary' : '' }}"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>
    </nav>
</header>

{{-- Mobile Menu Toggle Script --}}
@once
<script>
    (function() {
        const toggleButton = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const line1 = document.getElementById('menu-line-1');
        const line2 = document.getElementById('menu-line-2');
        const line3 = document.getElementById('menu-line-3');
        const menuLinks = document.querySelectorAll('.mobile-menu-link');
        
        let isOpen = false;

        // Toggle menu function
        function toggleMenu() {
            isOpen = !isOpen;
            
            if (isOpen) {
                // Open menu
                mobileMenu.classList.remove('hidden');
                line1.style.transform = 'translateY(6px) rotate(45deg)';
                line2.style.opacity = '0';
                line3.style.transform = 'translateY(-6px) rotate(-45deg)';
            } else {
                // Close menu
                mobileMenu.classList.add('hidden');
                line1.style.transform = '';
                line2.style.opacity = '';
                line3.style.transform = '';
            }
        }

        // Toggle button click
        if (toggleButton) {
            toggleButton.addEventListener('click', toggleMenu);
        }

        // Close menu when clicking on a link
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (isOpen) {
                    toggleMenu();
                }
            });
        });

        // Close menu on window resize to desktop size
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768 && isOpen) {
                toggleMenu();
            }
        });
    })();
</script>

<style>
    /* Ensure backdrop blur works properly */
    .backdrop-blur-xl {
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
    }
    
    /* Smooth transitions for menu lines */
    #menu-line-1,
    #menu-line-2,
    #menu-line-3 {
        transition: transform 0.3s ease, opacity 0.3s ease;
    }
    
    /* Mobile menu slide animation */
    #mobile-menu {
        animation: slideDown 0.3s ease-out;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endonce
