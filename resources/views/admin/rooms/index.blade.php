<x-layouts.admin>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">Rooms</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">Kelola Fasilitas</a>
            <a href="{{ route('admin.rooms.create') }}" class="btn-primary">Tambah Kamar</a>
        </div>
    </div>

    <x-card>
        <!-- Pencarian dan Page Size -->
        <form method="GET" action="{{ route('admin.rooms.index') }}" class="mb-4 flex flex-col md:flex-row md:items-center gap-3">
            <div class="flex-1">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari nama/tipe/status/desk..."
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
                <a href="{{ route('admin.rooms.index') }}" class="text-sm text-gray-600 hover:underline">Reset</a>
            </div>
        </form>

        <!-- Tabel bergaya seperti contoh -->
        <x-table>
            <x-slot:head>
                <th class="w-10 px-4 py-3">
                    <input id="check-all" type="checkbox" class="checkbox-primary" />
                </th>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Tipe</th>
                <th class="px-4 py-3 text-left">Kapasitas</th>
                <th class="px-4 py-3 text-left">Harga</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Fasilitas</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </x-slot:head>

            @forelse($rooms as $room)
                @php $first = $room->photos->first(); @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <input type="checkbox" class="checkbox-primary row-check" value="{{ $room->id }}" />
                    </td>

                    <!-- Nama + avatar + subteks status -->
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if($first)
                                <img src="{{ Storage::url($first->path) }}" alt="Foto {{ $room->name }}" class="h-12 w-12 rounded-full object-cover ring-2 ring-gray-200">
                            @else
                                <div class="h-12 w-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-500">—</div>
                            @endif
                            <div>
                                <div class="font-medium text-brand-text">{{ $room->name }}</div>
                                <div class="text-sm text-gray-500">Status: {{ $room->status === 'available' ? 'Tersedia' : 'Tidak Tersedia' }}</div>
                            </div>
                        </div>
                    </td>

                    <!-- Tipe -->
                    <td class="px-4 py-3">
                        <div class="font-medium capitalize">{{ $room->type }}</div>
                        <span class="badge-soft mt-1">Kode: #{{ $room->id }}</span>
                    </td>

                    <!-- Kapasitas -->
                    <td class="px-4 py-3">
                        <div class="font-medium">{{ $room->capacity }} orang</div>
                        <span class="badge-soft mt-1">Maksimal</span>
                    </td>

                    <!-- Harga -->
                    <td class="px-4 py-3">
                        <div class="font-medium">Rp {{ number_format($room->price, 0, ',', '.') }}</div>
                        <span class="badge-soft mt-1">per malam</span>
                    </td>

                    <!-- Status -->
                    <td class="px-4 py-3">
                        @if($room->status === 'available')
                            <span class="badge-soft bg-green-100 text-green-700">Tersedia</span>
                        @else
                            <span class="badge-soft bg-red-100 text-red-700">Tidak Tersedia</span>
                        @endif
                    </td>

                    <td class="px-4 py-3">
                        @php
                            $facNames = $room->facilities->pluck('name')->all();
                            $max = 3;
                        @endphp
                        <div class="flex flex-wrap gap-2">
                            @foreach(array_slice($facNames, 0, $max) as $name)
                                <span class="badge-soft">{{ $name }}</span>
                            @endforeach
                            @if(count($facNames) > $max)
                                <span class="badge-soft">+{{ count($facNames) - $max }} lainnya</span>
                            @endif
                            @if(empty($facNames))
                                <span class="text-sm text-gray-500">—</span>
                            @endif
                        </div>
                    </td>

                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.rooms.edit', $room) }}"
                           class="inline-flex items-center justify-center w-8 h-8 rounded hover:bg-gray-100 mr-2"
                           title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 113.182 3.182L7.5 19.213 3 20.25l1.037-4.5L16.862 3.487z" />
                            </svg>
                        </a>
                        <form id="delete-room-{{ $room->id }}" action="{{ route('admin.rooms.destroy', $room) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                class="inline-flex items-center justify-center w-8 h-8 rounded hover:bg-red-50"
                                data-open-confirm="true"
                                data-form-id="delete-room-{{ $room->id }}"
                                title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m1 0v12a2 2 0 01-2 2H8a2 2 0 01-2-2V7h10z" />
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada data kamar.</td>
                </tr>
            @endforelse
        </x-table>

        <div class="mt-4">
            {{ $rooms->links() }}
        </div>
    </x-card>

    <x-confirm-modal id="confirm-modal" />
    <script>
        (function () {
            const modal = document.getElementById('confirm-modal');
            const nameEl = modal.querySelector('[data-name]');
            const confirmBtn = modal.querySelector('[data-confirm]');
            const cancelBtn = modal.querySelector('[data-cancel]');
            let targetFormId = null;

            // Toggle modal hapus
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('[data-open-confirm="true"]');
                if (!btn) return;
                targetFormId = btn.getAttribute('data-form-id');
                const itemName = btn.getAttribute('data-item-name') || 'item';
                nameEl.textContent = itemName;
                modal.classList.remove('hidden');
            });
            confirmBtn.addEventListener('click', function () {
                if (targetFormId) {
                    const form = document.getElementById(targetFormId);
                    if (form) form.submit();
                }
                modal.classList.add('hidden');
                targetFormId = null;
            });
            cancelBtn.addEventListener('click', function () {
                modal.classList.add('hidden');
                targetFormId = null;
            });
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                    targetFormId = null;
                }
            });

            // Checkbox select all
            const checkAll = document.getElementById('check-all');
            const rows = document.querySelectorAll('.row-check');
            if (checkAll) {
                checkAll.addEventListener('change', function () {
                    rows.forEach(cb => cb.checked = checkAll.checked);
                });
            }
        })();
    </script>
</x-layouts.admin>