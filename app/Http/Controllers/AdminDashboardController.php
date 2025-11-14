<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardController
{
    public function index()
    {
        $today = Carbon::today();

        $totalBookings   = Transaction::count();
        $availableRooms  = Room::where('status', 'available')->count();
        $revenueToday    = Transaction::whereDate('created_at', $today)
            ->where('status', 'confirmed')
            ->sum('total_price');

        $totalRooms      = Room::count();
        $occupiedRooms   = Transaction::where('status', 'confirmed')
            ->where('check_in', '<=', $today->toDateString())
            ->where('check_out', '>', $today->toDateString())
            ->distinct('room_id')
            ->count('room_id');
        $occupancyRate   = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;

        $latestTransactions = Transaction::with(['user', 'room'])
            ->latest()
            ->limit(5)
            ->get();

        // Tambahan: total user & statistik transaksi
        $totalUsers = User::count();
        $statsCounts = [
            'pending'   => Transaction::where('status', 'pending')->count(),
            'confirmed' => Transaction::where('status', 'confirmed')->count(),
            'rejected'  => Transaction::where('status', 'rejected')->count(),
        ];

        // Grafik pendapatan per hari (30 hari terakhir)
        $dailyRevenueRows = Transaction::selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->where('status', 'confirmed')
            ->whereDate('created_at', '>=', Carbon::today()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        $dailyLabels = $dailyRevenueRows->pluck('date')->map(fn($d) => Carbon::parse($d)->format('d M'));
        $dailyData   = $dailyRevenueRows->pluck('total');

        // Grafik pendapatan per bulan (12 bulan terakhir)
        $monthlyRevenueRows = Transaction::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total_price) as total')
            ->where('status', 'confirmed')
            ->whereDate('created_at', '>=', Carbon::today()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        $monthlyLabels = $monthlyRevenueRows->pluck('month')->map(fn($m) => Carbon::createFromFormat('Y-m', $m)->format('M Y'));
        $monthlyData   = $monthlyRevenueRows->pluck('total');

        return view('admin.index', compact(
            'totalBookings',
            'availableRooms',
            'revenueToday',
            'occupancyRate',
            'latestTransactions',
            'totalUsers',
            'statsCounts',
            'dailyLabels',
            'dailyData',
            'monthlyLabels',
            'monthlyData'
        ));
    }
}