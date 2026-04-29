{{--
  AlertDialog Description
  
  Usage:
  <x-ui.alert-dialog-description>
      This action cannot be undone. This will permanently delete your account.
  </x-ui.alert-dialog-description>
--}}

<p {{ $attributes->merge(['class' => 'text-sm text-muted-foreground']) }}>
    {{ $slot }}
</p>
