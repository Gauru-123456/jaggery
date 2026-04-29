{{--
  AlertDialog Title
  
  Usage:
  <x-ui.alert-dialog-title>
      Are you absolutely sure?
  </x-ui.alert-dialog-title>
--}}

<h2 {{ $attributes->merge(['class' => 'text-lg font-semibold']) }}>
    {{ $slot }}
</h2>
