<x-layouts.admin>
    <h1 class="text-xl font-semibold mb-4">Edit Fasilitas</h1>

    <div class="card">
        <form action="{{ route('admin.facilities.update', $facility) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block mb-1 font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name', $facility->name) }}" class="input-primary">
                @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description" rows="4" class="textarea-primary">{{ old('description', $facility->description) }}</textarea>
                @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn-primary">Simpan</button>
                <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>