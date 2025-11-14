@props([
  'query' => 'hotel,room',
  'width' => 1200,
  'height' => 800,
  'alt' => '',
  'class' => '',
])

<img
  src="https://source.unsplash.com/{{ $width }}x{{ $height }}/?{{ $query }}"
  alt="{{ $alt }}"
  class="{{ $class }}"
  loading="lazy"
/>