{{--
  AlertDialog Footer
  
  Usage:
  <x-ui.alert-dialog-footer>
      <x-ui.alert-dialog-cancel>Cancel</x-ui.alert-dialog-cancel>
      <x-ui.alert-dialog-action>Continue</x-ui.alert-dialog-action>
  </x-ui.alert-dialog-footer>
--}}

<div {{ $attributes->merge(['class' => 'flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-2']) }}>
    {{ $slot }}
</div>
