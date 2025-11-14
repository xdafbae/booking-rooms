<x-layouts.admin>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">Users</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">Kelola Fasilitas</a>
            <a href="{{ route('admin.rooms.index') }}" class="btn-secondary">Kelola Rooms</a>
        </div>
    </div>

    <x-card>
        <form method="GET" action="{{ route('admin.users.index') }}" class="mb-4 flex flex-col md:flex-row md:items-center gap-3">
            <div class="flex-1">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari nama/email/role..."
                    class="input-primary"
                />
            </div>
            <div class="flex items-center gap-2">
                <label class="text-sm text-gray-600">Tampil</label>
                <select name="per_page" class="select-primary">
                    @foreach([10,25,50] as $size)
                        <option value="{{ $size }}" @selected((int)request('per_page',10)===$size)>{{ $size }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary">Cari</button>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 hover:underline">Reset</a>
            </div>
        </form>

        <x-table>
            <x-slot:head>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">Role</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Bergabung</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </x-slot:head>

            @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="font-medium text-brand-text">{{ $user->name }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-brand-text">{{ $user->email }}</div>
                    </td>
                    <td class="px-4 py-3 capitalize">
                        <span class="badge-soft">{{ $user->role }}</span>
                    </td>
                    <td class="px-4 py-3">
                        @if($user->is_active)
                            <span class="badge-soft bg-green-100 text-green-700">Aktif</span>
                        @else
                            <span class="badge-soft bg-red-100 text-red-700">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-brand-text">{{ $user->created_at->format('d M Y') }}</div>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <form action="{{ route('admin.users.toggleActive', $user) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                            <button type="submit"
                                class="inline-flex items-center justify-center px-3 py-1 rounded {{ $user->is_active ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }}">
                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada user.</td>
                </tr>
            @endforelse
        </x-table>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </x-card>
</x-layouts.admin>