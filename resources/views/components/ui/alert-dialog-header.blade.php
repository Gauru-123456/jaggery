{{--
  AlertDialog Header
  
  Usage:
  <x-ui.alert-dialog-header>
      <x-ui.alert-dialog-title>Title</x-ui.alert-dialog-title>
      <x-ui.alert-dialog-description>Description</x-ui.alert-dialog-description>
  </x-ui.alert-dialog-header>
--}}

<div {{ $attributes->merge(['class' => 'flex flex-col space-y-2 text-center sm:text-left']) }}>
    {{ $slot }}
</div>
