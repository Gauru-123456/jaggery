{{--
  AlertDialog Overlay (Background)
  
  Usage: Automatically included in alert-dialog-content
--}}

<div
    x-show="open"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="open = false"
    {{ $attributes->merge(['class' => 'fixed inset-0 z-50 bg-black/80']) }}
></div>
