<x-layouts.admin>
  <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <x-card>
      <div class="text-sm text-gray-600">Total Bookings</div>
      <div class="text-2xl font-heading">{{ $totalBookings }}</div>
    </x-card>
    <x-card>
      <div class="text-sm text-gray-600">Total Users</div>
      <div class="text-2xl font-heading">{{ $totalUsers }}</div>
    </x-card>
    <x-card>
      <div class="text-sm text-gray-600">Available Rooms</div>
      <div class="text-2xl font-heading">{{ $availableRooms }}</div>
    </x-card>
    <x-card>
      <div class="text-sm text-gray-600">Revenue Today</div>
      <div class="text-2xl font-heading">Rp {{ number_format($revenueToday, 0, ',', '.') }}</div>
    </x-card>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
    <x-card>
      <div class="text-sm text-gray-600">Occupancy Rate</div>
      <div class="text-2xl font-heading">{{ $occupancyRate }}%</div>
    </x-card>
    <x-card>
      <div class="text-sm text-gray-600">Confirmed</div>
      <div class="text-2xl font-heading text-green-600">{{ $statsCounts['confirmed'] }}</div>
    </x-card>
    <x-card>
      <div class="text-sm text-gray-600">Pending / Rejected</div>
      <div class="text-2xl font-heading">
        <span class="text-yellow-600">{{ $statsCounts['pending'] }}</span>
        <span class="mx-1 text-gray-400">/</span>
        <span class="text-red-600">{{ $statsCounts['rejected'] }}</span>
      </div>
    </x-card>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
    <x-card>
      <h3 class="font-heading text-lg mb-3">Pendapatan Per Hari (30 hari)</h3>
      <canvas id="dailyRevenueChart" height="160"></canvas>
    </x-card>
    <x-card>
      <h3 class="font-heading text-lg mb-3">Pendapatan Per Bulan (12 bulan)</h3>
      <canvas id="monthlyRevenueChart" height="160"></canvas>
    </x-card>
  </div>

  <div class="mt-8">
    <h3 class="font-heading text-lg mb-3">Transaksi Terbaru</h3>
    <x-table>
      <x-slot:head>
        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tanggal</th>
        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">User</th>
        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Kamar</th>
        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Status</th>
        <th class="px-4 py-2"></th>
      </x-slot:head>

      @forelse ($latestTransactions as $trx)
        <tr>
          <td class="px-4 py-2 text-sm">{{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y') }}</td>
          <td class="px-4 py-2 text-sm">{{ $trx->user->name ?? '-' }}</td>
          <td class="px-4 py-2 text-sm">{{ $trx->room->name ?? '-' }}</td>
          <td class="px-4 py-2 text-sm">
            @php
              $color = $trx->status === 'confirmed' ? 'green' : ($trx->status === 'rejected' ? 'red' : 'yellow');
            @endphp
            <x-badge :color="$color">{{ ucfirst($trx->status) }}</x-badge>
          </td>
          <td class="px-4 py-2 text-sm">
            @if ($trx->payment_proof_path)
              <a class="text-brand-primary underline" target="_blank" href="{{ Storage::url($trx->payment_proof_path) }}">Lihat</a>
            @else
              <span class="text-gray-500">Belum ada</span>
            @endif
          </td>
          <td class="px-4 py-2 text-sm text-right">
            <form method="POST" action="{{ route('admin.transactions.confirm', $trx) }}" class="inline">
              @csrf
              @method('PATCH')
              <button class="btn-secondary" {{ $trx->status !== 'pending' ? 'disabled' : '' }}>Confirm</button>
            </form>
            <form method="POST" action="{{ route('admin.transactions.reject', $trx) }}" class="inline ml-2">
              @csrf
              @method('PATCH')
              <input type="hidden" name="reason" value="">
              <button class="text-red-600" {{ $trx->status !== 'pending' ? 'disabled' : '' }}>Cancel</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="px-4 py-3 text-center text-sm text-gray-600">Belum ada transaksi</td>
        </tr>
      @endforelse
    </x-table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const dailyLabels  = @json($dailyLabels);
    const dailyData    = @json($dailyData);
    const monthlyLabels= @json($monthlyLabels);
    const monthlyData  = @json($monthlyData);

    const dailyCtx = document.getElementById('dailyRevenueChart').getContext('2d');
    new Chart(dailyCtx, {
      type: 'line',
      data: {
        labels: dailyLabels,
        datasets: [{
          label: 'Pendapatan (Rp)',
          data: dailyData,
          borderColor: '#0ea5e9',
          backgroundColor: 'rgba(14,165,233,0.15)',
          tension: 0.3,
          fill: true,
        }]
      },
      options: {
        plugins: { legend: { display: true } },
        scales: {
          y: { ticks: { callback: v => 'Rp ' + new Intl.NumberFormat('id-ID').format(v) } }
        }
      }
    });

    const monthlyCtx = document.getElementById('monthlyRevenueChart').getContext('2d');
    new Chart(monthlyCtx, {
      type: 'bar',
      data: {
        labels: monthlyLabels,
        datasets: [{
          label: 'Pendapatan (Rp)',
          data: monthlyData,
          backgroundColor: '#22c55e',
        }]
      },
      options: {
        plugins: { legend: { display: true } },
        scales: {
          y: { ticks: { callback: v => 'Rp ' + new Intl.NumberFormat('id-ID').format(v) } }
        }
      }
    });
  </script>
</x-layouts.admin>

<!-- Modal bisa dihapus jika tidak diperlukan -->
  <x-modal name="confirm-booking" focusable>
    <div class="p-6">
      <h2 class="text-lg font-heading">Konfirmasi Booking</h2>
      <p class="mt-2 text-sm text-gray-600">Anda yakin ingin mengkonfirmasi booking ini?</p>
      <div class="mt-4 flex gap-2">
        <x-primary-button>Confirm</x-primary-button>
        <x-secondary-button x-on:click="$dispatch('close-modal', 'confirm-booking')">Close</x-secondary-button>
      </div>
    </div>
  </x-modal>

  <!-- Modal: Cancel Booking -->
  <x-modal name="cancel-booking" focusable>
    <div class="p-6">
      <h2 class="text-lg font-heading">Batalkan Booking</h2>
      <p class="mt-2 text-sm text-gray-600">Pembatalan tidak dapat dikembalikan. Tetap lanjut?</p>
      <div class="mt-4 flex gap-2">
        <x-danger-button>Cancel Booking</x-danger-button>
        <x-secondary-button x-on:click="$dispatch('close-modal', 'cancel-booking')">Close</x-secondary-button>
      </div>
    </div>
  </x-modal>