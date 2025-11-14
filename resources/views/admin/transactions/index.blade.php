<x-layouts.admin>
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Transaksi Booking</h1>
    <div class="flex items-center gap-2">
      <form method="GET" class="flex items-center gap-2">
        <label class="text-sm text-gray-600">Filter Status</label>
        <select name="status" class="select-primary">
          <option value="">Semua</option>
          <option value="pending" {{ ($status ?? '')==='pending' ? 'selected' : '' }}>Pending</option>
          <option value="confirmed" {{ ($status ?? '')==='confirmed' ? 'selected' : '' }}>Confirmed</option>
          <option value="rejected" {{ ($status ?? '')==='rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
        <button class="btn-secondary">Terapkan</button>
      </form>
    </div>
  </div>

  <x-card>
    <x-table>
      <x-slot:head>
        <th class="px-4 py-3 text-left">#</th>
        <th class="px-4 py-3 text-left">User</th>
        <th class="px-4 py-3 text-left">Kamar</th>
        <th class="px-4 py-3 text-left">Tanggal</th>
        <th class="px-4 py-3 text-left">Tamu</th>
        <th class="px-4 py-3 text-left">Total</th>
        <th class="px-4 py-3 text-left">Status</th>
        <th class="px-4 py-3 text-left">Bukti</th>
        <th class="px-4 py-3 text-right">Aksi</th>
      </x-slot:head>

      @forelse ($transactions as $trx)
        <tr class="hover:bg-gray-50">
          <td class="px-4 py-3">#{{ $transactions->firstItem() + $loop->index }}</td>
          <td class="px-4 py-3">{{ $trx->user->name ?? '-' }}</td>
          <td class="px-4 py-3">{{ $trx->room->name ?? '-' }}</td>
          <td class="px-4 py-3">{{ $trx->check_in }} s/d {{ $trx->check_out }}</td>
          <td class="px-4 py-3">{{ $trx->guests }}</td>
          <td class="px-4 py-3">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
          <td class="px-4 py-3">
            @php
              $color = $trx->status === 'confirmed' ? 'green' : ($trx->status === 'rejected' ? 'red' : 'yellow');
            @endphp
            <span class="badge-soft bg-{{ $color }}-100 text-{{ $color }}-700 capitalize">{{ $trx->status }}</span>
          </td>
          <td class="px-4 py-3">
            @if ($trx->payment_proof_path)
              <a class="text-brand-primary underline" target="_blank" href="{{ Storage::url($trx->payment_proof_path) }}">Lihat</a>
            @else
              <span class="text-sm text-gray-500">Belum ada</span>
            @endif
          </td>
          <td class="px-4 py-3 text-right">
            <a href="{{ route('admin.transactions.show', $trx) }}" class="btn-secondary mr-2">Detail</a>

            <!-- Tombol Confirm membuka modal -->
            <button
              type="button"
              class="inline-flex items-center justify-center w-24 h-8 rounded hover:bg-gray-100"
              data-open-confirm="true"
              data-form-id="confirm-trx-{{ $trx->id }}"
              data-item-name="Transaksi #{{ $trx->id }} — {{ $trx->user->name ?? '-' }}"
              {{ $trx->status !== 'pending' ? 'disabled' : '' }}>
              Konfirmasi
            </button>
            <form id="confirm-trx-{{ $trx->id }}" method="POST" action="{{ route('admin.transactions.confirm', $trx) }}" class="hidden">
              @csrf
              @method('PATCH')
            </form>

            <!-- Tombol Cancel membuka modal tolak -->
            <button
              type="button"
              class="inline-flex items-center justify-center w-24 h-8 rounded hover:bg-red-50 text-red-600 ml-2"
              data-open-reject="true"
              data-form-id="reject-trx-{{ $trx->id }}"
              data-item-name="Transaksi #{{ $trx->id }} — {{ $trx->user->name ?? '-' }}"
              {{ $trx->status !== 'pending' ? 'disabled' : '' }}>
              Tolak
            </button>
            <form id="reject-trx-{{ $trx->id }}" method="POST" action="{{ route('admin.transactions.reject', $trx) }}" class="hidden">
              @csrf
              @method('PATCH')
              <input type="hidden" name="reason" value="">
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="9" class="px-4 py-6 text-center text-gray-500">Belum ada transaksi</td>
        </tr>
      @endforelse
    </x-table>

    <div class="mt-4">
      {{ $transactions->links() }}
    </div>
  </x-card>

  <!-- Modal konfirmasi pembayaran & penolakan dengan alasan -->
  <!-- Di bagian bawah halaman, dekat penutup body atau setelah tabel -->
  <x-confirm-modal
    id="confirm-modal-trx"
    title="Konfirmasi Pembayaran"
    question="Apakah anda yakin untuk konfirmasi?"
    confirm-text="Konfirmasi"
    confirm-variant="green"
  />
  <x-confirm-modal
    id="reject-modal-trx"
    title="Tolak Order"
    question="Apakah anda yakin untuk menolak order?"
    confirm-text="Tolak"
    confirm-variant="red"
    reason="true"
    reason-label="Alasan penolakan"
  />

  <script>
    (function () {
      const confirmModal = document.getElementById('confirm-modal-trx');
      const rejectModal  = document.getElementById('reject-modal-trx');
    
      function wireModal(modal, openAttr, confirmCb) {
        const nameEl = modal.querySelector('[data-name]');
        const confirmBtn = modal.querySelector('[data-confirm]');
        const cancelBtn = modal.querySelector('[data-cancel]');
        let targetFormId = null;
    
        document.addEventListener('click', function (e) {
          const btn = e.target.closest(`[${openAttr}="true"]`);
          if (!btn) return;
          // Cegah aksi default (mis. link) agar modal tampil
          e.preventDefault();
          targetFormId = btn.getAttribute('data-form-id');
          const itemName = btn.getAttribute('data-item-name') || 'item';
          if (nameEl) nameEl.textContent = itemName;
          const textarea = modal.querySelector('textarea[name="reason-modal"]');
          if (textarea) textarea.value = '';
          modal.classList.remove('hidden');
          modal.classList.add('flex');
        });
    
        confirmBtn.addEventListener('click', function () {
          if (targetFormId) {
            const form = document.getElementById(targetFormId);
            if (form) confirmCb(form, modal);
          }
          modal.classList.add('hidden');
          modal.classList.remove('flex');
          targetFormId = null;
        });
    
        cancelBtn.addEventListener('click', function () {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
          targetFormId = null;
        });
    
        modal.addEventListener('click', function (e) {
          if (e.target === modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            targetFormId = null;
          }
        });
      }
    
      // Konfirmasi: kirim form apa adanya
      wireModal(confirmModal, 'data-open-confirm', function (form) { form.submit(); });
    
      // Tolak: ambil alasan dari textarea modal, isi ke hidden input, lalu submit
      wireModal(rejectModal, 'data-open-reject', function (form, modal) {
        const textarea = modal.querySelector('textarea[name="reason-modal"]');
        const reason = textarea ? textarea.value.trim() : '';
        const input = form.querySelector('input[name="reason"]');
        if (input) input.value = reason.substring(0, 500);
        form.submit();
      });
    })();
  </script>
</x-layouts.admin>