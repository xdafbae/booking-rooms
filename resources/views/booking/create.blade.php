<x-layouts.app>
    <section class="container max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <x-card>
                <h3 class="font-heading text-lg mb-3">Form Booking</h3>
    
                @if ($errors->any())
                    <div class="mb-3 text-sm text-red-700 bg-red-50 border border-red-200 rounded-lg p-3">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
    
                <form method="POST" action="{{ route('user.booking.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @csrf
    
                    <div>
                        <label class="text-sm text-gray-600 mb-1 block">Check-in</label>
                        <input type="date" name="check_in" value="{{ old('check_in') }}" class="input-primary">
                    </div>
    
                    <div>
                        <label class="text-sm text-gray-600 mb-1 block">Check-out</label>
                        <input type="date" name="check_out" value="{{ old('check_out') }}" class="input-primary">
                    </div>
    
                    <div class="md:col-span-2">
                        <label class="text-sm text-gray-600 mb-1 block">Pilih Kamar</label>
                        <select name="room_id" class="select-primary">
                            <option value="">-- Pilih Kamar --</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" @selected(old('room_id', $selectedRoomId) == $room->id)>
                                    {{ $room->name }} — Kapasitas {{ $room->capacity }} — Rp {{ number_format($room->price, 0, ',', '.') }}/malam
                                </option>
                            @endforeach
                        </select>
                    </div>
    
                    <div class="md:col-span-2">
                        <label class="text-sm text-gray-600 mb-1 block">Jumlah Tamu</label>
                        <input type="number" min="1" name="guests" value="{{ old('guests', 1) }}" class="input-primary">
                    </div>
    
                    <div class="md:col-span-2">
                        <button type="submit" class="btn-primary w-full">Buat Booking</button>
                    </div>
                </form>
            </x-card>
        </div>
    
        <aside class="lg:sticky lg:top-6 h-fit">
            <x-card>
                <h3 class="font-heading text-lg mb-3">Tips</h3>
                <p class="text-sm text-gray-700">Pilih tanggal dan kamar, jumlah tamu tidak boleh melebihi kapasitas kamar.</p>
            </x-card>
        </aside>
    </section>
</x-layouts.app>