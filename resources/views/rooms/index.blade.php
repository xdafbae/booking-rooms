<x-layouts.app>
  <section class="container max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
      <div>
        <h1 class="font-heading text-2xl">Daftar Kamar</h1>
        <p class="text-sm text-gray-600">Cari dan filter kamar sesuai kebutuhan.</p>
      </div>
      <form method="GET" action="{{ route('rooms.index') }}" class="bg-white rounded-lg shadow-sm p-4 grid grid-cols-2 md:grid-cols-6 gap-3 w-full md:w-auto">
        <input type="date" name="check_in" class="border rounded-lg p-2" placeholder="Check-in" value="{{ $filters['check_in'] ?? '' }}">
        <input type="date" name="check_out" class="border rounded-lg p-2" placeholder="Check-out" value="{{ $filters['check_out'] ?? '' }}">
        <select name="type" class="border rounded-lg p-2">
          <option value="">Semua Tipe</option>
          @foreach($types as $t)
            <option value="{{ $t }}" @selected(($filters['type'] ?? '')===$t)>{{ ucfirst($t) }}</option>
          @endforeach
        </select>
        <input type="number" name="price_min" min="0" class="border rounded-lg p-2" placeholder="Harga min" value="{{ $filters['price_min'] ?? '' }}">
        <input type="number" name="price_max" min="0" class="border rounded-lg p-2" placeholder="Harga max" value="{{ $filters['price_max'] ?? '' }}">
        <button type="submit" class="btn-secondary">Filter</button>
      </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach ($rooms as $room)
        @php $first = $room->photos->first(); @endphp
        <article class="bg-white rounded-lg shadow-sm overflow-hidden">
          @if($first)
            <img src="{{ Storage::url($first->path) }}" alt="Kamar: {{ $room->name }}" class="w-full h-48 object-cover">
          @else
            <div class="w-full h-48 bg-gray-200"></div>
          @endif
          <div class="p-4">
            <h3 class="font-heading text-lg text-brand-text">{{ $room->name }}</h3>
            <div class="text-sm text-gray-600 mb-1 capitalize">Tipe: {{ $room->type }}</div>
            <div class="text-sm text-brand-primary font-medium mb-2">Rp {{ number_format($room->price, 0, ',', '.') }} / malam</div>
            <p class="text-sm text-gray-700 line-clamp-2">{{ $room->description }}</p>
            <div class="mt-4">
              <a href="{{ route('rooms.show', $room) }}" class="btn-primary">Lihat Detail</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    <div class="mt-8">
      {{ $rooms->links() }}
    </div>
  </section>
</x-layouts.app>