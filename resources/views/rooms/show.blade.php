<x-layouts.app>
  <section class="container max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
      @php $first = $room->photos->first(); @endphp
      @if($first)
        <img src="{{ Storage::url($first->path) }}" alt="Foto {{ $room->name }}" class="h-64 w-full object-cover rounded-lg mb-3">
        <div class="grid grid-cols-4 gap-2">
          @foreach($room->photos->take(4) as $photo)
            <img src="{{ Storage::url($photo->path) }}" alt="Foto {{ $room->name }}" class="h-20 w-full object-cover rounded-lg">
          @endforeach
        </div>
      @else
        <div class="h-64 bg-gray-200 rounded-lg mb-3"></div>
        <div class="grid grid-cols-4 gap-2">
          @for ($i = 0; $i < 4; $i++)
            <div class="h-20 bg-gray-200 rounded-lg"></div>
          @endfor
        </div>
      @endif

      <div class="mt-6">
        <h1 class="font-heading text-2xl mb-2">{{ $room->name }}</h1>
        <div class="flex items-center gap-3 mb-3">
          @if($room->status === 'available')
            <x-badge class="bg-green-100 text-green-700">Tersedia</x-badge>
          @else
            <x-badge class="bg-red-100 text-red-700">Tidak Tersedia</x-badge>
          @endif
          <span class="text-brand-primary font-medium">Rp {{ number_format($room->price, 0, ',', '.') }} / malam</span>
        </div>
        <p class="text-gray-700">{{ $room->description }}</p>
        <div class="flex gap-3 mt-4">
          <span class="text-sm text-gray-600">• Kapasitas: {{ $room->capacity }} orang</span>
        </div>
      </div>
    </div>

    <aside class="lg:sticky lg:top-6 h-fit">
      <x-card>
        <h3 class="font-heading text-lg mb-3">Booking</h3>
        <div class="grid grid-cols-2 gap-3">
          <a href="{{ route('user.booking.create', ['room_id' => $room->id]) }}" class="col-span-2 btn-primary text-center">Pesan Sekarang</a>
        </div>
      </x-card>
    </aside>
  </section>
</x-layouts.app>