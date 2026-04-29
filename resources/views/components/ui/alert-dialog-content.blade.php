{{--
  AlertDialog Content (Modal Box)
  
  Usage:
  <x-ui.alert-dialog-content>
      <x-ui.alert-dialog-header>
          <x-ui.alert-dialog-title>Title</x-ui.alert-dialog-title>
          <x-ui.alert-dialog-description>Description</x-ui.alert-dialog-description>
      </x-ui.alert-dialog-header>
      <x-ui.alert-dialog-footer>
          <x-ui.alert-dialog-cancel>Cancel</x-ui.alert-dialog-cancel>
          <x-ui.alert-dialog-action>Continue</x-ui.alert-dialog-action>
      </x-ui.alert-dialog-footer>
  </x-ui.alert-dialog-content>
--}}

{{-- Overlay --}}
<x-ui.alert-dialog-overlay />

{{-- Content Box --}}
<div
    x-show="open"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
    x-transition:leave-end="opacity-0 scale-95 translate-y-4"
    @click.away="open = false"
    {{ $attributes->merge(['class' => 'fixed left-[50%] top-[50%] z-50 grid w-full max-w-lg translate-x-[-50%] translate-y-[-50%] gap-4 border border-border bg-background p-6 shadow-lg sm:rounded-lg']) }}
>
    {{ $slot }}
</div>
