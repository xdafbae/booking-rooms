<x-layouts.admin>
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Tambah Kamar</h1>
        <p class="text-gray-600">Lengkapi informasi kamar di bawah ini.</p>
    </div>

    <x-card>
        <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4" novalidate>
            @csrf

            <div>
                <label class="block mb-1 font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" class="input-primary @error('name') border-red-500 focus:border-red-600 focus:ring-2 focus:ring-red-600 @enderror" required>
                @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block mb-1 font-medium">Tipe</label>
                    <select name="type" class="select-primary">
                        @foreach(['single','double','suite','deluxe'] as $opt)
                            <option value="{{ $opt }}" @selected(old('type')===$opt)>{{ ucfirst($opt) }}</option>
                        @endforeach
                    </select>
                    @error('type') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium">Kapasitas</label>
                    <input
                        type="number"
                        name="capacity"
                        value="{{ old('capacity') }}"
                        min="1"
                        class="input-primary @error('capacity') border-red-500 focus:border-red-600 focus:ring-2 focus:ring-red-600 @enderror"
                        aria-invalid="@error('capacity') true @else false @enderror"
                    >
                    @error('capacity')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @else
                        <p class="mt-1 text-sm text-gray-500">Masukkan jumlah orang maksimal.</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium">Harga (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">Rp</span>
                        <input
                            type="text"
                            name="price"
                            inputmode="numeric"
                            value="{{ old('price') }}"
                            placeholder="0"
                            data-rupiah
                            class="input-primary pl-10 @error('price') border-red-500 focus:border-red-600 focus:ring-2 focus:ring-red-600 @enderror"
                            aria-invalid="@error('price') true @else false @enderror"
                        >
                    </div>
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @else
                        <p class="mt-1 text-sm text-gray-500">Masukkan harga per malam (angka saja).</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-medium">Status</label>
                    <select name="status" class="select-primary">
                        <option value="available" @selected(old('status')==='available')>Tersedia</option>
                        <option value="unavailable" @selected(old('status')==='unavailable')>Tidak Tersedia</option>
                    </select>
                    @error('status') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium">Foto (boleh lebih dari satu)</label>
                    <input type="file" name="photos[]" accept="image/*" multiple class="file-input-primary">
                    @error('photos') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    @error('photos.*') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block mb-1 font-medium">Fasilitas</label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    @foreach($facilities as $facility)
                        <label class="inline-flex items-center gap-2 px-3 py-2 rounded border border-gray-200 hover:bg-gray-50">
                            <input type="checkbox"
                                   name="facilities[]"
                                   value="{{ $facility->id }}"
                                   class="checkbox-primary"
                                   @checked(in_array($facility->id, old('facilities', [])))>
                            <span>{{ $facility->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('facilities') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                @error('facilities.*') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description" rows="4" class="textarea-primary">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary">Simpan</button>
                <a href="{{ route('admin.rooms.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </x-card>
</x-layouts.admin>