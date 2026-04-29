{{--
  Accordion Content Component
  
  Usage:
  <x-accordion-content>
      Your content here
  </x-accordion-content>
--}}

@props([
    'class' => ''
])

<div 
    class="accordion-content overflow-hidden text-sm"
    style="height: 0;"
    aria-hidden="true"
>
    <div class="accordion-content-inner pb-4 pt-0 {{ $class }}">
        {{ $slot }}
    </div>
</div>
