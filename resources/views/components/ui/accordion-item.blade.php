{{--
  Accordion Item Component
  
  Usage:
  <x-accordion-item value="item-1">
      <x-accordion-trigger>Question</x-accordion-trigger>
      <x-accordion-content>Answer</x-accordion-content>
  </x-accordion-item>
--}}

@props([
    'value' => 'item-' . uniqid(),
    'class' => ''
])

<div class="accordion-item border-b {{ $class }}" data-value="{{ $value }}">
    {{ $slot }}
</div>
