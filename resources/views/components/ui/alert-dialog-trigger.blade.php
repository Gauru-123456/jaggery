{{--
  AlertDialog Trigger Button
  
  Usage:
  <x-ui.alert-dialog-trigger>
      Open Dialog
  </x-ui.alert-dialog-trigger>
--}}

<button
    type="button"
    @click="open = true"
    {{ $attributes->merge(['class' => '']) }}
>
    {{ $slot }}
</button>
