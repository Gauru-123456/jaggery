{{--
  Accordion Component - Converted from React/TSX to Laravel Blade
  Original: resources/components/ui/accordion.tsx
  
  Usage:
  <x-accordion>
      <x-accordion-item value="item-1">
          <x-accordion-trigger>Question 1</x-accordion-trigger>
          <x-accordion-content>Answer 1</x-accordion-content>
      </x-accordion-item>
  </x-accordion>
  
  Or using @include:
  @include('components.ui.accordion', [
      'items' => [
          ['trigger' => 'Question 1', 'content' => 'Answer 1'],
          ['trigger' => 'Question 2', 'content' => 'Answer 2'],
      ]
  ])
  
  Features:
  - Collapsible accordion items
  - Smooth animations (slide up/down)
  - Chevron icon rotation
  - Single or multiple items open
  - Keyboard accessible
  - ARIA attributes
--}}

@props([
    'items' => [],
    'type' => 'single', // 'single' or 'multiple'
    'collapsible' => true,
    'defaultValue' => null,
    'class' => ''
])

<div 
    class="accordion {{ $class }}" 
    data-type="{{ $type }}"
    data-collapsible="{{ $collapsible ? 'true' : 'false' }}"
    data-default-value="{{ $defaultValue }}"
>
    @if(count($items) > 0)
        @foreach($items as $index => $item)
            @php
                $value = $item['value'] ?? 'item-' . ($index + 1);
                $trigger = $item['trigger'] ?? '';
                $content = $item['content'] ?? '';
                $itemClass = $item['class'] ?? '';
            @endphp
            
            <div class="accordion-item border-b {{ $itemClass }}" data-value="{{ $value }}">
                <div class="accordion-header flex">
                    <button 
                        type="button"
                        class="accordion-trigger flex flex-1 items-center justify-between py-4 text-sm font-medium transition-all hover:underline text-left"
                        aria-expanded="false"
                        aria-controls="accordion-content-{{ $value }}"
                    >
                        <span>{!! $trigger !!}</span>
                        <svg 
                            class="accordion-chevron h-4 w-4 shrink-0 text-muted-foreground transition-transform duration-200" 
                            xmlns="http://www.w3.org/2000/svg" 
                            width="24" 
                            height="24" 
                            viewBox="0 0 24 24" 
                            fill="none" 
                            stroke="currentColor" 
                            stroke-width="2" 
                            stroke-linecap="round" 
                            stroke-linejoin="round"
                        >
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                </div>
                <div 
                    id="accordion-content-{{ $value }}"
                    class="accordion-content overflow-hidden text-sm"
                    style="height: 0;"
                    aria-hidden="true"
                >
                    <div class="accordion-content-inner pb-4 pt-0">
                        {!! $content !!}
                    </div>
                </div>
            </div>
        @endforeach
    @else
        {{ $slot }}
    @endif
</div>

@once
<style>
    /* Accordion animations */
    .accordion-content {
        transition: height 0.3s cubic-bezier(0.87, 0, 0.13, 1);
    }
    
    .accordion-content.open {
        height: auto;
    }
    
    /* Chevron rotation */
    .accordion-trigger[aria-expanded="true"] .accordion-chevron {
        transform: rotate(180deg);
    }
    
    /* Smooth transitions */
    .accordion-trigger {
        cursor: pointer;
        user-select: none;
    }
    
    .accordion-trigger:focus {
        outline: 2px solid var(--color-primary, #f53003);
        outline-offset: 2px;
    }
    
    /* Muted foreground color */
    .text-muted-foreground {
        color: var(--color-muted-foreground, #706f6c);
    }
    
    @media (prefers-color-scheme: dark) {
        .text-muted-foreground {
            color: var(--color-muted-foreground, #A1A09A);
        }
    }
</style>

<script>
    (function() {
        // Initialize all accordions on the page
        document.querySelectorAll('.accordion').forEach(accordion => {
            const type = accordion.dataset.type || 'single';
            const collapsible = accordion.dataset.collapsible === 'true';
            const defaultValue = accordion.dataset.defaultValue;
            
            // Get all items
            const items = accordion.querySelectorAll('.accordion-item');
            
            // Open default item if specified
            if (defaultValue) {
                const defaultItem = accordion.querySelector(`[data-value="${defaultValue}"]`);
                if (defaultItem) {
                    openItem(defaultItem);
                }
            }
            
            // Add click handlers to all triggers
            items.forEach(item => {
                const trigger = item.querySelector('.accordion-trigger');
                const content = item.querySelector('.accordion-content');
                const contentInner = item.querySelector('.accordion-content-inner');
                
                if (!trigger || !content) return;
                
                trigger.addEventListener('click', () => {
                    const isOpen = trigger.getAttribute('aria-expanded') === 'true';
                    
                    if (type === 'single') {
                        // Close all other items
                        items.forEach(otherItem => {
                            if (otherItem !== item) {
                                closeItem(otherItem);
                            }
                        });
                    }
                    
                    // Toggle current item
                    if (isOpen) {
                        if (collapsible || type === 'multiple') {
                            closeItem(item);
                        }
                    } else {
                        openItem(item);
                    }
                });
                
                // Keyboard navigation
                trigger.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        trigger.click();
                    }
                });
            });
            
            function openItem(item) {
                const trigger = item.querySelector('.accordion-trigger');
                const content = item.querySelector('.accordion-content');
                const contentInner = item.querySelector('.accordion-content-inner');
                
                if (!trigger || !content || !contentInner) return;
                
                // Set ARIA attributes
                trigger.setAttribute('aria-expanded', 'true');
                content.setAttribute('aria-hidden', 'false');
                
                // Animate open
                const height = contentInner.offsetHeight;
                content.style.height = '0px';
                
                // Force reflow
                content.offsetHeight;
                
                // Set target height
                content.style.height = height + 'px';
                
                // After animation, set to auto for dynamic content
                setTimeout(() => {
                    if (trigger.getAttribute('aria-expanded') === 'true') {
                        content.style.height = 'auto';
                    }
                }, 300);
            }
            
            function closeItem(item) {
                const trigger = item.querySelector('.accordion-trigger');
                const content = item.querySelector('.accordion-content');
                const contentInner = item.querySelector('.accordion-content-inner');
                
                if (!trigger || !content || !contentInner) return;
                
                // Set current height
                const height = content.offsetHeight;
                content.style.height = height + 'px';
                
                // Force reflow
                content.offsetHeight;
                
                // Animate to 0
                content.style.height = '0px';
                
                // Set ARIA attributes
                trigger.setAttribute('aria-expanded', 'false');
                content.setAttribute('aria-hidden', 'true');
            }
        });
    })();
</script>
@endonce
