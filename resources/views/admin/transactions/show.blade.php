<x-layouts.app>
  <section class="container max-w-5xl mx-auto px-4 py-8">
    <h2 class="font-heading text-xl mb-4">Detail Transaksi #{{ $transaction->id }}</h2>

    @if (session('status'))
      <div class="mb-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg p-3">
        {{ session('status') }}
      </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="md:col-span-2">
        <x-card>
          <div class="space-y-2 text-sm text-gray-700">
            <p><span class="font-medium">User:</span> {{ $transaction->user->name ?? '-' }} ({{ $transaction->user->email ?? '-' }})</p>
            <p><span class="font-medium">Kamar:</span> {{ $transaction->room->name ?? '-' }}</p>
            <p><span class="font-medium">Tanggal:</span> {{ $transaction->check_in }} s/d {{ $transaction->check_out }}</p>
            <p><span class="font-medium">Tamu:</span> {{ $transaction->guests }}</p>
            <p><span class="font-medium">Total:</span> Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
            <p><span class="font-medium">Status:</span> {{ $transaction->status }}</p>
            @if ($transaction->verified_at)
              <p><span class="font-medium">Diverifikasi:</span> {{ $transaction->verified_at }}</p>
            @endif
            @if ($transaction->rejection_reason)
              <p><span class="font-medium">Alasan Penolakan:</span> {{ $transaction->rejection_reason }}</p>
            @endif
          </div>

          <div class="mt-4">
            <h4 class="font-heading text-md mb-2">Bukti Pembayaran</h4>
            @if ($transaction->payment_proof_path)
              <a class="btn-secondary" target="_blank" href="{{ Storage::url($transaction->payment_proof_path) }}">Lihat Bukti</a>
            @else
              <p class="text-gray-500 text-sm">Belum ada bukti pembayaran diunggah.</p>
            @endif
          </div>
        </x-card>
      </div>

      <aside class="md:sticky md:top-6 h-fit">
        <x-card>
          <h3 class="font-heading text-lg mb-3">Aksi Verifikasi</h3>

          <div class="grid grid-cols-1 gap-3">
            <button
              type="button"
              class="btn-primary w-full"
              data-open-confirm="true"
              data-form-id="confirm-trx-{{ $transaction->id }}"
              data-item-name="Transaksi #{{ $transaction->id }} — {{ $transaction->user->name ?? '-' }}"
              {{ $transaction->status !== 'pending' ? 'disabled' : '' }}>
              Konfirmasi
            </button>
            <form id="confirm-trx-{{ $transaction->id }}" method="POST" action="{{ route('admin.transactions.confirm', $transaction) }}" class="hidden">
              @csrf
              @method('PATCH')
            </form>

            <button
              type="button"
              class="btn-danger w-full"
              data-open-reject="true"
              data-form-id="reject-trx-{{ $transaction->id }}"
              data-item-name="Transaksi #{{ $transaction->id }} — {{ $transaction->user->name ?? '-' }}"
              {{ $transaction->status !== 'pending' ? 'disabled' : '' }}>
              Tolak
            </button>
            <form id="reject-trx-{{ $transaction->id }}" method="POST" action="{{ route('admin.transactions.reject', $transaction) }}" class="hidden">
              @csrf
              @method('PATCH')
              <input type="hidden" name="reason" value="">
            </form>
          </div>
        </x-card>
      </aside>
    </div>
  </section>
</x-layouts.app>

<x-confirm-modal id="confirm-modal-trx" />
<x-confirm-modal id="reject-modal-trx" />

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
        targetFormId = btn.getAttribute('data-form-id');
        const itemName = btn.getAttribute('data-item-name') || 'item';
        nameEl.textContent = itemName;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
      });

      confirmBtn.addEventListener('click', function () {
        if (targetFormId) {
          const form = document.getElementById(targetFormId);
          if (form) confirmCb(form);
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

    wireModal(confirmModal, 'data-open-confirm', function (form) { form.submit(); });

    wireModal(rejectModal, 'data-open-reject', function (form) {
      const reason = window.prompt('Alasan penolakan (opsional, maks 500 karakter):', '');
      if (reason !== null) {
        const input = form.querySelector('input[name="reason"]');
        if (input) input.value = reason.substring(0, 500);
        form.submit();
      }
    });
  })();
</script>