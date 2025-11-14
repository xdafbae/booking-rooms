<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Transaksi</title>
  <style>
    body { font-family: sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ddd; padding: 6px; }
    th { background: #f5f5f5; text-align: left; }
    .text-right { text-align: right; }
    .mb-2 { margin-bottom: 8px; }
  </style>
</head>
<body>
  <h2 class="mb-2">Laporan Transaksi</h2>
  <div class="mb-2">
    Periode: {{ $summary['periodStart'] }} - {{ $summary['periodEnd'] }} |
    Tipe: {{ ucfirst($summary['type']) }}
  </div>
  <div class="mb-2">
    Total Pendapatan: Rp {{ number_format($summary['totalRevenue'], 0, ',', '.') }} |
    Total: {{ $summary['countTotal'] }} (Pending: {{ $summary['countPending'] }},
    Confirmed: {{ $summary['countConfirmed'] }}, Rejected: {{ $summary['countRejected'] }})
  </div>

  <table>
    <thead>
      <tr>
        <th>Tanggal</th>
        <th>User</th>
        <th>Kamar</th>
        <th>Status</th>
        <th class="text-right">Total (Rp)</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($rows as $r)
        <tr>
          <td>{{ $r['date'] }}</td>
          <td>{{ $r['user'] }}</td>
          <td>{{ $r['room'] }}</td>
          <td>{{ ucfirst($r['status']) }}</td>
          <td class="text-right">{{ $r['total'] }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  @if (!empty($fallback))
    <script>
      // Jika ini fallback tanpa DomPDF, auto buka dialog print
      window.addEventListener('load', () => window.print());
    </script>
  @endif
</body>
</html>