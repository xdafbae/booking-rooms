<x-layouts.app>
  <section class="container max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
      <x-card>
        <h3 class="font-heading text-lg mb-3">Upload Bukti Pembayaran</h3>

        @if (session('status'))
          <div class="mb-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg p-3">
            {{ session('status') }}
          </div>
        @endif

        @if ($errors->any())
          <div class="mb-3 text-sm text-red-700 bg-red-50 border border-red-200 rounded-lg p-3">
            <ul class="list-disc ml-5">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="mb-4 text-gray-700">
          <p>Transaksi #{{ $transaction->id }} — Kamar: {{ $transaction->room->name }}</p>
          <p>Tanggal: {{ $transaction->check_in }} s/d {{ $transaction->check_out }}</p>
          <p>Total: Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
          <p>Status: <span class="font-medium text-brand-primary">{{ $transaction->status }}</span></p>
        </div>

        <form method="POST" action="{{ route('user.booking.uploadPayment', $transaction) }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-3">
          @csrf
          <div>
            <label class="text-sm text-gray-600 mb-1 block">Bukti Transfer (jpg/png/pdf, maks 5MB)</label>
            <input type="file" name="proof" class="file-input-primary">
          </div>

          <div>
            <button type="submit" class="btn-primary w-full">Unggah Bukti</button>
          </div>
        </form>

        @if ($transaction->payment_proof_path)
          <div class="mt-4">
            <h4 class="font-heading text-md mb-2">Bukti yang sudah diunggah</h4>
            <a class="btn-secondary" target="_blank" href="{{ Storage::url($transaction->payment_proof_path) }}">Lihat Bukti</a>
          </div>
        @endif
      </x-card>
    </div>

    <aside class="lg:sticky lg:top-6 h-fit">
      <x-card>
        <h3 class="font-heading text-lg mb-3">Instruksi Pembayaran</h3>
        <p class="text-sm text-gray-700">
          Silakan transfer ke rekening yang ditentukan, lalu unggah bukti di halaman ini. Status transaksi Anda akan tetap <span class="font-medium">pending</span> hingga admin memverifikasi.
        </p>
      </x-card>
    </aside>
  </section>
</x-layouts.app>