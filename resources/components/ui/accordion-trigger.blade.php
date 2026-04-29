{{--
  Accordion Trigger Component
  
  Usage:
  <x-accordion-trigger>Click to expand</x-accordion-trigger>
--}}

@props([
    'class' => ''
])

<div class="accordion-header flex">
    <button 
        type="button"
        class="accordion-trigger flex flex-1 items-center justify-between py-4 text-sm font-medium transition-all hover:underline text-left {{ $class }}"
        aria-expanded="false"
    >
        <span>{{ $slot }}</span>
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
