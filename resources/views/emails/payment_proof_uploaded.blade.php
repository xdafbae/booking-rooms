<p>Halo Admin,</p>
<p>Pengguna telah mengunggah bukti pembayaran untuk transaksi #{{ $transaction->id }}.</p>
<ul>
  <li>User ID: {{ $transaction->user_id }}</li>
  <li>Kamar: {{ $transaction->room->name ?? 'N/A' }}</li>
  <li>Tanggal: {{ $transaction->check_in }} s/d {{ $transaction->check_out }}</li>
  <li>Total: Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</li>
  <li>Status: {{ $transaction->status }}</li>
</ul>
<p>Link bukti: <a href="{{ Storage::url($transaction->payment_proof_path) }}" target="_blank">Lihat Bukti</a></p>
<p>Silakan verifikasi transaksi di panel admin.</p>