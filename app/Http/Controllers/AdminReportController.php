<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->subDays(30)->startOfDay();

        $end = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfDay();

        $type = $request->input('type', 'all'); // all|pending|confirmed|rejected

        $query = Transaction::with(['user', 'room'])
            ->whereBetween('created_at', [$start, $end]);

        if (in_array($type, ['pending', 'confirmed', 'rejected'], true)) {
            $query->where('status', $type);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Statistik ringkas
        $totalRevenue = (clone $query)->where('status', 'confirmed')->sum('total_price');
        $counts = [
            'total'     => (clone $query)->count(),
            'pending'   => (clone $query)->where('status', 'pending')->count(),
            'confirmed' => (clone $query)->where('status', 'confirmed')->count(),
            'rejected'  => (clone $query)->where('status', 'rejected')->count(),
        ];

        return view('admin.reports.index', compact(
            'transactions',
            'start',
            'end',
            'type',
            'totalRevenue',
            'counts'
        ));
    }

    public function exportExcel(Request $request)
    {
        [$rows, $filename] = $this->collectRows($request);

        // Fallback CSV (dibuka di Excel)
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // Tulis BOM UTF-8 agar Excel baca karakter dengan benar
            fwrite($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Tanggal', 'User', 'Kamar', 'Status', 'Total (Rp)']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r['date'],
                    $r['user'],
                    $r['room'],
                    ucfirst($r['status']),
                    $r['total'],
                ]);
            }
            fclose($out);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request)
    {
        [$rows, $filename, $summary] = $this->collectRows($request, true);

        // Jika paket DomPDF tersedia, gunakan itu
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.pdf', [
                'rows' => $rows,
                'summary' => $summary,
            ])->setPaper('a4', 'portrait');
            return $pdf->download($filename . '.pdf');
        }

        // Fallback: halaman HTML yang siap di-print (user bisa Save as PDF)
        return view('admin.reports.pdf', [
            'rows' => $rows,
            'summary' => $summary,
            'fallback' => true,
        ]);
    }

    private function collectRows(Request $request, bool $withSummary = false): array
    {
        $start = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->subDays(30)->startOfDay();

        $end = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfDay();

        $type = $request->input('type', 'all');

        $query = Transaction::with(['user', 'room'])
            ->whereBetween('created_at', [$start, $end]);

        if (in_array($type, ['pending', 'confirmed', 'rejected'], true)) {
            $query->where('status', $type);
        }

        $items = $query->orderBy('created_at', 'desc')->get();

        $rows = $items->map(function ($trx) {
            return [
                'date'   => Carbon::parse($trx->created_at)->format('d M Y H:i'),
                'user'   => $trx->user->name ?? '-',
                'room'   => $trx->room->name ?? '-',
                'status' => $trx->status,
                'total'  => number_format($trx->total_price, 0, ',', '.'),
            ];
        })->toArray();

        $filename = 'laporan_' . $start->format('Ymd') . '_' . $end->format('Ymd') . '_' . $type;

        if (!$withSummary) {
            return [$rows, $filename];
        }

        $summary = [
            'totalRevenue' => $items->where('status', 'confirmed')->sum('total_price'),
            'countTotal'   => $items->count(),
            'countPending' => $items->where('status', 'pending')->count(),
            'countConfirmed' => $items->where('status', 'confirmed')->count(),
            'countRejected'  => $items->where('status', 'rejected')->count(),
            'periodStart'    => $start->format('d M Y'),
            'periodEnd'      => $end->format('d M Y'),
            'type'           => $type,
        ];

        return [$rows, $filename, $summary];
    }
}