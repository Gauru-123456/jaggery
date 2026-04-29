{{--
  AlertDialog Root Component
  
  Usage:
  <x-ui.alert-dialog>
      <x-ui.alert-dialog-trigger>Open</x-ui.alert-dialog-trigger>
      <x-ui.alert-dialog-content>
          ...
      </x-ui.alert-dialog-content>
  </x-ui.alert-dialog>
--}}

@props(['id' => 'alert-dialog-' . uniqid()])

<div x-data="{ open: false }" {{ $attributes->merge(['class' => '']) }}>
    {{ $slot }}
</div>
