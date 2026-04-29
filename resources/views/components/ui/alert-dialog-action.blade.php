{{--
  AlertDialog Action Button (Primary)
  
  Usage:
  <x-ui.alert-dialog-action>
      Continue
  </x-ui.alert-dialog-action>
--}}

<button
    type="button"
    @click="open = false"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground shadow hover:bg-primary/90 h-9 px-4 py-2']) }}
>
    {{ $slot }}
</button>
