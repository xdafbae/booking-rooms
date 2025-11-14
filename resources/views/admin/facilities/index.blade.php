<x-layouts.admin>
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Fasilitas</h1>
        <a href="{{ route('admin.facilities.create') }}" class="btn-primary">Tambah Fasilitas</a>
    </div>

    <div class="card">
        <table class="min-w-full">
            <thead>
            <tr>
                <th class="text-left px-4 py-2">Nama</th>
                <th class="text-left px-4 py-2">Deskripsi</th>
                <th class="text-right px-4 py-2">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($facilities as $facility)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $facility->name }}</td>
                    <td class="px-4 py-2">{{ $facility->description ?: '—' }}</td>
                    <td class="px-4 py-2 text-right">
                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="btn-secondary mr-2">Edit</a>
                        <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-secondary text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">Belum ada fasilitas.</td></tr>
            @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $facilities->links() }}
        </div>
    </div>
</x-layouts.admin>