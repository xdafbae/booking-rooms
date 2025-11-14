@props([
  'variant' => 'primary',
  'type' => 'button'
])

<button type="{{ $type }}" {{ $attributes->class([
  'btn-primary' => $variant === 'primary',
  'btn-secondary' => $variant === 'secondary',
]) }}>
  {{ $slot }}
</button>