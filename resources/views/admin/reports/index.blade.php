<x-layouts.admin>
  <x-card>
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div>
        <label class="block text-sm text-gray-600 mb-1">Tanggal mulai</label>
        <input type="date" name="start_date" value="{{ request('start_date', $start->toDateString()) }}" class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block text-sm text-gray-600 mb-1">Tanggal akhir</label>
        <input type="date" name="end_date" value="{{ request('end_date', $end->toDateString()) }}" class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block text-sm text-gray-600 mb-1">Tipe transaksi</label>
        <select name="type" class="w-full border rounded p-2">
          @php $cur = request('type', $type); @endphp
          <option value="all" {{ $cur==='all' ? 'selected' : '' }}>Semua</option>
          <option value="pending" {{ $cur==='pending' ? 'selected' : '' }}>Pending</option>
          <option value="confirmed" {{ $cur==='confirmed' ? 'selected' : '' }}>Confirmed</option>
          <option value="rejected" {{ $cur==='rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
      </div>
      <div class="flex items-end gap-2">
        <button class="btn-secondary">Terapkan</button>
        <a class="btn-secondary" href="{{ route('admin.reports.export.excel', request()->query()) }}">Export Excel</a>
        <a class="btn-secondary" href="{{ route('admin.reports.export.pdf', request()->query()) }}">Export PDF</a>
      </div>
    </form>
  </x-card>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
    <x-card>
      <div class="text-sm text-gray-600">Total Pendapatan</div>
      <div class="text-2xl font-heading">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </x-card>
    <x-card>
      <div class="text-sm text-gray-600">Jumlah Transaksi</div>
      <div class="text-2xl font-heading">{{ $counts['total'] }}</div>
    </x-card>
    <x-card>
      <div class="text-sm text-gray-600">Pending / Confirmed / Rejected</div>
      <div class="text-2xl font-heading">
        <span class="text-yellow-600">{{ $counts['pending'] }}</span>
        <span class="mx-1 text-gray-400">/</span>
        <span class="text-green-600">{{ $counts['confirmed'] }}</span>
        <span class="mx-1 text-gray-400">/</span>
        <span class="text-red-600">{{ $counts['rejected'] }}</span>
      </div>
    </x-card>
  </div>

  <div class="mt-8">
    <x-table>
      <x-slot:head>
        <th class="px-4 py-2 text-left">Tanggal</th>
        <th class="px-4 py-2 text-left">User</th>
        <th class="px-4 py-2 text-left">Kamar</th>
        <th class="px-4 py-2 text-left">Status</th>
        <th class="px-4 py-2 text-right">Total</th>
      </x-slot:head>

      @forelse ($transactions as $trx)
        <tr class="hover:bg-gray-50">
          <td class="px-4 py-2">{{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y H:i') }}</td>
          <td class="px-4 py-2">{{ $trx->user->name ?? '-' }}</td>
          <td class="px-4 py-2">{{ $trx->room->name ?? '-' }}</td>
          <td class="px-4 py-2 capitalize">{{ $trx->status }}</td>
          <td class="px-4 py-2 text-right">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
        </tr>
      @empty
        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Tidak ada data</td></tr>
      @endforelse
    </x-table>

    <div class="mt-4">
      {{ $transactions->links() }}
    </div>
  </div>
</x-layouts.admin>